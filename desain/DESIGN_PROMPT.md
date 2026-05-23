# DESIGN PROMPT - RAMENKU
## Spesifikasi Lengkap untuk Desain Website E-Commerce Ramen

---

## 🎯 TUJUAN
Membuat desain website e-commerce RAMENKU yang modern, clean, dan user-friendly dengan 12 halaman lengkap yang siap di-paste ke Figma.

---

## 🎨 DESIGN SYSTEM

### Color Palette
```
Primary Colors:
- Primary Dark: #740938 (Maroon)
- Primary Medium: #af1740 (Red Wine)
- Primary Light: #cc2b52 (Rose Red)

Secondary Colors:
- Secondary: #ff6b6b (Coral Red)
- Accent: #ffa500 (Orange)

Neutral Colors:
- Dark: #2c3e50 (Navy)
- Medium: #7f8c8d (Gray)
- Light: #ecf0f1 (Light Gray)
- White: #ffffff

Status Colors:
- Success: #27ae60 (Green)
- Warning: #f39c12 (Yellow)
- Danger: #e74c3c (Red)
- Info: #3498db (Blue)
```

### Typography
```
Font Families:
- Primary: 'Manrope' (Body text, UI elements)
- Secondary: 'DM Sans' (Alternative body text)
- Accent: 'JAPAN RAMEN' (Brand name, headers)

Font Sizes:
- xs: 12px
- sm: 14px
- base: 16px
- lg: 18px
- xl: 20px
- 2xl: 24px
- 3xl: 32px
- 4xl: 48px

Font Weights:
- Light: 300
- Regular: 400
- Medium: 500
- Semibold: 600
- Bold: 700
```

### Spacing System
```
xs: 4px
sm: 8px
md: 16px
lg: 24px
xl: 32px
2xl: 48px
3xl: 64px
```

### Border Radius
```
sm: 8px
md: 12px
lg: 16px
xl: 20px
full: 9999px (circle)
```

### Shadows
```
sm: 0 2px 4px rgba(0,0,0,0.05)
md: 0 4px 12px rgba(0,0,0,0.08)
lg: 0 8px 24px rgba(0,0,0,0.12)
xl: 0 12px 32px rgba(0,0,0,0.16)
```

---

## 📱 HALAMAN-HALAMAN

### 1. LANDING PAGE
**Layout:**
- Full screen dengan gradient background (Primary Dark → Primary Light)
- Centered content
- Logo ramen di tengah (120x120px)
- Brand name "RAMENKU" dengan font accent
- Tagline "Ramen Enak No 1 di Indonesia"
- Slider dots (3 dots, active dot lebih panjang)
- Button "Get Started" dengan gradient

**Komponen:**
- Logo image
- Brand title (48px, bold, white)
- Underline decoration (200px width, 4px height)
- Tagline (16px, white, opacity 0.9)
- Slider dots (12px circle, active: 32px width)
- CTA button (gradient, rounded-lg, shadow-lg)

---

### 2. LOGIN PAGE
**Layout:**
- White background
- Centered card (max-width: 400px)
- Header dengan brand info
- Form login
- Social login buttons

**Komponen:**
- Header section:
  - "SELAMAT DATANG DI" (14px, gray)
  - "RAMENKU" (36px, primary color, accent font)
  - Tagline (14px, gray)
  
- Auth card (white, rounded-xl, shadow-lg):
  - Title "Sign In" (24px, bold)
  - Link "Pengguna Baru? Buat Akun" (14px)
  - Input email (rounded-md, border 2px)
  - Input password (rounded-md, border 2px)
  - Button "Sign In" (full width, gradient, rounded-md)
  - Divider "Atau"
  - Social buttons (Google, Facebook) - side by side

---

### 3. REGISTER PAGE
**Layout:**
- Sama seperti login page
- Form dengan 3 input fields

**Komponen:**
- Header section (sama seperti login)
- Auth card:
  - Title "Buat Akun Baru"
  - Link "Sudah punya akun? Masuk di sini"
  - Input username
  - Input email
  - Input password
  - Button "Daftar Sekarang"
  - Divider "Atau"
  - Social buttons

---

### 4. HOME / CATALOG PAGE
**Layout:**
- Header dengan gradient background
- Search bar
- Promo slider (horizontal scroll)
- Product grid (2 columns mobile, 3-4 desktop)
- Bottom navigation (fixed)

**Komponen:**
- App Header (gradient, rounded bottom):
  - User greeting "Hai, [Username]"
  - Cart icon dengan badge
  - Search bar (white transparent, rounded-md)
  
- Promo Section:
  - Title "Promo Spesial" (20px, bold)
  - Horizontal slider dengan 3 promo cards:
    - Card 1: "50% OFF" (gradient primary)
    - Card 2: "BUY 1 GET 1" (gradient orange)
    - Card 3: "FREE TOPPING" (gradient purple)
  - Each card: text + ramen image
  
- Product Grid:
  - Product cards (white, rounded-lg, shadow-md):
    - Product image (140px height, rounded-md)
    - Product name (16px, bold)
    - Price section:
      - Old price (strikethrough, gray, 12px)
      - New price (primary color, bold, 16px)
      - Add button (circle, primary, icon +)
      
- Bottom Navigation (fixed, white, rounded top):
  - 5 nav items: Home, Map, Messages, Special, Profile
  - Icons + labels
  - Active state (primary color)
  - Badge untuk notifications

---

### 5. PRODUCT DETAIL PAGE
**Layout:**
- Header dengan back button
- Large product image
- Product info section
- Quantity selector
- Add to cart button (fixed bottom)

**Komponen:**
- Detail Header:
  - Back button (circle, white, shadow)
  - Title "Detail Produk"
  - Cart button (circle, white, shadow)
  
- Product Image (300px height, rounded-xl)
  
- Product Info:
  - Product name (24px, bold)
  - Rating (stars + number + sold count)
  - Price section:
    - Old price (strikethrough)
    - New price (primary, bold, 20px)
    - Discount badge (red, rounded-full)
  - Description section:
    - Title "Deskripsi" (16px, bold)
    - Description text (14px, gray)
  - Quantity selector:
    - Minus button (circle, light gray)
    - Quantity number (20px, bold)
    - Plus button (circle, light gray)
  - Add to cart button (full width, gradient, rounded-md)

---

### 6. CART PAGE
**Layout:**
- Header dengan back button
- Cart items list
- Cart summary (fixed bottom)

**Komponen:**
- Page Header:
  - Back button
  - Title "Keranjang Belanja"
  
- Cart Items:
  - Cart item card (white, rounded-lg, shadow):
    - Product image (80x80px, rounded-md)
    - Product info:
      - Name (16px, bold)
      - Price (primary, bold)
    - Quantity controls (-, number, +)
    - Remove button (trash icon, red)
    
- Cart Summary (fixed bottom, white, shadow-lg):
  - Subtotal row
  - Shipping row
  - Total row (bold, primary, 20px)
  - Checkout button (full width, gradient)

---

### 7. PROFILE PAGE
**Layout:**
- Profile header dengan cover image
- Avatar (centered, overlap cover)
- User info
- Menu list
- Bottom navigation

**Komponen:**
- Profile Header:
  - Cover image (150px height, gradient, rounded-lg)
  - Avatar (120x120px, circle, white border 6px)
  - Username (18px, bold)
  - Email (14px, gray)
  
- Profile Menu (white, rounded-lg, shadow):
  - Menu items (icon + text + chevron):
    - Edit Profil
    - Alamat
    - Riwayat Pesanan
    - Notifikasi
    - Pengaturan
    - Keluar
  - Each item: padding 16px, border bottom
  - Hover effect (light gray background)
  
- Bottom Navigation (sama seperti home)

---

### 8. SPECIAL PRODUCTS PAGE
**Layout:**
- Page header
- Product grid dengan badge special
- Bottom navigation

**Komponen:**
- Page Header:
  - Title "Produk Spesial" (20px, bold)
  
- Product Grid:
  - Product cards (sama seperti home)
  - Special badge (top right):
    - "PROMO" (red, rounded-full)
    - "NEW" (orange, rounded-full)
    - "BEST SELLER" (green, rounded-full)
    
- Bottom Navigation

---

### 9. MESSAGES PAGE
**Layout:**
- Page header
- Filter buttons (horizontal scroll)
- Message list
- Bottom navigation

**Komponen:**
- Page Header:
  - Title "Pesan" (20px, bold)
  
- Message Filters:
  - Filter buttons (rounded-full, white):
    - "Semua" (active: primary background)
    - "Belum Dibaca"
    - "Pembeli"
    - "Penjual"
    
- Message List (white, rounded-lg, shadow):
  - Message item:
    - Avatar (50x50px, circle)
    - Message content:
      - Sender name (16px, bold)
      - Message preview (14px, gray)
      - Time (12px, gray, top right)
    - Unread badge (red circle, number)
    - Unread background (light primary)
    
- Bottom Navigation

---

### 10. MAP / TRACKING PAGE
**Layout:**
- Map container (placeholder)
- Tracking info section
- Bottom navigation

**Komponen:**
- Map Container (300px height, light gray, rounded-xl):
  - Map icon (48px, gray)
  - Text "Map View"
  
- Courier Info (white, rounded-lg, shadow):
  - Courier avatar (60x60px, circle)
  - Courier name (16px, bold)
  - Role "Kurir" (14px, gray)
  - Call button (circle, primary, phone icon)
  
- Tracking Status (white, rounded-lg, shadow):
  - Status items dengan timeline:
    - Icon (24px)
    - Status name (16px, bold)
    - Time (14px, gray)
  - States:
    - Completed (green icon)
    - Active (primary icon)
    - Pending (gray icon)
  - Vertical line connecting items
  
- Order Summary (white, rounded-lg, shadow):
  - Title "Detail Pesanan"
  - Order items list
  - Total (primary, bold, 18px)
  
- Bottom Navigation

---

### 11. ADMIN DASHBOARD
**Layout:**
- Admin header dengan logout button
- Stats grid (4 cards)
- Products table

**Komponen:**
- Admin Header:
  - Title "Dashboard Admin" (24px, bold)
  - Logout button (red, rounded-md, icon + text)
  
- Stats Grid (2x2 mobile, 4x1 desktop):
  - Stat cards (white, rounded-lg, shadow, centered):
    - Icon (32px, primary)
    - Number (28px, bold)
    - Label (14px, gray)
  - Cards:
    - Total Produk (box icon)
    - Total Pesanan (cart icon)
    - Total Customer (users icon)
    - Total Revenue (money icon)
    
- Admin Table (white, rounded-lg, shadow):
  - Title "Produk Terbaru"
  - Table:
    - Headers (light gray background)
    - Columns: ID, Nama Produk, Harga, Stok, Aksi
    - Action buttons:
      - Edit (primary, icon)
      - Delete (red, icon)

---

### 12. ADMIN LOGIN PAGE
**Layout:**
- Centered auth card
- Simplified login form

**Komponen:**
- Auth Header:
  - Brand name "RAMENKU" (36px, primary, accent font)
  - Subtitle "Admin Panel" (14px, gray)
  
- Auth Card (white, rounded-xl, shadow-lg):
  - Title "Admin Login" (24px, bold)
  - Input email admin
  - Input password
  - Login button (full width, gradient)

---

## 🎯 DESIGN PRINCIPLES

### 1. Consistency
- Gunakan design system yang konsisten
- Spacing yang uniform
- Color palette yang terbatas
- Typography hierarchy yang jelas

### 2. Hierarchy
- Judul lebih besar dan bold
- Subtitle lebih kecil dan gray
- Body text readable (16px)
- CTA buttons menonjol dengan gradient

### 3. White Space
- Padding yang cukup (16-24px)
- Margin antar elemen (12-16px)
- Breathing room untuk readability

### 4. Visual Feedback
- Hover states untuk interactive elements
- Active states untuk navigation
- Loading states untuk async actions
- Error states untuk validation

### 5. Accessibility
- Contrast ratio minimal 4.5:1
- Touch targets minimal 44x44px
- Focus states yang jelas
- Alt text untuk images

### 6. Responsive Design
- Mobile first approach
- Breakpoints:
  - Mobile: < 640px
  - Tablet: 640px - 1024px
  - Desktop: > 1024px
- Grid system yang flexible
- Touch-friendly pada mobile

---

## 📐 LAYOUT GUIDELINES

### Grid System
```
Mobile: 2 columns
Tablet: 3 columns
Desktop: 4 columns
Gap: 16px
```

### Container
```
Mobile: padding 20px
Tablet: padding 32px
Desktop: max-width 1200px, centered
```

### Components Sizing
```
Buttons:
- Small: padding 8px 16px
- Medium: padding 12px 24px
- Large: padding 16px 32px

Input Fields:
- Height: 48px
- Padding: 12px 16px
- Border: 2px solid

Cards:
- Padding: 16-24px
- Border radius: 12-16px
- Shadow: md atau lg

Icons:
- Small: 16px
- Medium: 20px
- Large: 24px
- XLarge: 32px
```

---

## ✅ CHECKLIST KUALITAS

### Visual Design
- [ ] Consistent color usage
- [ ] Proper typography hierarchy
- [ ] Adequate white space
- [ ] Aligned elements
- [ ] Consistent border radius
- [ ] Proper shadows

### User Experience
- [ ] Clear navigation
- [ ] Intuitive interactions
- [ ] Visible feedback
- [ ] Error handling
- [ ] Loading states
- [ ] Empty states

### Responsive
- [ ] Mobile layout works
- [ ] Tablet layout works
- [ ] Desktop layout works
- [ ] Touch targets adequate
- [ ] Text readable on all sizes

### Code Quality
- [ ] Clean HTML structure
- [ ] Semantic HTML tags
- [ ] Organized CSS
- [ ] Reusable classes
- [ ] No inline styles
- [ ] Commented sections

---

## 🚀 IMPLEMENTATION NOTES

1. **HTML Structure:**
   - Gunakan semantic HTML5 tags
   - Section untuk setiap halaman
   - ID untuk navigation
   - Class untuk styling

2. **CSS Organization:**
   - Reset & base styles
   - Variables (colors, spacing, etc)
   - Typography
   - Layout utilities
   - Components
   - Pages
   - Responsive

3. **Best Practices:**
   - Mobile-first CSS
   - BEM naming convention (optional)
   - Utility classes untuk spacing
   - Component-based approach
   - DRY principle

4. **Performance:**
   - Optimize images
   - Minimize CSS
   - Use CSS variables
   - Avoid deep nesting
   - Efficient selectors

---

## 📝 NOTES

- **File terpisah untuk setiap halaman** (production-ready structure)
- CSS terorganisir dengan comments yang jelas
- Responsive design dengan media queries
- Modern UI dengan gradient dan shadows
- Clean dan minimalist design
- Focus pada user experience

---

## 📁 STRUKTUR FILE OUTPUT

```
desain/
├── DESIGN_PROMPT.md          # Dokumentasi design system
├── style.css                 # Shared CSS untuk semua halaman
│
├── USER PAGES:
├── index.html                # Landing page
├── login.html                # Login page
├── register.html             # Register page
├── home.html                 # Home/Catalog page
├── product-detail.html       # Product detail page
├── cart.html                 # Shopping cart page
├── profile.html              # User profile page
├── special.html              # Special products page
├── messages.html             # Messages/Chat page
├── map.html                  # Order tracking/Map page
│
└── ADMIN PAGES:
    ├── admin-dashboard.html  # Admin dashboard
    └── admin-login.html      # Admin login page
```

**Total: 12 file HTML + 1 file CSS**

---

**Target Output:**
- 12 file HTML terpisah (production-ready)
- 1 file CSS shared yang terorganisir dan comprehensive
- Setiap halaman standalone dan bisa diakses langsung
- Siap untuk development dan paste ke Figma
- Tampilan modern, clean, dan professional
