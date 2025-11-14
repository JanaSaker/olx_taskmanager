# 🚀 Task Management API – Laravel 12

A fully featured REST API for managing tasks, comments, attachments, email notifications, and authentication — built with **Laravel 12**, **Sanctum**, **Redis**, and **S3**.

## 🧩 Features

### ✔ Authentication
- User registration & login  
- Secure token-based auth using **Laravel Sanctum**

### ✔ Tasks
- Create, update, list, view & soft-delete tasks  
- Tasks belong to a user  
- Filter by **status** and **user**

### ✔ Comments
- Add comments to tasks  
- Include file attachments
- Each comment belongs to both **task** and **user**

### ✔ Email Notifications
- When a comment is added, the task owner receives an email  
- Email sending handled with **Mailtrap** + queued jobs

### ✔ Redis Caching
- GET `/api/tasks` responses cached for performance  
- Cache flushed automatically when tasks change

### ✔ Artisan Command
A custom command that lists the number of tasks per user:

```
php artisan tasks:count
```

## 🛠 Tech Stack

| Component      | Tool |
|----------      |------|
| Backend        | Laravel 12 |
| Authentication | Laravel Sanctum |
| Database       | MySQL |
| Cache          | Redis |
| Storage        | AWS S3 |
| Queues         | Database queue driver |
| Mail           | Mailtrap SMTP |
| API Testing    | Postman |

## 📦 Installation

### 1️⃣ Clone the repository

```bash
git clone https://github.com/your-username/your-repo.git
cd your-repo
```

### 2️⃣ Install dependencies

```bash
composer install
```
``

### 4️⃣ Generate key

```bash
php artisan key:generate
```

### 5️⃣ Configure database

Inside `.env`:

```
DB_DATABASE=olxdb
DB_USERNAME=root
DB_PASSWORD=
```

### 6️⃣ Configure Sanctum

```
SANCTUM_STATEFUL_DOMAINS=localhost
SESSION_DOMAIN=localhost
```

### 7️⃣ Configure Mailtrap

```
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=af127a6cd390d3
MAIL_PASSWORD=fe881cba96d763
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS=no-reply@olxtasks.com
MAIL_FROM_NAME="OLX Task Manager"
```

### 8️⃣  Run migrations

```bash
php artisan migrate
```

### 9️⃣ Run queue worker

```bash
php artisan queue:work
```

## 🔐 Authentication Endpoints

### Register
**POST** `/api/register`

```json
{
  "name": "Jana",
  "email": "jana@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

## 📝 Task Endpoints

### Get tasks (cached)
**GET** `/api/tasks`

Filters:
- `?status=pending`
- `?user=3`

### Create task
**POST** `/api/tasks`

```json
{
  "title": "Buy groceries",
  "description": "Milk, eggs, bread",
  "status": "pending"
}
```

### Update task
**PUT** `/api/tasks/{id}`

### Delete task
**DELETE** `/api/tasks/{id}`

## 💬 Comment Endpoints

### Add a comment
**POST** `/api/tasks/{task}/comments`

Form-data:
- `body`: "Comment text"
- `attachment`: file

Triggers:
✔ Email to task owner  
✔ Stores file in S3  

## 🔄 Redis Caching

Cached for **60 seconds**.  
Cache invalidated automatically when tasks change.

## 🧰 Artisan Commands

List number of tasks per user:

```
php artisan tasks:count
```

## 🧪 Running the API

```bash
php artisan serve
```

Test using Postman.

## 📚 Folder Structure

```
app/
 ├── Http/
 │   ├── Controllers/
 │   ├── Requests/
 │   └── Resources/
 ├── Mail/
 ├── Jobs/
 ├── Models/
```

## 🎉 

A full professional Task Management API with authentication, email notifications, Redis caching, S3 uploads, and artisan tools.

### 👩‍💻 Author  
Full Stack Developer 
**Jana Sakr**

🔗 LinkedIn: https://www.linkedin.com/in/jana-sakr-6a0026244/
💻 GitHub: https://github.com/JanaSaker
