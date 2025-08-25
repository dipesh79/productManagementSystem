# Project Setup

## Requirements

- PHP (version 8.2 or higher)
- Composer
- Node.js & npm

## Installation

1. **Clone the repository:**
```sh
git clone <repository-url>
cd <project-directory>
```

2. **Set up environment variables:**
```sh
cp .env.example .env
```
3. **Generate application key:**

```sh
  php artisan key:generate
```

4. **Setup Database and Run this command for first time:**

```aiignore
php artisan migrate:fresh --seed
```

5. **Install PHP dependencies:**

```aiignore
composer install
```

6. **Install JavaScript dependencies:**

```sh
npm install
```

7. **Running the Project**

```aiignore
php artisan serve
```

8. **Run JavaScript build/watch:**

```aiignore
npm run dev
```

9. **Run the Queue:**

```aiignore
php artisan queue:work
```

Or Run this command for all above commands in one terminal:

```aiignore
comopser run dev
```

10. **Credentials:**

- Email: admin@gmail.com
- Password: password


- Email: vendor@gmail.com
- Password: password

11. **View Email Locally:**

```aiignore
http://localhost:8000/email-logs
```

