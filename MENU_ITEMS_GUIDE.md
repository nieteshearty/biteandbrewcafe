# Bite & Brew Café - Menu Items Guide

## 📋 Overview

This guide provides information about the 15 menu items that have been added to the Bite & Brew Café database. The items are organized into 4 categories: Pizzas, Iced Teas, Café Drinks, and Beverages.

---

## 🍕 Pizzas (5 Items)

### 1. Margherita Pizza
- **Price:** ₱250.00
- **Description:** Classic pizza with fresh mozzarella, basil, and tomato sauce. A timeless Italian favorite with a perfect balance of flavors.
- **Category:** Pizza

### 2. Pepperoni Delight
- **Price:** ₱280.00
- **Description:** Loaded with crispy pepperoni slices, melted cheese, and our signature tomato sauce. A meat lover's dream pizza.
- **Category:** Pizza

### 3. Vegetarian Garden
- **Price:** ₱260.00
- **Description:** Fresh vegetables including bell peppers, mushrooms, onions, olives, and spinach on a thin crust. Perfect for health-conscious diners.
- **Category:** Pizza

### 4. BBQ Chicken Supreme
- **Price:** ₱300.00
- **Description:** Tender grilled chicken, crispy bacon, red onions, and BBQ sauce on a golden crust. A smoky and savory masterpiece.
- **Category:** Pizza

### 5. Four Cheese Fusion
- **Price:** ₱290.00
- **Description:** A blend of mozzarella, cheddar, feta, and parmesan cheeses. Perfect for cheese lovers seeking a rich and creamy experience.
- **Category:** Pizza

---

## 🧋 Iced Teas (4 Items)

### 6. Blueberry Basil Iced Tea
- **Price:** ₱180.00
- **Description:** Black tea cold-steeped with fresh basil and muddled blueberries. A refreshing blend of fruity and herbal notes.
- **Category:** Iced Tea

### 7. Mango Passion Iced Tea
- **Price:** ₱190.00
- **Description:** Tropical mango and passion fruit flavors combined with chilled green tea. A vibrant and exotic refreshment.
- **Category:** Iced Tea

### 8. Lemon Mint Cooler
- **Price:** ₱170.00
- **Description:** Crisp lemon juice, fresh mint leaves, and cold-brewed tea. A classic combination that's perfect for hot days.
- **Category:** Iced Tea

### 9. Strawberry Hibiscus Blend
- **Price:** ₱185.00
- **Description:** Tart hibiscus tea infused with fresh strawberries and a hint of vanilla. A beautiful and delicious iced tea experience.
- **Category:** Iced Tea

---

## ☕ Café Drinks (4 Items)

### 10. The "Dirty Chai" Float
- **Price:** ₱150.00
- **Description:** Spiced masala chai ice latte with a shot of espresso and vanilla ice cream. A unique blend of warm spices and coffee.
- **Category:** Café

### 11. Caramel Macchiato
- **Price:** ₱140.00
- **Description:** Rich espresso topped with steamed milk and a generous drizzle of caramel sauce. Smooth, creamy, and indulgent.
- **Category:** Café

### 12. Vanilla Latte Delight
- **Price:** ₱130.00
- **Description:** Smooth espresso combined with velvety steamed milk and Madagascar vanilla. A comforting classic with a subtle sweetness.
- **Category:** Café

### 13. Mocha Chocolate Dream
- **Price:** ₱160.00
- **Description:** Bold espresso blended with rich chocolate and creamy milk. A decadent treat for chocolate and coffee lovers alike.
- **Category:** Café

---

## 🥤 Beverages (2 Items)

### 14. Fresh Orange Juice
- **Price:** ₱120.00
- **Description:** Freshly squeezed orange juice made from premium oranges. Packed with vitamin C and natural sweetness.
- **Category:** Beverages

### 15. Iced Chocolate Shake
- **Price:** ₱175.00
- **Description:** Creamy chocolate shake blended with ice cream and topped with whipped cream. A delicious indulgence for any time of day.
- **Category:** Beverages

---

## 📊 Summary Statistics

| Category | Count | Price Range |
|----------|-------|-------------|
| Pizza | 5 | ₱250 - ₱300 |
| Iced Tea | 4 | ₱170 - ₱190 |
| Café | 4 | ₱130 - ₱160 |
| Beverages | 2 | ₱120 - ₱175 |
| **Total** | **15** | **₱120 - ₱300** |

---

## 🚀 How to Insert Menu Items

### Method 1: Using Bulk Insert Page (Recommended)

1. Go to Admin Panel
2. Click "Manage Menu"
3. Look for "Bulk Insert Menu Items" link
4. Click "Insert All Items" button
5. Verify items appear in the menu list

### Method 2: Using SQL Script

1. Open phpMyAdmin
2. Select your database
3. Go to SQL tab
4. Copy content from `INSERT_MENU_ITEMS.sql`
5. Paste and execute

### Method 3: Manual Addition

1. Go to Admin Panel
2. Click "Manage Menu"
3. Click "Add New Item"
4. Fill in the form for each item
5. Click "Add Item"

---

## 📝 Database Structure

The menu items are stored in the `menu_items` table with the following fields:

```
item_id (INT, Primary Key, Auto Increment)
name (VARCHAR, 255)
description (TEXT)
price (DECIMAL, 10, 2)
category (VARCHAR, 100)
created_at (TIMESTAMP, Default: CURRENT_TIMESTAMP)
```

---

## 🎯 Menu Organization

### By Category
- **Pizza:** 5 items (33%)
- **Iced Tea:** 4 items (27%)
- **Café:** 4 items (27%)
- **Beverages:** 2 items (13%)

### By Price Range
- **Budget (₱120-₱150):** 4 items
- **Mid-Range (₱160-₱190):** 7 items
- **Premium (₱250-₱300):** 4 items

---

## ✨ Menu Highlights

### Most Affordable
- Fresh Orange Juice: ₱120.00

### Most Expensive
- BBQ Chicken Supreme: ₱300.00

### Best Value
- Vanilla Latte Delight: ₱130.00 (Café quality)

### Most Unique
- The "Dirty Chai" Float: ₱150.00 (Unique combination)

---

## 🔄 Managing Menu Items

### Edit Item
1. Go to "Manage Menu"
2. Click "Edit" button next to item
3. Update information
4. Click "Update"

### Delete Item
1. Go to "Manage Menu"
2. Click "Delete" button next to item
3. Confirm deletion

### Add New Item
1. Go to "Manage Menu"
2. Click "Add New Item"
3. Fill in details
4. Click "Add Item"

---

## 💡 Tips for Menu Management

1. **Keep Descriptions Concise:** Use 50-100 words for best readability
2. **Price Consistency:** Maintain competitive pricing within categories
3. **Category Organization:** Group similar items together
4. **Seasonal Updates:** Add seasonal items regularly
5. **Popular Items:** Monitor which items sell best

---

## 🎨 Menu Display

The menu items are displayed on:
- **Public Menu Page:** `/menu.php`
- **Admin Management:** `/admin/manage_menu.php`
- **Shopping Cart:** When items are added to cart

---

## 📱 Mobile Compatibility

All menu items are optimized for:
- Desktop (1024px+)
- Tablet (768px - 1023px)
- Mobile (< 768px)

---

## 🔐 Security Notes

- Item descriptions are HTML-escaped for security
- Prices are validated as decimal numbers
- Categories are sanitized before storage
- SQL injection prevention is implemented

---

## 📞 Support

For issues with menu items:
1. Check if items appear in database
2. Verify prices are correct
3. Ensure descriptions display properly
4. Check category assignments

---

**Status:** ✅ Complete with 15 Menu Items
**Last Updated:** November 22, 2025
**Version:** 1.0 - Initial Menu Items
