# PageTurner Bookstore

An online bookstore built with PHP and MySQL, featuring client-server architecture, dynamic content, and responsive design.

## Features
- **20+ Books** with 2 options each (cover type and format)
- **3 Theme Templates** (Spring, Autumn, Winter) - switchable by users
- **User Authentication** with registration, login, and profile management
- **Shopping Cart** with add/remove/update functionality
- **Price Calculator** - dynamic quote form with tax calculation
- **Order Management** - place orders, view history, track status
- **Wishlist** - save books for later
- **Ratings & Reviews** - rate and review books
- **Search** with live suggestions
- **Admin Panel** - manage books, orders, users, messages, templates, settings
- **Site Monitoring** - service status dashboard
- **Responsive Design** - works on desktop and mobile
- **SEO Optimized** - meta tags, sitemap, semantic HTML
- **Interactive Map** - Google Maps integration
- **Video/Audio** - promotional video content
- **5 Help Wiki Pages** - user documentation

## Tech Stack
- **Frontend:** HTML5, CSS3, JavaScript (vanilla)
- **Backend:** PHP 7.4+ with PDO
- **Database:** MySQL

## Quick Start
1. Import `sql/schema.sql` into MySQL
2. Update `config/database.php` with your credentials
3. Upload to your web server
4. Login: admin / password

## Project Structure
```
bookstore/
├── admin/          # Admin panel pages
├── api/            # AJAX API endpoints
├── config/         # Database configuration
├── css/            # Stylesheets
├── docs/           # Installation guide
├── help/           # Help wiki pages
├── includes/       # PHP includes (header, footer, functions)
├── js/             # JavaScript file
├── sql/            # Database schema
├── uploads/        # User uploaded files
│   ├── images/     # Book images
│   └── videos/     # Video files
└── *.php           # Main PHP pages
```

## Author
Amir Hossein Danesh - University of Windsor