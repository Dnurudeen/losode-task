# Losode Job Board API

A RESTful API for a micro job board built with Laravel. This API allows businesses to create, update, and delete job listings, while guests can browse and apply for jobs.

## Requirements

- PHP 8.2+
- Composer
- SQLite (default) or MySQL

## Installation

1. Clone the repository
2. Install dependencies:
    ```bash
    composer install
    ```
3. Copy the environment file:
    ```bash
    cp .env.example .env
    ```
4. Generate application key:
    ```bash
    php artisan key:generate
    ```
5. Run migrations and seed the database:
    ```bash
    php artisan migrate:fresh --seed
    ```
6. Create storage link for file uploads:
    ```bash
    php artisan storage:link
    ```
7. Start the development server:
    ```bash
    php artisan serve
    ```

## Sample Business Credentials

- **Email:** business@example.com
- **Password:** password

## API Endpoints

Base URL: `http://localhost:8000/api/v1`

### Authentication

| Method | Endpoint    | Description                    | Auth Required |
| ------ | ----------- | ------------------------------ | ------------- |
| POST   | `/register` | Register a new user            | No            |
| POST   | `/login`    | Login and get auth token       | No            |
| POST   | `/logout`   | Logout user                    | Yes           |
| GET    | `/user`     | Get authenticated user profile | Yes           |

### Jobs (Public)

| Method | Endpoint               | Description      | Auth Required |
| ------ | ---------------------- | ---------------- | ------------- |
| GET    | `/jobs`                | List all jobs    | No            |
| GET    | `/jobs/{job_id}`       | Get a single job | No            |
| POST   | `/jobs/{job_id}/apply` | Apply for a job  | No            |

### Jobs (Business)

| Method | Endpoint                         | Description                       | Auth Required |
| ------ | -------------------------------- | --------------------------------- | ------------- |
| GET    | `/my/jobs`                       | List all jobs created by the user | Yes           |
| GET    | `/my/jobs?q=keyword`             | Search jobs by keyword            | Yes           |
| POST   | `/my/jobs`                       | Create a new job                  | Yes           |
| PATCH  | `/my/jobs/{job_id}`              | Update a job                      | Yes           |
| DELETE | `/my/jobs/{job_id}`              | Delete a job                      | Yes           |
| GET    | `/my/jobs/{job_id}/applications` | Get applications for a job        | Yes           |

## Request/Response Examples

### Register

```json
POST /api/v1/register
{
    "name": "Tedbree",
    "email": "admin+2@tedbree.com",
    "password": "password"
}

Response:
{
    "status": "success",
    "message": "User Created Successfully!",
    "data": {
        "id": 8,
        "name": "Tedbree",
        "avatar": "https://ui-avatars.com/api/?name=Tedbree",
        "email": "admin+2@tedbree.com",
        "created_at": "2021-03-04T20:01:33.0000002",
        "updated_at": "2021-03-04T20:01:33.0000002"
    }
}
```

### Login

```json
POST /api/v1/login
{
    "email": "business@example.com",
    "password": "password"
}

Response:
{
    "token": "1|abc123..."
}
```

### Create Job

```json
POST /api/v1/my/jobs (with Bearer Token)
{
    "title": "Frontend Developer Needed",
    "description": "Frontend Developer Needed",
    "location": "Lagos",
    "category": "Tech",
    "benefits": "Free Meal",
    "salary": "N150,000 per Month",
    "type": "Permanent",
    "work_condition": "Remote"
}

Response:
{
    "status": "success",
    "message": "Job Successfully Created!",
    "data": {
        "id": "FJB-131344-MD",
        "title": "Frontend Developer Needed",
        "company": "Hello",
        ...
    }
}
```

### Apply for Job

```json
POST /api/v1/jobs/{job_id}/apply (Multipart form-data)

Fields:
- first_name: "Dammy"
- last_name: "Emma"
- email: "dami@emma.com"
- phone: "09024555666"
- location: "Lagos"
- cv: (file upload - PDF, DOC, DOCX, PNG, JPG)

Response:
{
    "status": "success",
    "message": "Application Successfully Submitted!"
}
```

## Authentication

This API uses Laravel Sanctum for token-based authentication. To access protected endpoints:

1. Login to get a token
2. Include the token in the `Authorization` header:
    ```
    Authorization: Bearer {your_token}
    ```

## Features

- User registration and authentication
- JWT-like token authentication with Sanctum
- CRUD operations for job listings
- Job search functionality
- Job application with CV upload
- View applications for owned jobs
- Automatic avatar generation

## Tech Stack

- Laravel 12
- Laravel Sanctum (Authentication)
- SQLite (Database)
