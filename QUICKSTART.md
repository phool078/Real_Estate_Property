# StaySmart - Quick Start Guide

## 🚀 Get Started in 5 Minutes

### Step 1: Install XAMPP (5 min)
1. Download XAMPP from: https://www.apachefriends.org/
2. Install it on your computer
3. Open XAMPP Control Panel

### Step 2: Start Services (1 min)
1. Click "Start" button next to Apache
2. Click "Start" button next to MySQL
3. Wait for both to show green (running)

### Step 3: Copy Project Files (2 min)
1. Copy the `real_estate` folder
2. Paste it in XAMPP's `htdocs` folder:
   - **Windows**: `C:\xampp\htdocs\`
   - **Mac/Linux**: `/opt/lampp/htdocs/`

### Step 4: Create Database (3 min)

#### Option A: Using phpMyAdmin (Easiest)
1. Go to: http://localhost/phpmyadmin
2. Click "New" in left sidebar
3. Enter database name: `staysmart`
4. Click "Create"
5. Click on `staysmart` database
6. Click "Import" tab
7. Click "Choose File"
8. Select: `database/staysmart_database.sql`
9. Click "Import"
10. Import sample data (optional):
    - Click "Import" again
    - Select: `database/sample_data.sql`
    - Click "Import"

#### Option B: Using Command Line
```bash
# Windows
cd xampp\mysql\bin
mysql -u root -p

# Mac/Linux
mysql -u root -p
```

Then run:
```sql
CREATE DATABASE staysmart;
USE staysmart;
SOURCE /path/to/staysmart_database.sql;
SOURCE /path/to/sample_data.sql;
EXIT;
```

### Step 5: Open Application

Open your browser and go to:
```
http://localhost/real_estate/
```

✅ **Done!** Your application is now running!

---

## 🔑 Login Credentials

### Admin Account
```
Email: admin@staysmart.com
Password: password123
```

### Sample User Account
```
Email: john@example.com
Password: password123
```

---

## 📋 What You Can Do

### As a Regular User
- ✅ Browse properties
- ✅ Filter by location, price, category
- ✅ View property details
- ✅ Book properties
- ✅ Add to wishlist
- ✅ Find roommates
- ✅ Explore tourism
- ✅ Calculate living costs
- ✅ Manage your profile

### As an Admin
- ✅ View dashboard with statistics
- ✅ Manage all properties
- ✅ Manage all users
- ✅ Manage bookings
- ✅ Manage tourist places
- ✅ View revenue

---

## 🎨 Customize Your App

### Change Colors
Edit `assets/css/style.css`:
```css
:root {
    --primary-color: #6366f1;
    --secondary-color: #ec4899;
}
```

### Change Site Name
Edit `includes/header.php`:
```php
<title>Your Site Name Here</title>
```

### Add More Properties
1. Go to Admin Dashboard
2. Click "Manage Properties"
3. Click "Add Property"
4. Fill in details
5. Save

---

## 🐛 Troubleshooting

### Issue: "Connection failed"
**Solution**: 
- Make sure MySQL is running (green in XAMPP)
- Check database name is `staysmart`
- Verify database.sql was imported

### Issue: Pages showing errors
**Solution**:
- Check browser console (F12)
- Verify all files are in `htdocs/real_estate/`
- Make sure `.php` files exist

### Issue: Can't login
**Solution**:
- Make sure you imported `sample_data.sql`
- Use exact credentials provided above
- Clear browser cookies and try again

### Issue: Images not loading
**Solution**:
- Images use free URLs from Unsplash
- Check your internet connection
- Images should load automatically

---

## 📁 File Structure Reference

```
htdocs/real_estate/
├── admin/              # Admin panel
├── user/               # User dashboard
├── includes/           # Reusable components
├── assets/
│   ├── css/           # Styling
│   ├── js/            # JavaScript
│   └── images/        # Images
├── database/          # SQL files
├── index.php          # Homepage
├── login.php          # Login page
├── properties.php     # Properties list
├── roommate-finder.php # Roommate search
├── tourism.php        # Tourism info
├── cost-calculator.php # Cost calculator
└── README.md          # Full documentation
```

---

## 🔗 Important Links

| Feature | URL |
|---------|-----|
| Home | http://localhost/real_estate/ |
| Properties | http://localhost/real_estate/properties.php |
| Roommate Finder | http://localhost/real_estate/roommate-finder.php |
| Tourism | http://localhost/real_estate/tourism.php |
| Cost Calculator | http://localhost/real_estate/cost-calculator.php |
| User Dashboard | http://localhost/real_estate/user/dashboard.php |
| Admin Dashboard | http://localhost/real_estate/admin/dashboard.php |
| phpMyAdmin | http://localhost/phpmyadmin |

---

## 🎯 Next Steps

1. ✅ **Explore the app** - Click through all features
2. ✅ **Test all pages** - Try different filters and searches
3. ✅ **Add sample data** - Create properties, bookings, reviews
4. ✅ **Customize colors** - Match your branding
5. ✅ **Deploy online** - Use a hosting service

---

## 💡 Tips & Tricks

### Image URLs
Use free images from:
- https://unsplash.com (recommended)
- https://pexels.com
- https://pixabay.com

Copy image URL and paste in property/hotel forms

### Test Data
All sample user passwords: `password123`

Reset a password:
1. Go to Admin → Manage Users
2. Delete user
3. Re-import sample_data.sql

### Database Reset
To start fresh:
1. Go to phpMyAdmin
2. Click database `staysmart`
3. Click "Operations"
4. Click "Drop Database"
5. Re-create and import SQL files

---

## 🚀 Deployment (Optional)

### To go live:
1. Get a hosting provider (Bluehost, SiteGround, etc.)
2. Upload files via FTP
3. Create MySQL database
4. Import SQL files
5. Update `includes/db.php` with hosting credentials
6. Update domain name

Popular free hosting:
- Heroku (with free tier)
- Railway
- Render
- Replit

---

## 📞 Support

For issues:
1. Check the README.md in project folder
2. Review this quick start guide
3. Check XAMPP logs in Control Panel

---

**🎉 Enjoy building your StaySmart platform!**

Made with ❤️ for global travelers
