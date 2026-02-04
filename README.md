# NUSTFRUTA - Campus Fresh Fruit Delivery System

[![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?style=flat&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?style=flat&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-4.6-7952B3?style=flat&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

**NUSTFRUTA** is a comprehensive web-based fruit delivery management system designed specifically for campus environments. It provides a seamless platform for students to order fresh fruits, while offering powerful administrative tools for inventory management, order tracking, and profit analysis.

## Features

### Customer Features
- **Browse Fresh Fruits**: Interactive menu with real-time stock availability
- **Smart Shopping Cart**: Add/remove items with automatic price calculation
- **Quick Checkout**: Simple order placement with hostel delivery details
- **Stock Status Indicators**: Real-time updates on availability (In Stock, Limited Stock, Out of Stock)
- **Responsive Design**: Works seamlessly on desktop and mobile devices

### Admin Panel
- **Product Management**: Add, edit, delete, and list/unlist products
- **Inventory Control**: Track stock levels with automatic low-stock warnings
- **Order Management**: View and update order statuses (Pending, In Progress, Delivered)
- **Admin User Management**: Create and manage admin and delivery personnel accounts
- **Profit Analytics**: View daily and per-product profit reports
- **Image Upload**: Upload product images for better presentation

### Delivery Boy Panel
- **Order Dashboard**: View assigned orders with delivery details
- **Status Updates**: Mark orders as delivered in real-time
- **Customer Information**: Access contact numbers and delivery locations

## Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, JavaScript
- **Framework**: Bootstrap 4.6
- **Server**: Apache (XAMPP)

## Prerequisites

- XAMPP (or any LAMP/WAMP stack)
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Modern web browser
- Git (for version control)

## Installation

### 1. Clone the Repository
```bash
git clone https://github.com/TUAHASHAIKH/NustFruta.git
cd NustFruta
```

### 2. Move to XAMPP Directory
```bash
# Copy the project to your XAMPP htdocs folder
cp -r NustFruta C:/xampp/htdocs/
# Or move the folder manually to C:\xampp\htdocs\
```

### 3. Database Setup

1. Start XAMPP Control Panel
2. Start Apache and MySQL services
3. Open phpMyAdmin (`http://localhost/phpmyadmin`)
4. Create a new database named `nustfruta`
5. Import the database schema:
   - Navigate to the `nustfruta` database
   - Click on "Import" tab
   - Choose `recreate_database.sql` file
   - Click "Go"
6. Insert sample data (optional):
   - Go to SQL tab
   - Run the queries from `insert_products.sql`

### 4. Configure Database Connection

The database connection is already configured for default XAMPP settings:
- Host: `localhost`
- Username: `root`
- Password: `` (empty)
- Database: `nustfruta`

If you need to change these, update the connection settings in all PHP files.

### 5. Set Up Uploads Folder

Ensure the `uploads` folder has write permissions:
```bash
chmod 777 uploads
```

### 6. Access the Application

- **Customer Portal**: `http://localhost/NUSTFRUTA/`
- **Admin Login**: `http://localhost/NUSTFRUTA/adminlogin.php`
- **Orders Page**: `http://localhost/NUSTFRUTA/orders.php`

## Default Admin Credentials

For initial access:
- **Username**: `tuaha`
- **Password**: `1234`
- **Role**: Admin

> **Security Note**: Change these credentials immediately after first login!

## Project Structure

```
NUSTFRUTA/
├── index.php                    # Homepage with carousel
├── orders.php                   # Product browsing and cart
├── adminlogin.php              # Admin/Delivery boy login
├── admin.php                   # Admin dashboard
├── delivery_boy.php            # Delivery personnel dashboard
├── manage_products.php         # Product management
├── manage_admins.php           # User management
├── view_profits.php            # Profit analytics
├── place_order.php             # Order processing
├── add_product.php             # Add new products
├── edit_product.php            # Edit product details
├── delete_product.php          # Remove products
├── list_product.php            # List/unlist products
├── update_order_status.php     # Order status updates
├── check_admin_password.php    # Authentication handler
├── menu.php                    # Navigation menu
├── about.php                   # About page
├── contact.php                 # Contact page
├── css/
│   └── style.css              # Custom styles
├── images/                    # Static images
├── uploads/                   # Product images
├── recreate_database.sql      # Database schema
└── insert_products.sql        # Sample data
```

## Database Schema

### Tables
- **admin_users**: User accounts for admin and delivery personnel
- **products**: Product catalog with pricing and images
- **stocks**: Inventory management with purchasing prices
- **orders**: Customer order records
- **order_items**: Individual items in each order
- **profit**: Profit tracking per order
- **daily_profit_per_product** (View): Aggregated daily profit analytics

## Screenshots

<img width="2234" height="1217" alt="image" src="https://github.com/user-attachments/assets/2c0d66c2-4464-436f-ba9d-7c8a1ee8d7a7" />
<img width="2230" height="1249" alt="image" src="https://github.com/user-attachments/assets/7726c157-dabf-497d-9553-06784cd3b66c" />
<img width="2227" height="1249" alt="image" src="https://github.com/user-attachments/assets/7859c066-1802-4355-aef6-a3e13ed1529e" />



### Customer Interface
- Homepage with featured products carousel
- Interactive shopping cart with real-time updates
- Responsive product grid with stock indicators

### Admin Panel
- Comprehensive dashboard with quick access panels
- Product management with image upload
- Order tracking and status updates
- Profit analysis and reporting

## Security Features

- Password hashing using PHP's `password_hash()` function
- SQL injection prevention (Note: Consider migrating to prepared statements)
- Session-based authentication
- Role-based access control (Admin/Delivery Boy)

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## TODO / Future Enhancements

- [ ] Implement prepared statements for all SQL queries
- [ ] Add payment gateway integration
- [ ] Email notifications for order confirmations
- [ ] SMS alerts for delivery updates
- [ ] Advanced search and filtering options
- [ ] Customer order history dashboard
- [ ] Multi-language support
- [ ] API development for mobile apps
- [ ] Export reports to PDF/Excel

## Known Issues

- Images must be in the `uploads` folder to display correctly
- Limited error handling for file uploads
- Session timeout not configured

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## Author

**Tuaha Shaikh**
- GitHub: [@TUAHASHAIKH](https://github.com/TUAHASHAIKH)

## Acknowledgments

- Bootstrap for the responsive UI framework
- NUST community for inspiration and testing
- All contributors who helped improve this project

## Support

For support, email support@nustfruta.com or open an issue in the GitHub repository.

---

**Made with love for the NUST community**
