# 🚀 QUICK START - SSPICY Restaurant Admin

## ⚡ 3-Minute Setup

### Step 1: Database Setup
```bash
# Make sure MySQL is running
# Database 'backend' should already exist (check your .env)
```

### Step 2: Run These Commands
```bash
# Install dependencies (if not done)
composer install

# Run migrations
php artisan migrate

# Seed sample data
php artisan db:seed

# Create storage link
php artisan storage:link

# Start server
php artisan serve
```

### Step 3: Register Your Admin Account
```
1. Go to: http://localhost:8000/admin/register
2. Fill in your details:
   - Name
   - Email
   - Password (min 6 characters)
   - Confirm Password
3. Click "Create Account"
4. You'll be automatically logged in!
```

---

## 🎯 What You'll See

### Dashboard
- 📊 Statistics cards showing orders, revenue, reservations
- 📈 Revenue chart for last 7 days
- 🥧 Order type distribution chart
- 🔥 Top 5 popular products
- 📝 Recent orders

### Sample Data Included
- ✅ 1 Customer user (customer@example.com) - for API testing
- ✅ 5 Categories
- ✅ 7 Products
- ✅ 2 Branches
- ✅ 20 Tables (10 per branch)

**Note:** No admin user is pre-created. You need to register your own admin account first!

---

## 📱 Test the API (Optional)

### Using Postman or any API client:

**Register a new user:**
```
POST http://localhost:8000/api/register
Body (form-data):
- name: Test User
- email: test@example.com
- password: password
- password_confirmation: password
- mobile: 1234567890
```

**Login:**
```
POST http://localhost:8000/api/login
Body (form-data):
- email: customer@example.com
- password: password

Response will include a token - use it for protected routes
```

**Get Menu:**
```
GET http://localhost:8000/api/menu
```

---

## 🎨 Admin Features to Explore

1. **Dashboard** - `/admin/dashboard`
   - View all statistics and charts

2. **Orders** - `/admin/orders`
   - Create test orders via API first
   - Then manage them here

3. **Products** - `/admin/products`
   - Add new menu items
   - Upload images
   - Set prices

4. **Categories** - `/admin/categories`
   - Organize your menu

5. **Branches** - `/admin/branches`
   - Add restaurant locations
   - Manage tables

6. **Reservations** - `/admin/reservations`
   - View and manage bookings

7. **Customers** - `/admin/customers`
   - View customer profiles
   - See their order history

8. **Reviews** - `/admin/reviews`
   - Manage customer feedback

---

## 🔧 Common Issues

### "Storage link already exists"
```bash
# It's okay, link is already created
```

### "Class not found"
```bash
composer dump-autoload
```

### "Permission denied" (Linux/Mac)
```bash
chmod -R 775 storage bootstrap/cache
```

### Images not showing
```bash
php artisan storage:link
# Make sure to upload images through the admin panel
```

---

## 💡 Tips

1. **Upload Images**: When adding products/categories/branches, upload images for better visuals
2. **Test Orders**: Use the API to create orders, then manage them in admin
3. **Status Updates**: Click on status dropdowns to change order/reservation status
4. **Search & Filter**: Use the filter options to find specific items
5. **Responsive**: Try the dashboard on mobile - it's fully responsive!

---

## 🎉 You're All Set!

Your admin dashboard is now running. Start by:
1. Adding some products with images
2. Creating categories
3. Setting up branches
4. Testing the API to create orders
5. Managing everything from the beautiful dashboard

**Enjoy managing your SSPICY Restaurant! 🌶️**

---

## 📞 Need Help?

Check these files:
- `ADMIN_SETUP.md` - Detailed setup instructions
- `PROJECT_SUMMARY.md` - Complete feature list
- `README.md` - Laravel documentation

**Happy Cooking! 👨‍🍳🔥**
