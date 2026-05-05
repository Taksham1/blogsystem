# EduBlog - Blog Management System

A robust, fully-featured, responsive Blog Management System built with Core PHP, MySQL, and jQuery AJAX.

## Features

**Frontend (User Side):**
- **Dynamic Blog Listing:** Automatically fetches all blogs from the MySQL database.
- **AJAX + jQuery Filtering:** Instantly filter blogs by Category and Date without reloading the page.
- **Live Search:** Search blogs by title or description seamlessly using AJAX.
- **Blog Detail Page:** View full content, complete with rich formatting and dynamic layouts.
- **Stunning UI/UX:** Built with modern CSS best practices, including glassmorphism, hover effects, smooth transitions, and premium typography (Google Fonts - Outfit). Fully responsive for mobile, tablet, and desktop.

**Backend (Admin Panel):**
- **Secure Authentication:** Admin login system using PHP sessions and secure password hashing.
- **CRUD Operations:** Easily Add, Edit, and Delete blog posts.
- **Image Upload Handling:** Secure file upload implementation for blog thumbnails.
- **WYSIWYG Editor:** Integrated CKEditor for rich text content formatting in the admin panel.

## Tech Stack Used
- **Backend:** Core PHP 8+
- **Database:** MySQL
- **Frontend:** HTML5, Vanilla CSS3 (Custom Design System), JavaScript
- **Libraries:** jQuery (for AJAX), FontAwesome (icons), CKEditor (rich text)

## Setup Steps

### 1. Local Environment Setup
1. Download and install [XAMPP](https://www.apachefriends.org/index.html) or any local server stack.
2. Clone or copy this repository into your `htdocs` (XAMPP) or `www` (WAMP) folder.
3. Start the **Apache** and **MySQL** modules from the XAMPP Control Panel.

### 2. Database Configuration
1. Open your browser and go to `http://localhost/phpmyadmin`.
2. Create a new database named `blog_system`.
3. Import the provided `database.sql` file into the `blog_system` database. This will create all necessary tables and insert a default admin user and some dummy categories/blogs.
4. If your MySQL credentials differ from the defaults (username: `root`, password: ``), update the `config/database.php` file accordingly.

### 3. Usage & Access
- **Main Website:** Go to `http://localhost/BlogSystem/index.php` to view the frontend.
- **Admin Panel:** Go to `http://localhost/BlogSystem/admin/login.php`.
    - **Default Username:** `admin`
    - **Default Password:** `admin123`

## Deployment Requirement (Live Server)

To deploy this project to a live server (e.g., InfinityFree, 000webhost, Render):

1. **Database:** 
   - On your hosting control panel, create a new MySQL Database, User, and Password.
   - Access the hosting's phpMyAdmin and import the `database.sql` file.
   - Update `config/database.php` with the live database credentials provided by your host.
2. **Files:**
   - Upload all files from this project folder to the `public_html` or `htdocs` directory of your live server using FTP (like FileZilla) or the host's Web File Manager.
3. **Permissions:**
   - Ensure the `uploads/` directory has write permissions (chmod `755` or `777` depending on the server configuration) so images can be uploaded successfully.
4. **GitHub:**
   - Initialize a git repository in your project folder, commit your code, and push it to your GitHub account to fulfill the submission requirement.

---
*Developed by Antigravity*
