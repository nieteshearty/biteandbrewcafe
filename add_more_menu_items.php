<?php
include 'includes/db_connect.php';

// Additional menu items to add
$additional_items = [
    // More Pizzas
    ['name' => 'Veggie Delight', 'description' => 'Fresh vegetables with mozzarella and tomato sauce', 'price' => 279.00, 'category' => 'Pizza', 'featured' => 0],
    ['name' => 'Meat Lovers Supreme', 'description' => 'Pepperoni, ham, bacon, and sausage blend', 'price' => 379.00, 'category' => 'Pizza', 'featured' => 1],
    ['name' => 'Spicy Jalapeño', 'description' => 'Jalapeños, onions, and spicy peppers', 'price' => 309.00, 'category' => 'Pizza', 'featured' => 0],
    ['name' => 'Mushroom Truffle', 'description' => 'Mixed mushrooms with truffle oil and parmesan', 'price' => 359.00, 'category' => 'Pizza', 'featured' => 0],
    ['name' => 'Seafood Delight', 'description' => 'Shrimp, squid, and clams with garlic sauce', 'price' => 399.00, 'category' => 'Pizza', 'featured' => 0],
    
    // More Pasta
    ['name' => 'Aglio e Olio', 'description' => 'Spaghetti with garlic, olive oil, and red pepper flakes', 'price' => 239.00, 'category' => 'Pasta', 'featured' => 0],
    ['name' => 'Seafood Pasta', 'description' => 'Mixed seafood with white wine sauce', 'price' => 319.00, 'category' => 'Pasta', 'featured' => 0],
    ['name' => 'Lasagna Classico', 'description' => 'Layers of pasta, meat sauce, and cheese', 'price' => 289.00, 'category' => 'Pasta', 'featured' => 0],
    ['name' => 'Ravioli Ricotta', 'description' => 'Cheese-filled ravioli with tomato sauce', 'price' => 269.00, 'category' => 'Pasta', 'featured' => 0],
    ['name' => 'Fettuccine Marinara', 'description' => 'Fettuccine with fresh tomato and basil sauce', 'price' => 249.00, 'category' => 'Pasta', 'featured' => 0],
    
    // Appetizers
    ['name' => 'Garlic Bread', 'description' => 'Crispy bread with garlic butter and herbs', 'price' => 89.00, 'category' => 'Appetizers', 'featured' => 0],
    ['name' => 'Mozzarella Sticks', 'description' => 'Fried mozzarella cheese with marinara sauce', 'price' => 119.00, 'category' => 'Appetizers', 'featured' => 0],
    ['name' => 'Chicken Wings', 'description' => 'Crispy wings with BBQ or buffalo sauce', 'price' => 149.00, 'category' => 'Appetizers', 'featured' => 0],
    ['name' => 'Bruschetta', 'description' => 'Toasted bread with tomato, basil, and garlic', 'price' => 99.00, 'category' => 'Appetizers', 'featured' => 0],
    ['name' => 'Calamari Rings', 'description' => 'Fried squid rings with lemon aioli', 'price' => 159.00, 'category' => 'Appetizers', 'featured' => 0],
    
    // Salads
    ['name' => 'Caesar Salad', 'description' => 'Romaine lettuce with parmesan and croutons', 'price' => 129.00, 'category' => 'Salads', 'featured' => 0],
    ['name' => 'Greek Salad', 'description' => 'Fresh vegetables with feta cheese and olives', 'price' => 139.00, 'category' => 'Salads', 'featured' => 0],
    ['name' => 'Garden Fresh Salad', 'description' => 'Mixed greens with seasonal vegetables', 'price' => 119.00, 'category' => 'Salads', 'featured' => 0],
    ['name' => 'Caprese Salad', 'description' => 'Tomato, mozzarella, and basil with balsamic', 'price' => 149.00, 'category' => 'Salads', 'featured' => 0],
    
    // Desserts
    ['name' => 'Chocolate Cake', 'description' => 'Rich chocolate cake with chocolate frosting', 'price' => 99.00, 'category' => 'Desserts', 'featured' => 0],
    ['name' => 'Tiramisu', 'description' => 'Classic Italian dessert with mascarpone and cocoa', 'price' => 109.00, 'category' => 'Desserts', 'featured' => 0],
    ['name' => 'Cheesecake', 'description' => 'Creamy cheesecake with berry topping', 'price' => 119.00, 'category' => 'Desserts', 'featured' => 0],
    ['name' => 'Brownie Sundae', 'description' => 'Warm brownie with ice cream and chocolate sauce', 'price' => 129.00, 'category' => 'Desserts', 'featured' => 0],
    ['name' => 'Panna Cotta', 'description' => 'Silky Italian cream dessert with fruit coulis', 'price' => 99.00, 'category' => 'Desserts', 'featured' => 0],
    
    // More Beverages
    ['name' => 'Espresso', 'description' => 'Strong and bold single shot espresso', 'price' => 69.00, 'category' => 'Beverages', 'featured' => 0],
    ['name' => 'Cappuccino', 'description' => 'Espresso with steamed milk and foam', 'price' => 89.00, 'category' => 'Beverages', 'featured' => 0],
    ['name' => 'Americano', 'description' => 'Espresso diluted with hot water', 'price' => 79.00, 'category' => 'Beverages', 'featured' => 0],
    ['name' => 'Flat White', 'description' => 'Espresso with velvety steamed milk', 'price' => 99.00, 'category' => 'Beverages', 'featured' => 0],
    ['name' => 'Iced Coffee', 'description' => 'Cold brew coffee with ice and milk', 'price' => 89.00, 'category' => 'Beverages', 'featured' => 0],
    ['name' => 'Vanilla Latte', 'description' => 'Smooth latte with vanilla syrup', 'price' => 109.00, 'category' => 'Beverages', 'featured' => 0],
    ['name' => 'Hazelnut Cappuccino', 'description' => 'Cappuccino with hazelnut flavor', 'price' => 119.00, 'category' => 'Beverages', 'featured' => 0],
    ['name' => 'Iced Matcha Latte', 'description' => 'Green tea matcha with cold milk', 'price' => 129.00, 'category' => 'Beverages', 'featured' => 0],
    ['name' => 'Mango Smoothie', 'description' => 'Fresh mango blended with yogurt', 'price' => 119.00, 'category' => 'Beverages', 'featured' => 0],
    ['name' => 'Berry Blast Smoothie', 'description' => 'Mixed berries with yogurt and honey', 'price' => 129.00, 'category' => 'Beverages', 'featured' => 0],
    ['name' => 'Iced Tea', 'description' => 'Refreshing iced tea with lemon', 'price' => 79.00, 'category' => 'Beverages', 'featured' => 0],
    ['name' => 'Mango Juice', 'description' => 'Fresh mango juice', 'price' => 89.00, 'category' => 'Beverages', 'featured' => 0],
    ['name' => 'Orange Juice', 'description' => 'Freshly squeezed orange juice', 'price' => 89.00, 'category' => 'Beverages', 'featured' => 0],
];

// Check if items already exist
$check_stmt = $conn->prepare("SELECT COUNT(*) as count FROM menu_items WHERE name = ?");

$added_count = 0;
$skipped_count = 0;
$errors = [];

foreach ($additional_items as $item) {
    $check_stmt->bind_param("s", $item['name']);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    $row = $result->fetch_assoc();
    
    if ($row['count'] == 0) {
        // Item doesn't exist, add it
        $insert_stmt = $conn->prepare("INSERT INTO menu_items (name, description, price, category, featured) VALUES (?, ?, ?, ?, ?)");
        $insert_stmt->bind_param("ssdsi", $item['name'], $item['description'], $item['price'], $item['category'], $item['featured']);
        
        if ($insert_stmt->execute()) {
            $added_count++;
            echo "✓ Added: " . $item['name'] . " (" . $item['category'] . ") - ₱" . number_format($item['price'], 2) . "<br>";
        } else {
            $skipped_count++;
            $errors[] = "Error adding: " . $item['name'];
            echo "✗ Error adding: " . $item['name'] . "<br>";
        }
        $insert_stmt->close();
    } else {
        $skipped_count++;
        echo "- Skipped (already exists): " . $item['name'] . "<br>";
    }
}

$check_stmt->close();

echo "<br><hr><br>";
echo "<h2>Summary:</h2>";
echo "<strong>Added:</strong> " . $added_count . " items<br>";
echo "<strong>Skipped:</strong> " . $skipped_count . " items<br>";

if (!empty($errors)) {
    echo "<br><strong>Errors:</strong><br>";
    foreach ($errors as $error) {
        echo "- " . $error . "<br>";
    }
}

// Get total menu items count
$total_result = $conn->query("SELECT COUNT(*) as total FROM menu_items");
$total_row = $total_result->fetch_assoc();
echo "<br><strong>Total Menu Items Now:</strong> " . $total_row['total'] . "<br>";

// Get items by category
echo "<br><strong>Items by Category:</strong><br>";
$category_result = $conn->query("SELECT category, COUNT(*) as count FROM menu_items GROUP BY category ORDER BY category ASC");
while ($cat_row = $category_result->fetch_assoc()) {
    echo "- " . $cat_row['category'] . ": " . $cat_row['count'] . " items<br>";
}

echo "<br><a href='index.php' style='padding: 10px 20px; background: #d4a574; color: #2c1810; border-radius: 5px; text-decoration: none; font-weight: bold;'>Back to Home</a>";
?>
