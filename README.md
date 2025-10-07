LearnCode (XAMPP PHP + MySQL demo)

Minimal CodeWithHarry-style courses site. Frontend (HTML/CSS/JS) + PHP API + MySQL.

Structure
```
public/          # Static files served by Apache
  index.html
  styles.css
  script.js
api/             # PHP endpoints
  db.php
  get_courses.php
  add_enquiry.php
db/
  schema.sql      # Database schema + seed data
```

Run on XAMPP (Windows)
1. Copy this folder to: `C:\xampp\htdocs\learncode`
2. Start Apache and MySQL in XAMPP Control Panel
3. Open phpMyAdmin: `http://localhost/phpmyadmin`
4. Import `db/schema.sql`
5. If your MySQL `root` has a password, edit `api/db.php` and set `$DB_PASS`
6. Visit: `http://localhost/learncode/public/`

API endpoints
- GET `http://localhost/learncode/api/get_courses.php`
- POST `http://localhost/learncode/api/add_enquiry.php`
  - body: `name`, `email`, `course_id`, `message`

Notes
- Keep frontend under `public/` so it shares origin with PHP endpoints
- Ensure MySQL service is running and DB `learncode_db` exists


