# Hospital Appointment Scheduling & Patient Record System

A secure PHP-MySQL system for patients to schedule doctor appointments and for admins/medical staff to manage patient records.

## Features

- ✅ Role-based authentication (Patient, Admin, Doctor)
- ✅ Encrypted sessions for security
- ✅ Patient dashboard with appointment booking
- ✅ Double-booking prevention
- ✅ Admin/Doctor dashboard for appointment management
- ✅ Digital patient case files (diagnosis, prescription, follow-up)
- ✅ Analytical reports:
  - Appointments per doctor
  - Most frequent medical issues
  - Pending follow-up cases
- ✅ High Demand doctor marking (>30 active cases)
- ✅ Modern, attractive UI with hospital-appropriate colors
- ✅ Prepared statements for SQL injection prevention

## Installation

### Prerequisites
- XAMPP (or any PHP/MySQL server)
- PHP 7.4 or higher
- MySQL 5.7 or higher

### Setup Steps

1. **Database Setup**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Import the `database.sql` file to create the database and tables
   - Or run the SQL commands manually in MySQL

2. **Configuration**
   - The database configuration is in `config.php`
   - Default settings:
     - Host: localhost
     - User: root
     - Password: (empty)
     - Database: hospital_system
   - Modify these if your setup differs

3. **Access the System**
   - Navigate to: `http://localhost/exam1/`
   - Or: `http://localhost/exam1/index.php`

## Default Login Credentials

### Admin Account
- **Email:** admin@hospital.com
- **Password:** admin123

### Patient Account
- **Email:** patient@example.com
- **Password:** patient123

### If Credentials Don't Work:

1. **Test the credentials:**
   - Visit: `http://localhost/exam1/test_login.php`
   - This will show if users exist and if passwords are correct

2. **Reset/Create users:**
   - Visit: `http://localhost/exam1/setup_users.php`
   - This will create or update the demo users with correct passwords

3. **Re-import database:**
   - Delete the `hospital_system` database in phpMyAdmin
   - Re-import `database.sql` file
   - Or run `setup_users.php` to fix existing users

## Security Features

- ✅ Password hashing using PHP `password_hash()`
- ✅ Prepared statements (PDO) to prevent SQL injection
- ✅ Session security settings (httponly cookies)
- ✅ Input sanitization
- ✅ Role-based access control
- ⚠️ **HTTPS:** Enable HTTPS in production by:
  - Setting `session.cookie_secure = 1` in `config.php`
  - Using SSL certificate on your server

## File Structure

```
exam1/
├── config.php              # Database connection and security functions
├── database.sql            # Database schema and sample data
├── index.php              # Home page
├── login.php              # Login page
├── register.php           # Patient registration
├── logout.php             # Logout handler
├── patient_dashboard.php  # Patient interface
├── admin_dashboard.php    # Admin/Doctor interface
├── reports.php            # Analytical reports
├── header.php             # Site header
├── footer.php             # Site footer
├── styles.css             # All styling
└── README.md             # This file
```

## Usage

### For Patients:
1. Register a new account or login
2. View dashboard
3. Book appointments by selecting doctor, date, and time
4. View appointment history and medical records
5. Access case files with diagnosis and prescriptions

### For Admins/Doctors:
1. Login with admin credentials
2. View today's appointments
3. Update appointment status (Pending/Approved/Completed/Cancelled)
4. Create/update patient case files:
   - Add diagnosis
   - Add prescription
   - Set follow-up dates
5. View analytical reports:
   - Doctor statistics
   - Most frequent issues
   - Pending follow-ups
   - High demand doctors

## Database Schema

### Tables:
- **users:** Patient, admin, and doctor accounts
- **doctors:** Doctor information and specializations
- **appointments:** Appointment bookings with status tracking
- **cases:** Medical case files (diagnosis, prescription, follow-up)

## Notes

- The system prevents double-booking for the same doctor at the same time
- Doctors with more than 30 active cases are marked as "High Demand"
- All user inputs are sanitized and validated
- Prepared statements are used throughout for security
- The UI uses a medical blue color scheme suitable for healthcare

## Browser Compatibility

- Chrome (recommended)
- Firefox
- Safari
- Edge

## Support

For issues or questions, please contact the system administrator.

---

**⚠️ Important:** This is a demonstration system. For production use:
- Enable HTTPS
- Use strong password policies
- Implement additional security measures
- Regular database backups
- Input validation enhancements
- Rate limiting for login attempts

