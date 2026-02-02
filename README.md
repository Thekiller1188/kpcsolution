# KPC Solution

A modern, full-featured e-commerce platform built with Laravel and Vue.js, specialized for PC components and gaming peripherals.

![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?style=flat&logo=laravel&logoColor=white)
![Vue.js](https://img.shields.io/badge/Vue.js-3-4FC08D?style=flat&logo=vue.js&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=flat&logo=php&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/TailwindCSS-3-38B2AC?style=flat&logo=tailwind-css&logoColor=white)

## ✨ Features

### 🎨 Dynamic Homepage Builder
- **Flexible Section System**: Create custom homepages with multiple section types (Hero Slider, Product Grid, Category Grid, Product List, Featured Banners)
- **Drag & Drop Ordering**: Easily reorder sections via admin panel
- **Rich Text Editor**: Full WYSIWYG editor for content creation
- **Custom Category Selection**: Choose specific categories for each section or display all

### 🛒 Product Management
- **Multi-Image Uploads**: Support for multiple product images with gallery view
- **Category Hierarchy**: Parent/child category relationships
- **Product Variants**: Track stock, pricing, and specifications
- **Featured & Exclusive Tags**: Highlight special products
- **Related Products**: Automatic similar product suggestions
- **Bundled Products**: Create product bundles with discounts

### 💳 Order & Customer Management
- **Order Tracking**: Complete order lifecycle management
- **User Dashboard**: Customer account with order history
- **Admin Panel**: Comprehensive admin interface for managing all resources
- **Search Functionality**: Global search across products, categories, orders, users, and promotions

### 🎯 Marketing Features
- **Promotion System**: Create time-based promotions with percentage or fixed discounts
- **Wishlist**: Save products for later
- **Product Reviews**: 5-star rating system with verified buyer badges
- **Coupon Codes**: Flexible discount code system

### 🎨 User Experience
- **Responsive Design**: Mobile-first approach with Tailwind CSS
- **Shopping Cart**: Persistent cart with Pinia state management
- **Image Zoom**: Interactive product image viewing
- **Swiper Integration**: Touch-friendly carousels and sliders

---

## 🚀 Tech Stack

**Backend**
- Laravel 11
- PHP 8.3+
- SQLite (easily configurable to MySQL/PostgreSQL)
- Inertia.js for SPA-like experience

**Frontend**
- Vue 3 (Composition API)
- Inertia.js
- Tailwind CSS 3
- Pinia (State Management)
- Swiper (Carousels)
- VueUse (Composables)

**Development Tools**
- Vite (Build tool)
- Concurrently (Multi-command execution)
- Axios (HTTP client)

---

## 📦 Installation

### Prerequisites
- PHP 8.3 or higher
- Composer
- Node.js 18+ and npm
- SQLite (or MySQL/PostgreSQL if preferred)

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd kpc-solution
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install JavaScript dependencies**
   ```bash
   npm install
   ```

4. **Environment Configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database Setup**
   ```bash
   # Create SQLite database
   touch database/database.sqlite
   
   # Run migrations
   php artisan migrate
   
   # Seed demo data (optional)
   php artisan db:seed
   ```

6. **Build Frontend Assets**
   ```bash
   npm run build
   ```

7. **Start Development Server**
   ```bash
   php artisan serve
   ```

   Visit `http://localhost:8000` in your browser.

---

## 🔧 Configuration

### Environment Variables

Key variables in your `.env` file:

```bash
APP_NAME="KPC Solution"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

# Database (SQLite by default)
DB_CONNECTION=sqlite

# Mail Configuration
MAIL_MAILER=log
MAIL_FROM_ADDRESS="contact@kpcsolution.dz"
MAIL_FROM_NAME="${APP_NAME}"

# Session & Cache
SESSION_DRIVER=database
CACHE_STORE=database
```

### Switching to MySQL/PostgreSQL

Update your `.env`:

```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kpc_solution
DB_USERNAME=root
DB_PASSWORD=your_password
```

---

## 📁 Project Structure

```
├── app/
│   ├── Http/Controllers/     # All application controllers
│   ├── Models/               # Eloquent models
│   └── Middleware/           # Custom middleware (e.g., AdminMiddleware)
├── database/
│   ├── migrations/           # Database schema
│   └── seeders/              # Demo data seeders
├── resources/
│   ├── js/
│   │   ├── Components/       # Vue components
│   │   ├── Layouts/          # Layout components (Admin, Guest, User)
│   │   ├── Pages/            # Inertia pages
│   │   └── Stores/           # Pinia stores (Cart, Wishlist)
│   └── views/                # Blade templates
├── routes/
│   ├── web.php               # Web routes
│   └── api.php               # API routes
└── public/                   # Public assets
```

---

## 🎯 Usage

### Admin Panel

1. **Access Admin Dashboard**
   - Navigate to `/admin/dashboard`
   - Login with admin credentials (created via seeder or manual user creation with `is_admin = true`)

2. **Manage Products**
   - Create/Edit/Delete products
   - Upload multiple images
   - Set categories, pricing, and stock
   - Mark as featured or exclusive

3. **Homepage Builder**
   - Go to `/admin/homepage`
   - Add sections (Hero, Product Grid, Category Grid, etc.)
   - Drag to reorder sections
   - Configure each section's settings

4. **Manage Orders**
   - View all orders at `/admin/orders`
   - Update order status
   - View customer details

### Customer Interface

1. **Browse Products**
   - Filter by category
   - Search products
   - View product details with image gallery

2. **Shopping**
   - Add to cart
   - Save to wishlist
   - Apply coupon codes
   - Complete checkout

3. **Account Dashboard**
   - View order history
   - Manage profile
   - Track shipments

---

## 🖼️ Screenshots

_Coming soon - add your demo screenshots here_

---

## 🛡️ Security

- **Admin Middleware**: Protects all admin routes
- **CSRF Protection**: Laravel's built-in CSRF for all forms
- **Password Hashing**: Bcrypt with configurable rounds
- **SQL Injection Prevention**: Eloquent ORM with parameter binding

---

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

---

## 📝 License

This project is open-sourced software licensed under the [MIT license](LICENSE).

---

## 🙏 Acknowledgments

- Built with [Laravel](https://laravel.com)
- UI powered by [Tailwind CSS](https://tailwindcss.com)
- State management with [Pinia](https://pinia.vuejs.org)
- SPA functionality via [Inertia.js](https://inertiajs.com)
