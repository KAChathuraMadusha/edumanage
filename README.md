# 🎓 Student Management Web Application

A web-based student administration system developed for a private campus (IMBS Green Campus - CIT1074 Project). This application allows campus administrators to efficiently manage student data through a secure and modernized user interface.

## 🚀 Features
- **Admin Authentication**: Secure login system with hashed passwords.
- **Dashboard Overview**: At-a-glance view of total registered students and recent registrations.
- **Create Student (Register)**: Comprehensive form to capture student details (NIC, Name, Gender, Course, etc.) with duplicate NIC validation.
- **Read & Search (Directory)**: Dynamic list of all students with combined search filtering by NIC, Name, or Course.
- **Update Student (Edit)**: Intuitive form to update existing student information.
- **Delete Student**: Secure deletion of DB records with confirmation safeguards.
- **Modern UI/UX**: Clean, responsive layout using custom CSS variables, SVG icons, and a premium color palette.

## 🛠️ Technology Stack
- **Frontend**: HTML5, Vanilla CSS3 (Custom Design System)
- **Backend**: PHP 8+ (Session Management & Routing)
- **Database**: MySQL (PDO for Secure Prepared Statements)
- **Environment**: WAMP Server Environment

## ⚙️ Installation & Setup

### 1. Database Setup
1. Ensure your **WAMP server** (or XAMPP) is fully running (Apache & MySQL).
2. The system comes with an automated installation script to make database creation effortless.
3. Simply navigate to the project directory in your browser:
   👉 `http://localhost/.../Web Code/install.php`
   *(If you started the PHP built-in server via terminal, use `http://localhost:8000/install.php` instead)*
4. The script will automatically:
   - Create the `student_management` database.
   - Setup the `admin` and `students` tables.
   - Insert the default administrator account.

### 2. Default Login Credentials
After successfully running `install.php`, click the link to go to the login page.
Use the following credentials to access the dashboard:
- **Username**: `admin`
- **Password**: `password`

*Make sure to change these credentials in a real-world production environment!*

## 📂 Architecture & File Structure
- `db.php` - Centralized PDO database connection strings.
- `install.php` - One-click automated database installation script.
- `login.php` & `logout.php` - Secure authentication handling.
- `index.php` - The main administrator dashboard.
- `register.php` - Student registration form & validation logic.
- `manage.php` - Directory view, search box, and table listing.
- `edit.php` & `delete.php` - CRUD Update and deletion script logic.
- `header.php` & `footer.php` - Reusable global layout components.
- `style.css` - Global stylesheet with custom variables.

---
*Developed for CIT1074 – Web Application Development Project*
