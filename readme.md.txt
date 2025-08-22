Task 8 – Authentication & Role-Based Authorization (PHP + MySQL)
Overview

This project implements a user authentication system with role-based access control (RBAC) using PHP, MySQL, and JWT.
It provides secure login, registration, and content management with different permissions for admin, editor, and viewer.

⚙️ Installation & Setup

Place Project in XAMPP

Copy the project folder (e.g., task8_auth_rbac_php_v2) into:

C:\xampp\htdocs\


Start Services

Open XAMPP Control Panel

Start Apache and MySQL

Database Setup

Import db.sql into phpMyAdmin

This will create a database (e.g., task8_auth) with users and content tables.

Configure Database

Open api/config.php

Update with your local DB credentials:

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'task8_auth');

▶️ Running the Project

Open in browser:

http://localhost/task8_auth_rbac_php_v2/index.html


API endpoints:

POST   /api/register.php     → Register user
POST   /api/login.php        → Login (returns JWT)
GET    /api/content.php      → List content (all roles)
POST   /api/content.php      → Create content (admin/editor only)
DELETE /api/content.php?id=X → Delete content (admin/editor for own)

🔑 Default Roles & Permissions

Admin

Can manage users & all content

Editor

Can create, update, delete only own content

Viewer

Read-only access to public content

🧪 Testing with Postman

Register → POST /api/register.php

{
  "username": "admin",
  "password": "123456",
  "role": "admin"
}


Login → POST /api/login.php
Response:

{
  "token": "your-jwt-token"
}


Use Token

In Postman, set Authorization → Bearer Token and paste the token.

Create Content → POST /api/content.php

{
  "title": "My First Post",
  "body": "Hello World!"
}


Get Content → GET /api/content.php

📂 Project Structure
task8_auth_rbac_php_v2/
│── index.html        # Frontend tester UI
│── README.md         # Documentation
│── api/
│   ├── config.php    # DB connection
│   ├── jwt.php       # JWT helper functions
│   ├── register.php  # User registration
│   ├── login.php     # User login
│   ├── content.php   # Content CRUD
│── db.sql            # Database schema