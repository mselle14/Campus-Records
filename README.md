
# CampusRecords - Student Management System

## Project Overview
CampusRecords is a web-based student management system designed to manage university students, departments, courses, and enrollments through a relational database.

The interface uses an orange, black, and white color scheme inspired by Auburn University at Montgomery (AUM).

## Technologies Used
- HTML - Frontend structure
- CSS - Interface design and styling
- JavaScript - User interaction and API requests
- PHP - Backend API development
- MySQL/MariaDB - Relational database
- XAMPP - Local development environment
- Visual Studio Code - Code editor

No external framework was used.

## Features
- Student management
- Department management
- Course management
- Enrollment management
- Search functionality
- Dashboard displaying record counts
- Create, Read, Update, and Delete (CRUD) operations
- Foreign key constraints and data integrity

## Installation Instructions

1. Download and extract this GitHub repository.
2. Rename the extracted folder to student-management-system.
3. Copy the folder into C:\xampp\htdocs.
4. Open the XAMPP Control Panel.
5. Start Apache and MySQL.
6. Open http://localhost/phpmyadmin in a browser.
7. Import database/schema.sql.
8. Select the student_management database.
9. Import database/expanded_sample_data.sql.
10. Verify the database credentials in config.php.
11. Open http://localhost/student-management-system/ in a browser.

The default local XAMPP configuration uses the root username with a blank password.

## Database Design

The database is named student_management and contains four relational tables.

| Table | Primary Key | Foreign Keys |
|---|---|---|
| departments | department_id | None |
| students | student_id | department_id |
| courses | course_id | None |
| enrollments | enrollment_id | student_id, course_id |

### Relationships
- One department can have many students.
- One student can have many enrollments.
- One course can have many enrollments.
- Students and courses have a many-to-many relationship through the enrollments table.

Foreign key constraints prevent referenced records from being deleted while dependent records exist.

## Backend API

The application uses a PHP API located at:

api/records.php?table=students

The API also supports departments, courses, and enrollments.

| HTTP Method | Operation | SQL Command |
|---|---|---|
| GET | Read | SELECT |
| POST | Create | INSERT |
| PUT | Update | UPDATE |
| DELETE | Delete | DELETE |

PHP Data Objects (PDO) and prepared statements are used to communicate with the database.

## Project Structure

    student-management-system/
        api/
            records.php
        assets/
            app.js
            style.css
        database/
            schema.sql
            expanded_sample_data.sql
        docs/
        config.php
        index.php
        README.md
        .gitignore

## Testing

The following functionality was tested successfully in the local XAMPP environment:

- Creating, reading, updating, and deleting students
- Creating, reading, updating, and deleting departments
- Creating, reading, updating, and deleting courses
- Creating, reading, updating, and deleting enrollments
- Foreign key deletion restrictions

## Security and Limitations

This application was developed for educational purposes and is intended for local use. It does not include user authentication or authorization.

Sample data is intended for demonstration purposes and does not represent official university records. Do not use real student information or production database credentials.

## Development Resources

Course materials and AI-assisted development resources were used during the development and customization of this project.

## Author

Marshon Sellers

Auburn University at Montgomery

CSCI 3703 - Database Systems
