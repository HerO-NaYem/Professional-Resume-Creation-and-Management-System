# ResumeMaker: A Dynamic Web-Based Professional Resume Creation and Management System

ResumeMaker is a full-stack web application for creating, editing, saving and printing professional resumes. It provides a multi-step resume builder with real-time preview and database-backed resume management. The application uses HTML5, CSS3, Vanilla JavaScript, Core PHP and MySQL-compatible database technology. It runs locally using XAMPP.

## Project Objectives

- Simplify professional resume creation for students and job seekers.
- Provide a user-friendly, step-by-step resume builder.
- Display resume changes instantly through a live preview.
- Support user registration, login, and persistent resume storage.
- Generate a print-ready A4 resume without requiring external design software.

## Features

| Feature | Description |
|---|---|
| User Registration and Login | Account creation and authentication using password hashing and PHP sessions |
| Guest Mode | Create and preview a resume without registering; login is required to save it to the database |
| Personal Information | Add a name, job title, phone, email, address, professional links and profile photo |
| Career Objective | Write a professional summary |
| Education | Add multiple academic qualifications, institutions, passing years and results |
| Skills | Add technical, soft, language and tool-related skills with proficiency levels |
| Work Experience | Add job titles, companies, durations and responsibilities |
| Projects | Add project titles, technologies and descriptions |
| Achievements | Include awards, certifications and accomplishments |
| Live Preview | View resume changes in real time without reloading the page |
| Save Resume | Store resume information in the database |
| Load Saved Resume | Retrieve previously saved information after login |
| Print and Save as PDF | Print an A4 resume or use the browser's Save as PDF option |

## Technology Stack

| Layer / Tool | Technology |
|---|---|
| Frontend Structure | HTML5 |
| Styling | CSS3 |
| Client-side Logic | Vanilla JavaScript |
| Backend | Core PHP 8+ (no PHP framework) |
| Database | MySQL / MariaDB |
| Database Connectivity | MySQLi |
| Client-server Communication | Fetch API, HTTP, JSON |
| Web Server | Apache |
| Local Development Environment | XAMPP |
| Database Administration | phpMyAdmin |
| Version Control | Git |
| Repository Hosting | GitHub |

## System Architecture

The application follows an MVC-inspired three-layer architecture:

```text
Presentation Layer: HTML, CSS, JavaScript
                    |
                    | HTTP requests / responses
                    v
Application Layer:  Core PHP
                    |
                    | MySQLi / SQL queries
                    v
Data Layer:         MySQL / MariaDB
```

- **Presentation layer:** Displays forms, manages navigation, and renders the live resume preview.
- **Application layer:** Handles authentication, sessions, input processing, and resume persistence.
- **Data layer:** Stores user accounts and resume records in related database tables.

## Project Structure

```text
Professional-Resume-Creation-and-Management-System/
├── index.php                 # Main page and resume input forms
├── config.php                # Database configuration and helper functions
├── database.sql              # Database schema and table relationships
├── README.md                 # Project documentation
│
├── includes/
│   ├── header.php            # Page header and navigation bar
│   ├── footer.php            # JavaScript loading and page footer
│   ├── auth_modal.php        # Login and registration interface
│   └── resume_preview.php    # Resume preview structure
│
├── actions/
│   ├── login.php             # User authentication
│   ├── register.php          # Account registration
│   ├── save_resume.php       # Resume data storage and updates
│   └── logout.php            # Session termination
│
└── assets/
    ├── css/
    │   └── style.css         # Layout, styling, responsive and print rules
    └── js/
        └── app.js            # Navigation, live preview and server requests
```

The tree shows the main application files, not necessarily every documentation or supporting file in the repository.

## Database Design

**Database name:** `resume_maker`

The database contains seven related tables:

| Table | Purpose |
|---|---|
| `users` | Stores user accounts and password hashes |
| `resumes` | Stores personal information, career objective, and profile image data |
| `education` | Stores academic qualifications |
| `skills` | Stores skill names, categories, and proficiency levels |
| `experience` | Stores employment history |
| `projects` | Stores project details |
| `achievements` | Stores awards and certifications |

```text
users
  └── resumes
      ├── education
      ├── skills
      ├── experience
      ├── projects
      └── achievements
```

Primary keys and foreign keys establish relationships between tables. The schema uses `ON DELETE CASCADE` to remove dependent records when their parent record is deleted. The current application manages one resume per registered user.

## Installation and Setup (Windows / XAMPP)

### Prerequisites

- XAMPP with Apache, PHP 8+, and a MySQL-compatible database server
- A modern web browser
- Git (optional, if cloning the repository)

### 1. Download the project

Clone the repository:

```bash
git clone https://github.com/HerO-NaYem/Professional-Resume-Creation-and-Management-System.git
```

Alternatively, download the repository as a ZIP file and extract it.

### 2. Place the project in the web root

Copy the extracted project folder into the XAMPP `htdocs` directory. For a default Windows installation, the expected path is:

```text
C:\xampp\htdocs\Professional-Resume-Creation-and-Management-System\
```

Make sure `index.php` is directly inside this project folder. Adjust the path if XAMPP is installed elsewhere.

### 3. Start the local server

Open the XAMPP Control Panel and start:

- Apache
- MySQL

### 4. Set up the database

1. Open [phpMyAdmin](http://localhost/phpmyadmin/).
2. Select **Import**.
3. Choose the project's `database.sql` file.
4. Click **Import** or **Go**.

The SQL script creates the `resume_maker` database and its seven tables if they do not already exist.

### 5. Configure the database connection

Open `config.php` and check the database settings:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'resume_maker');
```

These are typical local XAMPP settings. Change them if your local database configuration is different. Do not commit real database passwords or use the default root account for public deployment.

### 6. Run the application

Open the following URL in your browser:

```text
http://localhost/Professional-Resume-Creation-and-Management-System/
```

If your folder name or Apache port differs, adjust the URL accordingly.

## How to Use

1. Register a new account, sign in, or continue as a guest.
2. Complete the Personal Information and Career Objective sections.
3. Add Education, Skills, Work Experience, Projects, and Achievements.
4. Review the resume using the live preview.
5. Sign in and click **Save** to store the resume in the database.
6. Click **Print** to print the resume or choose **Save as PDF** in the browser's print dialog.

## Security Features

- Password hashing and verification using PHP's `password_hash()` and `password_verify()` functions.
- PHP session-based authentication.
- Prepared statements for key database operations to reduce SQL injection risk.
- Input sanitization and HTML escaping to reduce XSS risk.
- Authentication checks before saving resume data.

These are basic application security measures, not a guarantee of production-level security. The project should undergo additional security review before public deployment.

## Current Limitations

- The current application manages one resume per user.
- A single resume layout is available.
- Profile images are stored as Base64-based data URLs in a `TEXT` column, which limits image size.
- Email verification and password recovery are not implemented.
- Live preview is hidden on smaller screens under the current responsive layout.
- PDF output relies on the browser's print functionality rather than a dedicated PDF generation library.

## Future Improvements

The following are proposed enhancements, not currently implemented features:

- Multiple resume templates and resume versions.
- Dedicated PDF export functionality.
- Improved mobile resume preview.
- Email verification and password reset.
- More efficient profile image storage.
- Stronger authentication and request protection.
- Optional shareable resume links with privacy controls.

## Project Team

**Course:** CSE416 — Web Engineering Lab  
**Department:** Computer Science and Engineering  
**Institution:** Daffodil International University

| Team Member | Student ID |
|---|---|
| Mahmudul Hasan Nayem | 222-15-6251 |
| Md Mazharul Islam | 221-15-5880 |
| Mitu Akter | 221-15-5964 |
| MD Abid Al Quwive | 221-15-5970 |

Individual development, adaptation and testing contributions should be documented according to the work actually performed by each member.

## Acknowledgement

- Current repository: [HerO-NaYem/Professional-Resume-Creation-and-Management-System](https://github.com/HerO-NaYem/Professional-Resume-Creation-and-Management-System)
