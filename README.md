# Modern Resume Maker

A full-stack web-based resume builder using **PHP, MySQL, HTML, CSS, JavaScript** (XAMPP).

---

## Project Structure

```
resume-maker/
├── index.php                   ← Main page (includes all partials)
├── config.php                  ← DB config + helper functions
├── database.sql                ← Run this to set up the database
│
├── includes/
│   ├── header.php              ← <html>, <head>, topbar
│   ├── footer.php              ← Closes </body></html>, loads JS
│   ├── auth_modal.php          ← Login/Register modal
│   └── resume_preview.php      ← Live resume sheet HTML
│
├── actions/
│   ├── login.php               ← POST: user login (JSON response)
│   ├── register.php            ← POST: user registration (JSON response)
│   ├── save_resume.php         ← POST: save all resume data (JSON response)
│   └── logout.php              ← Destroys session, redirects to index
│
└── assets/
    ├── css/
    │   └── style.css           ← All styles
    └── js/
        └── app.js              ← All JavaScript (steps, preview, auth, save)
```

---

## Setup Instructions (XAMPP)

### 1. Place files
Copy the `resume-maker/` folder to:
```
C:\xampp\htdocs\resume-maker\
```

### 2. Start XAMPP
- Start **Apache** and **MySQL** in the XAMPP Control Panel.

### 3. Create the database
- Open your browser and go to: `http://localhost/phpmyadmin`
- Click **Import** → Choose file → select `database.sql` → Click **Go**

Or run from the MySQL CLI:
```bash
mysql -u root -p < database.sql
```

### 4. Configure database (if needed)
Open `config.php` and update if your MySQL credentials differ:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');        // Add your MySQL password here
define('DB_NAME', 'resume_maker');
```

### 5. Open the app
Go to: `http://localhost/resume-maker/`

---

## Features

| Feature | Description |
|---|---|
| User Registration & Login | Secure accounts with password hashing |
| Guest Mode | Use the builder without an account |
| Personal Info | Name, title, phone, email, address, photo |
| Career Objective | Professional summary with live preview |
| Education | Multi-entry with degree, institution, GPA |
| Skills | Skill bars with proficiency levels |
| Work Experience | Job history with responsibilities |
| Projects | Project cards with tech tags |
| Achievements | Certifications and awards |
| Live Preview | Resume updates in real-time |
| Save to Database | All data stored in MySQL |
| Load Saved Data | Resume auto-loads on login |
| Print | Print-ready A4 layout |

---

## Technology Stack

| Layer | Technology |
|---|---|
| Frontend Structure | HTML5 |
| Styling | CSS3 (external `style.css`) |
| Interactivity | Vanilla JavaScript (external `app.js`) |
| Backend | PHP 8+ |
| Database | MySQL via XAMPP |
| Server | Apache (XAMPP) |
