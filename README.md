# Student Record Management System
Web Engineering Lab Assignment - BSCS

## Requirements
- XAMPP (https://www.apachefriends.org)
- Any modern browser

## Setup Steps
1. Install XAMPP, start Apache + MySQL
2. Go to http://localhost/phpmyadmin
3. Create database: student_db
4. Click Import > choose student_db.sql > click Go
5. Copy folder to C:\xampp\htdocs\
6. Visit: http://localhost/student-management-system

## DB Credentials (config.php)
Host: localhost | User: root | Password: (empty) | DB: student_db

## Common Errors
- Connection failed: Start MySQL in XAMPP
- 404 error: Check folder is inside htdocs/
- Table missing: Re-import student_db.sql
- Port conflict: Change Apache to port 8080 in XAMPP config