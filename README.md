# BIOM9450_HealthMate_LLM
  About  A web-based multi-modal clinical decision support system using Vision-Language LLMs

## Instructions 

### Create a MySQL database locally
* Ensure MySQL is installed on your machine
* In your CLI, connect to your MySQL server and create a database called `healthmate_llm_db`
* Dump the `healthmate_llm_db.sql` file into your newly created database to create the tables
* In your IDE, connect to the database with your preferred method
  * Ideally, use VSCode and SQLTools to create the connection
* In the `db_connection.php` file enter your MySQL username and password under `DB_USER` and `DB_PASS`
* Run `create_user.php` to create the following users: 
  * clinician@example.com with password test123
  * admin@example.com with password admin123

### Serve project
* In your bash terminal, navigate to the src folder `cd ./src`
* Then simply run php -S localhost:<any-number> to serve the project in your browser

### Using the application
* Login using any email and password you prefer
* Navigate to the New Case tab and enter the relevant details and images for the task
* Choose a task you would like the AI to assist you with
* Once complete, submit the case and the request will be sent off to the LLM 
  * Warning: This may take some time. Up to a couple minutes, especially on initial submission
* You will then be redirected back to the home dashboard where you can view the report and provide feedback from there
* You can select a rating from 1-5 and provide comments regarding the accuracy and helpfulness of the assistant
* Once complete, you can logout