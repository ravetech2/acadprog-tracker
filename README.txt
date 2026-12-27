ACADPROG TRACKER — PHP + MySQLi

FOLDER ORGANIZATION
admin/       Admin dashboard and account management
teacher/     Teacher dashboard, requirements, monitor, reports
student/     Student dashboard, requirements, progress tracker
auth/        Login, student signup, logout
config/      MySQLi database connection
includes/    Shared authentication, helpers, page layout, CSRF
database/    SQL schema
assets/      CSS and JavaScript

INSTALL (XAMPP)
1. Copy acadprog-tracker into C:\xampp\htdocs\
2. Start Apache and MySQL.
3. Open http://localhost/phpmyadmin and import database/schema.sql.
4. Run the acadprog-tracker/create_admin.php in terminal once.
5. Sign in with admin / admin12345 and change the password by editing the account through database tooling (password hash required) or replace it with a password-management page.
6. Delete create_admin.php after creating the administrator.

Database: acadprog_tracker; default XAMPP MySQL credentials root / blank password.


FILE POSTING AND STUDENT SUBMISSION
- Teachers can attach a file when posting a requirement/activity.
- Students can download the teacher's activity file and upload their completed work.
- Teachers can download each student's submitted file from Monitor students and update its status.
- Upload limit: 10 MB. Accepted types: PDF, DOC/DOCX, XLS/XLSX, PPT/PPTX, TXT, ZIP, JPG, PNG.
- Files are stored in uploads/requirements and uploads/submissions. Do not remove these folders; make them writable by the web server.

UPDATING AN EXISTING DATABASE
If you already imported the previous schema, do NOT import schema.sql again (it may conflict with existing tables). Instead import database/migrate_file_submissions.sql using phpMyAdmin. Then ensure uploads/requirements and uploads/submissions are writable.

SCORING / GRADING
- Teachers can enter a score from 0 to 100 for each student's submitted requirement in Teacher > Monitor.
- Teachers can leave feedback and update the submission status in the same form.
- Students can view their score and teacher feedback in Requirements and Tracker.
- A blank score means the submission has not been graded yet.
- For an existing database that already has file submissions enabled, import database/migrate_scores.sql once.
- For a fresh installation, database/schema.sql already includes the score column; do not run migrate_scores.sql.
