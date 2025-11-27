# FAQ Content Management System

A modern, secure, and responsive FAQ (Frequently Asked Questions) Content Management System built with PHP and MySQL. This system provides an intuitive admin interface for managing FAQ entries and a beautiful public interface for visitors to browse and search through frequently asked questions.

## 🛠️ Technologies Used

### Backend Technologies
- **PHP 7.4+** - Server-side scripting language
- **MySQL 5.7+ / MariaDB 10.2+** - Database management system
- **PDO** - Database abstraction layer for secure queries
- **Sessions** - User authentication and state management

### Frontend Technologies
- **HTML5** - Semantic markup structure
- **CSS3** - Modern styling with CSS Grid and Flexbox
- **Bootstrap 5.1.3** - Responsive UI framework
- **Bootstrap Icons 1.7.2** - Icon library
- **JavaScript** - Interactive functionality
- **Google Fonts (Inter)** - Typography

### Security Technologies
- **Password Hashing** - PHP password_hash() and password_verify()
- **CSRF Protection** - Cross-Site Request Forgery prevention
- **Input Sanitization** - XSS prevention
- **Prepared Statements** - SQL injection prevention
- **Session Security** - Secure session management

## 📋 Project Overview

The FAQ CMS is a comprehensive solution for organizations that need to manage and display frequently asked questions. It features a dual-interface design with a powerful admin panel for content management and a user-friendly public interface for visitors.

### Core Functionality
- **Content Management**: Full CRUD operations for FAQ entries
- **Category Organization**: Hierarchical content organization
- **Search & Filter**: Advanced search capabilities
- **Responsive Design**: Mobile-first approach
- **Security First**: Enterprise-grade security features
- **Performance Optimized**: Fast loading and efficient queries

## ✨ Key Features

### 🔐 Admin Panel Features
- **Secure Authentication**: Password-hashed admin login with session management
- **Dashboard Analytics**: Overview of FAQ statistics and system health
- **FAQ Management**: Create, read, update, and delete FAQ entries
- **Category Management**: Organize FAQs into categories for better structure
- **Content Control**: Toggle FAQ visibility (active/inactive status)
- **Display Ordering**: Control the order in which FAQs appear
- **Advanced Search**: Find specific FAQs quickly in the admin panel
- **Responsive Admin Panel**: Mobile-friendly admin interface
- **Live Preview**: Preview changes before saving

### 🌐 Public Interface Features
- **Modern Design**: Professional, Bootstrap-based responsive design
- **Advanced Search**: Search through questions and answers with real-time results
- **Category Filtering**: Filter FAQs by category with instant updates
- **Accordion Display**: Expandable FAQ entries for better user experience
- **Pagination**: Handle large numbers of FAQs efficiently
- **Mobile Responsive**: Works seamlessly on all device sizes
- **Fast Loading**: Optimized for performance and user experience
- **Accessibility**: WCAG compliant design

### 🛡️ Security Features
- **Password Hashing**: Secure password storage using PHP's password_hash()
- **CSRF Protection**: Cross-Site Request Forgery protection on all forms
- **Input Validation**: Comprehensive input sanitization and validation
- **SQL Injection Prevention**: Prepared statements for all database queries
- **Session Security**: Secure session management with regeneration
- **XSS Prevention**: Output encoding and sanitization
- **Secure Headers**: Security headers implementation

## 👥 User Roles

### 🔧 Administrator
- **Full System Access**: Complete control over all features
- **FAQ Management**: Create, edit, delete, and organize FAQs
- **Category Management**: Create and manage FAQ categories
- **User Management**: Manage admin accounts (if multi-user)
- **System Configuration**: Modify system settings and preferences
- **Content Moderation**: Control FAQ visibility and ordering
- **Analytics Access**: View system statistics and usage data

### 👤 Public User (Visitor)
- **FAQ Browsing**: View and search through published FAQs
- **Category Navigation**: Browse FAQs by category
- **Search Functionality**: Search questions and answers
- **Responsive Access**: Use the system on any device
- **No Authentication Required**: Free access to public content

## 📁 Project Structure

```
faq-cms/
├── 📁 admin/                    # Admin panel files
│   ├── 🎛️ dashboard.php        # Admin dashboard with statistics
│   ├── 🔐 login.php            # Admin authentication
│   ├── 🚪 logout.php           # Secure logout functionality
│   ├── 📝 manage-faqs.php      # FAQ management interface
│   ├── ➕ add-faq.php          # Add new FAQ form
│   ├── ✏️ edit-faq.php         # Edit existing FAQ form
│   └── 🏷️ categories.php       # Category management
├── 📁 assets/                   # Static assets
│   └── 📁 css/
│       └── 🎨 style.css        # Custom styles and theming
├── 📁 includes/                 # Core PHP includes
│   ├── ⚙️ config.php           # Configuration settings
│   └── 🗄️ Database.php         # Database connection class
├── 🏠 index.php                 # Public FAQ interface
├── 🔗 login.php                 # Public login redirect
├── 📊 database.sql              # Database schema and sample data
├── 📖 README.md                 # Project documentation

```

## 🚀 Setup Instructions

### Prerequisites
- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **PHP**: Version 7.4 or higher (8.0+ recommended)
- **MySQL**: Version 5.7 or higher (8.0+ recommended)
- **PHP Extensions**: PDO, PDO_MySQL, mbstring, json

### Step 1: Download and Extract
1. Download the FAQ CMS files
2. Extract to your web server directory (e.g., `/var/www/html/faq-cms/`)
3. Ensure proper file permissions (755 for directories, 644 for files)

### Step 2: Database Setup
1. Create a new MySQL database:
   ```sql
   CREATE DATABASE faq_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. Import the database schema:
   ```bash
   mysql -u your_username -p faq_cms < database.sql
   ```

3. The database will be created with:
   - Admin users table with default admin account
   - FAQs table with sample entries
   - Proper indexes for performance

### Step 3: Configuration
1. Edit `includes/config.php` to match your database settings:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'faq_cms');
   define('DB_USER', 'your_db_username');
   define('DB_PASS', 'your_db_password');
   ```

2. Update other configuration settings as needed:
   - Site name and branding
   - Pagination settings
   - Security settings
   - Email configuration


### Step 4: File Permissions
Set appropriate permissions:
```bash
# Set directory permissions
find /path/to/faq-cms -type d -exec chmod 755 {} \;

# Set file permissions
find /path/to/faq-cms -type f -exec chmod 644 {} \;

# Make sure web server can read files
chown -R www-data:www-data /path/to/faq-cms
```

### Step 5: Default Login Credentials
The system comes with a default admin account:
- **Username**: admin
- **Password**: admin123

**⚠️ Important**: Change these credentials immediately after installation for security.

## 📖 Usage Guide

### 🔐 Admin Panel Access
1. Navigate to `your-domain.com/faq-cms/admin/login.php`
2. Log in with admin credentials
3. Access the dashboard to manage FAQs

### 📝 Managing FAQs

#### Adding New FAQs
1. Go to "Add New FAQ" from the admin menu
2. Fill in the question and answer
3. Select or create a category
4. Set display order (optional)
5. Choose active status
6. Click "Add FAQ"

#### Editing FAQs
1. Go to "Manage FAQs"
2. Click the edit button next to any FAQ
3. Modify the content as needed
4. Use the live preview to see changes
5. Click "Update FAQ"

#### Organizing FAQs
- Use categories to group related questions
- Set display order to control FAQ sequence
- Toggle active/inactive status to control visibility
- Use the search and filter features to find specific FAQs

### 🌐 Public Interface
- Visitors can browse FAQs at `your-domain.com/faq-cms/`
- Search functionality allows finding specific topics
- Category filtering helps narrow down results
- Accordion interface provides clean, expandable FAQ display

### 🏷️ Category Management
1. Access "Categories" from the admin menu
2. Create new categories for better organization
3. Edit existing categories as needed
4. Delete unused categories (with confirmation)

## 🎯 Intended Use

### 🏢 Business Applications
- **Customer Support**: Centralized FAQ management for customer service
- **E-commerce**: Product and service information
- **Educational Institutions**: Student and parent information
- **Healthcare**: Patient information and medical FAQs
- **Government**: Public information and services
- **Non-profits**: Organization information and volunteer guides

### 💼 Professional Use Cases
- **Knowledge Base**: Internal company documentation
- **Help Desk**: IT support and troubleshooting guides
- **Product Documentation**: Software and hardware support
- **Training Materials**: Employee onboarding and training
- **Compliance**: Regulatory and policy information

### 🎓 Educational Use Cases
- **Course Information**: Academic program details
- **Student Services**: Registration and enrollment guides
- **Library Services**: Research and resource information
- **Campus Life**: Student activities and housing information

### 🌐 Web Applications
- **SaaS Platforms**: User onboarding and support
- **Mobile Apps**: In-app help and support
- **Websites**: General information and contact details
- **Portals**: User guides and system documentation

## 📄 License

**License for RiverTheme**

RiverTheme makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com).

---