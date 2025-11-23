<?php
session_start();
include 'includes/db_connect.php';
include 'includes/header.php';

// Initialize cart array
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add item to cart
if (isset($_POST['add_to_cart'])) {
    $item_id = intval($_POST['item_id']);
    $quantity = intval($_POST['quantity']);

    if (isset($_SESSION['cart'][$item_id])) {
        $_SESSION['cart'][$item_id] += $quantity;
    } else {
        $_SESSION['cart'][$item_id] = $quantity;
    }

    $message = "Item added to cart!";
}

// Fetch cart items details
$cart_items = [];
$total = 0;
if (!empty($_SESSION['cart'])) {
    $ids = implode(",", array_keys($_SESSION['cart']));
    $result = $conn->query("SELECT * FROM menu_items WHERE item_id IN ($ids)");
    while ($row = $result->fetch_assoc()) {
        $row['quantity'] = $_SESSION['cart'][$row['item_id']];
        $row['subtotal'] = $row['price'] * $row['quantity'];
        $total += $row['subtotal'];
        $cart_items[] = $row;
    }
}

// Remove single item
if (isset($_GET['remove'])) {
    $remove_id = intval($_GET['remove']);
    unset($_SESSION['cart'][$remove_id]);
    header("Location: cart.php");
    exit();
}

// Clear entire cart
if (isset($_POST['clear_cart'])) {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit();
}

// Proceed to checkout
if (isset($_POST['checkout'])) {
    if (!empty($_SESSION['cart'])) {
        header("Location: checkout.php");
        exit();
    } else {
        $error = "Your cart is empty!";
    }
}
?>

<main class="cart-section">
    <h2>Your Cart</h2>

    <?php if (isset($message)) echo "<p class='success'>$message</p>"; ?>
    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

    <?php if (!empty($cart_items)): ?>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Price (₱)</th>
                    <th>Quantity</th>
                    <th>Subtotal (₱)</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td><?php echo number_format($item['price'], 2); ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td><?php echo number_format($item['subtotal'], 2); ?></td>
                        <td><a href="cart.php?remove=<?php echo $item['item_id']; ?>" class="remove">Remove</a></td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="3"><strong>Total</strong></td>
                    <td colspan="2"><strong>₱<?php echo number_format($total, 2); ?></strong></td>
                </tr>
            </tbody>
        </table>

        <div class="cart-actions">
            <form method="post">
                <button type="submit" name="clear_cart" class="clear-btn">Clear Cart</button>
                <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
            </form>
        </div>

    <?php else: ?>
        <p class="cart-section > p:not(.success):not(.error)">Your cart is empty.</p>
    <?php endif; ?>
</main>

<style>
    /* ===== GLOBAL RESET ===== */
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Lato:wght@300;400;700&display=swap');

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    html {
        scroll-behavior: smooth;
    }

    body {
        background: linear-gradient(180deg, #faf7f2 0%, #f5f0e8 100%);
        color: #2c1810;
        line-height: 1.7;
        font-family: 'Lato', 'Segoe UI', sans-serif;
        font-weight: 400;
        letter-spacing: 0.3px;
    }

    a {
        text-decoration: none;
        color: inherit;
    }

    /* ===== CART SECTION ===== */
    .cart-section {
        width: 95%;
        max-width: 1000px;
        margin: 60px auto;
        background: white;
        padding: 50px;
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        position: relative;
    }

    .cart-section h2 {
        text-align: center;
        color: #5d4037;
        margin-bottom: 15px;
        font-size: 2.8rem;
        font-family: 'Playfair Display', serif;
        font-weight: 800;
        letter-spacing: -1px;
    }

    .cart-section > p:first-of-type {
        text-align: center;
        color: #d4a574;
        font-size: 0.95rem;
        margin-bottom: 35px;
        font-weight: 500;
        letter-spacing: 0.5px;
    }

    /* ===== MESSAGES ===== */
    .success {
        background: #d4edda;
        color: #155724;
        padding: 15px 20px;
        border-radius: 10px;
        margin-bottom: 25px;
        text-align: center;
        font-weight: 500;
        border-left: 4px solid #28a745;
    }

    .error {
        background: #f8d7da;
        color: #721c24;
        padding: 15px 20px;
        border-radius: 10px;
        margin-bottom: 25px;
        text-align: center;
        font-weight: 500;
        border-left: 4px solid #dc3545;
    }

    /* ===== TABLE STYLING ===== */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 35px;
        overflow: hidden;
        border-radius: 12px;
    }

    th {
        background: linear-gradient(135deg, #5d4037 0%, #4e342e 100%);
        color: white;
        padding: 18px 15px;
        text-align: center;
        font-weight: 700;
        font-size: 0.95rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    td {
        padding: 18px 15px;
        border-bottom: 1px solid #f0e6d8;
        text-align: center;
        font-size: 0.95rem;
    }

    tbody tr {
        transition: all 0.3s ease;
    }

    tbody tr:hover {
        background-color: #faf7f2;
        box-shadow: inset 0 0 10px rgba(212, 165, 116, 0.1);
    }

    tbody tr:last-child {
        border-bottom: 2px solid #d4a574;
        background-color: #faf7f2;
        font-weight: 600;
    }

    tbody tr:last-child td {
        padding: 20px 15px;
        font-size: 1.1rem;
        color: #5d4037;
    }

    tbody tr:last-child td:first-child {
        text-align: left;
    }

    /* ===== REMOVE LINK ===== */
    .remove {
        color: #d4a574;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 6px;
        transition: all 0.3s ease;
        display: inline-block;
    }

    .remove:hover {
        background-color: rgba(212, 165, 116, 0.2);
        color: #c9935f;
        transform: scale(1.05);
    }

    /* ===== CART ACTIONS ===== */
    .cart-actions {
        display: flex;
        justify-content: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .cart-actions form {
        display: flex;
        gap: 20px;
        align-items: center;
        flex-wrap: wrap;
        justify-content: center;
    }

    .cart-actions button,
    .cart-actions a {
        padding: 14px 35px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 700;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s cubic-bezier(0.23, 1, 0.320, 1);
        display: inline-block;
        font-family: 'Lato', sans-serif;
    }

    .clear-btn {
        background: linear-gradient(135deg, #e8b4b8 0%, #d9a0a5 100%);
        color: #fff;
        border: none;
    }

    .clear-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(217, 160, 165, 0.3);
        background: linear-gradient(135deg, #d9a0a5 0%, #ca8c91 100%);
    }

    .checkout-btn {
        background: linear-gradient(135deg, #d4a574 0%, #c9935f 100%);
        color: #2c1810;
        border: none;
    }

    .checkout-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(212, 165, 116, 0.3);
        background: linear-gradient(135deg, #e0b589 0%, #d4a574 100%);
    }

    /* ===== EMPTY CART MESSAGE ===== */
    .cart-section > p:not(.success):not(.error) {
        text-align: center;
        font-size: 1.1rem;
        color: #5d4037;
        padding: 40px;
        background: linear-gradient(135deg, #faf7f2 0%, #f5f0e8 100%);
        border-radius: 12px;
        border-left: 4px solid #d4a574;
    }

    /* ===== RESPONSIVE ===== */
    @media screen and (max-width: 768px) {
        .cart-section {
            padding: 30px 20px;
            margin: 40px auto;
        }

        .cart-section h2 {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .cart-section > p:first-of-type {
            font-size: 0.9rem;
            margin-bottom: 25px;
        }

        table {
            font-size: 0.85rem;
        }

        th,
        td {
            padding: 12px 8px;
        }

        .cart-actions {
            gap: 10px;
        }

        .cart-actions button,
        .cart-actions a {
            padding: 12px 25px;
            font-size: 0.85rem;
            flex: 1;
            min-width: 140px;
        }
    }

    @media screen and (max-width: 480px) {
        .cart-section {
            padding: 20px 15px;
            margin: 30px auto;
            border-radius: 15px;
        }

        .cart-section h2 {
            font-size: 1.6rem;
            margin-bottom: 8px;
        }

        .cart-section > p:first-of-type {
            font-size: 0.85rem;
            margin-bottom: 20px;
        }

        table {
            font-size: 0.75rem;
        }

        th,
        td {
            padding: 10px 6px;
        }

        .cart-actions {
            gap: 8px;
        }

        .cart-actions button,
        .cart-actions a {
            padding: 10px 15px;
            font-size: 0.75rem;
            flex: 1;
            min-width: 100px;
        }

        .remove {
            padding: 4px 8px;
            font-size: 0.75rem;
        }
    }
</style>