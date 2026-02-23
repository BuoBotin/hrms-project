# HRMS - Human Resource Management System

A comprehensive Human Resource Management System built with Laravel, Tailwind CSS, and Alpine.js.

## Features

### User Roles & Authentication
- **Admin**: Full system access
- **HR Manager**: Employee management, payroll, leave approvals
- **Manager**: Team management, leave approvals for subordinates
- **Employee**: Personal dashboard, leave requests, attendance tracking

### Core Modules

#### Dashboard
- Role-based dashboards with relevant statistics
- Admin/HR: Total employees, attendance summary, pending leaves, department distribution
- Employee: Personal attendance, leave balance, upcoming holidays
- Manager: Team attendance, pending approvals

#### Employee Management
- Employee directory with search and filters
- Employee profiles with personal and employment information
- Department management
- Emergency contact information

#### Leave Management
- Multiple leave types (Annual, Sick, Personal, Maternity, etc.)
- Leave request submission with attachments
- Leave approval workflow
- Leave balance tracking
- Leave calendar view

#### Attendance Tracking
- Clock in/out functionality
- Attendance calendar view
- Late arrival tracking
- Monthly attendance summary
- IP address logging

#### Payroll Management
- Salary breakdown (Basic, Allowances, Deductions, Tax)
- Payslip generation
- Payroll processing workflow
- Payment status tracking

#### Reports & Analytics
- Attendance trends
- Department headcount
- Employee turnover rate
- Leave utilization reports
- Interactive charts (Chart.js)

#### Settings
- Company profile configuration
- Leave type management
- Holiday calendar
- Department management

## Technology Stack

- **Backend**: Laravel 12
- **Frontend**: Blade Templates, Tailwind CSS 4, Alpine.js 3
- **Database**: SQLite (default) / MySQL
- **Charts**: Chart.js 4
- **Authentication**: Laravel Breeze

## Installation

### Prerequisites

- PHP 8.2+
- Composer
- Node.js 18+ and npm
- SQLite or MySQL

## Database

This project uses **SQLite** by default for local development simplicity. All queries are database-agnostic and compatible with SQLite, MySQL, and PostgreSQL.

### Using SQLite (Default)

SQLite is already configured. The database file is located at:
```
database/database.sqlite
```

No additional configuration is needed.

### Switching to MySQL

If you prefer to use MySQL:

1. Create a MySQL database:
   ```bash
   mysql -u root -e "CREATE DATABASE hrms_db;"
   ```

2. Update `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=hrms_db
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

3. Clear config cache and run migrations:
   ```bash
   php artisan config:clear
   php artisan migrate:fresh --seed
   ```

## Setup Instructions

1. **Clone or navigate to the project directory**
   ```bash
   cd hrms-project
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Run migrations and seeders**
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Build frontend assets**
   ```bash
   npm run build
   # Or for development with hot reload:
   npm run dev
   ```

8. **Start the development server**
   ```bash
   php artisan serve
   ```

9. **Access the application**
   - Open your browser and navigate to: `http://localhost:8000`

## Default Login Credentials

After running the seeders, you can log in with these credentials:

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@hrms.com | password |
| HR Manager | sarah.hr@hrms.com | password |
| Manager | michael.chen@hrms.com | password |
| Manager | emily.davis@hrms.com | password |
| Employee | john.doe@hrms.com | password |

All seeded employees use the password: `password`

## Project Structure

```
hrms-project/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── DashboardController.php
│   │   │   ├── EmployeeController.php
│   │   │   ├── LeaveRequestController.php
│   │   │   ├── AttendanceController.php
│   │   │   ├── PayrollController.php
│   │   │   ├── ReportController.php
│   │   │   └── SettingController.php
│   │   └── Middleware/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Employee.php
│   │   ├── Department.php
│   │   ├── LeaveRequest.php
│   │   ├── LeaveType.php
│   │   ├── Attendance.php
│   │   ├── Payroll.php
│   │   ├── PerformanceReview.php
│   │   ├── Holiday.php
│   │   ├── Setting.php
│   │   └── EmployeeDocument.php
│   ├── Policies/
│   │   ├── EmployeePolicy.php
│   │   ├── LeaveRequestPolicy.php
│   │   ├── AttendancePolicy.php
│   │   ├── PayrollPolicy.php
│   │   └── PerformanceReviewPolicy.php
│   ├── View/
│   │   └── Components/
│   │       ├── Button.php
│   │       ├── Card.php
│   │       ├── Input.php
│   │       ├── Label.php
│   │       ├── Select.php
│   │       ├── Modal.php
│   │       ├── Alert.php
│   │       ├── Badge.php
│   │       ├── StatCard.php
│   │       └── DataTable.php
│   └── Helpers/
│       └── RoleHelper.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   ├── components/
│   │   ├── dashboard/
│   │   ├── employees/
│   │   ├── leaves/
│   │   ├── attendance/
│   │   ├── payroll/
│   │   ├── reports/
│   │   └── settings/
│   └── js/
└── routes/
    └── web.php
```

## Available Routes

### Dashboard
- `GET /dashboard` - Main dashboard

### Employees
- `GET /employees` - Employee directory
- `GET /employees/create` - Create employee
- `POST /employees` - Store employee
- `GET /employees/{id}` - View employee profile
- `GET /employees/{id}/edit` - Edit employee
- `PUT /employees/{id}` - Update employee
- `DELETE /employees/{id}` - Delete employee

### Leave Requests
- `GET /leaves` - All leave requests
- `GET /leaves/my-requests` - My leave requests
- `GET /leaves/approval` - Leave approval queue
- `GET /leaves/create` - Create leave request
- `POST /leaves` - Submit leave request
- `POST /leaves/{id}/approve` - Approve leave
- `POST /leaves/{id}/reject` - Reject leave
- `POST /leaves/{id}/cancel` - Cancel leave

### Attendance
- `GET /attendance` - Attendance records
- `GET /attendance/clock` - Clock in/out page
- `GET /attendance/calendar` - Attendance calendar
- `POST /attendance/clock-in` - Clock in
- `POST /attendance/clock-out` - Clock out

### Payroll
- `GET /payroll` - Payroll management
- `GET /payroll/my-payslips` - My payslips
- `GET /payroll/{id}` - View payslip
- `POST /payroll/{id}/process` - Process payroll
- `POST /payroll/{id}/mark-paid` - Mark as paid

### Reports
- `GET /reports` - Analytics dashboard
- `GET /reports/employees` - Employee report
- `GET /reports/leaves` - Leave report
- `GET /reports/payroll` - Payroll report

### Settings
- `GET /settings/company` - Company settings
- `POST /settings/company` - Update company
- `GET /settings/leave-types` - Leave types
- `GET /settings/holidays` - Holidays
- `GET /settings/departments` - Departments

## Development Commands

```bash
# Run development server
php artisan serve

# Run Vite development server
npm run dev

# Build for production
npm run build

# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Refresh database and seed
php artisan migrate:fresh --seed

# Clear caches
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Run tests
php artisan test
```

## Security Features

- Role-based access control using Laravel Policies
- CSRF protection on all forms
- Password hashing using bcrypt
- SQL injection prevention via Eloquent ORM
- XSS protection via Blade templating

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## License

This project is open-source software licensed under the MIT license.

## Support

For issues or questions, please create an issue in the project repository.
