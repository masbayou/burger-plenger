# Database Setup Burger Plenger

## ✅ Setup Status: SELESAI

### 📊 Database Information
- **Database Name**: `burger_plenger`
- **Connection**: MySQL (via Laragon)
- **Host**: 127.0.0.1:3306
- **Username**: root
- **Password**: *(kosong)*

### 🗄️ Tables Structure

#### 1. **users** (Default Laravel)
- `id` - Primary key
- `name` - User name
- `email` - User email (unique)
- `password` - Hashed password
- `email_verified_at` - Email verification timestamp
- `remember_token` - "Remember me" token
- `timestamps` - Created at & Updated at

#### 2. **menu_items** (Burger Menu)
- `id` - Primary key
- `name` - Menu item name
- `description` - Item description
- `price` - Price (decimal)
- `image_url` - Image URL
- `category` - burger, side, drink, promo
- `is_available` - Availability status
- `is_featured` - Featured item flag
- `sort_order` - Display order
- `timestamps`

#### 3. **orders** (Customer Orders)
- `id` - Primary key
- `user_id` - Foreign key to users (nullable)
- `customer_name` - Customer name
- `customer_email` - Customer email
- `customer_phone` - Customer phone
- `delivery_address` - Delivery address
- `status` - pending, processing, completed, cancelled
- `total_amount` - Order total
- `notes` - Special notes
- `timestamps`

#### 4. **order_items** (Order Details)
- `id` - Primary key
- `order_id` - Foreign key to orders
- `menu_item_id` - Foreign key to menu_items
- `quantity` - Item quantity
- `price` - Price at order time
- `subtotal` - Item subtotal
- `special_instructions` - Special instructions
- `timestamps`

#### 5. **cache** (Laravel Cache)
- Standard Laravel cache table

#### 6. **jobs** (Queue Jobs)
- Standard Laravel jobs table

### 👤 Test Account
**Email:** `admin@burger.com`
**Password:** `admin123`

### 📦 Sample Data
Menu items yang sudah di-seed:
1. **Juragan Cheese** - Rp 25.000 (Burger)
2. **Bangor Nugget** - Rp 18.000 (Burger)
3. **Sausage Grill** - Rp 15.000 (Burger)
4. **Bangor Fries** - Rp 12.000 (Side)
5. **Spicy Lava Series** - Rp 35.000 (Promo)
6. **Bangor Fest** - Rp 42.000 (Promo)

### 🔧 How to Access Database

#### Via phpMyAdmin:
1. Buka browser: `http://localhost/phpmyadmin`
2. Pilih database: `burger_plenger`
3. Explore tables & data

#### Via MySQL Console:
```bash
# Di Laragon terminal
mysql -u root
USE burger_plenger;
SHOW TABLES;
SELECT * FROM menu_items;
SELECT * FROM users;
```

#### Via Laravel Tinker:
```bash
php artisan tinker

// View all menu items
App\Models\MenuItem::all();

// View featured items
App\Models\MenuItem::where('is_featured', true)->get();

// View users
App\Models\User::all();

// Create new menu item
App\Models\MenuItem::create([
    'name' => 'New Burger',
    'description' => 'Delicious burger',
    'price' => 20000,
    'image_url' => 'https://example.com/image.jpg',
    'category' => 'burger',
    'is_available' => true,
    'is_featured' => false,
    'sort_order' => 10
]);
```

### 🔄 Maintenance Commands

#### Reset Database:
```bash
# Hapus semua data dan rerun migration + seeder
php artisan migrate:fresh --seed
```

#### Run Migrations:
```bash
php artisan migrate
```

#### Rollback Last Migration:
```bash
php artisan migrate:rollback
```

#### Check Migration Status:
```bash
php artisan migrate:status
```

### 📝 Next Steps

1. **Authentication System**
   - Setup Laravel Breeze untuk autentikasi lengkap
   - Implementasi registration, login, logout
   - Password reset functionality

2. **Admin Panel**
   - Buat admin dashboard untuk manage menu
   - Order management system
   - Sales reporting

3. **Order System**
   - Implementasi shopping cart
   - Order processing workflow
   - Payment integration

4. **API Development**
   - RESTful API untuk mobile app
   - API authentication (Sanctum/Passport)

### 🚀 Quick Start

```bash
# 1. Start Laragon (Apache + MySQL)

# 2. Run development server
php artisan serve

# 3. Access application
# Browser: http://127.0.0.1:8000
# Login: http://127.0.0.1:8000/login

# 4. Test login dengan:
# Email: admin@burger.com
# Password: admin123
```

### 📞 Troubleshooting

#### Database Connection Error:
1. Pastikan Laragon sudah running
2. Cek MySQL sudah start di Laragon
3. Verify database credentials di `.env`
4. Test connection: `php artisan db:show`

#### Migration Issues:
```bash
# Check migration status
php artisan migrate:status

# Rollback & rerun
php artisan migrate:rollback
php artisan migrate
```

#### Seeding Issues:
```bash
# Clear & rerun seeder
php artisan db:seed --class=MenuItemSeeder --force
```

---
**Created:** 2026-03-09
**Laravel Version:** 12.x
**Database:** MySQL (via Laragon)
