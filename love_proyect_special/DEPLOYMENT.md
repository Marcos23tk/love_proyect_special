# Amor Eterno - Deployment Guide
# Complete deployment instructions for production

## 🚀 Quick Deployment

### Option 1: Automated Installation (Recommended)
1. Upload all files to your web server
2. Open `http://your-domain.com/php/install.php`
3. Complete the installation form
4. Done! Your app is ready at `http://your-domain.com`

### Option 2: Manual Installation
1. Create MySQL database: `amor_eterno`
2. Import `database_schema.sql`
3. Create `php/db_config.php` with your database credentials
4. Set proper file permissions
5. Access your application

## 📋 System Requirements

### Minimum Requirements
- **PHP**: 7.4 or higher
- **MySQL**: 5.7 or higher (8.0 recommended)
- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **Disk Space**: 100MB minimum
- **Memory**: 256MB RAM minimum

### Recommended Specifications
- **PHP**: 8.1 or higher
- **MySQL**: 8.0
- **Web Server**: Apache 2.4+ with mod_rewrite
- **Disk Space**: 500MB+
- **Memory**: 512MB RAM
- **SSL Certificate**: Let's Encrypt or commercial

## 🔧 Server Configuration

### Apache Configuration
Ensure these modules are enabled:
```bash
a2enmod rewrite
a2enmod headers
a2enmod ssl
```

### PHP Configuration
Required PHP extensions:
```ini
extension=pdo
extension=pdo_mysql
extension=mbstring
extension=gd
extension=zip
```

### File Permissions
```bash
chmod 755 /path/to/amor-eterno
chmod 775 /path/to/amor-eterno/uploads
chmod 775 /path/to/amor-eterno/backups
chown www-data:www-data /path/to/amor-eterno -R
```

## 🌐 Domain Configuration

### Apache Virtual Host
```apache
<VirtualHost *:80>
    ServerName amor-eterno.com
    DocumentRoot /var/www/amor-eterno

    <Directory /var/www/amor-eterno>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/amor-eterno_error.log
    CustomLog ${APACHE_LOG_DIR}/amor-eterno_access.log combined
</VirtualHost>
```

### Nginx Configuration
```nginx
server {
    listen 80;
    server_name amor-eterno.com;
    root /var/www/amor-eterno;
    index index.html;

    location / {
        try_files $uri $uri/ =404;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
    }

    location ~* \.(css|js|png|jpg|jpeg|gif|ico)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
```

## 🔒 Security Checklist

### Pre-Deployment
- [ ] Change default database credentials
- [ ] Set secure file permissions
- [ ] Configure SSL certificate
- [ ] Update PHP to latest version
- [ ] Enable firewall (ufw/firewalld)
- [ ] Configure fail2ban for brute force protection

### Post-Deployment
- [ ] Remove installation files
- [ ] Disable directory listing
- [ ] Set up automated backups
- [ ] Configure log rotation
- [ ] Set up monitoring alerts
- [ ] Test all functionality

## 📊 Performance Optimization

### PHP Optimization
```ini
; php.ini optimizations
memory_limit = 256M
max_execution_time = 300
upload_max_filesize = 10M
post_max_size = 12M
opcache.enable = 1
opcache.memory_consumption = 256
opcache.max_accelerated_files = 7963
```

### MySQL Optimization
```sql
-- MySQL optimizations
SET GLOBAL innodb_buffer_pool_size = 134217728; -- 128MB
SET GLOBAL innodb_log_file_size = 33554432; -- 32MB
SET GLOBAL max_connections = 100;
```

### Caching
```bash
# Enable compression
a2enmod deflate
# Enable caching
a2enmod expires
```

## 🔄 Backup Strategy

### Automated Backups
```bash
# Daily database backup
0 2 * * * mysqldump amor_eterno > /backups/db_$(date +\%Y\%m\%d).sql

# Weekly file backup
0 3 * * 0 tar -czf /backups/files_$(date +\%Y\%m\%d).tar.gz /var/www/amor-eterno/uploads/

# Monthly full backup
0 4 1 * * tar -czf /backups/full_$(date +\%Y\%m\%d).tar.gz /var/www/amor-eterno/
```

### Backup Retention
- Daily backups: Keep 7 days
- Weekly backups: Keep 4 weeks
- Monthly backups: Keep 12 months

## 📈 Monitoring

### Key Metrics to Monitor
- CPU usage
- Memory usage
- Disk space
- Database connections
- Response times
- Error rates

### Monitoring Tools
- **Server**: htop, iotop, ncdu
- **Web**: Apache/Nginx access logs
- **Database**: MySQL slow query log
- **Application**: Custom logging in `php/config.php`

## 🚨 Troubleshooting

### Common Issues

#### 1. White Screen of Death
**Cause**: PHP errors not displayed
**Solution**:
```php
// In php/config.php, temporarily enable error display
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

#### 2. Database Connection Failed
**Cause**: Wrong credentials or MySQL not running
**Solution**:
```bash
# Check MySQL status
sudo systemctl status mysql

# Test connection
mysql -u username -p database_name
```

#### 3. File Upload Issues
**Cause**: Permission or size limits
**Solution**:
```bash
# Check permissions
ls -la uploads/

# Check PHP limits
php -i | grep upload_max_filesize
```

#### 4. 404 Errors
**Cause**: Missing .htaccess or mod_rewrite
**Solution**:
```bash
# Enable mod_rewrite
sudo a2enmod rewrite
sudo systemctl restart apache2
```

#### 5. Slow Performance
**Cause**: Multiple factors
**Solutions**:
- Enable OPcache
- Optimize database queries
- Enable compression
- Use CDN for static files
- Implement caching

### Debug Mode
Enable debug mode in `php/config.php`:
```php
define('DEBUG_MODE', true);
```

This will:
- Show detailed error messages
- Log additional information
- Display performance metrics

## 🔄 Updates and Maintenance

### Regular Maintenance Tasks
1. **Weekly**:
   - Check disk space
   - Review error logs
   - Update dependencies

2. **Monthly**:
   - Run database optimization
   - Check backup integrity
   - Update PHP/MySQL

3. **Quarterly**:
   - Security audit
   - Performance review
   - Update application

### Update Procedure
1. Backup current installation
2. Download new version
3. Test in staging environment
4. Deploy to production
5. Verify functionality
6. Update database schema if needed

## 📞 Support

### Getting Help
1. Check this documentation
2. Review application logs
3. Search existing issues
4. Create detailed bug report

### Log Locations
- **PHP Errors**: `/var/log/php/error.log`
- **Apache**: `/var/log/apache2/error.log`
- **Application**: `logs/app.log`
- **Database**: MySQL error log

### Health Check
Create a health check endpoint:
```bash
# Test basic functionality
curl http://your-domain.com/php/api.php?action=get_stats
```

## 🎯 Performance Benchmarks

### Expected Performance
- **Page Load**: < 2 seconds
- **API Response**: < 500ms
- **Database Query**: < 100ms
- **File Upload**: < 30 seconds for 10MB
- **Concurrent Users**: 100+ (with proper caching)

### Optimization Goals
- Reduce server response time
- Minimize database queries
- Optimize images automatically
- Implement lazy loading
- Use CDN for assets

---

**Remember**: Regular backups and monitoring are crucial for production deployments. Always test updates in a staging environment first.