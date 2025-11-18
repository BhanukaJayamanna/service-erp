# Service Station Management System

A comprehensive web-based service station management system built with Laravel 12, designed to streamline daily operations, inventory management, customer engagement, and employee administration.

## 🚀 Features

### Customer Management
- Customer registration and profile management
- Multiple vehicle registration per customer
- Service history tracking
- Automated birthday SMS reminders
- Service schedule reminders via SMS
- Customer search and filtering

### Vehicle Management
- Vehicle registration with detailed information
- Service history tracking
- Maintenance scheduling
- Vehicle-customer relationship management

### Inventory Management
- Product catalog with barcode support
- Real-time stock tracking
- Low stock alerts and notifications
- Supplier management
- Purchase order creation and management
- Stock movement logging
- Barcode scanning integration

### Operations Management
- Job card creation and management
- Service type configuration with pricing
- Material issuance via barcode scanning
- Supervisor approval workflow
- Invoice generation and printing
- Multi-stage job status tracking

### Employee Management
- Employee profile management
- Biometric attendance system integration
- Attendance tracking (clock in/out, breaks)
- Late arrival and overtime tracking
- Automated payroll calculation
- Payslip generation
- Performance reporting

### SMS & Notifications
- Birthday reminder SMS
- Service reminder notifications
- Promotional SMS campaigns
- SMS gateway integration
- Message delivery tracking

### Reports & Analytics
- Daily job reports
- Monthly sales reports
- Inventory reports
- Employee performance reports
- Revenue analytics
- Stock usage and wastage reports

### Security & User Management
- Role-based access control (Admin, Manager, Supervisor, Cashier)
- Permission-based feature access
- User authentication and session management
- Audit trails for critical operations

## 🛠️ Technology Stack

- **Backend**: Laravel 12.x (PHP 8.2+)
- **Frontend**: Blade Templates with Tailwind CSS
- **Database**: MySQL 8.0+
- **Authentication**: Laravel Breeze
- **Authorization**: Spatie Laravel Permission
- **Additional Packages**:
  - Laravel Sanctum (API Authentication)
  - Maatwebsite Excel (Reports)
  - Intervention Image (Image Processing)

## 📋 Prerequisites

- PHP 8.2 or higher
- Composer
- MySQL 8.0 or higher
- Node.js & NPM (for frontend assets)

## 🔧 Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd service-station
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node dependencies**
   ```bash
   npm install
   ```

4. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure Database**
   Update your `.env` file with database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ssm_db
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

6. **Run Migrations and Seeders**
   ```bash
   php artisan migrate:fresh --seed
   ```

7. **Build Frontend Assets**
   ```bash
   npm run build
   ```

8. **Start Development Server**
   ```bash
   php artisan serve
   ```

## 👥 Default User Accounts

After running the seeders, you can login with these default accounts:

| Role | Email | Password | Access Level |
|------|-------|----------|--------------|
| Admin | admin@servicestation.com | admin123 | Full System Access |
| Manager | manager@servicestation.com | manager123 | Management Functions |
| Supervisor | supervisor@servicestation.com | supervisor123 | Job Approvals & Operations |
| Cashier | cashier@servicestation.com | cashier123 | Basic Operations |

## 🏗️ System Architecture

### Database Schema

#### Core Tables
- **Customers**: Customer information and demographics
- **Vehicles**: Vehicle details and specifications  
- **Customer_Vehicles**: Many-to-many relationship with service data
- **Products**: Inventory items with stock levels
- **Job Cards**: Service requests and work orders
- **Employees**: Staff profiles and system access
- **Service Types**: Pre-configured services with pricing
- **Purchase Orders**: Inventory procurement
- **Invoices**: Billing and payments
- **Stock Movements**: Inventory transactions
- **Attendance**: Employee time tracking
- **SMS Logs**: Communication history

### Security Features

#### Role-Based Access Control
- **Admin**: Full system access and configuration
- **Manager**: Business operations and reporting
- **Supervisor**: Job approval and team management
- **Cashier**: Customer service and basic operations

#### Permission System
Granular permissions for all major system functions including customer management, inventory control, job processing, and reporting.

## 🔄 Key Workflows

### Job Card Process
1. Cashier creates job card for customer and vehicle
2. Select pre-programmed services with pricing
3. Issue materials via barcode scanning
4. Supervisor reviews and approves work
5. Complete job and generate invoice
6. Process payment and close job

### Inventory Management
1. Create purchase orders for suppliers
2. Receive stock with barcode scanning
3. Automatic inventory updates
4. Material issuance for job cards
5. Low stock alerts and reordering

### Employee Management
1. Biometric attendance tracking
2. Automatic overtime calculation
3. Monthly payroll generation
4. Performance reporting

## 📊 Reports & Analytics

- **Daily Operations**: Job cards, revenue, performance
- **Monthly Sales**: Detailed revenue analysis
- **Inventory Reports**: Stock levels, movements, alerts
- **Employee Performance**: Attendance, productivity, payroll
- **Customer Analytics**: Service history, preferences

## 🔧 Configuration

### SMS Gateway Setup
Configure SMS settings in `.env` file for automated notifications and reminders.

### Barcode Integration
Supports USB HID scanners, Bluetooth devices, and mobile camera scanning.

### Biometric Devices
TCP/IP and USB biometric devices supported for attendance tracking.

## 🚀 Getting Started

1. **Initial Setup**: Follow installation instructions above
2. **Login**: Use default admin account (admin@servicestation.com / admin123)
3. **Configure**: Set up service types, products, and employees
4. **Start Operations**: Begin creating customers and job cards
5. **Monitor**: Use dashboard for daily operations overview

## 📱 Mobile Support

The system is responsive and works on tablets and mobile devices for:
- Job card approval on tablets
- Barcode scanning with mobile cameras
- Real-time inventory updates

## 🐛 Troubleshooting

### Common Issues
- **Database Connection**: Verify MySQL credentials and service
- **Permissions**: Check file permissions on storage directories
- **SMS Issues**: Verify gateway configuration and connectivity

## 📈 Future Enhancements

- Mobile application for technicians
- Advanced analytics dashboard
- Customer self-service portal
- Accounting system integration
- Multi-location support
- IoT device monitoring

## 📝 License

This project is licensed under the MIT License.

---

**Service Station Management System v1.0**  
Built with Laravel Framework

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
