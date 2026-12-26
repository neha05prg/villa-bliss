# 🏖️ Villa Bliss – Online Villa Booking System

**Villa Bliss** is a comprehensive online villa booking platform that enables users to browse, book, and manage villa reservations seamlessly. Built with PHP, MySQL, and modern web technologies, this system provides both user and admin functionalities for a complete booking experience.

---

## 📋 Table of Contents

- [Features](#features)
- [Technologies Used](#technologies-used)
- [Project Structure](#project-structure)
- [Installation and Setup](#installation-and-setup)
- [Database Configuration](#database-configuration)
- [How to Run](#how-to-run)
- [Admin Access](#admin-access)
- [Screenshots](#screenshots)
- [Future Enhancements](#future-enhancements)
- [Contributing](#contributing)
- [License](#license)

---

## ✨ Features

### User Features
- **User Registration & Login**: Secure signup and login system for users
- **Villa Browsing**: View detailed information about available villas
- **Villa Booking**: Book villas with customizable options (pool, food, etc.)
- **Booking Management**: View, confirm, and cancel bookings
- **Wishlist**: Add favorite villas to wishlist for later
- **Payment Processing**: Integrated payment system for booking confirmation
- **User Dashboard**: Personal dashboard to manage bookings and profile
- **Review System**: Submit reviews and ratings for booked villas

### Admin Features
- **Admin Dashboard**: Comprehensive admin panel for system management
- **Booking Management**: View, confirm, and manage all bookings
- **User Management**: Manage registered users
- **Villa Management**: Add, edit, and remove villa listings (database level)

### Additional Features
- **Responsive Design**: Mobile-friendly interface
- **FAQ Section**: Answers to common questions
- **Terms & Conditions**: Legal information and policies
- **About Us Page**: Information about Villa Bliss
- **Social Media Integration**: Links to Instagram and Facebook

---

## 🛠️ Technologies Used

- **Frontend**:
  - HTML5
  - CSS3
  - JavaScript
  - Responsive Design

- **Backend**:
  - PHP 7.4+
  - MySQL 5.7+

- **Server**:
  - Apache (XAMPP/WAMP/LAMP)

- **Database**:
  - MySQL (via phpMyAdmin)

---

## 📁 Project Structure

```
Villa-Bliss/
│
├── images/                      # Villa, food, pool, and spa images
│   ├── villa1.jpg - villa20.jpg
│   ├── food1.jpg - food10.jpg
│   ├── pool.jpg - pool5.jpg
│   └── spa1.jpg - spa5.jpg
│
├── aboutus.php                  # About Us page
├── add_to_wishlist.php          # Add villa to wishlist functionality
├── admin_confirm_booking.php    # Admin booking confirmation handler
├── admin_login.php              # Admin login page
├── admin_logout.php             # Admin logout handler
├── admin_pannel.php             # Admin dashboard
├── admin_user_management.php    # User management for admin
├── bookings.php                 # Booking management page
├── cancel_booking.php           # Cancel booking handler
├── confirm_booking.php          # User booking confirmation
├── dashboard.php                # User dashboard
├── db_connect.php               # Database connection configuration
├── faqs.php                     # Frequently Asked Questions page
├── index.php                    # Homepage with villa listings
├── login.php                    # User login page
├── payment.php                  # Payment page
├── payment_process.php          # Payment processing handler
├── signup.php                   # User registration page
├── submit_review.php            # Review submission handler
├── terms.php                    # Terms and conditions page
├── user_book_booking.php        # User booking handler
├── villa_details.php            # Detailed villa information page
├── villas.sql                   # Database schema and sample data
├── wishlist.php                 # User wishlist page
├── your_bookings.php            # User's booking history
├── .gitignore                   # Git ignore file
└── README.md                    # This file
```

---

## 🚀 Installation and Setup

### Prerequisites

Before you begin, ensure you have the following installed on your system:

1. **XAMPP** (Recommended) or **WAMP/LAMP/MAMP**
   - Download from: [https://www.apachefriends.org/](https://www.apachefriends.org/)
   - Includes Apache, PHP, and MySQL

2. **Git** (for cloning the repository)
   - Download from: [https://git-scm.com/](https://git-scm.com/)

3. **Web Browser** (Chrome, Firefox, Edge, etc.)

---

### Step-by-Step Installation

#### 1. Clone the Repository

Open your terminal or command prompt and run:

```bash
git clone https://github.com/neha05prg/Villa-Bliss.git
```

Alternatively, download the ZIP file from the repository and extract it.

#### 2. Move Project to XAMPP Directory

- Copy the `Villa-Bliss` folder
- Paste it into the XAMPP `htdocs` directory
  - **Windows**: `C:\xampp\htdocs\`
  - **Mac**: `/Applications/XAMPP/htdocs/`
  - **Linux**: `/opt/lampp/htdocs/`

Your path should look like: `C:\xampp\htdocs\Villa-Bliss\`

#### 3. Start XAMPP Services

1. Open **XAMPP Control Panel**
2. Start **Apache** server
3. Start **MySQL** database

Ensure both services show "Running" status (green indicator).

---

## 🗄️ Database Configuration

#### 1. Create Database

1. Open your web browser and go to: [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
2. Click on **"New"** in the left sidebar
3. Enter database name: `villa_booking`
4. Click **"Create"**

#### 2. Import SQL File

1. Select the `villa_booking` database you just created
2. Click on the **"Import"** tab at the top
3. Click **"Choose File"** and select `villas.sql` from the project folder
4. Scroll down and click **"Go"** to import
5. You should see a success message: "Import has been successfully finished"

#### 3. Verify Database Tables

After import, you should see the following tables:
- `users` - Stores user information
- `villas` - Contains villa listings (20 pre-loaded villas)
- `bookings` - Manages booking records
- `admins` - Admin credentials

#### 4. Configure Database Connection

The database connection is already configured in `db_connect.php`:

```php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "villa_booking";
```

**Note**: If your MySQL uses a different username or password, update the `db_connect.php` file accordingly.

---

## 🎮 How to Run

### Access the Application

1. Ensure XAMPP Apache and MySQL are running
2. Open your web browser
3. Navigate to: [http://localhost/Villa-Bliss/index.php](http://localhost/Villa-Bliss/index.php)

### User Flow

1. **Homepage**: Browse available villas
2. **Sign Up**: Create a new user account
3. **Login**: Access your account
4. **Villa Details**: Click on any villa to view details
5. **Book Villa**: Select dates and options, proceed to payment
6. **Dashboard**: View your profile and bookings
7. **Your Bookings**: Manage your booking history

---

## 🔐 Admin Access

### Admin Login Credentials

- **URL**: [http://localhost/Villa-Bliss/admin_login.php](http://localhost/Villa-Bliss/admin_login.php)
- **Username**: `admin`
- **Password**: `admin123`

### Admin Capabilities

- View all bookings
- Confirm or manage booking statuses
- Manage registered users
- Monitor system activity

**Security Note**: Change the default admin password in the database for production use.

---

## 📸 Screenshots

_Screenshots section - Add your application screenshots here_

You can add screenshots by creating an `screenshots` folder and including images like:

- Homepage
- Villa Details Page
- User Dashboard
- Booking Process
- Admin Panel
- Payment Page

---

## 🔮 Future Enhancements

Potential features for future development:

- [ ] Advanced search and filtering (by price, location, amenities)
- [ ] Real-time availability calendar
- [ ] Email notifications for booking confirmations
- [ ] Integration with payment gateways (Razorpay, Stripe, PayPal)
- [ ] User profile picture upload
- [ ] Review and rating system with images
- [ ] Multi-language support
- [ ] Mobile application
- [ ] Admin analytics dashboard
- [ ] Automated booking reminders
- [ ] Discount and coupon system
- [ ] Social media login integration

---

## 🤝 Contributing

Contributions, issues, and feature requests are welcome!

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

---

## 📄 License

This project is open source and available for educational purposes.

---

## 👨‍💻 Developer

**Neha**  
GitHub: [@neha05prg](https://github.com/neha05prg)

---

## 📞 Support

For any queries or issues:
- Create an issue in the GitHub repository
- Contact: support@villabliss.com (demo contact)

---

## 🙏 Acknowledgments

- Villa images sourced from project assets
- Inspired by modern villa booking platforms
- Built as a demonstration of full-stack PHP development

---

**⭐ If you find this project useful, please consider giving it a star on GitHub!**

---

*Last Updated: December 2024*
