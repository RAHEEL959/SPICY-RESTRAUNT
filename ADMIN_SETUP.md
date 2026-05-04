# SSPICY Restaurant - Admin Dashboard Setup

## 🚀 Quick Start Guide

### Prerequisites
- PHP 8.2 or higher
- Composer
- MySQL
- Node.js & NPM

### Installation Steps

1. **Install Dependencies**
```bash
composer install
npm install
```

2. **Environment Setup**
```bash
# Copy .env file (already exists)
# Update database credentials in .env:
DB_DATABASE=backend
DB_USERNAME=root
DB_PASSWORD=
```

3. **Generate Application Key** (if not already set)
```bash
php artisan key:generate
```

4. **Run Migrations**
```bash
php artisan migrate
```

5. **Seed Database with Sample Data**
```bash
php artisan db:seed
```

6. **Create Storage Link**
```bash
php artisan storage:link
```

7. **Start Development Server**
```bash
php artisan serve
```

8. **Register Your Admin Account**
```
URL: http://localhost:8000/admin/register
Create your account with:
- Name
- Email
- Password
- Confirm Password

Then login at: http://localhost:8000/admin/login
```

---

## 📱 API Endpoints (Mobile App)

### Public Endpoints
- `POST /api/register` - User registration
- `POST /api/login` - User login
- `POST /api/send-otp` - Send OTP
- `POST /api/verify-otp` - Verify OTP
- `POST /api/reset-password` - Reset password
- `GET /api/menu` - Get menu items
- `GET /api/menu/search?q=burger` - Search products
- `GET /api/menu/{id}` - Get product details

### Protected Endpoints (Requires Token)
- `GET /api/profile` - Get user profile
- `POST /api/profile/update` - Update profile
- `GET /api/profile/history` - Order history
- `GET /api/profile/favourites` - Get favourites
- `POST /api/profile/favourites/toggle` - Toggle favourite
- `POST /api/orders` - Place order
- `GET /api/orders/{id}/track` - Track order
- `GET /api/branches` - Get branches
- `POST /api/reservations/available-tables` - Check availability
- `POST /api/reservations` - Make reservation
- `GET /api/my-reservations` - Get user reservations

---

## 🎨 Admin Dashboard Features

### ✅ Implemented Features

1. **Dashboard**
   - Real-time statistics
   - Revenue charts (last 7 days)
   - Order type distribution
   - Popular products
   - Recent orders
   - Quick stats

2. **Orders Management**
   - View all orders
   - Filter by status, type
   - Search orders
   - Update order status
   - View order details
   - Track delivery/takeaway

3. **Products Management**
   - Add/Edit/Delete products
   - Upload product images
   - Set pricing
   - Nutritional information
   - Mark as popular
   - Category assignment

4. **Categories Management**
   - Add/Edit/Delete categories
   - Upload category images
   - View product count

5. **Branches Management**
   - Add/Edit/Delete branches
   - Upload branch images
   - Manage tables per branch
   - Table types (Regular, VIP, Outdoor)

6. **Reservations Management**
   - View all reservations
   - Filter by status, date
   - Update reservation status
   - View customer details

7. **Customers Management**
   - View all customers
   - Search customers
   - View customer profile
   - Order history
   - Reservation history
   - Customer reviews

8. **Reviews Management**
   - View all reviews
   - Filter by rating
   - Delete reviews
   - View product and customer info

---

## 🎯 Getting Started

### First Time Setup
1. Visit: http://localhost:8000/admin/register
2. Create your admin account
3. Login and start managing your restaurant

### Sample Customer Account (for API testing)
```
Email: customer@example.com
Password: password
```

---

## 📊 Sample Data Included

- 1 Customer user (for API testing)
- 5 Categories (Burgers, Pizza, Pasta, Desserts, Beverages)
- 7 Sample products
- 2 Branches (Downtown, Mall)
- 10 Tables per branch

**Note:** Admin users are NOT pre-created. Register your admin account at `/admin/register`

---

## 🛠️ Technology Stack

### Backend
- Laravel 12
- PHP 8.2+
- MySQL
- Laravel Sanctum (API Authentication)

### Frontend (Admin Dashboard)
- Tailwind CSS
- Alpine.js
- Chart.js
- Font Awesome Icons

---

## 📁 Project Structure

```
app/
├── Http/Controllers/
│   ├── Admin/          # Admin dashboard controllers
│   └── Api/            # API controllers for mobile app
├── Models/             # Eloquent models
resources/
├── views/
│   └── admin/          # Admin dashboard views
routes/
├── api.php             # API routes
└── web.php             # Web routes (admin)
```

---

## 🔐 Security Notes

- Change default passwords in production
- Update APP_KEY in .env
- Configure proper CORS settings
- Set up SSL/HTTPS in production
- Implement rate limiting for API
- Add proper validation and sanitization

---

## 📝 Additional Notes

### Image Uploads
- Products: stored in `storage/app/public/products/`
- Categories: stored in `storage/app/public/categories/`
- Branches: stored in `storage/app/public/branches/`
- Profiles: stored in `storage/app/public/profiles/`

### Order Statuses
- pending
- preparing
- ready
- completed
- cancelled

### Reservation Statuses
- pending
- confirmed
- completed
- cancelled

---

## 🐛 Troubleshooting

### Storage Link Issue
```bash
php artisan storage:link
```

### Permission Issues (Linux/Mac)
```bash
chmod -R 775 storage bootstrap/cache
```

### Clear Cache
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

---

## 📞 Support

For issues or questions, please check the Laravel documentation:
- https://laravel.com/docs

---

**Enjoy your SSPICY Restaurant Management System! 🌶️🍔**
