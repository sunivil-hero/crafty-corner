# 🚀 CraftyCorner - Quick Test Guide

## 🔑 **Test Accounts (Ready to Use)**

| Role | Email | Password | Dashboard |
|------|--------|----------|-----------|
| **Admin** | `admin@craftycorner.co.tz` | `Password` | `/admin/dashboard` |
| **Seller** | `seller@craftycorner.co.tz` | `Password` | `/seller/dashboard` |
| **Buyer** | `buyer@craftycorner.co.tz` | `Password` | `/buyer/dashboard` |

## ⚡ **5-Minute Feature Test**

### **1. Test Star Rating & Reviews (2 min)**
```
1. Go to http://localhost:8000/product-details/1
2. Click "Reviews" tab
3. Hover and click stars ⭐⭐⭐⭐⭐
4. Write review and submit
✅ Should see review appear immediately with stars
```

### **2. Test Comments & Replies (1 min)**
```
1. Same product page → "Comments" tab
2. Write comment and submit  
3. Click "Reply" on any comment
4. Write reply and submit
✅ Should see threaded conversation
```

### **3. Test Complete Purchase (2 min)**
```
1. Add product to cart
2. Go to /cart → Proceed to Checkout
3. Fill address → Select payment method
4. Choose M-Pesa → Enter phone: 754123456
5. Complete demo payment
✅ Should see success page with order details
```

## 🎯 **Critical Features to Test**

### **✅ Must Test**
- [ ] Login as all 3 user types
- [ ] Star rating clicks and hovers
- [ ] Add product to cart and checkout
- [ ] Real artisan photos on homepage
- [ ] Real payment logos in checkout
- [ ] Comment and reply system
- [ ] Admin approve sellers

### **🔍 Visual Checks**
- [ ] Homepage shows 4 real artisan photos
- [ ] Payment page shows real logos (not placeholder SVGs)
- [ ] Star rating highlights on hover
- [ ] Comments appear without page refresh
- [ ] All pages use warm orange/gold CraftyCorner theme

## 🌐 **Key URLs to Test**

| Page | URL | What to Check |
|------|-----|---------------|
| **Homepage** | `/` | Artisan photos, featured products |
| **Login** | `/login` | All 3 account types work |
| **Product Details** | `/product-details/1` | Stars, comments, reviews |
| **Shopping Cart** | `/cart` | Add items, proceed to checkout |
| **Payment Methods** | `/payment/methods` | Real payment logos display |
| **Admin Artisans** | `/admin/artisans` | Edit artisan photos |
| **Seller Products** | `/seller/products` | Add/edit products |
| **Artisan Profiles** | `/artisan/fadhila-mdachi` | Individual artisan pages |

## 🐛 **Common Issues & Fixes**

| Issue | Quick Fix |
|-------|-----------|
| Images not showing | `php artisan storage:link` |
| Cache problems | `php artisan cache:clear` |
| Payment logos not loading | Check `public/images/payment-logos/` |
| Forms not submitting | Clear browser cache, check CSRF token |
| Artisan photos missing | Run `php check-artisan-photos.php` |

## 🎨 **What Should You See**

### **Real Artisan Photos (Homepage)**
- **Fadhila:** Woman in pink hijab (156.9 KB)
- **Maximillian:** Man in green polo (10.9 KB)  
- **Ambrose:** Man in white t-shirt (160.4 KB)
- **Heri:** Man in dark suit (31.1 KB)

### **Real Payment Logos (Checkout)**
- **Mix by Yas:** JPG logo (21.5 KB)
- **M-Pesa:** PNG logo (4.2 KB)
- **Airtel Money:** PNG logo (21.3 KB)
- **HaloPesa:** PNG logo (22.3 KB)

### **Interactive Elements**
- **Stars:** Change color on hover/click
- **Comments:** Submit without page refresh
- **Cart:** Real-time updates
- **Forms:** Loading states during submission

## 🏆 **Success Criteria**

**✅ PASS:** All features work, real images display, no errors  
**❌ FAIL:** Placeholder images, broken functionality, error messages

## 📱 **Mobile Test**
Resize browser to mobile size and check:
- [ ] Navigation menu works
- [ ] Star rating still clickable
- [ ] Forms are usable
- [ ] Images scale properly

---

**🎯 Target:** Complete all tests in under 10 minutes  
**🔧 Status:** All systems ready for testing  
**📞 Support:** Check `TEST_DOCUMENTATION.md` for detailed troubleshooting