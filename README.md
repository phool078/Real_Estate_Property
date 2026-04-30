# StaySmart - Global Living, Travel & Relocation Platform

## Overview
StaySmart is a comprehensive full-stack web application for finding properties, connecting with roommates, exploring tourism destinations, and calculating living costs worldwide. Built with vanilla PHP, MySQL, HTML5, CSS3, Bootstrap 5, and vanilla JavaScript.

## Features

### 🏠 Real Estate Module
- Browse and search properties by location, price, and category
- View detailed property information with images
- Filter properties by type (rent/sell), category (apartment/house/hostel/villa/studio)
- Save properties to wishlist
- User reviews and ratings system

### 🤝 Roommate Finder
- Create and manage roommate profiles
- Smart compatibility matching based on:
  - Budget
  - Location preferences
  - Lifestyle match
  - Gender preferences
- View compatibility scores
- Send messages to potential roommates

### ✈️ Tourism System
- Browse tourist attractions and landmarks
- Search hotels and accommodations
- Filter by location and category
- View detailed information with opening hours and entry fees
- Hotel ratings and reviews

### 💰 Cost Calculator
- Estimate monthly living costs in different cities
- Breakdown of expenses:
  - Rent (40%)
  - Food (20%)
  - Transport (15%)
  - Utilities (10%)
  - Entertainment (15%)
- View calculation history

### 👨‍💼 User Dashboard
- Personal dashboard with statistics
- Manage properties listing
- View and manage bookings
- Personal profile management
- Wishlist management

### 🔐 Admin Panel
- Dashboard with key statistics
- Manage all properties
- Manage users
- Manage bookings and payment status
- Manage tourist places
- View revenue and booking analytics

## Tech Stack

### Backend
- **Language**: PHP (Core, no frameworks)
- **Database**: MySQL
- **Server**: Apache (XAMPP/Any PHP-enabled server)

### Frontend
- **HTML5**: Semantic markup
- **CSS3**: Modern styling with custom animations
- **Bootstrap 5**: Responsive grid and components
- **Vanilla JavaScript**: DOM manipulation and interactions

### APIs
- Free APIs for maps and locations (OpenStreetMap/Google Maps ready)
- Free image sources (Unsplash, Pexels)

## Installation & Setup

### Prerequisites
- XAMPP/WAMP/LAMP installed
- PHP 7.4+
- MySQL 5.7+
- Modern web browser

### Step 1: Extract Files
```bash
# Extract the real_estate folder to your XAMPP htdocs directory
# Windows: C:\xampp\htdocs\real_estate
# Linux/Mac: /opt/lampp/htdocs/real_estate
```

### Step 2: Start Services
```bash
# Start Apache and MySQL from XAMPP Control Panel
# Or from terminal:
# Linux/Mac: sudo /opt/lampp/bin/lampp start
# Windows: Start XAMPP Control Panel and click Start on Apache and MySQL
```

### Step 3: Create Database

1. Open phpMyAdmin
   - Go to: `http://localhost/phpmyadmin`

2. Create new database:
   - Click "New" in left sidebar
   - Database name: `staysmart`
   - Collation: `utf8mb4_unicode_ci`
   - Click "Create"

3. Import database schema:
   - Click on `staysmart` database
   - Go to "Import" tab
   - Choose file: `database/staysmart_database.sql`
   - Click "Import"

4. Import sample data (optional):
   - Go to "Import" tab again
   - Choose file: `database/sample_data.sql`
   - Click "Import"

### Step 4: Configure Database Connection

Open `includes/db.php` and update credentials if needed:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Leave empty for default XAMPP
define('DB_NAME', 'staysmart');
```

### Step 5: Access Application

Open your browser and go to:
```
http://localhost/real_estate/
```

## Default Credentials

### Admin Account
- **Email**: admin@staysmart.com
- **Password**: password123

### Sample User Accounts
- **John Doe**: john@example.com / password123
- **Jane Smith**: jane@example.com / password123
- **Mike Johnson**: mike@example.com / password123
- **Sarah Williams**: sarah@example.com / password123
- **David Brown**: david@example.com / password123

## File Structure

```
real_estate/
├── admin/                    # Admin panel pages
│   ├── dashboard.php
│   ├── manage-properties.php
│   ├── manage-users.php
│   ├── manage-bookings.php
│   └── manage-tourist-places.php
│
├── user/                     # User dashboard pages
│   ├── dashboard.php
│   ├── profile.php
│   ├── my-properties.php
│   ├── my-bookings.php
│   ├── wishlist.php
│   └── roommate-profile.php
│
├── includes/                 # Reusable components
│   ├── db.php               # Database connection
│   ├── header.php           # HTML head and navbar
│   ├── footer.php           # Footer
│   ├── navbar.php           # Navigation bar
│   └── sidebar.php          # Sidebar menu
│
├── assets/
│   ├── css/
│   │   └── style.css        # Main stylesheet with Bootstrap customizations
│   ├── js/
│   │   └── script.js        # JavaScript animations and interactions
│   └── images/              # Placeholder for images
│
├── database/
│   ├── staysmart_database.sql   # Database schema
│   └── sample_data.sql          # Sample data
│
├── index.php                # Homepage
├── login.php                # Login page
├── signup.php               # Registration page
├── logout.php               # Logout handler
├── properties.php           # Properties listing page
├── property-details.php     # Single property details
├── roommate-finder.php      # Roommate finder page
├── tourism.php              # Tourism page
├── cost-calculator.php      # Cost calculator page
│
└── README.md                # This file
```

## Key Features Explained

### Authentication System
- Session-based authentication
- Password hashing using PHP's password_hash()
- Role-based access control (User/Admin)
- Secure logout functionality

### Database Features
- Prepared statements to prevent SQL injection
- Proper indexes for performance
- Foreign key relationships
- Data validation at database level

### UI/UX Features
- Responsive Bootstrap 5 grid
- Smooth animations and transitions
- Hover effects on interactive elements
- Modal dialogs for forms
- Toast notifications for user feedback

### Search & Filter
- Advanced property filters
- Location-based search
- Price range filtering
- Category-based filtering

### Compatibility Algorithm
The roommate matching uses a weighted scoring system:
- **Budget match** (30%): Calculates similarity between budgets
- **Location match** (40%): Exact location preference match
- **Lifestyle match** (30%): Matching lifestyle preferences

## API Integration Points

### Ready for Integration
- Google Maps API for property location mapping
- OpenStreetMap for location data
- Google Places API for nearby establishments
- Payment gateway APIs (Stripe, PayPal, etc.)

### Sample Image URLs
Uses direct URLs from Unsplash and Pexels:
```
https://images.unsplash.com/photo-...
https://images.pexels.com/photos/...
```

## Security Considerations

1. **SQL Injection Prevention**
   - All user inputs use prepared statements
   - Input sanitization with mysqli real_escape_string()

2. **Password Security**
   - Passwords hashed with password_hash() using bcrypt
   - Never stored in plain text

3. **Session Security**
   - Session-based authentication
   - Automatic logout on browser close

4. **Form Validation**
   - Server-side validation for all forms
   - HTML5 client-side validation

5. **CSRF Protection** (Can be enhanced with tokens)

## Customization Guide

### Changing Colors
Edit `:root` variables in `assets/css/style.css`:
```css
:root {
    --primary-color: #6366f1;
    --secondary-color: #ec4899;
    --dark-color: #1f2937;
    --light-color: #f3f4f6;
}
```

### Adding New Properties
1. Go to Admin Dashboard → Manage Properties
2. Click "Add Property"
3. Fill in details and submit

### Modifying Roommate Criteria
Edit compatibility calculation in `roommate-finder.php`:
```php
function getCompatibilityScore($user_profile, $other_profile) {
    // Adjust weights here
    $score += budget_score * 0.30;  // 30% weight
    // ... more criteria
}
```

### Adding Tourist Places
1. Go to Admin Dashboard → Manage Tourist Places
2. Click "Add Place"
3. Fill details with image URL from Unsplash/Pexels

## Performance Optimization

### Current Optimizations
- Database indexes on frequently queried columns
- CSS/JS minified where possible
- Image lazy loading ready
- Prepared statements for query efficiency

### Future Enhancements
- Implement caching (Redis/Memcached)
- Image optimization and CDN
- Database query optimization
- Implement pagination

## Browser Compatibility
- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (responsive design)

## Common Issues & Solutions

### Database Connection Error
**Problem**: "Connection failed: Unable to connect"
**Solution**: 
- Check DB_HOST, DB_USER, DB_PASS in `includes/db.php`
- Ensure MySQL is running
- Verify database name is correct

### Property Images Not Loading
**Problem**: Images show as broken
**Solution**:
- Check if using valid image URLs
- Ensure URLs are HTTPS when possible
- Add images to `/assets/images/` folder locally

### Session Not Persisting
**Problem**: User logged out unexpectedly
**Solution**:
- Check cookie settings in browser
- Ensure sessions directory is writable
- Check session timeout in PHP config

### Admin Panel Not Accessible
**Problem**: Non-admin users can access admin panel
**Solution**:
- Verify `$_SESSION['user_role']` check in admin files
- Clear browser cache and session
- Try logging out and in again

## Support & Contribution

### Reporting Issues
1. Check the existing issues
2. Provide detailed error message
3. Include browser and server information

### Contributing
Improvements and pull requests are welcome!

## License
This project is open source and available under the MIT License.

## Credits
- Built with Bootstrap 5
- Icons from Font Awesome
- Images from Unsplash and Pexels
- Fonts from Google Fonts (Poppins)

## Future Roadmap

### Version 1.1
- Real-time chat between users
- Advanced notification system
- Payment gateway integration
- Email notifications

### Version 1.2
- Mobile app (React Native)
- Advanced analytics dashboard
- Social media integration
- Video tours for properties

### Version 2.0
- AI-powered recommendations
- Virtual property tours
- Blockchain-based reviews
- Cryptocurrency payments

---

**Made with ❤️ for global travelers and relocators**

For questions or support, contact: support@staysmart.com
