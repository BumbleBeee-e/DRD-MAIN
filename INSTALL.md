# DRD Website Installation Guide

## Quick Start Guide

### 1. System Requirements
- PHP 8.0 or higher
- MySQL 5.7+ or MariaDB 10.2+
- Apache/Nginx web server
- 100MB+ disk space
- XAMPP/WAMP/MAMP (for local development)

### 2. Database Setup

#### Using MySQL Workbench:
1. Open MySQL Workbench
2. Connect to your MySQL server
3. Create new schema: `drd_website`
4. Open SQL editor
5. Copy and paste contents of `database_setup.sql`
6. Execute the SQL script

#### Using phpMyAdmin:
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Click "New database"
3. Enter database name: `drd_website`
4. Click "Create"
5. Select the new database
6. Click "Import" tab
7. Choose `database_setup.sql` file
8. Click "Go"

### 3. File Setup

#### For XAMPP Users:
1. Navigate to `C:\xampp\htdocs\`
2. Create folder `drd`
3. Extract all project files into this folder
4. Ensure folder structure is correct

#### For Other Servers:
1. Extract files to your web root directory
2. Set appropriate permissions:
   ```bash
   chmod 755 drd/
   chmod 777 drd/uploads/
   chmod 777 drd/images/
   ```

### 4. Configuration

#### Database Configuration:
Edit `db.php` if needed:
```php
private $host = 'localhost';        // Your database host
private $db_name = 'drd_website';  // Database name
private $username = 'root';         // Database username
private $password = '';             // Database password
```

#### PHP Configuration:
Ensure these settings in `php.ini`:
```ini
display_errors = Off
error_reporting = E_ALL
file_uploads = On
upload_max_filesize = 10M
post_max_size = 10M
max_execution_time = 300
```

### 5. Start the Server

#### XAMPP:
1. Open XAMPP Control Panel
2. Start Apache
3. Start MySQL
4. Verify both services are running (green)

#### Manual Server:
```bash
# For Apache
sudo systemctl start apache2
sudo systemctl start mysql

# For Nginx
sudo systemctl start nginx
sudo systemctl start mysql
```

### 6. Access the Website

1. Open browser
2. Navigate to: `http://localhost/drd/`
3. You should see the DRD homepage

### 7. Admin Panel Access

1. Go to: `http://localhost/drd/admin/`
2. Login with:
   - Username: `admin`
   - Password: `admin123`

**IMPORTANT**: Change the default password immediately!

## Troubleshooting

### Common Issues:

#### 1. Database Connection Error
```
Connection error: SQLSTATE[HY000] [1049] Unknown database 'drd_website'
```
**Solution**: Ensure database `drd_website` exists and credentials are correct.

#### 2. 404 Not Found Error
**Solution**: Check Apache configuration and ensure `.htaccess` is present.

#### 3. File Upload Issues
**Solution**: Ensure `uploads/` directory exists and is writable (chmod 777).

#### 4. Blank White Page
**Solution**: Enable PHP error reporting:
```php
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

#### 5. Session Issues
**Solution**: Ensure PHP session path is writable:
```php
session_save_path('/tmp');
```

### Testing the Installation:

1. **Database Test**: Check if sample data appears on homepage
2. **Admin Login**: Try logging into admin panel
3. **File Upload**: Test uploading an image in admin panel
4. **Responsive Design**: Test on mobile devices

## Production Deployment

### Security Checklist:
- [ ] Change default admin password
- [ ] Configure HTTPS/SSL
- [ ] Set proper file permissions
- [ ] Disable PHP error display
- [ ] Configure firewall
- [ ] Set up backups
- [ ] Monitor logs

### Performance Optimization:
- [ ] Enable PHP OPcache
- [ ] Configure MySQL query cache
- [ ] Optimize images
- [ ] Enable Gzip compression
- [ ] Use CDN for static assets

### Backup Strategy:
```bash
# Database backup
mysqldump -u root -p drd_website > backup.sql

# Files backup
tar -czf drd_backup.tar.gz drd/
```

## Support

For additional help:
1. Check error logs: `C:\xampp\apache\logs\error.log`
2. Verify PHP version: `php -v`
3. Test database connection manually
4. Check file permissions

## Next Steps

After successful installation:
1. Customize the content through admin panel
2. Add your own images and logos
3. Configure email settings
4. Set up analytics
5. Test all functionality
6. Train staff on admin panel usage

---

**Installation Complete!** 🎉

Your DRD website is now ready for use.
