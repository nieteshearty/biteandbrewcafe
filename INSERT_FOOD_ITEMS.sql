-- ============================================================================
-- BITE & BREW CAFÉ - FOOD ITEMS DATABASE INSERT SCRIPT
-- ============================================================================
-- This script inserts 14 food items into the menu_items table
-- Categories: Appetizers, Main Course, Sandwiches, Desserts
-- ============================================================================

-- APPETIZERS (3 items)
-- ============================================================================

INSERT INTO menu_items (name, description, price, category) VALUES 
('Garlic Bread Platter', 'Crispy toasted bread brushed with garlic butter and fresh parsley. Served with marinara sauce for dipping. Perfect starter for any meal.', 120.00, 'Appetizers');

INSERT INTO menu_items (name, description, price, category) VALUES 
('Mozzarella Sticks', 'Golden-fried mozzarella cheese sticks with a crispy exterior and melted center. Served with marinara and ranch dipping sauces.', 140.00, 'Appetizers');

INSERT INTO menu_items (name, description, price, category) VALUES 
('Chicken Wings Combo', 'Tender chicken wings tossed in your choice of Buffalo, BBQ, or Honey Garlic sauce. Served with celery sticks and blue cheese dip.', 180.00, 'Appetizers');

-- MAIN COURSES (6 items)
-- ============================================================================

INSERT INTO menu_items (name, description, price, category) VALUES 
('Grilled Salmon Fillet', 'Fresh Atlantic salmon fillet grilled to perfection with lemon butter sauce. Served with seasonal vegetables and jasmine rice.', 420.00, 'Main Course');

INSERT INTO menu_items (name, description, price, category) VALUES 
('Beef Steak with Mushroom Sauce', 'Premium cut beef steak cooked to your preference, topped with rich mushroom cream sauce. Accompanied by mashed potatoes and grilled asparagus.', 450.00, 'Main Course');

INSERT INTO menu_items (name, description, price, category) VALUES 
('Chicken Alfredo Pasta', 'Tender grilled chicken breast served over fettuccine pasta in a creamy Alfredo sauce with Parmesan cheese and fresh basil.', 320.00, 'Main Course');

INSERT INTO menu_items (name, description, price, category) VALUES 
('Shrimp Pad Thai', 'Succulent shrimp stir-fried with rice noodles, eggs, bean sprouts, and peanuts in a tangy tamarind sauce. Topped with crushed peanuts.', 350.00, 'Main Course');

INSERT INTO menu_items (name, description, price, category) VALUES 
('Vegetarian Buddha Bowl', 'Colorful mix of quinoa, roasted chickpeas, sweet potato, kale, avocado, and tahini dressing. A nutritious and delicious plant-based option.', 280.00, 'Main Course');

INSERT INTO menu_items (name, description, price, category) VALUES 
('Crispy Fried Chicken', 'Golden-fried chicken pieces with a crispy coating and juicy interior. Served with coleslaw, fries, and your choice of sauce.', 300.00, 'Main Course');

-- SANDWICHES & WRAPS (3 items)
-- ============================================================================

INSERT INTO menu_items (name, description, price, category) VALUES 
('Classic Club Sandwich', 'Triple-layered sandwich with turkey, bacon, lettuce, tomato, and mayo on toasted bread. Served with fries and a pickle.', 220.00, 'Sandwiches');

INSERT INTO menu_items (name, description, price, category) VALUES 
('Grilled Cheese & Tomato', 'Melted cheddar and Swiss cheese with fresh tomato slices on artisan bread, grilled until golden. Served with tomato soup.', 180.00, 'Sandwiches');

INSERT INTO menu_items (name, description, price, category) VALUES 
('Spicy Chicken Wrap', 'Grilled chicken breast with jalapeños, pepper jack cheese, lettuce, and chipotle mayo wrapped in a warm tortilla. Served with salsa.', 210.00, 'Sandwiches');

-- DESSERTS (2 items)
-- ============================================================================

INSERT INTO menu_items (name, description, price, category) VALUES 
('Chocolate Lava Cake', 'Warm chocolate cake with a molten center, served with vanilla ice cream and fresh berries. A decadent chocolate lover\'s dream.', 150.00, 'Desserts');

INSERT INTO menu_items (name, description, price, category) VALUES 
('Cheesecake Slice', 'Creamy New York-style cheesecake with a graham cracker crust and berry compote topping. Rich, smooth, and absolutely delicious.', 140.00, 'Desserts');

-- ============================================================================
-- SUMMARY
-- ============================================================================
-- Total Items Inserted: 14
-- Categories:
--   - Appetizers: 3 items
--   - Main Course: 6 items
--   - Sandwiches: 3 items
--   - Desserts: 2 items
-- Price Range: ₱120 - ₱450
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
