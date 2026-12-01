# Student Management System

A PHP + MySQL web application for managing university students, departments, courses, and enrollments. Demonstrates relational design, foreign keys, prepared statements, and Create/Read/Update/Delete (CRUD) operations via JSON APIs.

## Requirements
- XAMPP with Apache, MySQL and PHP 8+
- Modern browser

## Re-create from scratch (Windows lab PC)
1. Download the GitHub repository ZIP and extract the `student-management-system` folder.
2. Copy the entire folder into `C:\xampp\htdocs\student-management-system` (if XAMPP is installed elsewhere, use its `htdocs` directory).
3. Open XAMPP Control Panel and click **Start** for Apache and MySQL.
4. Visit `http://localhost/phpmyadmin/` in your browser.
5. Click **Import**, choose `database/schema.sql` from this project, then click **Go**. This creates the database, four tables, relationships and sample rows.
6. Check `config.php`: default XAMPP credentials are username `root`, blank password. Adjust if your lab configuration differs.
7. Visit `http://localhost/student-management-system/`.
8. Click each tab, add a record, edit it, delete it, and refresh to confirm the changes persist.

## Tables and relationships
- `departments(department_id PK, department_name UNIQUE)`
- `students(student_id PK, name, email UNIQUE, department_id FK)`
- `courses(course_id PK, course_code UNIQUE, title, credits)`
- `enrollments(enrollment_id PK, student_id FK, course_id FK, semester, UNIQUE(student_id,course_id,semester))`

One department has many students. Students and courses have a many-to-many relationship through enrollments. Foreign keys protect referenced records from accidental deletion.

## API endpoints
`api/records.php?table=students` (also accepts `departments`, `courses`, `enrollments`)
- `GET`: retrieve all rows
- `POST`: create a row (JSON body with required fields)
- `PUT`: update a row (JSON body with required fields plus primary key)
- `DELETE`: delete a row (JSON body containing primary key)

Example POST using browser developer console:
```js
fetch('api/records.php?table=departments', {method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({department_name:'Physics'})}).then(r=>r.json()).then(console.log)
```

## Project structure
- `index.php` — main interface
- `assets/style.css` — responsive styling
- `assets/app.js` — frontend rendering, form handling and fetch requests
- `api/records.php` — CRUD JSON API using prepared statements
- `config.php` — PDO database connection
- `database/schema.sql` — database schema and sample data
- `docs/` — report and presentation outlines

## Testing checklist
- [ ] All four pages load sample rows
- [ ] Create, edit and delete a department
- [ ] Create, edit and delete a student
- [ ] Create, edit and delete a course
- [ ] Create, edit and delete an enrollment
- [ ] Search records
- [ ] Duplicate email/code shows an error
- [ ] Referenced department/course/student cannot be deleted until dependent rows are removed

## Security and scope
This is a local classroom demo, **not production-ready**: it has no authentication or authorization. Do not expose it publicly with real student information. The included records are fictional. Input is validated and SQL statements use PDO prepared statements. Never commit real passwords or student data.

## GitHub
Create a repository, upload these files, and replace the placeholder URL in the report with your actual repository link.
