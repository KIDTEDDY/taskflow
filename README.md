
# TaskFlow – Task Management System

TaskFlow is a web-based task management application built to help users organize tasks, manage projects, track progress, and improve productivity.

## Features

- User registration and login
- Secure password hashing
- Session-based authentication
- CSRF protection
- Login rate limiting
- Multi-user data isolation
- Create, edit, and delete tasks
- Create, edit, and delete projects
- Kanban board with drag and drop
- Calendar with task deadlines
- Analytics dashboard with charts
- Dark and light themes
- Notifications for upcoming and overdue tasks
- Import and export task data
- Account deletion with password confirmation

## Technologies

- HTML5
- CSS3
- JavaScript
- PHP 8+
- MySQL
- PDO
- Chart.js

## Requirements

- Apache web server
- PHP 8.0 or newer
- MySQL or MariaDB
- PHP PDO MySQL extension

## Installation

1. Clone this repository into your web server directory.

2. Create a MySQL database named `taskflow_db`.

3. Import the required database tables. See the database setup instructions in this repository.

4. Copy `config/database.local.php` from the example configuration if available, and update the database credentials.

5. Start Apache and MySQL.

6. Open the application in your browser:

   `http://localhost/taskflow/`

## Security

- Passwords are hashed using PHP password hashing.
- Database operations use prepared statements.
- CSRF tokens protect important requests.
- Login attempts are rate-limited.
- Users can access only their own tasks and projects.
- Local database credentials are excluded from version control.

## Project Status

Under development.

## Author

Tewodros Yirga
