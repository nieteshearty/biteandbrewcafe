<?php
include 'includes/db_connect.php';

// Menu items to add
$menu_items = [
    // Pizzas
    ['name' => 'Pepperoni Classic', 'description' => 'Traditional pepperoni pizza with mozzarella and tomato sauce', 'price' => 299.00, 'category' => 'Pizza', 'featured' => 1],
    ['name' => 'Four Cheese Overload', 'description' => 'Mozzarella, cheddar, parmesan, and feta cheese blend', 'price' => 349.00, 'category' => 'Pizza', 'featured' => 1],
    ['name' => 'Hawaiian Supreme', 'description' => 'Ham, pineapple, and bell peppers on a crispy crust', 'price' => 329.00, 'category' => 'Pizza', 'featured' => 0],
    ['name' => 'BBQ Chicken Pizza', 'description' => 'Grilled chicken, BBQ sauce, onions, and cilantro', 'price' => 339.00, 'category' => 'Pizza', 'featured' => 1],
    
    // Pasta
    ['name' => 'Creamy Alfredo Pasta', 'description' => 'Fettuccine with creamy parmesan sauce and garlic', 'price' => 249.00, 'category' => 'Pasta', 'featured' => 0],
    ['name' => 'Spaghetti Bolognese', 'description' => 'Spaghetti with rich meat sauce and fresh basil', 'price' => 259.00, 'category' => 'Pasta', 'featured' => 0],
    ['name' => 'Pesto Basil Pasta', 'description' => 'Penne with fresh basil pesto and pine nuts', 'price' => 269.00, 'category' => 'Pasta', 'featured' => 0],
    ['name' => 'Carbonara Special', 'description' => 'Creamy carbonara with bacon and pecorino cheese', 'price' => 279.00, 'category' => 'Pasta', 'featured' => 0],
    
    // Beverages
    ['name' => 'Iced Caramel Macchiato', 'description' => 'Espresso with steamed milk and caramel drizzle', 'price' => 129.00, 'category' => 'Beverages', 'featured' => 1],
    ['name' => 'Mocha Latte', 'description' => 'Rich chocolate and espresso with creamy milk foam', 'price' => 139.00, 'category' => 'Beverages', 'featured' => 0],
    ['name' => 'Classic Milk Tea', 'description' => 'Smooth milk tea with a hint of sweetness', 'price' => 99.00, 'category' => 'Beverages', 'featured' => 0],
    ['name' => 'Strawberry Lemonade', 'description' => 'Refreshing strawberry and lemon blend with fresh fruit', 'price' => 109.00, 'category' => 'Beverages', 'featured' => 0],
];

// Check if items already exist
$check_stmt = $conn->prepare("SELECT COUNT(*) as count FROM menu_items WHERE name = ?");

$added_count = 0;
$skipped_count = 0;

foreach ($menu_items as $item) {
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
            echo "✓ Added: " . $item['name'] . "<br>";
        } else {
            echo "✗ Error adding: " . $item['name'] . "<br>";
        }
        $insert_stmt->close();
    } else {
        $skipped_count++;
        echo "- Skipped (already exists): " . $item['name'] . "<br>";
    }
}

$check_stmt->close();

echo "<br><strong>Summary:</strong><br>";
echo "Added: " . $added_count . " items<br>";
echo "Skipped: " . $skipped_count . " items<br>";
echo "<br><a href='index.php'>Back to Home</a>";
?>
