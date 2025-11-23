# PHP MVC Login System

A simple and secure login system built with PHP using the Model-View-Controller (MVC) architectural pattern.

## Features

- User Registration with validation
- User Login with secure password hashing
- Session-based authentication
- Protected dashboard area
- Clean MVC architecture
- URL routing
- Responsive design
- PDO database connection with prepared statements
- Password hashing using PHP's password_hash()

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache web server with mod_rewrite enabled
- PDO PHP extension

## Project Structure

```
claudecodeapp/
├── app/
│   ├── controllers/
│   │   ├── AuthController.php
│   │   └── HomeController.php
│   ├── models/
│   │   └── User.php
│   └── views/
│       ├── auth/
│       │   ├── login.php
│       │   └── register.php
│       └── home/
│           └── index.php
├── config/
│   ├── config.php
│   └── database.php
├── core/
│   ├── Controller.php
│   ├── Database.php
│   └── Router.php
├── public/
│   ├── .htaccess
│   └── index.php
├── .htaccess
├── database.sql
└── README.md
```

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/yourusername/claudecodeapp.git
cd claudecodeapp
```

### 2. Configure the database

Edit `config/database.php` with your database credentials:

```php
return [
    'host' => 'localhost',
    'database' => 'mvc_login',
    'username' => 'root',
    'password' => '',
];
```

### 3. Import the database

Import the `database.sql` file into your MySQL database:

```bash
mysql -u root -p < database.sql
```

Or import via phpMyAdmin:
1. Open phpMyAdmin
2. Create a new database named `mvc_login`
3. Import the `database.sql` file

### 4. Configure the base URL

Edit `config/config.php` and set the correct BASE_URL:

```php
define('BASE_URL', 'http://localhost/claudecodeapp/public');
```

Change this according to your server setup.

### 5. Set up Apache

Ensure mod_rewrite is enabled:

```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

Make sure your Apache configuration allows .htaccess files:

```apache
<Directory /var/www/html>
    AllowOverride All
</Directory>
```

### 6. Access the application

Open your browser and navigate to:

```
http://localhost/claudecodeapp/public/auth/login
```

## Default Credentials

A sample user is included in the database:

- **Username:** admin
- **Email:** admin@example.com
- **Password:** password123

## Usage

### Register a new user

1. Navigate to `/auth/register`
2. Fill in the registration form
3. Submit to create your account

### Login

1. Navigate to `/auth/login`
2. Enter your username/email and password
3. Click Login to access the dashboard

### Logout

Click the "Logout" button in the navigation bar.

## Routes

- `/auth/login` - Login page
- `/auth/register` - Registration page
- `/auth/logout` - Logout action
- `/home` or `/` - Dashboard (requires authentication)

## Security Features

- Password hashing using `password_hash()` with bcrypt
- Prepared statements to prevent SQL injection
- Session-based authentication
- CSRF protection ready (can be extended)
- Input validation and sanitization
- HTTP-only session cookies

## Customization

### Adding new routes

Create a new controller in `app/controllers/` and define methods. The router will automatically map URLs to controller methods.

Example:
```
URL: /profile/edit
Controller: ProfileController
Method: edit()
```

### Adding new models

Create new model files in `app/models/` to interact with different database tables.

### Styling

Edit the inline styles in the view files or create separate CSS files in the `public/` directory.

## License

This project is open-source and available under the MIT License.

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.
