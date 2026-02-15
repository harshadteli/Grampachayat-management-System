# 🏙️ Grampanchayat Management System - Thikpurli

![Grampanchayat Banner](https://capsule-render.vercel.app/api?type=waving&color=0:2563eb,100:7c3aed&height=300&section=header&text=Grampanchayat%20Thikpurli&fontSize=60&fontColor=ffffff&animation=fadeIn&fontAlignY=38&desc=Smart%20Village%20Management%20System&descAlignY=55&descSize=24)

### ग्रामपंचायत व्यवस्थापन प्रणाली - ठिकपुरली, राधानगरी

[![Live Demo](https://img.shields.io/badge/Live_Demo-View_Project-2ea44f?style=for-the-badge&logo=vercel)](https://thikpurli.ct.ws/)
[![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)

A comprehensive, modern web-based management system designed for **Grampanchayat Thikpurli** to streamline village administration and citizen services. Built with a focus on usability, transparency, and digital governance.

> **Note**: This project is fully bilingual (Marathi + English) and responsive across all devices.

---

## 📋 About / माहिती

ठिकपुरली गावासाठी आधुनिक आणि संपूर्ण प्रतिसादात्मक ग्रामपंचायत व्यवस्थापन प्रणाली.

## ✨ Features / वैशिष्ट्ये

### 👥 Citizen Portal / नागरिक पोर्टल
- User Registration & Login with Aadhar validation
- View Government Schemes and Apply Online
- Register and Track Complaints/Grievances
- View Notices and Announcements
- Check Village Events
- Browse Photo Gallery

### 👨‍💼 Admin Panel / प्रशासक पॅनल
- Modern Glassmorphic Dashboard with Analytics
- Citizen Management
- Complaint Tracking & Resolution
- Scheme Management
- Application Processing (Approve/Reject)
- Notice & Announcement Publishing
- Event Management
- Gallery Management
- Reports & Statistics

### 🎨 Design Features / डिझाइन वैशिष्ट्ये
- **Fully Responsive**: Works on Mobile, Tablet, and Desktop
- **Bilingual Interface**: Complete Marathi & English support
- **Modern UI**: Glassmorphic design with smooth animations
- **Premium Aesthetics**: Vibrant colors, gradients, and dynamic effects
- **SEO Optimized**: Meta tags and semantic HTML
- **Accessible**: WCAG compliant design

## 🛠️ Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Server**: XAMPP (Apache + MySQL)
- **Fonts**: Noto Sans Devanagari (Marathi), Inter (English)
- **Icons**: Font Awesome 6.4

## 📦 Installation / स्थापना

### Prerequisites / पूर्वआवश्यकता
1. **XAMPP** (Download from: https://www.apachefriends.org/)
   - Apache 2.4+
   - PHP 7.4+
   - MySQL 5.7+
   - phpMyAdmin

### Steps / पायऱ्या

1. **Install XAMPP / XAMPP इन्स्टॉल करा**
   ```
   Download and install XAMPP from https://www.apachefriends.org/
   Install in C:\xampp\ (default location)
   ```

2. **Start Services / सेवा सुरू करा**
   ```
   Open XAMPP Control Panel
   Start Apache
   Start MySQL
   ```

3. **Copy Project Files / प्रोजेक्ट फाइल्स कॉपी करा**
   ```
   Copy the "Grampachayat" folder to C:\xampp\htdocs\
   ```

4. **Create Database / डेटाबेस तयार करा**
   ```
   Open browser and go to: http://localhost/phpmyadmin
   Click "New" to create new database
   Database name: grampanchayat_thikpurli
   Collation: utf8mb4_unicode_ci
   Click "Create"
   ```

5. **Import Database / डेटाबेस इम्पोर्ट करा**
   ```
   Select the "grampanchayat_thikpurli" database
   Click "Import" tab
   Click "Choose File"
   Select: C:\xampp\htdocs\Grampachayat\database\grampanchayat.sql
   Click "Go" button
   Wait for import to complete
   ```

6. **Configure Database Connection / डेटाबेस कनेक्शन कॉन्फिगर करा**
   ```
   File: C:\xampp\htdocs\Grampachayat\config\database.php
   
   Default settings:
   DB_HOST: localhost
   DB_USER: root
   DB_PASS: (empty)
   DB_NAME: grampanchayat_thikpurli
   
   (Only change if you have different MySQL credentials)
   ```

7. **Create Upload Directories / अपलोड डिरेक्टरी तयार करा**
   ```
   The system will auto-create these folders when needed:
   C:\xampp\htdocs\Grampachayat\uploads\attachments\
   C:\xampp\htdocs\Grampachayat\uploads\documents\
   C:\xampp\htdocs\Grampachayat\uploads\notices\
   C:\xampp\htdocs\Grampachayat\uploads\gallery\
   C:\xampp\htdocs\Grampachayat\uploads\events\
   ```

8. **Access the System / सिस्टम ॲक्सेस करा**
   ```
   Homepage: http://localhost/Grampachayat/
   Admin Panel: http://localhost/Grampachayat/admin/
   ```

## 🔐 Default Credentials / पूर्वनिर्धारित क्रेडेन्शियल्स

### Admin Login / प्रशासक लॉगिन
```
Email: admin@thikpurli.gov.in
Password: admin123
```

> ⚠️ **Important**: Change the admin password immediately after first login!

## 📱 Pages / पृष्ठे

### Public Pages
- **Homepage** (`index.php`) - Main landing page with services
- **About** (`pages/about.php`) - Village information
- **Schemes** (`pages/schemes.php`) - Government schemes listing
- **Complaints** (`pages/complaints.php`) - Register and track complaints
- **Notices** (`pages/notices.php`) - View all notices
- **Events** (`pages/events.php`) - Village events
- **Gallery** (`pages/gallery.php`) - Photo gallery
- **Contact** (`pages/contact.php`) - Contact information
- **Login** (`pages/login.php`) - User login
- **Register** (`pages/register.php`) - New citizen registration

### Admin Pages
- **Dashboard** (`admin/index.php`) - Analytics and overview
- **Citizens** (`admin/citizens.php`) - Manage citizens
- **Complaints** (`admin/complaints.php`) - Handle complaints
- **Schemes** (`admin/schemes.php`) - Manage schemes
- **Applications** (`admin/applications.php`) - Process applications
- **Notices** (`admin/notices.php`) - Publish notices
- **Events** (`admin/events.php`) - Manage events
- **Gallery** (`admin/gallery.php`) - Upload photos
- **Settings** (`admin/settings.php`) - System settings

## 📊 Database Tables

1. **users** - User authentication
2. **citizens** - Citizen information
3. **complaints** - Grievance management
4. **schemes** - Government schemes
5. **scheme_applications** - Scheme applications
6. **notices** - Announcements
7. **events** - Village events
8. **gallery** - Photo gallery
9. **village_info** - Village information

## 🎨 Customization / सानुकूलन

### Change Village Name
Edit `config/config.php`:
```php
define('SITE_NAME', 'ग्रामपंचायत [YourVillageName]');
define('SITE_NAME_EN', 'Grampanchayat [YourVillageName]');
```

### Change Colors
Edit `assets/css/style.css` - CSS variables section:
```css
:root {
    --primary: #2563eb;
    --secondary: #7c3aed;
    --accent: #f59e0b;
    /* Modify as needed */
}
```

### Change Background Images
Edit respective page files and update image URLs from Unsplash/Pexels.

## 🐛 Troubleshooting / समस्यानिवारण

### Issue: Database connection failed
**Solution**: 
- Check if MySQL is running in XAMPP
- Verify database credentials in `config/database.php`
- Ensure database `grampanchayat_thikpurli` exists

### Issue: Marathi text showing as ????
**Solution**:
- Ensure database charset is `utf8mb4_unicode_ci`
- Check that files are saved with UTF-8 encoding

### Issue: File upload not working
**Solution**:
- Check `php.ini` settings:
  ```
  upload_max_filesize = 20M
  post_max_size = 25M
  ```
- Restart Apache after changing php.ini

### Issue: Pages showing 404 error
**Solution**:
- Enable `mod_rewrite` in Apache
- Check `.htaccess` file exists

## 📞 Support / समर्थन

For technical support or queries:
- Email: support@thikpurli.gov.in
- Phone: 0232-2345678

## 📄 License

This project is open-source and available for use by any Grampanchayat in India.

## 🙏 Credits

- **Developer**: Harshad Teli
- **Designed & Developed for**: Grampanchayat Thikpurli, Radhanagri
- **Images**: Unsplash & Pexels
- **Icons**: Font Awesome
- **Fonts**: Google Fonts (Noto Sans Devanagari, Inter)

---

**Made with ❤️ for Digital India Initiative**

**भारत सरकार | Government of India**
