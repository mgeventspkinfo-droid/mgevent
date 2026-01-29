# MG EVENTS - Laravel Website Implementation Plan

## 🏗️ PROJECT STRUCTURE

### **Technology Stack**
- **Backend**: Laravel 12 (PHP 8.4)
- **Frontend**: Blade Templates + Alpine.js + Tailwind CSS
- **Database**: MySQL (via WAMP)
- **Additional**: 
  - Laravel Breeze (Authentication)
  - Spatie Media Library (Image management)
  - Laravel SEO (Meta tags & sitemap)
  - Laravel Analytics (Google Analytics integration)

---

## 📁 DATABASE SCHEMA

### **Core Tables:**

#### **1. services**
```sql
- id
- name (Corporate Events, Wedding Planning, etc.)
- slug
- description
- short_description
- icon
- image
- features (JSON)
- is_active
- sort_order
- meta_title
- meta_description
- meta_keywords
- created_at
- updated_at
```

#### **2. packages**
```sql
- id
- service_id (FK)
- name (Bronze, Silver, Gold, Platinum)
- slug
- price
- description
- features (JSON)
- is_popular
- is_active
- sort_order
- created_at
- updated_at
```

#### **3. portfolio_items**
```sql
- id
- title
- slug
- service_id (FK)
- city_id (FK)
- event_date
- client_name
- description
- featured_image
- is_featured
- views_count
- meta_title
- meta_description
- created_at
- updated_at
```

#### **4. portfolio_images**
```sql
- id
- portfolio_item_id (FK)
- image_path
- caption
- sort_order
- created_at
- updated_at
```

#### **5. testimonials**
```sql
- id
- client_name
- client_position
- client_company
- client_image
- service_id (FK)
- rating (1-5)
- content
- event_type
- event_date
- is_featured
- is_approved
- created_at
- updated_at
```

#### **6. blog_posts**
```sql
- id
- title
- slug
- author_id (FK to users)
- category_id (FK)
- featured_image
- excerpt
- content
- is_published
- published_at
- views_count
- reading_time
- meta_title
- meta_description
- meta_keywords
- created_at
- updated_at
```

#### **7. blog_categories**
```sql
- id
- name
- slug
- description
- parent_id (FK - for subcategories)
- sort_order
- created_at
- updated_at
```

#### **8. cities**
```sql
- id
- name (Karachi, Lahore, Islamabad)
- slug
- description
- image
- office_address
- office_phone
- office_email
- latitude
- longitude
- is_active
- meta_title
- meta_description
- created_at
- updated_at
```

#### **9. quote_requests**
```sql
- id
- name
- email
- phone
- service_id (FK)
- city_id (FK)
- event_type
- event_date
- guest_count
- budget_range
- venue_needed (boolean)
- message
- status (pending, contacted, quoted, converted, rejected)
- assigned_to (FK to users)
- created_at
- updated_at
```

#### **10. bookings**
```sql
- id
- quote_request_id (FK)
- user_id (FK - client)
- service_id (FK)
- package_id (FK)
- event_date
- event_time
- venue
- guest_count
- total_amount
- advance_paid
- balance_amount
- status (confirmed, in_progress, completed, cancelled)
- special_requirements (TEXT)
- created_at
- updated_at
```

#### **11. team_members**
```sql
- id
- name
- position
- bio
- image
- email
- phone
- city_id (FK)
- social_links (JSON)
- sort_order
- is_active
- created_at
- updated_at
```

#### **12. faqs**
```sql
- id
- question
- answer
- service_id (FK - nullable)
- category
- sort_order
- is_active
- created_at
- updated_at
```

#### **13. settings**
```sql
- id
- key
- value (TEXT)
- type (text, textarea, image, json)
- group (general, seo, social, contact)
- created_at
- updated_at
```

#### **14. seo_pages**
```sql
- id
- page_type (home, about, contact, service, blog, etc.)
- page_id (nullable - for dynamic pages)
- meta_title
- meta_description
- meta_keywords
- og_title
- og_description
- og_image
- schema_markup (JSON)
- created_at
- updated_at
```

---

## 🎨 FRONTEND PAGES & ROUTES

### **Public Routes:**

#### **Main Pages:**
```php
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
```

#### **Services:**
```php
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');
```

#### **Portfolio:**
```php
Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/portfolio/{slug}', [PortfolioController::class, 'show'])->name('portfolio.show');
```

#### **Blog:**
```php
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/category/{slug}', [BlogController::class, 'category'])->name('blog.category');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
```

#### **Cities:**
```php
Route::get('/cities/{slug}', [CityController::class, 'show'])->name('cities.show');
```

#### **Quote & Booking:**
```php
Route::get('/get-quote', [QuoteController::class, 'create'])->name('quote.create');
Route::post('/get-quote', [QuoteController::class, 'store'])->name('quote.store');
```

#### **Other:**
```php
Route::get('/testimonials', [TestimonialController::class, 'index'])->name('testimonials');
Route::get('/team', [TeamController::class, 'index'])->name('team');
Route::get('/faqs', [FaqController::class, 'index'])->name('faqs');
```

### **Admin Routes (Protected):**
```php
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Services Management
    Route::resource('services', ServiceController::class);
    Route::resource('packages', PackageController::class);
    
    // Portfolio Management
    Route::resource('portfolio', PortfolioController::class);
    
    // Blog Management
    Route::resource('blog', BlogPostController::class);
    Route::resource('blog-categories', BlogCategoryController::class);
    
    // Quote & Booking Management
    Route::resource('quotes', QuoteRequestController::class);
    Route::resource('bookings', BookingController::class);
    
    // Content Management
    Route::resource('testimonials', TestimonialController::class);
    Route::resource('team', TeamMemberController::class);
    Route::resource('faqs', FaqController::class);
    
    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
    
    // SEO Management
    Route::resource('seo', SeoController::class);
});
```

---

## 🎯 KEY FEATURES TO IMPLEMENT

### **1. Homepage Components:**
- [ ] Hero section with video/image background
- [ ] Services overview cards
- [ ] Statistics counter (animated)
- [ ] Featured portfolio gallery
- [ ] Client testimonials carousel
- [ ] Recent blog posts
- [ ] Call-to-action sections
- [ ] Trust badges/certifications
- [ ] Instagram feed integration

### **2. Service Pages:**
- [ ] Service details with rich content
- [ ] Package comparison table
- [ ] Related portfolio items
- [ ] FAQ accordion
- [ ] Quote request form
- [ ] Related blog posts
- [ ] Testimonials specific to service

### **3. Portfolio/Gallery:**
- [ ] Filterable gallery (by service, city, date)
- [ ] Lightbox for images
- [ ] Before/after slider
- [ ] Video integration
- [ ] Social share buttons
- [ ] Related projects
- [ ] Client testimonial per project

### **4. Blog System:**
- [ ] Category filtering
- [ ] Search functionality
- [ ] Related posts
- [ ] Social sharing
- [ ] Reading time calculator
- [ ] Author bio
- [ ] Comments (optional)
- [ ] Newsletter signup

### **5. Quote Calculator:**
- [ ] Multi-step form
- [ ] Service selection
- [ ] Guest count slider
- [ ] Budget range selector
- [ ] Date picker
- [ ] Venue requirement toggle
- [ ] Instant price estimate
- [ ] Lead capture

### **6. Contact System:**
- [ ] Multi-city office information
- [ ] Google Maps integration
- [ ] Contact form with validation
- [ ] WhatsApp click-to-chat
- [ ] Social media links
- [ ] Business hours display

### **7. Admin Dashboard:**
- [ ] Analytics overview
- [ ] Recent quotes/bookings
- [ ] Revenue charts
- [ ] Quick actions
- [ ] Pending approvals
- [ ] Website statistics

### **8. SEO Features:**
- [ ] Dynamic meta tags
- [ ] XML sitemap generation
- [ ] Robots.txt management
- [ ] Schema markup (Organization, LocalBusiness, Event)
- [ ] Open Graph tags
- [ ] Twitter Card tags
- [ ] Breadcrumbs
- [ ] Canonical URLs
- [ ] Image optimization
- [ ] Lazy loading

---

## 🎨 DESIGN SYSTEM

### **Color Palette:**
```css
:root {
  /* Primary Colors */
  --primary-900: #1e1b4b; /* Deep Indigo */
  --primary-700: #4338ca;
  --primary-500: #6366f1;
  --primary-300: #a5b4fc;
  
  /* Secondary Colors */
  --secondary-900: #78350f; /* Amber/Gold */
  --secondary-700: #b45309;
  --secondary-500: #f59e0b;
  --secondary-300: #fcd34d;
  
  /* Accent Colors */
  --accent-700: #be123c; /* Rose */
  --accent-500: #f43f5e;
  --accent-300: #fda4af;
  
  /* Neutrals */
  --gray-900: #111827;
  --gray-700: #374151;
  --gray-500: #6b7280;
  --gray-300: #d1d5db;
  --gray-100: #f3f4f6;
  
  /* Semantic Colors */
  --success: #10b981;
  --warning: #f59e0b;
  --error: #ef4444;
  --info: #3b82f6;
}
```

### **Typography:**
```css
/* Import Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap');

/* Font Families */
--font-heading: 'Playfair Display', serif;
--font-body: 'Inter', sans-serif;

/* Font Sizes */
--text-xs: 0.75rem;    /* 12px */
--text-sm: 0.875rem;   /* 14px */
--text-base: 1rem;     /* 16px */
--text-lg: 1.125rem;   /* 18px */
--text-xl: 1.25rem;    /* 20px */
--text-2xl: 1.5rem;    /* 24px */
--text-3xl: 1.875rem;  /* 30px */
--text-4xl: 2.25rem;   /* 36px */
--text-5xl: 3rem;      /* 48px */
--text-6xl: 3.75rem;   /* 60px */
```

### **Spacing System:**
```css
--space-1: 0.25rem;  /* 4px */
--space-2: 0.5rem;   /* 8px */
--space-3: 0.75rem;  /* 12px */
--space-4: 1rem;     /* 16px */
--space-6: 1.5rem;   /* 24px */
--space-8: 2rem;     /* 32px */
--space-12: 3rem;    /* 48px */
--space-16: 4rem;    /* 64px */
--space-24: 6rem;    /* 96px */
```

### **Border Radius:**
```css
--radius-sm: 0.25rem;   /* 4px */
--radius-md: 0.5rem;    /* 8px */
--radius-lg: 1rem;      /* 16px */
--radius-xl: 1.5rem;    /* 24px */
--radius-full: 9999px;
```

### **Shadows:**
```css
--shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
--shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
--shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
--shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1);
--shadow-2xl: 0 25px 50px -12px rgb(0 0 0 / 0.25);
```

---

## 📦 REQUIRED LARAVEL PACKAGES

```bash
# Authentication
composer require laravel/breeze

# Media Management
composer require spatie/laravel-medialibrary

# SEO
composer require artesaos/seotools

# Sitemap
composer require spatie/laravel-sitemap

# Analytics
composer require spatie/laravel-analytics

# Sluggable
composer require cviebrock/eloquent-sluggable

# Image Optimization
composer require spatie/image-optimizer

# Backup
composer require spatie/laravel-backup

# Activity Log
composer require spatie/laravel-activitylog

# Permission Management
composer require spatie/laravel-permission
```

---

## 🚀 DEVELOPMENT PHASES

### **Phase 1: Setup & Foundation (Week 1)**
**Days 1-2:**
- [ ] Install Laravel Breeze for authentication
- [ ] Set up database and run migrations
- [ ] Install required packages
- [ ] Configure environment variables

**Days 3-5:**
- [ ] Create database migrations for all tables
- [ ] Create models with relationships
- [ ] Set up seeders with dummy data
- [ ] Configure media library

**Days 6-7:**
- [ ] Set up admin layout
- [ ] Create basic admin dashboard
- [ ] Implement authentication views

---

### **Phase 2: Admin Panel (Week 2)**
**Days 1-3:**
- [ ] Services CRUD
- [ ] Packages CRUD
- [ ] Portfolio CRUD with image upload
- [ ] Cities management

**Days 4-5:**
- [ ] Blog posts CRUD
- [ ] Blog categories CRUD
- [ ] Testimonials management
- [ ] Team members management

**Days 6-7:**
- [ ] Quote requests management
- [ ] Bookings management
- [ ] FAQs management
- [ ] Settings page

---

### **Phase 3: Frontend Design (Week 3)**
**Days 1-2:**
- [ ] Create main layout with header/footer
- [ ] Implement design system (colors, typography)
- [ ] Create reusable components (buttons, cards, forms)

**Days 3-4:**
- [ ] Homepage design and implementation
- [ ] Hero section with animations
- [ ] Services section
- [ ] Statistics counter
- [ ] Testimonials carousel

**Days 5-7:**
- [ ] About page
- [ ] Contact page with maps
- [ ] Team page
- [ ] FAQ page

---

### **Phase 4: Service & Portfolio Pages (Week 4)**
**Days 1-3:**
- [ ] Services listing page
- [ ] Service detail page
- [ ] Package comparison component
- [ ] Quote form integration

**Days 4-7:**
- [ ] Portfolio listing with filters
- [ ] Portfolio detail page
- [ ] Lightbox gallery
- [ ] Video integration
- [ ] Social sharing

---

### **Phase 5: Blog System (Week 5)**
**Days 1-3:**
- [ ] Blog listing page
- [ ] Category pages
- [ ] Blog detail page
- [ ] Related posts component
- [ ] Search functionality

**Days 4-5:**
- [ ] Author bio component
- [ ] Social sharing buttons
- [ ] Reading time calculator
- [ ] Newsletter signup form

**Days 6-7:**
- [ ] Blog sidebar widgets
- [ ] Popular posts
- [ ] Recent posts
- [ ] Category navigation

---

### **Phase 6: Quote & Booking System (Week 6)**
**Days 1-3:**
- [ ] Multi-step quote form
- [ ] Form validation
- [ ] Price calculator logic
- [ ] Email notifications

**Days 4-5:**
- [ ] Quote request confirmation page
- [ ] Admin quote management
- [ ] Quote status updates
- [ ] Quote to booking conversion

**Days 6-7:**
- [ ] Booking management
- [ ] Payment integration (optional)
- [ ] Booking confirmation emails
- [ ] Client booking dashboard (optional)

---

### **Phase 7: SEO Optimization (Week 7)**
**Days 1-2:**
- [ ] Install and configure SEO packages
- [ ] Implement dynamic meta tags
- [ ] Add Open Graph tags
- [ ] Add Twitter Card tags

**Days 3-4:**
- [ ] Implement schema markup
- [ ] Generate XML sitemap
- [ ] Create robots.txt
- [ ] Add canonical URLs
- [ ] Implement breadcrumbs

**Days 5-7:**
- [ ] Image optimization
- [ ] Lazy loading implementation
- [ ] Page speed optimization
- [ ] Mobile responsiveness testing
- [ ] SEO audit and fixes

---

### **Phase 8: Testing & Launch (Week 8)**
**Days 1-3:**
- [ ] Cross-browser testing
- [ ] Mobile device testing
- [ ] Form testing
- [ ] Link checking
- [ ] Performance testing

**Days 4-5:**
- [ ] Content population
- [ ] Image optimization
- [ ] Final SEO checks
- [ ] Google Analytics setup
- [ ] Google Search Console setup

**Days 6-7:**
- [ ] Staging deployment
- [ ] Client review
- [ ] Bug fixes
- [ ] Production deployment
- [ ] Post-launch monitoring

---

## 📊 SEO IMPLEMENTATION CHECKLIST

### **Technical SEO:**
- [ ] SSL certificate (HTTPS)
- [ ] Mobile-responsive design
- [ ] Fast page load speed (< 3 seconds)
- [ ] XML sitemap
- [ ] Robots.txt
- [ ] Structured data (Schema.org)
- [ ] Canonical URLs
- [ ] 404 error page
- [ ] 301 redirects for old URLs

### **On-Page SEO:**
- [ ] Unique title tags (50-60 characters)
- [ ] Meta descriptions (150-160 characters)
- [ ] H1, H2, H3 hierarchy
- [ ] Image alt text
- [ ] Internal linking
- [ ] URL structure
- [ ] Keyword optimization
- [ ] Content quality

### **Local SEO:**
- [ ] Google Business Profile (Karachi)
- [ ] Google Business Profile (Lahore)
- [ ] Google Business Profile (Islamabad)
- [ ] NAP consistency
- [ ] Local citations
- [ ] Location pages
- [ ] Local schema markup

### **Content SEO:**
- [ ] Blog content calendar
- [ ] Keyword research
- [ ] Long-form content (2000+ words)
- [ ] FAQ sections
- [ ] Service descriptions
- [ ] City-specific content

---

## 🎯 POST-LAUNCH TASKS

### **Week 1 After Launch:**
- [ ] Submit sitemap to Google Search Console
- [ ] Submit sitemap to Bing Webmaster Tools
- [ ] Set up Google Analytics
- [ ] Set up Google Tag Manager
- [ ] Monitor site performance
- [ ] Check for broken links
- [ ] Monitor server errors

### **Week 2-4 After Launch:**
- [ ] Start content marketing
- [ ] Publish blog posts (2-3 per week)
- [ ] Social media promotion
- [ ] Email marketing campaigns
- [ ] Google Ads setup (optional)
- [ ] Facebook Ads setup (optional)
- [ ] Monitor keyword rankings
- [ ] Gather client testimonials

### **Ongoing:**
- [ ] Regular blog updates
- [ ] Portfolio updates
- [ ] SEO monitoring
- [ ] Performance optimization
- [ ] Security updates
- [ ] Backup management
- [ ] Analytics review

---

## 💰 ESTIMATED TIMELINE

**Total Development Time: 8 weeks**

- Week 1: Setup & Foundation
- Week 2: Admin Panel
- Week 3: Frontend Design
- Week 4: Service & Portfolio
- Week 5: Blog System
- Week 6: Quote & Booking
- Week 7: SEO Optimization
- Week 8: Testing & Launch

---

## 🎉 SUCCESS CRITERIA

### **Technical:**
✅ Page load speed < 3 seconds
✅ Mobile-friendly (Google Mobile-Friendly Test)
✅ SEO score > 90 (Lighthouse)
✅ Accessibility score > 90
✅ No critical errors

### **Business:**
✅ 10+ quote requests per week
✅ 50+ organic visitors per day (Month 3)
✅ Top 3 rankings for primary keywords (Month 6)
✅ 5+ bookings per month (Month 3)

---

**Ready to start building! Let me know when you want to begin! 🚀**
