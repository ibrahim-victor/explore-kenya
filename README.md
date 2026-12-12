# EXPLORE KENYA
### Explore. Experience. Review.

## Project Description
EXPLORE KENYA is a web-based Tourist Destination Feedback System developed to allow visitors to share their experiences after visiting different tourist destinations in Kenya.

The application collects visitor information, destination details, ratings and comments. The submitted feedback is stored in a MySQL database for future reference and analysis.

## Live Website
https://explorekenya.page.gd/

## Project Objectives
- To provide visitors with a platform to review Kenyan tourist destinations.
- To collect visitor ratings and comments.
- To store feedback securely in a MySQL database.
- To promote awareness of tourist destinations in Kenya.

## Main Features
- Responsive homepage with a destination slideshow.
- Destinations page showcasing tourist attractions in Kenya.
- Visitor feedback submission form.
- JavaScript form validation and character counter.
- PHP server-side validation.
- MySQL database integration.
- Feedback submission confirmation page.

## Technologies Used
- HTML5 – Website structure.
- CSS3 – Styling and layout.
- JavaScript – Form validation and interactivity.
- PHP – Server-side processing.
- MySQL – Database management.
- XAMPP – Local development environment.
- InfinityFree – Free web hosting.
- GitHub – Source code repository.

## Database
The project uses a MySQL database named `explore_kenya_db` with a table called `visitor_feedback`.

The table stores:
- Visitor name
- Email address
- Tourist destination
- Visit date
- Rating
- Experience
- Comments
- Submission date and time

The database SQL file is available in the `database` folder.

## Local Installation
1. Install XAMPP.
2. Copy the project folder into the XAMPP `htdocs` directory.
3. Start Apache and MySQL.
4. Create a MySQL database named `explore_kenya_db`.
5. Import `database/explore_kenya.sql` using phpMyAdmin.
6. Configure the database connection details in `php/db_connect.php`.
7. Open the application in your browser using:

   `http://localhost/explore-kenya/`

## Project Structure
- `css/` – Stylesheets.
- `js/` – JavaScript files.
- `images/` – Destination images.
- `php/` – PHP database connection and processing files.
- `database/` – SQL database file.
- `index.html` – Homepage.
- `destinations.html` – Tourist destinations.
- `about.html` – About the project.
- `feedback.php` – Visitor feedback form.
- `success.html` – Submission confirmation page.

## Developer
Developed as an academic Web Development project.

## Hosting
The application is hosted on InfinityFree.
