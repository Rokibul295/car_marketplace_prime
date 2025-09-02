# 🚗 CarPrime Admin Panel Setup Guide

## 📋 Overview
The CarPrime Admin Panel provides comprehensive management tools for your car marketplace platform. This guide will help you set up and use all the admin features.

## 🔐 Admin Access Setup

### Fixed Credentials System
- **Admin users have fixed credentials** that cannot be changed through the website
- **No email registration** required for admin accounts
- **Reserved usernames** (admin, administrator, root, superuser, master) cannot be used by regular users
- **Admin accounts are created only** through the setup script, not through user registration
- **Credentials are configurable** through `admin_config.php` file

### Step 1: Create Admin User
1. **Run the setup script**: Navigate to `create_admin.php` in your browser
   - URL: `http://localhost/car_marketplace_prime/create_admin.php`
   - This will create an admin user with **fixed credentials**:
     - Username: `admin` (cannot be changed)
     - Password: `admin123` (cannot be changed through website)
     - Role: `admin` (fixed)

2. **Security Warning**: After creating the admin user, **DELETE** the `create_admin.php` file for security reasons!

### Step 2: Login as Admin
1. Go to the login page: `http://localhost/car_marketplace_prime/login.php`
2. Use the admin credentials created in Step 1
3. You'll be automatically redirected to the admin panel

## 🎯 Admin Features

### 1. 📊 Platform Statistics
- **Total Cars**: Number of vehicles in the marketplace
- **Registered Users**: Total user accounts
- **Pending Reports**: Number of flagged reviews awaiting action
- **Price Alerts**: Active price drop notifications

### 2. ⭐ Featured Listings Management
- Control which cars appear as featured on the homepage
- Toggle featured status for any vehicle
- Real-time updates with visual feedback

### 3. 🚩 Review Reports Management
- **Flag inappropriate content**: Users can report problematic reviews
- **Admin Actions**:
  - **Send Warning**: Resolve report by sending a warning to the user
  - **Remove Review**: Delete the reported review entirely
- **Automatic Cleanup**: Reports are automatically resolved after action

### 4. 🔔 Price Drop Alerts Management
- Monitor user price alert subscriptions
- **Test Alert System**: Send test notifications to verify email functionality
- Track which users are monitoring specific vehicles

### 5. 🧮 Maintenance Cost Calculator
- **Advanced Calculation Engine** with multiple factors:
  - Vehicle type (Sedan, SUV, Luxury, Sports, Electric, Truck, Hybrid)
  - Car age and mileage
  - Vehicle condition
  - Annual driving distance
  - Driving style (Conservative, Normal, Aggressive)
- **Smart Adjustments**:
  - Electric vehicles: 30% lower maintenance costs
  - Hybrid vehicles: 15% lower maintenance costs
  - Aggressive driving: 40% higher costs
  - Poor condition: 80% higher costs

## 🛠️ Technical Implementation

### Security Features
- **Session-based authentication**: Only logged-in admins can access
- **Role verification**: Checks `$_SESSION['role'] === 'admin'`
- **Prepared statements**: All database queries use parameterized queries
- **Input validation**: All user inputs are sanitized and validated
- **CSRF protection**: Form submissions include proper validation

### Database Tables Used
- `users`: User accounts and roles
- `cars`: Vehicle listings and featured status
- `reviews`: User reviews and ratings
- `reports`: Flagged content reports
- `price_alerts`: Price drop notification subscriptions

### File Structure
```
admin.php              # Main admin panel
admin.css              # Admin-specific styling
admin_config.php       # Admin configuration file (modify credentials here)
create_admin.php       # Admin user creation script (DELETE AFTER USE!)
ADMIN_SETUP.md         # This setup guide
```

### Configuration File
The `admin_config.php` file contains all admin settings including:
- **Fixed admin credentials** (username/password)
- **Reserved usernames** that cannot be used by regular users
- **Feature toggles** for different admin functions
- **Security settings** and system requirements
- **Customizable parameters** for maintenance calculator, alerts, etc.

## 🚀 Usage Instructions

### Managing Featured Listings
1. Navigate to "Manage Featured Listings" section
2. Select "Yes" or "No" for each vehicle
3. Click "Update" to save changes
4. Changes take effect immediately on the homepage

### Handling Review Reports
1. Review the reported content in "Review Reports Management"
2. Choose appropriate action:
   - **Send Warning**: For minor violations
   - **Remove Review**: For serious violations
3. Confirm your action
4. Report is automatically resolved

### Testing Price Alerts
1. Go to "Price Drop Alerts Management"
2. Click "Send Test Alert" for any subscription
3. Verify the alert system is working
4. Monitor user engagement

### Using Maintenance Calculator
1. Fill in vehicle details and usage patterns
2. Click "Calculate Maintenance Cost"
3. Review the detailed breakdown
4. Use estimates for customer consultations

## 🔒 Security Best Practices

### After Setup
1. **Delete** `create_admin.php` immediately
2. **Admin credentials are fixed** and cannot be changed through the website
3. **To change credentials**, modify `admin_config.php` and recreate the admin user
4. **For production use**, consider changing the password directly in the database
5. **Limit admin access** to trusted personnel only
6. **Keep admin credentials secure** - they cannot be reset through normal user interface

### Changing Admin Credentials
To change admin username/password:
1. **Modify** `admin_config.php` file
2. **Change** `ADMIN_USERNAME` and `ADMIN_PASSWORD` constants
3. **Delete** existing admin user from database
4. **Re-run** `create_admin.php` to create new admin user
5. **Delete** `create_admin.php` again for security

### Regular Maintenance
1. **Monitor reports** regularly
2. **Review user activity** for suspicious behavior
3. **Backup database** regularly
4. **Update passwords** periodically

## 🐛 Troubleshooting

### Common Issues

#### Can't Access Admin Panel
- Verify you're logged in as admin
- Check `$_SESSION['role']` is set to 'admin'
- Ensure `admin.php` file exists and is accessible

#### Database Errors
- Verify database connection in `conn.php`
- Check if required tables exist
- Ensure proper permissions for database user

#### Styling Issues
- Verify `admin.css` file exists
- Check Font Awesome CDN is accessible
- Clear browser cache

### Error Messages
- **"Access Denied"**: Not logged in as admin
- **"Database Error"**: Check database connection
- **"Table Not Found"**: Run `schema.sql` to create tables

## 📞 Support

If you encounter issues:
1. Check the error logs in your web server
2. Verify all required files are present
3. Ensure database schema is properly set up
4. Check file permissions and ownership

## 🔄 Future Enhancements

### Planned Features
- **User Management**: Suspend/ban users, manage roles
- **Analytics Dashboard**: Sales reports, user statistics
- **Bulk Operations**: Mass update featured status, bulk email
- **Advanced Reporting**: Export data, generate reports
- **Email Templates**: Customize notification messages

### Customization
- Modify `admin.css` for branding
- Add custom admin functions in `admin.php`
- Extend calculator with more vehicle types
- Integrate with external email services

---

**⚠️ Security Reminder**: Always delete `create_admin.php` after creating your admin user!
