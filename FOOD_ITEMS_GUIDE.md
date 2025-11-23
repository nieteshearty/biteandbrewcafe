# Bite & Brew Café - Food Items Guide

## 📋 Overview

This guide provides information about the 14 food items that have been added to the Bite & Brew Café menu. The items are organized into 5 categories: Appetizers, Main Courses, Sandwiches, and Desserts.

---

## 🥒 Appetizers (3 Items)

### 1. Garlic Bread Platter
- **Price:** ₱120.00
- **Description:** Crispy toasted bread brushed with garlic butter and fresh parsley. Served with marinara sauce for dipping. Perfect starter for any meal.
- **Category:** Appetizers
- **Best For:** Sharing, Starter

### 2. Mozzarella Sticks
- **Price:** ₱140.00
- **Description:** Golden-fried mozzarella cheese sticks with a crispy exterior and melted center. Served with marinara and ranch dipping sauces.
- **Category:** Appetizers
- **Best For:** Cheese lovers, Fried food enthusiasts

### 3. Chicken Wings Combo
- **Price:** ₱180.00
- **Description:** Tender chicken wings tossed in your choice of Buffalo, BBQ, or Honey Garlic sauce. Served with celery sticks and blue cheese dip.
- **Category:** Appetizers
- **Best For:** Spice lovers, Wing enthusiasts

---

## 🍽️ Main Courses (6 Items)

### 4. Grilled Salmon Fillet
- **Price:** ₱420.00
- **Description:** Fresh Atlantic salmon fillet grilled to perfection with lemon butter sauce. Served with seasonal vegetables and jasmine rice.
- **Category:** Main Course
- **Best For:** Seafood lovers, Health-conscious diners

### 5. Beef Steak with Mushroom Sauce
- **Price:** ₱450.00
- **Description:** Premium cut beef steak cooked to your preference, topped with rich mushroom cream sauce. Accompanied by mashed potatoes and grilled asparagus.
- **Category:** Main Course
- **Best For:** Meat lovers, Special occasions

### 6. Chicken Alfredo Pasta
- **Price:** ₱320.00
- **Description:** Tender grilled chicken breast served over fettuccine pasta in a creamy Alfredo sauce with Parmesan cheese and fresh basil.
- **Category:** Main Course
- **Best For:** Pasta lovers, Comfort food seekers

### 7. Shrimp Pad Thai
- **Price:** ₱350.00
- **Description:** Succulent shrimp stir-fried with rice noodles, eggs, bean sprouts, and peanuts in a tangy tamarind sauce. Topped with crushed peanuts.
- **Category:** Main Course
- **Best For:** Asian cuisine fans, Adventurous eaters

### 8. Vegetarian Buddha Bowl
- **Price:** ₱280.00
- **Description:** Colorful mix of quinoa, roasted chickpeas, sweet potato, kale, avocado, and tahini dressing. A nutritious and delicious plant-based option.
- **Category:** Main Course
- **Best For:** Vegetarians, Health-conscious diners

### 9. Crispy Fried Chicken
- **Price:** ₱300.00
- **Description:** Golden-fried chicken pieces with a crispy coating and juicy interior. Served with coleslaw, fries, and your choice of sauce.
- **Category:** Main Course
- **Best For:** Comfort food lovers, Families

---

## 🥪 Sandwiches & Wraps (3 Items)

### 10. Classic Club Sandwich
- **Price:** ₱220.00
- **Description:** Triple-layered sandwich with turkey, bacon, lettuce, tomato, and mayo on toasted bread. Served with fries and a pickle.
- **Category:** Sandwiches
- **Best For:** Lunch, Quick meals

### 11. Grilled Cheese & Tomato
- **Price:** ₱180.00
- **Description:** Melted cheddar and Swiss cheese with fresh tomato slices on artisan bread, grilled until golden. Served with tomato soup.
- **Category:** Sandwiches
- **Best For:** Cheese lovers, Comfort food

### 12. Spicy Chicken Wrap
- **Price:** ₱210.00
- **Description:** Grilled chicken breast with jalapeños, pepper jack cheese, lettuce, and chipotle mayo wrapped in a warm tortilla. Served with salsa.
- **Category:** Sandwiches
- **Best For:** Spice lovers, On-the-go meals

---

## 🍰 Desserts (2 Items)

### 13. Chocolate Lava Cake
- **Price:** ₱150.00
- **Description:** Warm chocolate cake with a molten center, served with vanilla ice cream and fresh berries. A decadent chocolate lover's dream.
- **Category:** Desserts
- **Best For:** Chocolate enthusiasts, Special treats

### 14. Cheesecake Slice
- **Price:** ₱140.00
- **Description:** Creamy New York-style cheesecake with a graham cracker crust and berry compote topping. Rich, smooth, and absolutely delicious.
- **Category:** Desserts
- **Best For:** Cheesecake lovers, Elegant desserts

---

## 📊 Summary Statistics

| Category | Count | Price Range | Average |
|----------|-------|-------------|---------|
| Appetizers | 3 | ₱120 - ₱180 | ₱146.67 |
| Main Course | 6 | ₱280 - ₱450 | ₱350.00 |
| Sandwiches | 3 | ₱180 - ₱220 | ₱203.33 |
| Desserts | 2 | ₱140 - ₱150 | ₱145.00 |
| **Total** | **14** | **₱120 - ₱450** | **₱261.43** |

---

## 🚀 How to Insert Food Items

### Method 1: Using Bulk Insert Page (Recommended)

1. Go to Admin Panel
2. Click "Manage Menu"
3. Look for "Bulk Insert Food Items" link
4. Review all 14 items
5. Click "Insert All Food Items" button
6. Verify items appear in the menu list

### Method 2: Using SQL Script

1. Open phpMyAdmin
2. Select your database
3. Go to SQL tab
4. Copy content from `INSERT_FOOD_ITEMS.sql`
5. Paste and execute

### Method 3: Manual Addition

1. Go to Admin Panel
2. Click "Manage Menu"
3. Click "Add New Item"
4. Fill in the form for each item
5. Click "Add Item"

---

## 📝 Database Structure

The food items are stored in the `menu_items` table with the following fields:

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
- **Appetizers:** 3 items (21%)
- **Main Course:** 6 items (43%)
- **Sandwiches:** 3 items (21%)
- **Desserts:** 2 items (14%)

### By Price Range
- **Budget (₱120-₱150):** 4 items
- **Mid-Range (₱180-₱220):** 5 items
- **Premium (₱280-₱450):** 5 items

---

## ✨ Menu Highlights

### Most Affordable
- Garlic Bread Platter: ₱120.00

### Most Expensive
- Beef Steak with Mushroom Sauce: ₱450.00

### Best Value
- Vegetarian Buddha Bowl: ₱280.00 (Nutritious and filling)

### Most Popular Category
- Main Courses: 6 items with diverse options

---

## 🔄 Managing Food Items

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
6. **Dietary Options:** Highlight vegetarian and health-conscious options
7. **Allergen Information:** Consider adding allergen warnings

---

## 🎨 Menu Display

The food items are displayed on:
- **Public Menu Page:** `/menu.php`
- **Admin Management:** `/admin/manage_menu.php`
- **Shopping Cart:** When items are added to cart
- **Order Confirmation:** When orders are placed

---

## 📱 Mobile Compatibility

All food items are optimized for:
- Desktop (1024px+)
- Tablet (768px - 1023px)
- Mobile (< 768px)

---

## 🔐 Security Notes

- Item descriptions are HTML-escaped for security
- Prices are validated as decimal numbers
- Categories are sanitized before storage
- SQL injection prevention is implemented
- User input is properly escaped

---

## 📞 Support

For issues with food items:
1. Check if items appear in database
2. Verify prices are correct
3. Ensure descriptions display properly
4. Check category assignments
5. Verify images load correctly (if applicable)

---

## 🎁 Combo Suggestions

Consider creating combo deals:
- **Appetizer + Main Course + Dessert**
- **Sandwich + Drink + Dessert**
- **Main Course + Salad + Drink**

---

**Status:** ✅ Complete with 14 Food Items
**Last Updated:** November 22, 2025
**Version:** 1.0 - Initial Food Items
