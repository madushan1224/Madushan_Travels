# Madushan Travels - Laravel Web Application

A complete Laravel-based travel and transportation website featuring vehicle rentals, bus booking system, and customer management.

## Features

### 🚗 Vehicle Rental System
- **Vehicle Management**: Add, edit, and manage different types of vehicles (cars, vans, buses, SUVs)
- **Vehicle Categories**: Luxury, semi-luxury, and normal categories
- **Image Gallery**: High-quality vehicle images with detailed specifications
- **Availability Tracking**: Real-time vehicle availability status
- **Pricing Management**: Dynamic pricing per day for each vehicle

### 🚌 Bus Booking System
- **Route Management**: Multiple highway bus routes across Sri Lanka
- **Real-time Seat Availability**: Dynamic seat checking based on date and route
- **Online Payment**: Integrated payment processing with card validation
- **Booking Confirmation**: Unique booking references and confirmation receipts
- **Schedule Management**: Departure/arrival times and frequency tracking

### 📞 Contact Management
- **Contact Form**: Customer inquiry submission with validation
- **Admin Dashboard**: Manage and respond to customer messages
- **Status Tracking**: Mark messages as read/replied
- **Email Integration**: Direct email responses from admin panel

### 🔐 Authentication & Admin Panel
- **User Authentication**: Secure login/logout system using Laravel Breeze
- **Admin Dashboard**: Comprehensive overview with statistics
- **Protected Routes**: Admin-only access to management features
- **User Management**: Profile management and settings

### 🎨 Modern UI/UX
- **Responsive Design**: Mobile-first Bootstrap 5 implementation
- **Beautiful Animations**: Smooth transitions and hover effects
- **Professional Styling**: Custom CSS with gradient backgrounds
- **Interactive Elements**: Dynamic forms and real-time updates

## Technology Stack

- **Backend**: Laravel 11.x
- **Frontend**: Bootstrap 5.3.3, Custom CSS
- **Database**: SQLite (default) / MySQL
- **Authentication**: Laravel Breeze
- **Image Handling**: Local file storage
- **Validation**: Laravel Form Requests

## Installation & Setup

### Prerequisites
- PHP 8.2 or higher
- Composer
- SQLite or MySQL database

### Step 1: Clone and Install
```bash
cd madushan-travels
composer install
```

### Step 2: Environment Configuration
```bash
cp .env.example .env
php artisan key:generate
```

### Step 3: Database Setup
```bash
# Create database tables
php artisan migrate

# Seed with sample data
php artisan db:seed
```

### Step 4: Start Development Server
```bash
php artisan serve
```

Visit `http://localhost:8000` to view the application.

## Default Data

The application comes pre-seeded with:

### Vehicles
- **Vans**: Toyota KDH, Toyota Dolphine, Nissan Caravan
- **Buses**: Luxury Bus, Toyota Coaster, Mitsubishi Fuso
- **SUVs**: Toyota Prado, Mitsubishi Outlander, Honda Vezel
- **Cars**: BMW 318i, Toyota Prius, Suzuki Alto

### Bus Routes
- 10 pre-configured routes covering major Sri Lankan cities
- Routes include: Colombo-Galle, Colombo-Matara, Colombo-Kandy, etc.
- Different pricing and schedules for each route

### Admin User
- **Email**: admin@madushantravels.lk
- **Password**: Use Laravel Breeze registration to create admin account

## Key Features Walkthrough

### 1. Home Page (`/`)
- Company vision and mission
- Service overview cards
- Featured vehicles display
- Responsive hero section with image slideshow

### 2. Vehicle Rental (`/vehicles`)
- Browse vehicles by category
- Detailed vehicle specifications
- Pricing information
- Contact for booking

### 3. Bus Booking (`/bookings`)
- View all available routes
- Select travel date
- Real-time seat availability
- Secure payment processing
- Booking confirmation

### 4. Contact System (`/contact`)
- Customer inquiry form
- Company contact information
- Admin message management

### 5. Admin Dashboard (`/dashboard`)
- Business statistics overview
- Quick action buttons
- Recent bookings and messages
- Vehicle and contact management

## Support & Maintenance

For support or customization requests:
- **Email**: info@madushantravels.lk
- **Phone**: +94 71 350 6062
- **Address**: Veyangoda, Western Province, Sri Lanka

## License

This project is proprietary software developed for Madushan Travels.

---

**Developed with ❤️ for Madushan Travels**