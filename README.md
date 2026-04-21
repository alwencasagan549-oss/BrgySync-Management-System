# BrgySync Management System

## Download project

- **[Download source as ZIP](https://github.com/alwencasagan549-oss/BrgySync-Management-System/archive/refs/heads/main.zip)** (GitHub archive of the `main` branch)
- **Clone with Git:** `git clone https://github.com/alwencasagan549-oss/BrgySync-Management-System.git`

*(The old `/bs/BrgySync_Full_Project.zip` link only worked on a local XAMPP copy, not on GitHub.)*

---

A comprehensive web-based management system for barangay operations including resident management, document requests, blotter cases, and financial transactions.

## Features

- **Resident Management**: Add, edit, delete, and view resident information
- **Document Requests**: Process barangay clearances, certificates, and permits with QR code verification
- **Blotter System**: File and track incident cases with status updates
- **Financial Management**: Record payments, generate receipts, and view financial reports
- **Role-Based Access**: Admin, Secretary, and Treasurer roles with appropriate permissions
- **SMS Notifications**: Automated SMS alerts for document approvals and payment confirmations
- **Dashboard Analytics**: Real-time statistics and interactive charts

## Installation

### Prerequisites
- XAMPP (Apache, MySQL, PHP)
- Web browser

### Setup Instructions

1. **Database setup**
   - Start XAMPP and ensure Apache and MySQL are running
   - Open phpMyAdmin at http://localhost/phpmyadmin
   - Create a database named **`complete_sample_db`**, select it, then **Import** → choose **`database/complete_sample_db.sql`**
   - In `config/database.php`, set `$dbname` to `complete_sample_db` (and host, username, password as needed)

   **Sample logins (included in the import):**

   | Role | Username | Password |
   |------|----------|----------|
   | Officer | `admin` | `admin123` |
   | Resident | `juandelacruz` | `resident123` |

2. **Project Setup**
   - Place the project files in `C:\xampp\htdocs\barangay-digital\`
   - Ensure all folders and files are properly structured

3. **QR Code Library** (Optional)
   - Download phpqrcode library from: https://sourceforge.net/projects/phpqrcode/
   - Extract and place `qrlib.php` in `assets/phpqrcode/` folder

4. **SMS Setup** (Optional)
   - Get API key from Semaphore: https://semaphore.co/
   - Update the API key in `includes/functions.php`

## Access Information

- **URL**: http://localhost/bs/
- **Default Login**: 
  - Username: `admin`
  - Password: `admin123`

## User Roles

- **Admin**: Full access to all modules
- **Secretary**: Access to residents, documents, and blotter modules
- **Treasurer**: Access to finance module and basic operations

## Module Structure

```
BrgySync/
├── assets/           # All CSS, JS, and Images
├── config/           # Database and core configuration
├── database/         # complete_sample_db.sql (schema + sample data)
├── includes/         # Shared components and security kernel
├── login/            # Authentication, Signup, and Logout
├── modules/          # Business logic (Residents, Documents, Finance, Blotter)
├── requests/         # Public request portal and system tools
├── dashboard.php     # Admin dashboard
├── index.php         # Landing page
└── README.md         # Documentation
```

## Features Overview

### Dashboard
- Real-time statistics cards
- Interactive charts for incidents and revenue
- Quick access to all modules

### Resident Management
- Complete CRUD operations
- Search and filter capabilities
- Track voter status and 4Ps membership

### Document Requests
- Multiple document types
- QR code generation for verification
- Status tracking and notifications
- Automated SMS alerts

### Blotter System
- Case filing and tracking
- Status management (Open, Investigating, Resolved, Closed)
- Detailed incident reporting

### Financial Management
- Payment recording with receipt generation
- Multiple payment types
- Financial reports and analytics
- Export capabilities

## Security Features

- Password hashing using PHP's password_hash()
- Session-based authentication
- Role-based access control
- SQL injection prevention with prepared statements
- XSS protection with htmlspecialchars()

## Customization

### Adding New Modules
1. Create folder in `modules/` directory
2. Include header and sidebar files
3. Implement CRUD operations
4. Add navigation link in `sidebar.php`

### Custom Styling
- Modify `assets/css/style.css`
- Bootstrap 5.1.3 is used as the base framework

### SMS Integration
- Configure API key in `includes/functions.php`
- Add custom notification functions as needed

## Support

For issues and questions:
1. Check database connection in `config/database.php`
2. Verify XAMPP services are running
3. Ensure proper file permissions
4. Check PHP error logs for debugging

## License

This project is open source and available for modification and distribution.
