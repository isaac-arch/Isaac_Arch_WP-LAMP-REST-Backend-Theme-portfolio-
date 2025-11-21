WP LAMP REST API Theme

A custom WordPress theme that provides a secure REST API backend for a Next.js (Vercel) frontend app.
Includes JWT authentication and CRUD operations for blog posts.


---

📌 Features

JWT-based login authentication

Public read endpoints for posts

Protected create update delete endpoints

Works on any LAMP server (Linux Apache MySQL PHP)

Designed for headless WordPress use with mobile or web apps

Cross-origin enabled for frontend consumption



---

📁 Installation

1. Download the theme folder:
wp-lamp-api-theme/


2. Upload the folder to your server at:
wp-content/themes/wp-lamp-api-theme


3. Log in to WordPress admin and activate the theme.


4. Make sure Permalinks are set to “Post Name”:
Settings → Permalinks


5. Add or confirm an AUTH_KEY inside wp-config.php:

define('AUTH_KEY', 'your-custom-secret-key-here');


6. Ensure pretty permalinks and REST API are working by opening:
https://yourdomain.com/wp-json/




---

🔐 Authentication

Login Endpoint

POST
/wp-json/custom/v1/login

Request body:

{
  "username": "admin",
  "password": "yourpassword"
}

Response:

{
  "token": "your.jwt.token",
  "user": {
    "id": 1,
    "name": "Admin",
    "email": "admin@example.com"
  }
}

Use this token as:
Authorization: Bearer your.jwt.token


---

📝 Blog Post Endpoints

1. Get all posts

GET
/wp-json/custom/v1/posts


---

2. Get a single post

GET
/wp-json/custom/v1/posts/{id}


---

3. Create a new post (Protected)

POST
/wp-json/custom/v1/posts

Headers
Authorization: Bearer {token}

Body example

{
  "title": "My first API post",
  "content": "This post was created through the API."
}


---

4. Update post (Protected)

PUT
/wp-json/custom/v1/posts/{id}


---

5. Delete post (Protected)

DELETE
/wp-json/custom/v1/posts/{id}


---

🌐 CORS

The theme automatically sets CORS headers to allow:

GET

POST

PUT

DELETE

OPTIONS
From any frontend domain including Vercel.



---

📦 Requirements

WordPress 5+

PHP 7.4+

MySQL 5.7+

Apache (mod_rewrite enabled)



---

🚀 Recommended Usage

This theme is intended to be used as a pure headless backend with:

Mobile apps (React Native, Flutter)

Web frontends (Next.js, Vercel)


It does not provide any frontend views.
Everything is JSON-based.


---

📝 Developer

Isaac Arch
Specializing in modern headless WordPress & full-stack JavaScript solutions.