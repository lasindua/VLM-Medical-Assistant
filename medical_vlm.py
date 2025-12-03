import modal
import io
import transformers
import torch
import qwen_vl_utils

app = modal.App("qwen3-vl-medical")

# Downloads model weights during build time to avoid runtime delays
def download_model():
    from huggingface_hub import snapshot_download
    import os

    print("[download_model] Starting snapshot_download...")
    snapshot_download(
        repo_id="lasindua5/qwen3-vl-2b-llavamed",
        local_dir="/model",
    )
    print("[download_model] Done. Contents of /model:", os.listdir("/model"))

# Defines the container environment and installs dependencies
image = (
    modal.Image.debian_slim(python_version="3.11")
    .pip_install(
        "torch==2.4.0",
        "transformers==4.57.0",
        "torchvision",
        "torchaudio",
        "peft",
        "pillow",
        "qwen-vl-utils",
        "huggingface_hub",
        "fastapi[standard]"  # ADDED THIS
    )
    .run_function(download_model, force_build=True)
)


# Main GPU class for managing model state and inference
@app.cls(
    gpu="T4",
    image=image,
    timeout=600,
    container_idle_timeout=300
)
class MedicalVLM:
    # Loads the model and processor into GPU memory on startup
    @modal.enter()
    def load_model(self):
        from transformers import AutoModelForImageTextToText, AutoProcessor
        import torch, os

        print("[load_model] Listing /model:", os.listdir("/model"))
        print("[load_model] Loading model...")
        self.model = AutoModelForImageTextToText.from_pretrained(
            "/model",
            torch_dtype=torch.bfloat16,
            device_map="auto",
            trust_remote_code=True,
        )
        self.processor = AutoProcessor.from_pretrained(
            "/model",
            trust_remote_code=True,
        )

        self.model.eval()

        print("[load_model] Model loaded!")

    # Internal method that processes the image/text and generates a response
    @modal.method()
    def analyze(self, image_b64: str, question: str) -> dict:
        import base64
        import io
        from PIL import Image
        import torch
        from qwen_vl_utils import process_vision_info

        print("[MedicalVLM.analyze] Starting")
        image_bytes = base64.b64decode(image_b64)
        image = Image.open(io.BytesIO(image_bytes)).convert("RGB")

        messages = [
            {
                "role": "user",
                "content": [
                    {"type": "image", "image": image},
                    {"type": "text", "text": question},
                ],
            }
        ]

        text = self.processor.apply_chat_template(
            messages,
            tokenize=False,
            add_generation_prompt=True
        )

        # 3. Create the actual tensors (Tokenize text + Process images)
        inputs = self.processor(
            text=[text],
            images=[image],
            padding=True,
            return_tensors="pt",
        )

        # 4. Move inputs to device
        inputs = inputs.to(self.model.device)

        with torch.no_grad():
            generated_ids = self.model.generate(
                **inputs,
                max_new_tokens=200,
                do_sample=False,
                pad_token_id=self.processor.tokenizer.pad_token_id,
                eos_token_id=self.processor.tokenizer.eos_token_id,
            )

            generated_ids_trimed = [
                out_ids[len(in_ids):] for in_ids, out_ids in zip(inputs.input_ids, generated_ids)
            ]

            response = self.processor.batch_decode(
                generated_ids_trimed,
                skip_special_tokens=True,
                clean_up_tokenization_spaces=False,
            )[0]

        print("[MedicalVLM.analyze] Done")
        return {"answer": response}

import base64
from fastapi import Body, HTTPException

# Public web endpoint that validates input and calls the GPU model
@app.function(image=image, timeout=600)
@modal.fastapi_endpoint(method="POST")
def analyze_endpoint(
    image_data: str = Body(..., embed=True),
    question: str = Body("What is shown in this image?", embed=True),
):
    """
    Web endpoint for PHP to call.
    Expects JSON body:
    {
      "image_data": "<base64 string>",
      "question": "..."
    }
    """
    print("[analyze_endpoint] Received request")
    print(f"[analyze_endpoint] Question: {question[:200]!r}")
    print(f"[analyze_endpoint] image_data length: {len(image_data)}")
    
    try:
        # Validate base64
        if not image_data or len(image_data) < 100:
            raise HTTPException(status_code=400, detail="Image data too short or empty")
        
        # Try to decode base64
        try:
            image_bytes = base64.b64decode(image_data)
            print(f"[analyze_endpoint] Decoded {len(image_bytes)} bytes")
        except Exception as e:
            print(f"[analyze_endpoint] Base64 decode error: {e}")
            raise HTTPException(status_code=400, detail=f"Invalid base64: {str(e)}")
        
        # Verify it's a valid image
        from PIL import Image
        import io
        try:
            test_img = Image.open(io.BytesIO(image_bytes))
            print(f"[analyze_endpoint] Valid image: {test_img.format} {test_img.size}")
        except Exception as e:
            print(f"[analyze_endpoint] Image validation error: {e}")
            raise HTTPException(status_code=400, detail=f"Invalid image data: {str(e)}")
        
        # Call model
        vlm = MedicalVLM()
        result = vlm.analyze.remote(image_data, question)  # Pass base64 string, not bytes
        print("[analyze_endpoint] Result:", result)

        return {"success": True, **result}
        
    except HTTPException:
        raise
    except Exception as e:
        print(f"[analyze_endpoint] Unexpected error: {str(e)}")
        import traceback
        traceback.print_exc()
        return {
            "success": False,
            "error": str(e),
            "traceback": traceback.format_exc()
        }