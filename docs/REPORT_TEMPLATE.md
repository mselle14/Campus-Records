# Student Management System — Project Report

**Course:** Introduction to Database Systems  
**Student:** [Your name]  
**Submission date:** November 18, 2026  
**GitHub repository:** [Paste actual URL after upload]

## 1. Overview
The Student Management System is a web application that allows an administrator to manage departments, students, courses, and course enrollments. It demonstrates the use of a relational database and CRUD operations through a simple frontend and backend API.

## 2. Technology stack
- Frontend: HTML, CSS, JavaScript
- Backend: PHP 8 with PDO and JSON REST-style endpoints
- Database: MySQL
- Local server: XAMPP (Apache and MySQL)
- Source control: GitHub

## 3. Database design
The database has four tables: departments, students, courses and enrollments. Each table has an integer primary key. `students.department_id` references departments. `enrollments.student_id` references students and `enrollments.course_id` references courses. The enrollment table resolves the many-to-many relationship between students and courses. Unique constraints prevent duplicate email addresses, course codes, and repeated enrollment in the same semester. See `database/schema.sql` for full SQL definitions.

## 4. Application functionality
The frontend provides a dashboard, record tables, search field and add/edit forms. JavaScript sends HTTP requests to the PHP API. PHP uses PDO prepared statements to read and modify MySQL data. Each table supports create, read, update and delete. Foreign-key restrictions prevent deletion of records still referenced by other tables.

## 5. Screenshots — add after running in lab
- [Insert screenshot: dashboard showing student records]
- [Insert screenshot: add-student form]
- [Insert screenshot: courses and enrollments]
- [Insert screenshot: phpMyAdmin showing tables/relationships]

## 6. Testing and results — complete after testing
Record what you personally tested and the results. Suggested tests: create a student, edit their email, enroll them in a course, remove enrollment, and delete student; attempt a duplicate email and observe validation. Do not claim a test passed until you run it.

## 7. Re-creation instructions
The complete installation and setup steps are documented in `README.md` in the GitHub repository. A user can copy the folder to XAMPP's `htdocs`, import `database/schema.sql` through phpMyAdmin, then open the project at `http://localhost/student-management-system/`.

## 8. Conclusion
The project illustrates relational data modeling, primary/foreign keys, backend database access and frontend-to-API communication. Future enhancements could include login, role-based permissions, and student reporting.
