# CineBook - Movie Ticket Booking System

A full-stack PHP/MySQL web application for booking movie tickets online. Users can browse movies, select seats, make payments via Paytm, and receive QR code tickets.

## Tech Stack

- **Frontend**: HTML5, CSS3, JavaScript, jQuery, Owl Carousel
- **Backend**: PHP
- **Database**: MySQL
- **Payment Gateway**: Paytm (Test & Production mode)
- **QR Code**: phpqrcode library

## Features

### User Side
- Browse trending and available movies
- Select theatre, date, time, and seat type
- Secure booking with order ID generation
- Paytm payment gateway integration
- QR code ticket generation after payment
- Contact us form with feedback submission

### Admin Panel
- Manage movies (Add, Edit, Delete)
- View and manage all bookings
- View and manage customer feedback/contacts
- Seat and schedule management
- Dashboard with booking overview

## Screenshots

> _Add screenshots from the User guide folder here_

## Database Setup

1. Import the SQL file into your MySQL server:
```bash
mysql -u root -p < database/cinema_db.sql
```

2. Update database credentials in `connection.php` and `admin/config.php`:
```php
$host     = "localhost";
$user     = "your_db_user";
$password = "your_db_password";
$dbname   = "CineBook";
```

## Paytm Payment Setup

Update `lib/config_paytm.php` with your Paytm merchant credentials:
```php
define('PAYTM_ENVIRONMENT', 'TEST'); // Change to 'PROD' for production
define('PAYTM_MERCHANT_KEY', 'your_merchant_key');
define('PAYTM_MERCHANT_MID', 'your_merchant_mid');
define('PAYTM_MERCHANT_WEBSITE', 'WEBSTAGING');
```

## Installation

1. Clone the repository:
```bash
git clone https://github.com/YOUR_USERNAME/cinebook.git
```

2. Move the project to your local server directory (e.g., `htdocs` for XAMPP)

3. Import the database (see Database Setup above)

4. Update your DB credentials in `connection.php`

5. Open `http://localhost/cinebook` in your browser

## Security Features

- Prepared statements (mysqli) to prevent SQL injection
- Input sanitization with `htmlspecialchars()`
- Paytm checksum verification for payment integrity
- Admin session management

## Future Enhancements

- User registration and login
- Online seat map selection
- Email confirmation after booking
- Multiple payment gateway support
- Movie ratings and reviews

## License

This project is licensed under the MIT License.
