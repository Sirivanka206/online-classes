# Online Notes Sharing & Class Information System 🎓

## Project Overview
A comprehensive web-based system for managing announcements and exam schedules for educational institutions.

**Developed for:** Yeshwitha & Vaishnavi  
**System:** Online notes sharing & class information portal

---

## Project Structure

```
online classess/
│
├── database_config.php          # Database connection configuration
├── database_setup.sql           # SQL file to create tables and sample data
├── php_dashboard.php            # Test dashboard to verify database setup
├── announcements.php            # Announcements module (Yeshwitha's work)
├── exams.php                    # Exams module (Vaishnavi's work)
├── dashboard.php                # Main integrated dashboard
└── README.md                    # This file
```

---

## Prerequisites

- **XAMPP** (Apache + MySQL + PHP)
- PHP 7.0 or higher
- MySQL 5.6 or higher
- Web Browser (Chrome, Firefox, Safari, Edge)

---

## Setup Instructions

### Step 1: Install XAMPP
1. Download XAMPP from: https://www.apachefriends.org
2. Install it on your system
3. Launch XAMPP Control Panel

### Step 2: Start Services
1. Click **Start** for Apache
2. Click **Start** for MySQL
3. Verify both show green status

### Step 3: Create Database
1. Open your browser and go to: `http://localhost/phpmyadmin`
2. Click on **SQL** tab
3. Copy and paste all content from **database_setup.sql**
4. Click **Go** button
5. Database and tables will be created automatically with sample data

### Step 4: Place Project Files
1. Copy all PHP files (*.php) to:
   - **Windows:** `C:\xampp\htdocs\online_classess\`
   - Create folder if it doesn't exist

### Step 5: Run the Application

#### Option A: Test Dashboard First
1. Open browser
2. Go to: `http://localhost/online_classess/php_dashboard.php`
3. This verifies your database connection
4. You should see sample data from both modules

#### Option B: Full Dashboard
1. Open browser
2. Go to: `http://localhost/online_classess/dashboard.php`
3. This shows the complete system with announcements and exams

---

## Module Details

### 📢 Announcements Module (`announcements.php`)
**Developed by:** Yeshwitha

**Features:**
- Create new announcements
- View all announcements
- Filter by category (General, Academic, Events, etc.)
- Display poster name and date
- Status indicators (Active/Inactive)
- Edit and Delete functionality (Ready for implementation)

**Database Table:** `announcements`
- `id` - Auto-increment ID
- `title` - Announcement title
- `description` - Full description text
- `posted_by` - Name of person posting
- `posted_date` - Timestamp
- `status` - Active/Inactive
- `category` - Category type

**Access:** `http://localhost/online_classess/announcements.php`

---

### 📝 Exams Module (`exams.php`)
**Developed by:** Vaishnavi

**Features:**
- Create exam schedules
- View all exams
- Filter by exam type (Midterm, Final, Quiz, Practical)
- Display date, time, location, duration
- Special instructions for students
- Edit and Delete functionality (Ready for implementation)

**Database Table:** `exams`
- `id` - Auto-increment ID
- `exam_name` - Name of exam
- `exam_date` - Date of exam
- `exam_time` - Time of exam
- `subject` - Subject name
- `duration_minutes` - Exam duration
- `exam_location` - Location/Room number
- `exam_type` - Type (Midterm/Final/Quiz/Practical)
- `instructions` - Special instructions
- `created_by` - Faculty name
- `status` - Active/Inactive

**Access:** `http://localhost/online_classess/exams.php`

---

### 🎓 Main Dashboard (`dashboard.php`)
**Displays:**
- Statistics (Total announcements, Upcoming exams)
- Recent announcements (Last 5)
- Upcoming exams (Next 5)
- Quick navigation to both modules
- Test dashboard link

**Access:** `http://localhost/online_classess/dashboard.php`

---

### ✅ Test Dashboard (`php_dashboard.php`)
**Purpose:** Verify database connection and sample data

**Shows:**
- Database connection status
- Announcements table data
- Exams table data
- Confirms all systems are operational

**Access:** `http://localhost/online_classess/php_dashboard.php`

---

## Database Configuration

File: `database_config.php`

```php
$servername = "localhost";
$username = "root";
$password = "";
$database = "online_notes_system";
```

**Note:** If MySQL has a password, update the `$password` variable

---

## URLs to Access

| Module | URL |
|--------|-----|
| Main Dashboard | `http://localhost/online_classess/dashboard.php` |
| Test Dashboard | `http://localhost/online_classess/php_dashboard.php` |
| Announcements | `http://localhost/online_classess/announcements.php` |
| Exams | `http://localhost/online_classess/exams.php` |
| phpMyAdmin | `http://localhost/phpmyadmin` |

---

## Sample Data

### Pre-loaded Announcements
1. Welcome to Online Notes System
2. New Class Schedule Available
3. Library Resources Updated

### Pre-loaded Exams
1. Mid Semester Exam - Java Programming (15-Jul-2026)
2. Quiz - Data Structures (10-Jul-2026)
3. Final Exam - Web Development (20-Aug-2026)

---

## Features Implemented

✅ Database tables created  
✅ PHP connection established  
✅ Announcements module - Create & Display  
✅ Exams module - Create & Display  
✅ Test dashboard for verification  
✅ Integrated main dashboard  
✅ Responsive design (Mobile & Desktop)  
✅ Sample data pre-loaded  
✅ Status indicators (Active/Inactive)  
✅ Category filters  
✅ Beautiful UI with gradient styling  

---

## Features Ready for Development

🔄 Edit announcement functionality  
🔄 Delete announcement functionality  
🔄 Edit exam functionality  
🔄 Delete exam functionality  
🔄 User authentication (Login/Signup)  
🔄 Advanced search filters  
🔄 Email notifications  
🔄 PDF export for exams  
🔄 Calendar view for exams  

---

## Troubleshooting

### Issue: "Connection failed"
- Verify MySQL is running in XAMPP
- Check database name in `database_config.php`
- Verify database was created successfully

### Issue: "Table doesn't exist"
- Go to phpMyAdmin
- Run the SQL from `database_setup.sql`
- Ensure all tables are created

### Issue: Styles not loading
- Clear browser cache (Ctrl+Shift+Del)
- Try different browser
- Check file paths

### Issue: No data showing
- Verify sample data was inserted
- Go to phpMyAdmin and check table contents
- Ensure database connection is working

---

## Next Steps

1. ✅ Verify everything works using Test Dashboard
2. ✅ Test Announcements module
3. ✅ Test Exams module  
4. ✅ Integrate into main dashboard
5. 📝 Implement Edit & Delete features
6. 📝 Add user authentication
7. 📝 Add advanced filtering
8. 📝 Deploy to live server

---

## Code Quality

- ✅ Clean, organized PHP code
- ✅ SQL injection prevention (real_escape_string)
- ✅ Error handling included
- ✅ Responsive design
- ✅ Modern UI/UX
- ✅ Well-commented code
- ✅ Cross-browser compatible

---

## Support & Contact

For any issues or questions:
- Yeshwitha: announcements.php related queries
- Vaishnavi: exams.php related queries

---

## Version History

**v1.0** (Current)
- Initial release
- Announcements module
- Exams module
- Main dashboard
- Test dashboard

---

## License

This project is developed for educational purposes.

---

**Happy Coding! 🚀**

Last Updated: June 27, 2026
