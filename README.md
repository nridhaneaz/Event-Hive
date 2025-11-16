# 🎉 Event Management System

A comprehensive Laravel-based event management platform for organizing conferences, seminars, and workshops. This system provides complete functionality for managing events, speakers, schedules, tickets, sponsors, and attendees.

## 📋 Features

### 👨‍💼 Admin Panel
- **Dashboard**: Overview of all system statistics and recent activities
- **Event Management**: Create and manage multiple events
- **Speaker Management**: Add speakers with biography, social links, and photos
- **Schedule Management**: Day-wise event schedules with speaker assignments
- **Package Management**: Multiple ticket packages with customizable facilities
- **Ticket Management**: Track and manage ticket purchases with payment status
- **Sponsor Management**: Categorized sponsor listings with detailed profiles
- **Organizer Management**: Manage event organizers with complete details
- **Attendee Management**: Full CRUD operations for event attendees
- **Gallery Management**: Photo and video galleries
- **Blog/Posts**: News and updates management
- **Testimonials**: Customer reviews and feedback
- **FAQ Management**: Frequently asked questions
- **Accommodation**: Hotel and accommodation listings
- **Subscriber Management**: Email newsletter system with bulk messaging
- **Messaging System**: Internal messaging between admin and attendees
- **Settings**: Logo, favicon, banner, footer, theme color, and ticket settings

### 🎨 Frontend Features
- **Homepage**: Dynamic banners, welcome section, counters, speakers, pricing, sponsors, and blog
- **Event Details**: Complete event information with schedules
- **Speaker Profiles**: Detailed speaker information with social links
- **Sponsor Showcase**: Categorized sponsor listings
- **Ticket Booking**: Online ticket purchase system
- **Contact Page**: Contact information with map integration
- **Terms & Privacy Pages**: Legal information pages
- **Photo/Video Gallery**: Media galleries
- **Blog Section**: News and articles

### 👤 User Features
- **Registration & Login**: Secure user authentication
- **Profile Management**: Update personal information and password
- **Ticket Purchase**: Buy event tickets online
- **View Tickets**: Access purchased tickets and invoices
- **Messaging**: Communicate with admin

## 🛠️ Technology Stack

- **Framework**: Laravel (PHP)
- **Database**: MySQL
- **Frontend**: Blade Templates, HTML5, CSS3, JavaScript
- **Authentication**: Laravel Auth with Guards
- **File Upload**: Image handling for photos/documents
- **Email**: Laravel Mail with queue support
- **Validation**: Laravel Form Requests

## 📦 Installation

### Prerequisites
- PHP >= 8.0
- Composer
- MySQL >= 5.7
- Node.js & NPM (for asset compilation)

### Setup Instructions

1. **Clone the repository**
```bash
git clone https://github.com/yourusername/event-management-system.git
cd event-management-system
```

2. **Install dependencies**
```bash
composer install
npm install
```

3. **Environment configuration**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configure database in .env**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

5. **Configure mail settings in .env**
```env
MAIL_MAILER=smtp
MAIL_HOST=your_mail_host
MAIL_PORT=587
MAIL_USERNAME=your_email
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="${APP_NAME}"
```

6. **Run migrations**
```bash
php artisan migrate
```

7. **Seed database (optional)**
```bash
php artisan db:seed
```

8. **Create storage symlink**
```bash
php artisan storage:link
```

9. **Compile assets**
```bash
npm run dev
# or for production
npm run build
```

10. **Start the application**
```bash
php artisan serve
```

Visit: `http://localhost:8000`

## 🔐 Default Credentials

### Admin Login
- **URL**: `/admin/login`
- **Email**: admin@example.com
- **Password**: password

*(Change these credentials after first login)*

## 📁 Project Structure

```
app/
├── Http/
│   └── Controllers/
│       ├── Admin/              # Admin panel controllers
│       │   ├── AdminAuthController.php
│       │   ├── AdminDashboardController.php
│       │   ├── AdminSpeakerController.php
│       │   ├── AdminScheduleController.php
│       │   ├── AdminPackageController.php
│       │   ├── AdminTicketController.php
│       │   ├── AdminSponsorController.php
│       │   └── ... (other admin controllers)
│       └── Frontend/           # Frontend controllers
├── Models/                     # Eloquent models
├── Mail/                       # Mail classes
└── Middleware/                 # Custom middleware

database/
├── migrations/                 # Database migrations
└── seeders/                    # Database seeders

public/
└── uploads/                    # Uploaded files

resources/
├── views/
│   ├── admin/                  # Admin panel views
│   └── frontend/               # Frontend views
└── js/
    └── app.js

routes/
├── web.php                     # Web routes
└── api.php                     # API routes (if any)
```

## 🎯 Key Modules

### 1. Speaker Management
- Add/Edit/Delete speakers
- Slug-based URLs
- Biography and social media links
- Photo upload
- Schedule assignment

### 2. Schedule Management
- Multi-day event schedules
- Time-based scheduling
- Location information
- Speaker-Schedule many-to-many relationship
- Item ordering

### 3. Package & Ticket System
- Multiple pricing tiers
- Customizable facilities
- Ticket quantity limits
- Payment status tracking
- Invoice generation
- Expiration date management

### 4. Sponsor System
- Category-based organization
- Logo and featured photo
- Detailed company information
- Social media integration
- Map location

### 5. Messaging System
- Admin-to-attendee messaging
- Email notifications
- Message history

### 6. Gallery Management
- Photo gallery with captions
- Video gallery (YouTube/Vimeo embed)
- Upload validation

## 🔧 Configuration

### Image Upload Settings
- Maximum file size: 2MB
- Allowed formats: JPG, JPEG, PNG, GIF
- Storage location: `public/uploads/`

### Validation Rules
- Unique slug validation for speakers, sponsors, organizers, posts
- Email validation for attendees and speakers
- Phone number uniqueness
- Password confirmation
- Regex patterns for slugs (alpha-dash only)

## 📧 Email Features

- Welcome emails for new attendees
- Password reset functionality
- Newsletter/bulk email to subscribers
- Message notification emails
- Invoice emails

## 🔒 Security Features

- CSRF protection
- Password hashing (bcrypt)
- Token-based password reset
- Email verification
- Guard-based authentication (Admin/User)
- Form validation
- File upload validation

## 🚀 Performance Optimization

- Eager loading for relationships
- Image optimization recommended
- Asset compilation with Vite/Mix
- Query optimization with indexes

## 📱 Responsive Design

The system is built with responsive design principles to work seamlessly on:
- Desktop computers
- Tablets
- Mobile devices

## 🐛 Troubleshooting

### Common Issues

1. **File upload errors**
   - Check `php.ini` upload limits
   - Verify `storage/` folder permissions (755)
   - Ensure symbolic link is created

2. **Email not sending**
   - Verify mail configuration in `.env`
   - Check queue worker if using queues
   - Test with mail log driver first

3. **Images not displaying**
   - Run `php artisan storage:link`
   - Check file permissions

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request





## 🙏 Acknowledgments

- Laravel Framework
- Bootstrap
- FontAwesome Icons
- All contributors



## 🔄 Version History

- **v1.0.0** - Initial release
  - Complete admin panel
  - Frontend features
  - Ticket booking system
  - Speaker and schedule management
  - Sponsor management
  - Gallery system
  - Blog functionality

---

Made with ❤️ using Laravel
