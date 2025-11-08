Data Model for this Project
 This model uses six main tables to organize users, academic structures, course materials, and user queries.

1. Users Table

This table stores information about all users, distinguishing between students and admins using the role field.
SQL

Users {
  user_id INT [pk, increment]
  full_name VARCHAR(100)
  email VARCHAR(100) [unique, not null]
  password_hash VARCHAR(255) [not null]
  role ENUM('student', 'admin') [not null, default: 'student']
  created_at TIMESTAMP [default: `now()`]
}

2. Regulations Table

Stores the academic regulations.
SQL

Regulations {
  regulation_id INT [pk, increment]
  name VARCHAR(50) [unique, not null] -- e.g., "R2021", "R2017"
  year INT [not null]
}

3. Departments Table

Stores the different academic departments.
SQL

Departments {
  department_id INT [pk, increment]
  name VARCHAR(100) [unique, not null] -- e.g., "Computer Science & Engineering"
  code VARCHAR(10) [unique, not null] -- e.g., "CSE"
}

4. Courses Table

This table links regulations and departments to specific courses. This is the core of your academic structure.
SQL

Courses {
  course_id INT [pk, increment]
  course_name VARCHAR(150) [not null]
  course_code VARCHAR(20) [not null]
  semester INT [not null]
  regulation_id INT [ref: > Regulations.regulation_id]
  department_id INT [ref: > Departments.department_id]
}

Note: A combination of course_code, regulation_id, and department_id should be unique to prevent duplicate courses.

5. Resources Table

Holds the actual learning materials for each course. The resource_type field differentiates between a PDF and a YouTube video, while path_or_url stores the location.
SQL

Resources {
  resource_id INT [pk, increment]
  course_id INT [ref: > Courses.course_id, not null]
  title VARCHAR(200) [not null]
  resource_type ENUM('pdf', 'youtube') [not null]
  path_or_url VARCHAR(512) [not null] -- Stores file path for PDF or URL for YouTube
  uploaded_at TIMESTAMP [default: `now()`]
}

6. Queries Table

This table is for students to post queries about a specific course. Only admins will have the interface to view all records from this table.
SQL

Queries {
  query_id INT [pk, increment]
  user_id INT [ref: > Users.user_id, not null] -- The student who asked
  course_id INT [ref: > Courses.course_id, not null]
  query_text TEXT [not null]
  status ENUM('open', 'resolved') [not null, default: 'open']
  created_at TIMESTAMP [default: `now()`]
}

