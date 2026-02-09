# USIU-Africa Transport Booking System

## 1. Project Overview

### Description
The USIU-Africa Transport Booking System is a web-based application designed to streamline campus transportation booking for students and administrative staff at United States International University - Africa (USIU-Africa). The system enables students to view available transport schedules, select seats in real-time, and book transport services, while administrators can manage bookings, approve or reject requests, and oversee the entire transportation system.

### Problem Statement & Use Case
Previously, transport booking at USIU-Africa may have been managed through manual processes, leading to inefficiencies, double-bookings, and lack of transparency. This system solves these problems by:
- Providing real-time seat availability
- Preventing double-booking through database-level locking mechanisms
- Offering role-based access control (students vs. administrators)
- Automating approval workflows with email notifications
- Maintaining comprehensive booking records for auditing and analytics

### Key Features
- **Student Portal**: Browse schedules, select seats visually, create bookings, view booking history and status
- **Admin Dashboard**: View all bookings, approve/reject requests, monitor system statistics, manage schedules
- **Authentication System**: Secure registration and login for students and administrators
- **Real-time Seat Management**: Visual seat selection with live availability updates
- **Email Notifications**: Automated emails for booking approval/rejection (configurable)
- **Responsive Design**: Works on desktop, tablet, and mobile devices

---

## 2. System Requirements

### Operating System
- **Windows**: Windows 10 or later (tested on Windows 10/11)
- **Alternative**: Linux (Ubuntu 20.04+) or macOS (10.15+) with appropriate adjustments to paths

### Required Software & Versions

#### Core Requirements
1. **XAMPP** (v8.1.0 or later)
   - Includes: Apache, MySQL, PHP 8.1+
   - Download: https://www.apachefriends.org/

2. **Composer** (v2.0 or later)
   - PHP dependency manager
   - Download: https://getcomposer.org/

3. **Web Browser**
   - Google Chrome (recommended, v90+)
   - Firefox (v88+)
   - Microsoft Edge (v90+)

#### Optional (for development)
- **Git** (for version control)
- **Visual Studio Code** or any text editor
- **Postman** (for API testing)

### Hardware Requirements
- **Minimum**: 4GB RAM, 2GB free disk space, dual-core processor
- **Recommended**: 8GB RAM, 5GB free disk space, quad-core processor
- **Internet Connection**: Required for initial setup (Composer dependencies)

---

## 3. Project Structure

### Root Directory Structure
```
usiu-transport/
├── app/                        # Application core logic
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/           # API controllers
│   │   │       ├── AuthController.php
│   │   │       ├── BookingController.php
│   │   │       ├── ScheduleController.php
│   │   │       └── AdminController.php
│   │   └── Middleware/        # Custom middleware
│   │       └── CheckRole.php  # Role-based access control
│   ├── Models/                # Database models (Eloquent ORM)
│   │   ├── User.php
│   │   ├── Vehicle.php
│   │   ├── Schedule.php
│   │   ├── Seat.php
│   │   └── Booking.php
│   └── Jobs/                  # Background jobs
│       ├── SendBookingApprovedEmail.php
│       └── SendBookingRejectedEmail.php
├── bootstrap/
│   └── app.php                # Application bootstrap configuration
├── config/                    # Configuration files
│   ├── app.php
│   ├── database.php
│   └── mail.php
├── database/
│   ├── migrations/            # Database schema migrations
│   └── seeders/               # Sample data seeders
│       └── DatabaseSeeder.php
├── public/                    # Web-accessible files
│   ├── index.html             # Landing page
│   ├── login.html             # Login page
│   ├── booking.html           # Student booking interface
│   └── admin.html             # Admin dashboard
├── resources/
│   └── views/
│       └── emails/            # Email templates
│           ├── booking-approved.blade.php
│           └── booking-rejected.blade.php
├── routes/
│   ├── web.php                # Web routes
│   ├── api.php                # API routes
│   └── console.php            # Console commands
├── storage/                   # Application storage
│   └── logs/                  # Application logs
├── vendor/                    # Composer dependencies (auto-generated)
├── .env                       # Environment configuration
├── .env.example               # Example environment file
├── composer.json              # PHP dependencies
├── composer.lock              # Dependency lock file
└── artisan                    # Laravel command-line tool
```

### Key Files & Their Purpose

| File/Directory | Purpose |
|----------------|---------|
| `app/Http/Controllers/Api/` | Contains all API endpoint logic |
| `app/Models/` | Database table representations (ORM models) |
| `database/migrations/` | Database schema definitions |
| `database/seeders/` | Sample data for testing |
| `public/*.html` | Frontend user interface files |
| `routes/api.php` | API endpoint definitions |
| `.env` | Environment-specific configuration (database, mail, etc.) |
| `composer.json` | Laravel and PHP package dependencies |
| `artisan` | Command-line interface for Laravel operations |

---

## 4. Installation & Setup

### Step 1: Install XAMPP

1. Download XAMPP (PHP 8.1+) from https://www.apachefriends.org/
2. Run the installer
3. Install to default location: `C:\xampp\` (recommended)
4. During installation, select:
   - ✅ Apache
   - ✅ MySQL
   - ✅ PHP
   - ✅ phpMyAdmin
5. Complete installation and launch XAMPP Control Panel

### Step 2: Install Composer

1. Download Composer from https://getcomposer.org/download/
2. Run `Composer-Setup.exe`
3. When asked for PHP path, browse to: `C:\xampp\php\php.exe`
4. Complete installation with default settings
5. Verify installation: Open Command Prompt and run:
   ```
   composer --version
   ```
   You should see output like: `Composer version 2.x.x`

### Step 3: Extract Project Files

1. Extract the `usiu-transport.zip` file
2. Move the extracted `usiu-transport` folder to: `C:\xampp\htdocs\`
3. Final path should be: `C:\xampp\htdocs\usiu-transport\`

### Step 4: Install PHP Dependencies

1. Open Command Prompt as Administrator
2. Navigate to project directory:
   ```
   cd C:\xampp\htdocs\usiu-transport
   ```
3. Install dependencies (this may take 5-10 minutes):
   ```
   composer install
   ```
4. Wait for completion. You should see "Generating optimized autoload files"

**Troubleshooting Composer Install:**
- If you get "timeout" errors due to slow internet:
  ```
  composer config --global process-timeout 2000
  composer install
  ```
- If you get "zip extension missing":
  - Open `C:\xampp\php\php.ini`
  - Find `;extension=zip` (around line 900)
  - Remove the semicolon: `extension=zip`
  - Save and retry

### Step 5: Configure Environment

1. Navigate to project folder: `C:\xampp\htdocs\usiu-transport\`
2. Locate the file: `.env.example`
3. Make a copy and rename it to: `.env` (remove `.example`)
4. Open `.env` with Notepad
5. Configure database settings (lines 11-16):
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=usiu_transport
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   **Important**: Leave `DB_PASSWORD` empty (blank) for default XAMPP installation
6. Save and close

### Step 6: Create Database

1. Start XAMPP Control Panel
2. Click "Start" for **Apache** and **MySQL**
3. Wait for both to show green "Running" status
4. Open web browser and go to: `http://localhost/phpmyadmin`
5. Click "New" in the left sidebar
6. Database name: `usiu_transport`
7. Collation: `utf8mb4_unicode_ci`
8. Click "Create"

### Step 7: Import Database

1. In phpMyAdmin, click on the `usiu_transport` database (left sidebar)
2. Click "Import" tab at the top
3. Click "Choose File"
4. Select the `usiu_transport.sql` file (included in your project package)
5. Click "Go" at the bottom
6. Wait for "Import has been successfully finished" message

**Alternative: Run Migrations & Seeders** (if SQL file not available):
```
php artisan migrate:fresh
php artisan db:seed
```

### Step 8: Install Laravel Sanctum (API Authentication)

```
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

### Step 9: Configure API Routes

This should already be configured, but verify `bootstrap/app.php` contains:
```php
->withRouting(
    web: __DIR__.'/../routes/web.php',
    api: __DIR__.'/../routes/api.php',  // This line is critical
    commands: __DIR__.'/../routes/console.php',
    health: '/up',
)
```

### Step 10: Clear Configuration Cache

```
php artisan config:clear
php artisan cache:clear
```

---

## 5. Configuration

### Database Configuration
Located in: `.env` file

```env
DB_CONNECTION=mysql           # Database type (do not change)
DB_HOST=127.0.0.1            # Database server (localhost)
DB_PORT=3306                 # MySQL default port
DB_DATABASE=usiu_transport   # Database name (must match phpMyAdmin)
DB_USERNAME=root             # Default XAMPP username
DB_PASSWORD=                 # Leave empty for XAMPP (no password by default)
```

### Application Configuration
Located in: `.env` file

```env
APP_NAME="USIU Transport"    # Application name
APP_ENV=local                # Environment (local/production)
APP_DEBUG=true               # Show detailed errors (set false in production)
APP_URL=http://localhost:8000 # Base URL for the application
```

### Email Configuration (Optional)
Located in: `.env` file

**For Gmail (example):**
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

**Note**: Email is optional for development. Booking approvals/rejections will work without email configured; emails just won't be sent.

**To enable Gmail:**
1. Use Gmail App Password (not regular password)
2. Enable 2-factor authentication in Gmail
3. Generate App Password: https://myaccount.google.com/apppasswords
4. Use the generated 16-character password in `.env`

### Default User Accounts
After database seeding, these accounts are available:

**Administrator:**
- Email: `admin@usiu.ac.ke`
- Password: `admin123`
- Role: Admin

**Sample Students:**
- Email: `john.doe@usiu.ac.ke` / Password: `student123`
- Email: `jane.smith@usiu.ac.ke` / Password: `student123`
- Email: `mike.wilson@usiu.ac.ke` / Password: `student123`

### Admin Registration Key
Located in: `public/index.html` (line 512)

```javascript
const ADMIN_REG_KEY = "USIU_ADMIN_2024";
```

**Security Note**: In production, change this secret key and restrict admin registration to IT department only.

---

## 6. How to Run the Project

### Starting the Application

1. **Start XAMPP Services**
   - Open XAMPP Control Panel
   - Start **Apache** (port 80, 443)
   - Start **MySQL** (port 3306)
   - Verify both show green "Running" status

2. **Start Laravel Development Server**
   - Open Command Prompt
   - Navigate to project:
     ```
     cd C:\xampp\htdocs\usiu-transport
     ```
   - Start server:
     ```
     php artisan serve
     ```
   - You should see:
     ```
     INFO  Server running on [http://127.0.0.1:8000]
     ```
   - **Keep this Command Prompt window open** while using the application

3. **Access the Application**
   - Open web browser
   - Navigate to: `http://localhost:8000/index.html`

### Expected Behavior

**Landing Page (`/index.html`):**
- Shows USIU branding and feature cards
- "Create Account" button opens registration modal
- "Login" button redirects to login page

**Registration:**
- Student registration requires: Name, Student ID, Email, Password
- Admin registration requires secret key: `USIU_ADMIN_2024`
- Successful registration redirects to login page

**Login (`/login.html`):**
- Select role: Student or Admin
- Enter email and password
- Successful login redirects to:
  - Students → Booking page (`/booking.html`)
  - Admins → Admin dashboard (`/admin.html`)

**Student Booking Page:**
- Select trip date, trip type (To/From School), schedule, and location
- Visual seat selection (green = selected, red = booked, white = available)
- "Book Now" creates pending booking
- "My Bookings" tab shows booking history with status

**Admin Dashboard:**
- Statistics cards: Total, Pending, Approved, Rejected bookings
- Bookings table with filter by status
- "Approve" and "Reject" buttons for pending bookings
- Rejection requires reason input

### Stopping the Application

1. In the Command Prompt running Laravel server:
   - Press `Ctrl+C`
   - Type `Y` and press Enter to confirm
2. In XAMPP Control Panel:
   - Click "Stop" for Apache
   - Click "Stop" for MySQL

---

## 7. Usage Notes

### User Interaction Flow

**For Students:**
1. Register account (one-time) or login
2. Select desired travel date and trip type
3. Choose from available schedules
4. Select seat from visual seat map
5. Enter pickup/drop-off location
6. Submit booking (status: Pending)
7. Wait for admin approval
8. Check "My Bookings" tab for status updates

**For Administrators:**
1. Login with admin credentials
2. View dashboard statistics
3. Filter bookings by status (Pending/Approved/Rejected)
4. Review booking details
5. Approve or reject bookings
6. System sends email notification to student (if configured)

### Important Operational Notes

**Assumptions:**
- Students can only book seats on future dates (not past dates)
- One seat per booking per student per schedule
- Seat availability is checked in real-time
- Database locking prevents double-booking (row-level locks)

**Limitations:**
- No payment integration (assumed free or handled separately)
- No booking cancellation feature for students after approval
- No schedule creation interface (admins must use database directly)
- Email notifications require valid SMTP configuration
- No file upload functionality for student ID verification

**Business Rules:**
- Minimum password length: 8 characters
- Student ID must be unique
- Email addresses must be unique
- Bookings require admin approval before confirmation
- Rejected bookings cannot be re-approved (must create new booking)

### Data Management

**Schedules:**
- Sample schedules are created for 7 days from seeding date
- Routes: Thika Road Mall, Ruaka, Gigiri, Runda
- Vehicles: Bus (45 seats), Van (14 seats), Minibus (30 seats)
- Times: 08:00, 12:00, 16:00

**To add more schedules:**
- Use phpMyAdmin to insert into `schedules` table
- Or create a schedule management interface (future enhancement)

---

## 8. Troubleshooting

### Common Installation Errors

**Error: "composer: command not found"**
- **Cause**: Composer not installed or not in PATH
- **Fix**: 
  1. Reinstall Composer
  2. During installation, ensure "Add to PATH" is checked
  3. Restart Command Prompt after installation

**Error: "Class 'ZipArchive' not found"**
- **Cause**: ZIP extension not enabled in PHP
- **Fix**:
  1. Open `C:\xampp\php\php.ini`
  2. Find `;extension=zip`
  3. Remove semicolon: `extension=zip`
  4. Save file
  5. Restart Apache in XAMPP
  6. Run `composer install` again

**Error: "SQLSTATE[HY000] [1045] Access denied for user 'root'@'localhost'"**
- **Cause**: Incorrect database password in `.env`
- **Fix**:
  1. Check MySQL password in XAMPP (usually blank by default)
  2. Update `.env`: `DB_PASSWORD=`
  3. Run: `php artisan config:clear`

**Error: "SQLSTATE[HY000] [2002] No connection could be made"**
- **Cause**: MySQL not running
- **Fix**: Start MySQL in XAMPP Control Panel

**Error: "Migration table not found"**
- **Cause**: Database not migrated
- **Fix**: Run migrations:
  ```
  php artisan migrate:fresh
  php artisan db:seed
  ```

### Common Runtime Errors

**Error: "404 Not Found" on API endpoints**
- **Cause**: API routes not registered
- **Fix**: 
  1. Verify `routes/api.php` exists
  2. Check `bootstrap/app.php` contains `api:` route registration
  3. Run: `php artisan config:clear`
  4. Restart server

**Error: "CORS policy blocked" in browser console**
- **Cause**: Accessing HTML files via `file://` instead of `http://localhost:8000`
- **Fix**: 
  1. Always access via: `http://localhost:8000/index.html`
  2. Do NOT open HTML files directly from Windows Explorer

**Error: "Unexpected token < in JSON"**
- **Cause**: API returning HTML instead of JSON
- **Fix**: Add `'Accept': 'application/json'` header in all fetch requests

**Error: "The email field must be a valid email address" on login**
- **Cause**: Using Student ID instead of email in login form
- **Fix**: Login requires **email address**, not Student ID

**Error: "Booking failed: Seat already booked"**
- **Cause**: Another student booked the seat between selection and submission
- **Fix**: Refresh page and select a different seat

**Error: "Token mismatch" or "Unauthenticated"**
- **Cause**: Browser cleared localStorage or token expired
- **Fix**: Logout and login again

### Server Errors

**Laravel server won't start (Port 8000 already in use)**
- **Fix**: 
  ```
  php artisan serve --port=8001
  ```
  Then access via: `http://localhost:8001`

**Apache won't start (Port 80 in use)**
- **Cause**: Skype, IIS, or another service using port 80
- **Fix**:
  1. In XAMPP, click "Config" next to Apache → `httpd.conf`
  2. Find `Listen 80` → change to `Listen 8080`
  3. Find `ServerName localhost:80` → change to `ServerName localhost:8080`
  4. Save and restart Apache
  5. Access phpMyAdmin via: `http://localhost:8080/phpmyadmin`

**MySQL won't start (Port 3306 in use)**
- **Cause**: Another MySQL service running
- **Fix**:
  1. Stop other MySQL services in Windows Services
  2. Or change MySQL port in XAMPP Config

### Database Issues

**Error: "Base table or view not found"**
- **Cause**: Migrations not run
- **Fix**: 
  ```
  php artisan migrate:fresh
  php artisan db:seed
  ```

**Error: "Duplicate entry for key 'PRIMARY'"**
- **Cause**: Trying to seed database twice
- **Fix**: Reset database:
  ```
  php artisan migrate:fresh --seed
  ```

### Email Notification Issues

**Emails not sending**
- **Check**:
  1. SMTP settings in `.env` are correct
  2. Gmail App Password (not regular password) if using Gmail
  3. 2-factor authentication enabled in Gmail
  4. Firewall not blocking SMTP port (587 or 465)
- **Test**:
  ```
  php artisan tinker
  Mail::raw('Test email', function($msg) {
      $msg->to('test@example.com')->subject('Test');
  });
  ```

**Note**: Email is optional for development. Application works without it.

---

## 9. Future Improvements

### Recommended Enhancements

**Security:**
- Implement password reset functionality
- Add email verification for new registrations
- Implement rate limiting on login attempts
- Add CAPTCHA to prevent bot registrations
- Use HTTPS in production
- Implement Content Security Policy (CSP) headers

**Features:**
- **Student Booking Cancellation**: Allow students to cancel pending bookings
- **Schedule Management UI**: Admin interface to create/edit/delete schedules
- **Vehicle Management**: Admin interface to add/remove vehicles
- **Reporting & Analytics**: 
  - Booking trends over time
  - Most popular routes
  - Vehicle utilization rates
  - Export to Excel/PDF
- **Real-time Notifications**: WebSocket-based live updates for seat availability
- **Mobile App**: Native Android/iOS applications
- **QR Code Tickets**: Generate QR codes for approved bookings
- **SMS Notifications**: Alternative to email notifications
- **Multi-language Support**: Add Swahili and other languages
- **Accessibility**: WCAG 2.1 compliance for users with disabilities

**Performance:**
- Implement Redis caching for frequently accessed data
- Add pagination for bookings list (currently loads all)
- Optimize database queries with eager loading
- Implement CDN for static assets

**User Experience:**
- Remember login (persistent sessions)
- Dark mode option
- Booking favorites (save frequently used routes)
- Seat selection preferences (window/aisle)
- Push notifications for booking status changes

**Administrative:**
- Audit logs (who approved/rejected what and when)
- User management interface (suspend/activate accounts)
- Backup automation
- System health monitoring dashboard
- CSV import for bulk schedule creation

**Integration:**
- Payment gateway (M-Pesa, PayPal, Stripe)
- Calendar integration (add bookings to Google Calendar)
- Student information system integration
- GPS tracking for vehicles

### Known Issues

1. **Password Validation**: Current minimum is 8 characters; some forms still show 6 in validation messages
2. **Admin Registration**: Currently allows anyone with the secret key; should be IT-department-only in production
3. **No Booking History Export**: Users cannot export their booking history
4. **Hard-coded Routes**: Routes are seeded from code; no interface to manage them
5. **Time Zone**: All times are in server timezone; should support multiple timezones
6. **Session Timeout**: No warning before token expiration
7. **Concurrent Booking**: Although database-locked, UI doesn't show real-time seat updates without refresh

### Migration to Production

**Before deploying to production:**
1. Change `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false` in `.env`
3. Generate new `APP_KEY`: `php artisan key:generate`
4. Configure proper SMTP email service
5. Use HTTPS (SSL certificate required)
6. Set up automated backups
7. Implement proper logging and monitoring
8. Change default admin credentials
9. Implement rate limiting on API endpoints
10. Use environment-specific `.env` files

---

## Support & Maintenance

### Log Files
- Laravel logs: `storage/logs/laravel.log`
- Apache logs: `C:\xampp\apache\logs\error.log`
- MySQL logs: `C:\xampp\mysql\data\*.err`

### Backup Recommendations
**Database Backup (Weekly):**
```
php artisan db:backup
```
Or export via phpMyAdmin: Database → Export → Go

**File Backup (Before Updates):**
- Backup entire `usiu-transport` folder
- Store `.env` file separately (contains sensitive info)

### Version Information
- Laravel Framework: 11.x
- PHP: 8.1+
- MySQL: 8.0+ (or MariaDB 10.x)
- Frontend: Vanilla JavaScript (ES6+), HTML5, CSS3

---

## License & Credits

**Project**: USIU-Africa Transport Booking System  
**Framework**: Laravel (Open Source, MIT License)  
**Database**: MySQL (Open Source, GPL)  
**Authentication**: Laravel Sanctum (MIT License)

---

## Appendix: Quick Reference

### Essential Commands

| Command | Purpose |
|---------|---------|
| `composer install` | Install PHP dependencies |
| `php artisan serve` | Start Laravel server |
| `php artisan migrate:fresh` | Reset database (delete all data) |
| `php artisan db:seed` | Insert sample data |
| `php artisan config:clear` | Clear configuration cache |
| `php artisan cache:clear` | Clear application cache |
| `php artisan route:list` | List all available routes |

### Essential URLs

| URL | Purpose |
|-----|---------|
| `http://localhost:8000/index.html` | Landing page |
| `http://localhost:8000/login.html` | Login page |
| `http://localhost:8000/booking.html` | Student booking page |
| `http://localhost:8000/admin.html` | Admin dashboard |
| `http://localhost/phpmyadmin` | Database management |

### Default Ports

| Service | Port |
|---------|------|
| Laravel Server | 8000 |
| Apache (HTTP) | 80 |
| Apache (HTTPS) | 443 |
| MySQL | 3306 |

---

**End of README**

For additional support or questions, consult Laravel documentation: https://laravel.com/docs