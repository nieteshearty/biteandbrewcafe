<?php
session_start();
include 'includes/db_connect.php';
include 'includes/header.php';

// Redirect if cart is empty
if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

// Fetch cart items and calculate total
$cart_items = [];
$total = 0;
$ids = implode(",", array_keys($_SESSION['cart']));
$result = $conn->query("SELECT * FROM menu_items WHERE item_id IN ($ids)");

while ($row = $result->fetch_assoc()) {
    $row['quantity'] = $_SESSION['cart'][$row['item_id']];
    $row['subtotal'] = $row['price'] * $row['quantity'];
    $total += $row['subtotal'];
    $cart_items[] = $row;
}

// Process checkout form
if (isset($_POST['place_order'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $status = 'Pending';
    $order_date = date('Y-m-d H:i:s');

    // Insert user into users table if not exists
    $user_id = 0;
    $user_check = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $user_check->bind_param("s", $email);
    $user_check->execute();
    $user_check->bind_result($user_id);
    $user_check->fetch();
    $user_check->close();

    if (!$user_id) {
        $insert_user = $conn->prepare("INSERT INTO users (name, email, phone, address, created_at) VALUES (?, ?, ?, ?, NOW())");
        $insert_user->bind_param("ssss", $name, $email, $phone, $address);
        $insert_user->execute();
        $user_id = $insert_user->insert_id;
        $insert_user->close();
    }

    // Insert order
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, status, order_date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("idss", $user_id, $total, $status, $order_date);
    $stmt->execute();
    $order_id = $stmt->insert_id;
    $stmt->close();

    // Insert order items
    $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, item_id, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($cart_items as $item) {
        $stmt_item->bind_param("iiid", $order_id, $item['item_id'], $item['quantity'], $item['price']);
        $stmt_item->execute();
    }
    $stmt_item->close();

    // Clear cart
    unset($_SESSION['cart']);

    // Redirect to confirmation
    header("Location: order_confirmation.php?order_id=$order_id");
    exit();
}
?>

<main class="checkout-section">
    <h2>Checkout</h2>

    <h3>Your Order</h3>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Price (₱)</th>
                <th>Quantity</th>
                <th>Subtotal (₱)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cart_items as $item): ?>
            <tr>
                <td><?php echo htmlspecialchars($item['name']); ?></td>
                <td><?php echo number_format($item['price'],2); ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td><?php echo number_format($item['subtotal'],2); ?></td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="3"><strong>Total</strong></td>
                <td><strong>₱<?php echo number_format($total,2); ?></strong></td>
            </tr>
        </tbody>
    </table>

    <h3>Customer Details</h3>
    <form method="post" class="checkout-form">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="text" name="phone" placeholder="Phone Number" required>
        <textarea name="address" placeholder="Delivery Address" required></textarea>
        <button type="submit" name="place_order">Place Order</button>
    </form>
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

    /* ===== CHECKOUT SECTION ===== */
    .checkout-section {
        width: 95%;
        max-width: 900px;
        margin: 60px auto;
        background: white;
        padding: 50px;
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        position: relative;
    }

    .checkout-section h2 {
        text-align: center;
        color: #5d4037;
        margin-bottom: 40px;
        font-size: 2.8rem;
        font-family: 'Playfair Display', serif;
        font-weight: 800;
        letter-spacing: -1px;
    }

    .checkout-section h3 {
        text-align: center;
        color: #5d4037;
        margin-bottom: 25px;
        margin-top: 35px;
        font-size: 1.6rem;
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        letter-spacing: -0.5px;
        position: relative;
        padding-bottom: 15px;
    }

    .checkout-section h3::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 2px;
        background: linear-gradient(90deg, transparent, #d4a574, transparent);
    }

    /* ===== TABLE STYLING ===== */
    .checkout-section table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 35px;
        border-radius: 12px;
        overflow: hidden;
    }

    .checkout-section th,
    .checkout-section td {
        padding: 18px 15px;
        border-bottom: 1px solid #f0e6d8;
        text-align: center;
        font-size: 0.95rem;
    }

    .checkout-section th {
        background: linear-gradient(135deg, #5d4037 0%, #4e342e 100%);
        color: white;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .checkout-section tbody tr {
        transition: all 0.3s ease;
    }

    .checkout-section tbody tr:hover {
        background-color: #faf7f2;
        box-shadow: inset 0 0 10px rgba(212, 165, 116, 0.1);
    }

    .checkout-section tbody tr:last-child {
        border-bottom: 2px solid #d4a574;
        background-color: #faf7f2;
        font-weight: 600;
    }

    .checkout-section tbody tr:last-child td {
        padding: 20px 15px;
        font-size: 1.1rem;
        color: #5d4037;
    }

    .checkout-section tbody tr:last-child td:first-child {
        text-align: left;
    }

    /* ===== FORM STYLING ===== */
    .checkout-form {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .checkout-form input,
    .checkout-form textarea {
        padding: 14px 16px;
        border-radius: 10px;
        border: 2px solid #e0e0e0;
        font-size: 0.95rem;
        width: 100%;
        font-family: 'Lato', sans-serif;
        transition: all 0.3s ease;
        color: #2c1810;
        background: #fafafa;
    }

    .checkout-form input::placeholder,
    .checkout-form textarea::placeholder {
        color: #a0a0a0;
    }

    .checkout-form input:focus,
    .checkout-form textarea:focus {
        outline: none;
        border-color: #d4a574;
        box-shadow: 0 0 0 3px rgba(212, 165, 116, 0.1);
        background: white;
    }

    .checkout-form textarea {
        resize: vertical;
        height: 120px;
        line-height: 1.6;
    }

    .checkout-form button {
        padding: 16px 40px;
        background: linear-gradient(135deg, #d4a574 0%, #c9935f 100%);
        color: #2c1810;
        font-weight: 700;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.23, 1, 0.320, 1);
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-family: 'Lato', sans-serif;
        margin-top: 10px;
    }

    .checkout-form button:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(212, 165, 116, 0.3);
        background: linear-gradient(135deg, #e0b589 0%, #d4a574 100%);
    }

    .checkout-form button:active {
        transform: translateY(0);
    }

    /* ===== RESPONSIVE ===== */
    @media screen and (max-width: 768px) {
        .checkout-section {
            padding: 30px 20px;
            margin: 40px auto;
        }

        .checkout-section h2 {
            font-size: 2rem;
            margin-bottom: 30px;
        }

        .checkout-section h3 {
            font-size: 1.3rem;
            margin-top: 25px;
            margin-bottom: 20px;
        }

        .checkout-section th,
        .checkout-section td {
            padding: 12px 8px;
            font-size: 0.85rem;
        }

        .checkout-form input,
        .checkout-form textarea {
            padding: 12px 14px;
            font-size: 0.9rem;
        }

        .checkout-form textarea {
            height: 100px;
        }

        .checkout-form button {
            padding: 14px 30px;
            font-size: 0.9rem;
        }
    }

    @media screen and (max-width: 480px) {
        .checkout-section {
            padding: 20px 15px;
            margin: 30px auto;
            border-radius: 15px;
        }

        .checkout-section h2 {
            font-size: 1.6rem;
            margin-bottom: 25px;
        }

        .checkout-section h3 {
            font-size: 1.2rem;
            margin-top: 20px;
            margin-bottom: 15px;
        }

        .checkout-section th,
        .checkout-section td {
            padding: 10px 6px;
            font-size: 0.75rem;
        }

        .checkout-form input,
        .checkout-form textarea {
            padding: 10px 12px;
            font-size: 0.85rem;
        }

        .checkout-form textarea {
            height: 80px;
        }

        .checkout-form button {
            padding: 12px 20px;
            font-size: 0.8rem;
        }
    }
</style>
