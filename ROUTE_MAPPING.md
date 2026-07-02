# 🗺️ Crafty Corner - Complete Web Routes Mapping

## 📋 Route Summary
- **Total Routes:** 67
- **Authentication Routes:** 12
- **Admin Routes:** 11
- **Seller Routes:** 12
- **Buyer Routes:** 7
- **Public Routes:** 8
- **API Routes:** 1
- **Financial/Escrow Routes:** 4

---

## 🏠 **PUBLIC ROUTES**

### **Homepage & Marketplace**
```
GET  /                           → home                    → MarketplaceController@index
GET  /about                      → static                 → routes/web.php:17
GET  /contact                    → static                 → routes/web.php:25
GET  /products                   → products               → MarketplaceController@products
GET  /product-details/{id}       → product.details       → MarketplaceController@productDetails
GET  /become-seller              → redirect              → routes/web.php:93
```

### **Shopping Cart & Wishlist**
```
GET  /cart                       → cart                   → routes/web.php:98
GET  /wishlist                   → wishlist              → routes/web.php:102
```

---

## 🔐 **AUTHENTICATION ROUTES**

### **Registration & Login**
```
GET  /register                   → register               → Auth\RegisteredUserController@create
POST /register                   → register.store         → Auth\RegisteredUserController@store
GET  /register/buyer             → register.buyer         → Auth\RegisteredUserController@createBuyer
GET  /register/seller            → register.seller        → Auth\RegisteredUserController@createSeller
GET  /login                      → login                  → Auth\AuthenticatedSessionController@create
POST /login                      → login.store            → Auth\AuthenticatedSessionController@store
POST /logout                     → logout                 → Auth\AuthenticatedSessionController@destroy
```

### **Password Management**
```
GET  /forgot-password            → password.request       → Auth\PasswordResetLinkController@create
POST /forgot-password            → password.email         → Auth\PasswordResetLinkController@store
GET  /reset-password/{token}     → password.reset         → Auth\NewPasswordController@create
POST /reset-password             → password.store         → Auth\NewPasswordController@store
PUT  /password                   → password.update        → Auth\PasswordController@update
GET  /confirm-password           → password.confirm       → Auth\ConfirmablePasswordController@show
POST /confirm-password           → password.confirm.store → Auth\ConfirmablePasswordController@store
```

### **Email Verification**
```
GET  /verify-email               → verification.notice    → Auth\EmailVerificationPromptController@show
GET  /verify-email/{id}/{hash}   → verification.verify    → Auth\VerifyEmailController@verify
POST /email/verification-notification → verification.send → Auth\EmailVerificationNotificationController@store
```

---

## 👤 **BUYER ROUTES** (Prefix: `/buyer`, Middleware: `auth`, `buyer`)

### **Dashboard & Profile**
```
GET  /buyer/dashboard            → buyer.dashboard        → Buyer\BuyerController@dashboard
GET  /buyer/profile              → buyer.profile          → Buyer\BuyerController@profile
PUT  /buyer/profile              → buyer.profile.update   → Buyer\BuyerController@updateProfile
```

### **Orders & Delivery Confirmation** (Phase 9)
```
GET  /buyer/orders               → buyer.orders           → Buyer\BuyerController@orders
POST /buyer/orders/items/{orderItemId}/confirm-delivery → buyer.orders.confirm-delivery → OrderConfirmationController@confirmDelivery
GET  /buyer/orders/items/{orderItemId}/confirmation-data → buyer.orders.confirmation-data → OrderConfirmationController@getDeliveryConfirmationData
GET  /buyer/delivery-history     → buyer.delivery-history → OrderConfirmationController@getDeliveryHistory
```

---

## 🏪 **SELLER ROUTES** (Prefix: `/seller`, Middleware: `auth`, `seller`)

### **Dashboard & Profile**
```
GET  /seller/dashboard           → seller.dashboard       → Seller\DashboardController@index
GET  /seller/profile             → seller.profile         → Seller\SellerController@profile
PUT  /seller/profile             → seller.profile.update  → Seller\SellerController@updateProfile
GET  /seller/pending             → seller.pending         → Seller\SellerController@pending
```

### **Product Management**
```
GET    /seller/products          → seller.products.index   → Seller\ProductController@index
POST   /seller/products          → seller.products.store   → Seller\ProductController@store
GET    /seller/products/create   → seller.products.create  → Seller\ProductController@create
GET    /seller/products/{product} → seller.products.show   → Seller\ProductController@show
PUT    /seller/products/{product} → seller.products.update → Seller\ProductController@update
PATCH  /seller/products/{product} → seller.products.update → Seller\ProductController@update
DELETE /seller/products/{product} → seller.products.destroy → Seller\ProductController@destroy
GET    /seller/products/{product}/edit → seller.products.edit → Seller\ProductController@edit
```

### **Order Management**
```
GET   /seller/orders             → seller.orders          → Seller\DashboardController@orders
PATCH /seller/orders/{orderItem}/update-status → seller.orders.update-status → Seller\DashboardController@updateStatus
POST  /seller/notifications/{notification}/mark-read → seller.notifications.mark-read → Seller\DashboardController@markNotificationAsRead
```

### **Financial Management** (Phase 8 & 9)
```
GET  /seller/financial-summary   → seller.financial-summary → OrderProcessingController@getSellerFinancialSummary
GET  /seller/escrow-entries      → seller.escrow-entries  → OrderProcessingController@getSellerEscrowEntries
```

---

## 👑 **ADMIN ROUTES** (Prefix: `/admin`, Middleware: `auth`, `admin`)

### **Dashboard & Analytics**
```
GET  /admin/dashboard            → admin.dashboard        → Admin\AdminDashboardController@index
GET  /admin/analytics            → admin.analytics        → Admin\AdminDashboardController@getAnalytics
GET  /admin/reports/commission   → admin.reports.commission → Admin\AdminDashboardController@downloadCommissionReport
```

### **Seller Management**
```
GET  /admin/pending-sellers      → admin.pending-sellers  → Admin\AdminController@pendingSellers
POST /admin/sellers/{id}/toggle-approval → admin.sellers.toggle-approval → Admin\AdminDashboardController@toggleSellerApproval
POST /admin/sellers/{user}/approve → admin.approve-seller → Admin\AdminController@approveSeller
POST /admin/sellers/{user}/reject → admin.reject-seller   → Admin\AdminController@rejectSeller
POST /admin/sellers/{user}/suspend → admin.suspend-seller → Admin\AdminController@suspendSeller
POST /admin/sellers/{user}/reactivate → admin.reactivate-seller → Admin\AdminController@reactivateSeller
```

### **User Management**
```
POST /admin/users/{userId}/toggle-status → admin.users.toggle-status → Admin\AdminDashboardController@toggleUserStatus
```

### **Financial Control** (Phase 8 & 9)
```
POST /admin/escrow/{orderItemId}/release → admin.escrow.release → OrderProcessingController@releaseEscrowFunds
```

---

## 💳 **CHECKOUT & ORDER PROCESSING** (Phase 7, 8 & 9)

### **Checkout Flow**
```
GET  /checkout/summary           → checkout.summary       → routes/web.php:108 (Blade view)
POST /checkout/process           → checkout.process       → OrderProcessingController@processCheckout
GET  /checkout/summary-data      → checkout.summary-data  → OrderProcessingController@getCheckoutSummary
```

---

## 🔧 **API ROUTES**

### **Product Data API**
```
GET  /api/products/{id}          → api.product            → MarketplaceController@getProductData
```

---

## 📊 **SYSTEM ROUTES**

### **Main Dashboard**
```
GET  /dashboard                  → dashboard              → DashboardController@index
```

### **Storage & Health Check**
```
GET  /storage/{path}             → storage.local          → Laravel Framework
PUT  /storage/{path}             → storage.local.upload   → Laravel Framework
GET  /up                         → health.check           → Laravel Framework
```

---

## 🎯 **ROUTE SECURITY MATRIX**

### **Public Access (No Authentication)**
- Homepage, Products, About, Contact
- Authentication routes (login, register, reset)
- API product data endpoint

### **Authenticated Users Only**
- Dashboard, Profile management
- Checkout process

### **Role-Based Access Control**
- **Buyer Routes:** Order management, delivery confirmation
- **Seller Routes:** Product management, order fulfillment, financial summaries
- **Admin Routes:** User management, seller approval, escrow control

---

## 💰 **FINANCIAL FLOW ROUTES** (Multi-Phase Implementation)

### **Phase 7: Checkout Processing**
- `POST /checkout/process` → Create orders, split by seller

### **Phase 8: Commission & Escrow**
- `GET /seller/financial-summary` → View held/released funds
- `GET /seller/escrow-entries` → Detailed escrow transactions

### **Phase 9: Delivery Confirmation & Payout**
- `POST /buyer/orders/items/{id}/confirm-delivery` → Release escrow funds
- `POST /admin/escrow/{id}/release` → Manual escrow release

---

## 🌍 **MIDDLEWARE PROTECTION**

### **Authentication Middleware**
- `auth` → All protected routes
- `guest` → Registration/login routes (redirect if authenticated)

### **Role-Based Middleware**
- `buyer` → Buyer-specific functionality
- `seller` → Seller-specific functionality  
- `admin` → Administrative controls

### **Email Verification**
- `verified` → Applied where needed for email-verified users

---

## 📈 **Route Statistics**

| Route Category | Count | Percentage |
|----------------|-------|------------|
| Authentication | 12    | 17.9%      |
| Admin Routes   | 11    | 16.4%      |
| Seller Routes  | 12    | 17.9%      |
| Buyer Routes   | 7     | 10.4%      |
| Public Routes  | 8     | 11.9%      |
| System Routes  | 17    | 25.4%      |

**Total Application Routes: 67**

This comprehensive routing structure supports the complete Tanzanian artisan marketplace with secure multi-vendor order processing, automated commission splitting, and buyer delivery confirmation workflows.