# Yekolaa - Udemy-like Learning Platform

A comprehensive learning management system built with CodeIgniter 4, featuring dual storage (MinIO + meha.io), comprehensive dashboards, and full course management capabilities.

## 🚀 Features

### Core Platform Features
- **User Management**: Student, Instructor, and Admin roles
- **Course Management**: Create, edit, and manage courses with lessons
- **Video Streaming**: Secure video delivery with progress tracking
- **Payment Integration**: Stripe/PayPal payment processing
- **Progress Tracking**: Detailed learning analytics and progress monitoring
- **Reviews & Ratings**: Course feedback system
- **Search & Filter**: Advanced course discovery

### Storage Management
- **Dual Storage**: MinIO (primary) + meha.io (backup)
- **Dynamic Switching**: Enable/disable storage systems via admin panel
- **Automatic Failover**: Smart routing with fallback mechanisms
- **File Management**: Comprehensive file organization and tracking

### Admin Dashboard
- **Comprehensive Analytics**: Revenue, user growth, course performance
- **Storage Management**: Monitor and control storage systems
- **User Management**: Approve instructors, manage users
- **Course Moderation**: Review and approve courses
- **Financial Reports**: Detailed revenue and payment analytics
- **System Health**: Monitor storage and platform status

### Instructor Dashboard
- **Course Analytics**: Enrollment and revenue tracking
- **Student Management**: View enrolled students and their progress
- **Revenue Tracking**: Detailed earnings and payment history
- **Course Performance**: Analytics on course popularity and engagement

### Student Dashboard
- **Learning Progress**: Track completion across all enrolled courses
- **Recent Activity**: View recently watched lessons
- **Course Recommendations**: AI-powered course suggestions
- **Learning Analytics**: Time spent, lessons completed, achievements

## 🛠️ Technology Stack

- **Backend**: CodeIgniter 4 PHP
- **Database**: MySQL
- **Storage**: MinIO (S3-compatible) + meha.io
- **Frontend**: Bootstrap 5 + jQuery
- **Payment**: Stripe/PayPal integration
- **Video**: HTML5 video player with progress tracking

## 📋 Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- MinIO server (for local storage)
- meha.io account (for cloud backup)

## 🚀 Installation

### 1. Clone the Repository
```bash
git clone <repository-url>
cd yekolaa
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Database Setup
```bash
# Create database
mysql -u root -p
CREATE DATABASE yekolaa;
exit;

# Run migrations
php spark migrate

# Seed initial data
php spark db:seed InitialData
```

### 4. Configure Storage

#### MinIO Setup
```bash
# Download and install MinIO
wget https://dl.min.io/server/minio/release/linux-amd64/minio
chmod +x minio

# Start MinIO server
./minio server /mnt/data --console-address ":9001"

# Create bucket
mc alias set myminio http://localhost:9000 minioadmin minioadmin
mc mb myminio/yekolaa-storage
```

#### meha.io Setup
1. Sign up at [meha.io](https://meha.io)
2. Get your API key
3. Update configuration in `app/Config/Storage.php`

### 5. Configure Application
```bash
# Copy environment file
cp env .env

# Edit configuration
nano .env
```

Update the following in `.env`:
```env
database.default.hostname = localhost
database.default.database = yekolaa
database.default.username = your_username
database.default.password = your_password

# Storage configuration
storage.minio.endpoint = http://localhost:9000
storage.minio.accessKey = minioadmin
storage.minio.secretKey = minioadmin
storage.minio.bucket = yekolaa-storage

storage.meha.apiKey = your-meha-api-key
storage.meha.apiUrl = https://api.meha.io
storage.meha.bucket = yekolaa-backup
```

### 6. Set Permissions
```bash
chmod -R 755 writable/
chmod -R 755 public/
```

### 7. Web Server Configuration

#### Apache (.htaccess already included)
Ensure mod_rewrite is enabled:
```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

#### Nginx Configuration
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/yekolaa/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

## 🔐 Default Login

After running the seeder, you can login with:

**Admin Account:**
- Email: `admin@yekolaa.com`
- Password: `admin123`

## 📊 Dashboard Features

### Admin Dashboard
- **Overview Statistics**: Total users, courses, revenue, enrollments
- **Recent Activities**: Latest user registrations, enrollments, payments
- **Revenue Analytics**: Monthly revenue trends, top-earning courses
- **Course Statistics**: Course status distribution, category breakdown
- **User Growth**: Monthly user registration trends
- **Storage Management**: MinIO and meha.io status and usage

### Instructor Dashboard
- **Course Performance**: Enrollment and revenue per course
- **Student Analytics**: Enrolled students and their progress
- **Revenue Tracking**: Monthly earnings and payment history
- **Recent Enrollments**: Latest student enrollments

### Student Dashboard
- **Learning Progress**: Course completion percentages
- **Recent Activity**: Recently watched lessons
- **Enrolled Courses**: All active course enrollments
- **Recommended Courses**: AI-powered course suggestions

## 🔧 Storage Management

### Dual Storage System
The platform supports both MinIO and meha.io storage systems:

1. **MinIO (Primary)**: Self-hosted, cost-effective storage
2. **meha.io (Backup)**: Cloud-based backup and redundancy

### Admin Controls
- **Enable/Disable**: Toggle storage systems on/off
- **Primary Selection**: Switch between storage systems
- **Health Monitoring**: Check storage system status
- **File Management**: Browse, sync, and delete files
- **Usage Analytics**: Monitor storage consumption

### File Organization
```
yekolaa-storage/
├── video/          # Course video lessons
├── material/       # Course materials (PDFs, docs)
├── avatar/         # User profile pictures
└── thumbnail/      # Course preview images
```

## 🎯 Usage Examples

### Creating a Course (Instructor)
1. Login as instructor
2. Navigate to "My Courses"
3. Click "Create New Course"
4. Fill in course details
5. Upload course thumbnail
6. Add lessons with video uploads
7. Submit for admin approval

### Enrolling in a Course (Student)
1. Browse available courses
2. View course details and preview
3. Click "Enroll Now"
4. Complete payment process
5. Access course content immediately

### Managing Storage (Admin)
1. Access admin dashboard
2. Navigate to "Storage Management"
3. Monitor storage health and usage
4. Toggle storage systems as needed
5. Sync files between storage systems

## 🔒 Security Features

- **Role-based Access Control**: Secure user permissions
- **File Upload Validation**: Secure file handling
- **SQL Injection Prevention**: Parameterized queries
- **XSS Protection**: Input sanitization
- **CSRF Protection**: Cross-site request forgery prevention
- **Secure File URLs**: Signed URLs for video access

## 📈 Performance Optimization

- **Database Indexing**: Optimized queries for large datasets
- **File Caching**: Browser and CDN caching
- **Image Optimization**: Compressed thumbnails and images
- **Video Streaming**: Adaptive bitrate streaming
- **Lazy Loading**: Efficient content loading

## 🐛 Troubleshooting

### Common Issues

1. **Storage Connection Failed**
   - Check MinIO server status
   - Verify credentials in configuration
   - Ensure bucket exists

2. **Video Upload Fails**
   - Check file size limits
   - Verify storage permissions
   - Monitor storage space

3. **Database Connection Error**
   - Verify database credentials
   - Check MySQL service status
   - Ensure database exists

### Logs
Check application logs in `writable/logs/` for detailed error information.

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 🆘 Support

For support and questions:
- Create an issue in the repository
- Contact: support@yekolaa.com

## 🔄 Updates

To update the application:
```bash
git pull origin main
composer install
php spark migrate
```

---

**Built with ❤️ using CodeIgniter 4** 