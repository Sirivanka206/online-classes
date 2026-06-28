# Quick Start Guide - XAMPP Setup 🚀

## 5-Minute Quick Setup

### Step 1: Start XAMPP (1 minute)
1. Open **XAMPP Control Panel**
2. Click **Start** button next to **Apache**
3. Click **Start** button next to **MySQL**
4. Wait until both show GREEN status

### Step 2: Create Database (2 minutes)
1. Open browser and go to: `http://localhost/phpmyadmin`
2. Click **SQL** tab at top
3. Copy all content from `database_setup.sql`
4. Paste in the SQL editor
5. Click **Go** button
6. You should see: "Queries executed successfully!"

### Step 3: Copy Files (1 minute)
1. Copy all `.php` files to: `C:\xampp\htdocs\online_classess\`
   - database_config.php
   - php_dashboard.php
   - announcements.php
   - exams.php
   - dashboard.php

2. Create folder if doesn't exist: `C:\xampp\htdocs\online_classess\`

### Step 4: Test & Run (1 minute)

**Option A - Test Connection First:**
- Go to: `http://localhost/online_classess/php_dashboard.php`
- Should show: ✓ Database Connection, Announcements & Exams data

**Option B - Full Dashboard:**
- Go to: `http://localhost/online_classess/dashboard.php`
- Shows complete system with statistics

---

## File Locations on Your Computer

```
C:\xampp\htdocs\online_classess\
├── database_config.php          👈 Database connection
├── database_setup.sql           👈 SQL file
├── php_dashboard.php            👈 Test page (START HERE!)
├── announcements.php            👈 Announcements module
├── exams.php                    👈 Exams module
├── dashboard.php                👈 Main dashboard
└── README.md                    👈 Full documentation
```

---

## Test URLs

| What | URL | Expected Output |
|------|-----|-----------------|
| **Test Connection** | `http://localhost/online_classess/php_dashboard.php` | ✓ Shows data from both tables |
| **Dashboard** | `http://localhost/online_classess/dashboard.php` | Dashboard with 2 modules |
| **Announcements** | `http://localhost/online_classess/announcements.php` | Add/View announcements |
| **Exams** | `http://localhost/online_classess/exams.php` | Add/View exams |

---

## Common Issues & Fixes

| Problem | Solution |
|---------|----------|
| **"Connection failed"** | Check MySQL is running (green) in XAMPP |
| **"Not Found"** | Check folder name is `online_classess` (with two 's') |
| **Empty database** | Run `database_setup.sql` in phpMyAdmin |
| **Page blank** | Try `http://localhost/phpmyadmin` to verify MySQL |
| **Files not found** | Copy files to `C:\xampp\htdocs\online_classess\` |

---

## Folder Structure

```
Your Computer:
C:\
└── xampp\
    └── htdocs\
        └── online_classess\     👈 Create this folder
            ├── *.php files      👈 Put all PHP files here
            └── *.sql file       👈 SQL file for reference
```

---

## Database Tables Created

✅ **announcements** table
- Stores announcement title, description, poster, category, status

✅ **exams** table  
- Stores exam name, date, time, subject, location, type, instructions

✅ **Sample data** included
- 3 sample announcements
- 3 sample exams

---

## What Each PHP File Does

| File | Purpose | Start From? |
|------|---------|------------|
| `database_config.php` | Connection file (imported by all pages) | No - auto-imported |
| `php_dashboard.php` | **START HERE!** Test if setup works | ✅ **YES** |
| `announcements.php` | Yeshwitha's module - Create & View | ✅ After test |
| `exams.php` | Vaishnavi's module - Create & View | ✅ After test |
| `dashboard.php` | Main dashboard combining both | ✅ After test |

---

## Success Indicators ✅

When you open `http://localhost/online_classess/php_dashboard.php` you should see:

1. ✅ "Connected to online_notes_system database successfully!"
2. ✅ Announcements table with 3 sample entries
3. ✅ Exams table with 3 sample entries
4. ✅ All items showing with dates and categories
5. ✅ Green status indicators

**If you see all above = SUCCESS! ✓**

---

## Next Actions

After verification:

1. **Test Announcements Module**
   - Go to `http://localhost/online_classess/announcements.php`
   - Try adding a new announcement
   - Verify it appears in the list

2. **Test Exams Module**
   - Go to `http://localhost/online_classess/exams.php`
   - Try adding a new exam
   - Verify it appears in the list

3. **Use Main Dashboard**
   - Go to `http://localhost/online_classess/dashboard.php`
   - Shows both modules together
   - One-click access to all features

---

## Database Credentials

**Username:** root  
**Password:** (empty)  
**Database:** online_notes_system  
**Host:** localhost

---

## Browser Compatibility

✅ Google Chrome  
✅ Firefox  
✅ Safari  
✅ Microsoft Edge  
✅ Opera  

---

## Port Information

- **Apache:** Port 80 (default)
- **MySQL:** Port 3306 (default)
- **phpMyAdmin:** `http://localhost/phpmyadmin`

---

## Stop Services

When done, in XAMPP Control Panel:
1. Click **Stop** for Apache
2. Click **Stop** for MySQL
3. Close XAMPP Control Panel

---

**Ready? Let's Begin! 🎯**

Start with: `http://localhost/online_classess/php_dashboard.php`

---

Created for: **Yeshwitha & Vaishnavi** 💚  
Date: **27 June 2026**
