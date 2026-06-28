# Project File Structure Guide

## 📁 Organized Project Structure

Your project is now organized into a professional directory structure:

```
C:\xampp\htdocs\online_classess\
│
├── 📄 index.html                    # Welcome/Setup guide page
│
├── 📄 announcements.php             # 📢 Announcements Module (Yeshwitha)
├── 📄 exams.php                     # 📝 Exams Module (Vaishnavi)
├── 📄 dashboard.php                 # 🎓 Main Dashboard (Combined)
├── 📄 php_dashboard.php             # ✅ Test Dashboard (Verify Setup)
│
├── 📁 config/
│   └── 📄 database_config.php       # Database connection file
│
├── 📁 database/
│   └── 📄 database_setup.sql        # SQL schema & sample data
│
├── 📁 docs/
│   ├── 📄 README.md                 # Full documentation
│   ├── 📄 QUICK_START.md            # Quick 5-minute setup
│   ├── 📄 PROJECT_COMPLETION.md     # Project summary
│   └── 📄 FILE_STRUCTURE.md         # This file
│
└── 📁 public/                       # (Optional) For CSS/JS/images
```

---

## 🔄 How the Files Connect

### Database Connection Flow
```
┌─ announcements.php ──┐
├─ exams.php ──────────┤
├─ dashboard.php ──────┼──> include 'config/database_config.php'
├─ php_dashboard.php ──┘
```

### File Locations & Purposes

| File | Location | Purpose | Who Uses |
|------|----------|---------|----------|
| **database_config.php** | `config/` | DB connection | All PHP files |
| **database_setup.sql** | `database/` | Schema + Data | phpMyAdmin |
| **announcements.php** | Root | Add/View announcements | Yeshwitha |
| **exams.php** | Root | Add/View exams | Vaishnavi |
| **dashboard.php** | Root | Combined view | Both |
| **php_dashboard.php** | Root | Test connection | Verification |

---

## 📋 File Organization Benefits

✅ **Security** - Config files separated from web root  
✅ **Organization** - Logical folder structure  
✅ **Maintainability** - Easy to find files  
✅ **Scalability** - Room for growth (CSS, JS, images)  
✅ **Professional** - Industry-standard structure  

---

## 🚀 How to Deploy to XAMPP

### Copy Files to XAMPP
```
1. Navigate to: C:\xampp\htdocs\
2. Create folder: online_classess
3. Copy entire project structure inside
4. Final path should be: C:\xampp\htdocs\online_classess\
```

### Access URLs
```
Main Dashboard:     http://localhost/online_classess/dashboard.php
Test Dashboard:     http://localhost/online_classess/php_dashboard.php
Announcements:      http://localhost/online_classess/announcements.php
Exams:              http://localhost/online_classess/exams.php
Welcome Page:       http://localhost/online_classess/
```

---

## 📝 Update Database Path

All PHP files have been updated to reference:
```php
include 'config/database_config.php';
```

This means the config folder must be in the same location as the PHP files.

---

## 🗂️ Folder Descriptions

### `config/` - Configuration Files
- **Purpose:** Store database and application configuration
- **Contains:** `database_config.php`
- **Security:** Keep sensitive information here (away from web root ideally)

### `database/` - Database Files
- **Purpose:** Store database-related SQL files
- **Contains:** `database_setup.sql`
- **Usage:** Reference when setting up new databases

### `docs/` - Documentation
- **Purpose:** Keep all documentation organized
- **Contains:** README, QUICK_START, PROJECT_COMPLETION, FILE_STRUCTURE
- **Reference:** Read these for setup and project info

### `public/` - Public Assets (Optional)
- **Purpose:** Store CSS, JavaScript, images (if added later)
- **Benefits:** Keeps assets organized separately

---

## ✅ Deployment Checklist

- [ ] All files copied to: `C:\xampp\htdocs\online_classess\`
- [ ] Folder structure matches the diagram above
- [ ] `config/database_config.php` exists
- [ ] `database/database_setup.sql` exists
- [ ] All `.php` files in root directory
- [ ] All `.md` files in `docs/` folder
- [ ] XAMPP Apache running
- [ ] XAMPP MySQL running
- [ ] Database created via `database_setup.sql`

---

## 🔗 File Dependencies

```
announcements.php
    ↓
    includes → config/database_config.php
    ↓
    connects to → MySQL database (online_notes_system)

exams.php
    ↓
    includes → config/database_config.php
    ↓
    connects to → MySQL database (online_notes_system)

dashboard.php
    ↓
    includes → config/database_config.php
    ↓
    connects to → MySQL database (online_notes_system)

php_dashboard.php (Test)
    ↓
    includes → config/database_config.php
    ↓
    connects to → MySQL database (online_notes_system)
```

---

## 📱 Web Access Points

```
Root: http://localhost/online_classess/

├── index.html                    (Welcome page)
├── announcements.php             (Announcements module)
├── exams.php                     (Exams module)
├── dashboard.php                 (Main dashboard)
└── php_dashboard.php             (Test dashboard)
```

---

## 🛡️ Security Notes

- **Config folder:** Contains database credentials
- **SQL file:** Reference only, not directly accessible from web
- **Docs folder:** Contains documentation, not executable code
- **Public folder:** For future static assets (CSS, JS, images)

---

## 🔄 Updating File Paths

If you need to change the folder location:

1. **Update in announcements.php:**
   ```php
   include 'config/database_config.php';
   ```

2. **Update in exams.php:**
   ```php
   include 'config/database_config.php';
   ```

3. **Update in dashboard.php:**
   ```php
   include 'config/database_config.php';
   ```

4. **Update in php_dashboard.php:**
   ```php
   include 'config/database_config.php';
   ```

---

## 📞 Quick Reference

| Need to... | Go to... |
|---|---|
| Check database connection | `php_dashboard.php` |
| Create announcement | `announcements.php` |
| Create exam | `exams.php` |
| View everything | `dashboard.php` |
| Setup database | `database/database_setup.sql` |
| Check configuration | `config/database_config.php` |
| Read documentation | `docs/README.md` |

---

**Project Structure Complete! ✅**

All files are now professionally organized and ready for deployment to XAMPP.
