-- ============================================================================
-- BITE & BREW CAFÉ - MENU ITEMS DATABASE INSERT SCRIPT
-- ============================================================================
-- This script inserts 15 menu items into the menu_items table
-- Categories: Pizza, Iced Tea, Café, Beverages
-- ============================================================================

-- PIZZAS (5 items)
-- ============================================================================

INSERT INTO menu_items (name, description, price, category) VALUES 
('Margherita Pizza', 'Classic pizza with fresh mozzarella, basil, and tomato sauce. A timeless Italian favorite with a perfect balance of flavors.', 250.00, 'Pizza');

INSERT INTO menu_items (name, description, price, category) VALUES 
('Pepperoni Delight', 'Loaded with crispy pepperoni slices, melted cheese, and our signature tomato sauce. A meat lover\'s dream pizza.', 280.00, 'Pizza');

INSERT INTO menu_items (name, description, price, category) VALUES 
('Vegetarian Garden', 'Fresh vegetables including bell peppers, mushrooms, onions, olives, and spinach on a thin crust. Perfect for health-conscious diners.', 260.00, 'Pizza');

INSERT INTO menu_items (name, description, price, category) VALUES 
('BBQ Chicken Supreme', 'Tender grilled chicken, crispy bacon, red onions, and BBQ sauce on a golden crust. A smoky and savory masterpiece.', 300.00, 'Pizza');

INSERT INTO menu_items (name, description, price, category) VALUES 
('Four Cheese Fusion', 'A blend of mozzarella, cheddar, feta, and parmesan cheeses. Perfect for cheese lovers seeking a rich and creamy experience.', 290.00, 'Pizza');

-- ICED TEAS (4 items)
-- ============================================================================

INSERT INTO menu_items (name, description, price, category) VALUES 
('Blueberry Basil Iced Tea', 'Black tea cold-steeped with fresh basil and muddled blueberries. A refreshing blend of fruity and herbal notes.', 180.00, 'Iced Tea');

INSERT INTO menu_items (name, description, price, category) VALUES 
('Mango Passion Iced Tea', 'Tropical mango and passion fruit flavors combined with chilled green tea. A vibrant and exotic refreshment.', 190.00, 'Iced Tea');

INSERT INTO menu_items (name, description, price, category) VALUES 
('Lemon Mint Cooler', 'Crisp lemon juice, fresh mint leaves, and cold-brewed tea. A classic combination that\'s perfect for hot days.', 170.00, 'Iced Tea');

INSERT INTO menu_items (name, description, price, category) VALUES 
('Strawberry Hibiscus Blend', 'Tart hibiscus tea infused with fresh strawberries and a hint of vanilla. A beautiful and delicious iced tea experience.', 185.00, 'Iced Tea');

-- CAFÉ DRINKS (4 items)
-- ============================================================================

INSERT INTO menu_items (name, description, price, category) VALUES 
('The "Dirty Chai" Float', 'Spiced masala chai ice latte with a shot of espresso and vanilla ice cream. A unique blend of warm spices and coffee.', 150.00, 'Café');

INSERT INTO menu_items (name, description, price, category) VALUES 
('Caramel Macchiato', 'Rich espresso topped with steamed milk and a generous drizzle of caramel sauce. Smooth, creamy, and indulgent.', 140.00, 'Café');

INSERT INTO menu_items (name, description, price, category) VALUES 
('Vanilla Latte Delight', 'Smooth espresso combined with velvety steamed milk and Madagascar vanilla. A comforting classic with a subtle sweetness.', 130.00, 'Café');

INSERT INTO menu_items (name, description, price, category) VALUES 
('Mocha Chocolate Dream', 'Bold espresso blended with rich chocolate and creamy milk. A decadent treat for chocolate and coffee lovers alike.', 160.00, 'Café');

-- BEVERAGES (2 items)
-- ============================================================================

INSERT INTO menu_items (name, description, price, category) VALUES 
('Fresh Orange Juice', 'Freshly squeezed orange juice made from premium oranges. Packed with vitamin C and natural sweetness.', 120.00, 'Beverages');

INSERT INTO menu_items (name, description, price, category) VALUES 
('Iced Chocolate Shake', 'Creamy chocolate shake blended with ice cream and topped with whipped cream. A delicious indulgence for any time of day.', 175.00, 'Beverages');

-- ============================================================================
-- SUMMARY
-- ============================================================================
-- Total Items Inserted: 15
-- Categories:
--   - Pizza: 5 items
--   - Iced Tea: 4 items
--   - Café: 4 items
--   - Beverages: 2 items
-- ============================================================================
-- HOW TO USE THIS SCRIPT:
-- ============================================================================
-- 1. Open phpMyAdmin or MySQL client
-- 2. Select your bite_and_brew_cafe database
-- 3. Go to SQL tab
-- 4. Copy and paste the entire content of this file
-- 5. Click "Go" to execute
-- 6. Verify items appear in Manage Menu page
-- ============================================================================
