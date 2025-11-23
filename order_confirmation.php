<?php
include 'includes/db_connect.php';


if (!isset($_GET['order_id'])) {
    header("Location: index.php");
    exit();
}

$order_id = intval($_GET['order_id']);

// Fetch order details
$order_result = $conn->query("SELECT o.*, u.name, u.email, u.phone, u.address 
                              FROM orders o JOIN users u ON o.user_id = u.user_id 
                              WHERE o.order_id = $order_id");
$order = $order_result->fetch_assoc();

// Fetch order items
$items_result = $conn->query("SELECT oi.*, m.name AS item_name 
                               FROM order_items oi JOIN menu_items m 
                               ON oi.item_id = m.item_id 
                               WHERE oi.order_id = $order_id");
?>

<main class="order-confirmation">
    <div class="confirmation-header">
        <div class="success-icon">✓</div>
        <h2>Thank You for Your Order!</h2>
        <p class="confirmation-message">Your order has been successfully placed and is being prepared.</p>
    </div>

    <div class="order-details">
        <h3>Order Information</h3>
        <div class="details-grid">
            <div class="detail-item">
                <span class="detail-label">Order ID</span>
                <span class="detail-value">#<?php echo $order['order_id']; ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Name</span>
                <span class="detail-value"><?php echo htmlspecialchars($order['name']); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Email</span>
                <span class="detail-value"><?php echo htmlspecialchars($order['email']); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Phone</span>
                <span class="detail-value"><?php echo htmlspecialchars($order['phone']); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Address</span>
                <span class="detail-value"><?php echo htmlspecialchars($order['address']); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Status</span>
                <span class="detail-value status-badge"><?php echo htmlspecialchars($order['status']); ?></span>
            </div>
        </div>
    </div>

    <div class="ordered-items">
        <h3>Ordered Items</h3>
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
                <?php 
                $total = 0;
                while($item = $items_result->fetch_assoc()): 
                    $subtotal = $item['price'] * $item['quantity'];
                    $total += $subtotal;
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['item_name']); ?></td>
                    <td><?php echo number_format($item['price'],2); ?></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td><?php echo number_format($subtotal,2); ?></td>
                </tr>
                <?php endwhile; ?>
                <tr>
                    <td colspan="3"><strong>Total</strong></td>
                    <td><strong>₱<?php echo number_format($total,2); ?></strong></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="confirmation-actions">
        <a href="index.php" class="btn btn-primary">Back to Home</a>
    </div>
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

    /* ===== ORDER CONFIRMATION ===== */
    .order-confirmation {
        width: 95%;
        max-width: 900px;
        margin: 60px auto;
        background: white;
        padding: 50px;
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        position: relative;
    }

    /* ===== CONFIRMATION HEADER ===== */
    .confirmation-header {
        text-align: center;
        margin-bottom: 50px;
        padding-bottom: 30px;
        border-bottom: 2px solid #f0e6d8;
    }

    .success-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #d4a574 0%, #c9935f 100%);
        color: white;
        border-radius: 50%;
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 20px;
        box-shadow: 0 10px 30px rgba(212, 165, 116, 0.3);
    }

    .confirmation-header h2 {
        color: #5d4037;
        font-size: 2.8rem;
        font-family: 'Playfair Display', serif;
        font-weight: 800;
        letter-spacing: -1px;
        margin-bottom: 15px;
    }

    .confirmation-message {
        color: #5d4037;
        font-size: 1.1rem;
        font-weight: 300;
        letter-spacing: 0.5px;
    }

    /* ===== ORDER DETAILS ===== */
    .order-details {
        margin-bottom: 50px;
    }

    .order-details h3,
    .ordered-items h3 {
        color: #5d4037;
        font-size: 1.6rem;
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        letter-spacing: -0.5px;
        margin-bottom: 25px;
        text-align: center;
        position: relative;
        padding-bottom: 15px;
    }

    .order-details h3::after,
    .ordered-items h3::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 2px;
        background: linear-gradient(90deg, transparent, #d4a574, transparent);
    }

    .details-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }

    .detail-item {
        background: #faf7f2;
        padding: 20px;
        border-radius: 12px;
        border-left: 4px solid #d4a574;
        transition: all 0.3s ease;
    }

    .detail-item:hover {
        box-shadow: 0 8px 20px rgba(212, 165, 116, 0.15);
        transform: translateY(-2px);
    }

    .detail-label {
        display: block;
        color: #8d6e63;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }

    .detail-value {
        display: block;
        color: #2c1810;
        font-size: 1.05rem;
        font-weight: 600;
        font-family: 'Playfair Display', serif;
    }

    .status-badge {
        display: inline-block;
        background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        color: #155724;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 700;
        text-transform: capitalize;
    }

    /* ===== ORDERED ITEMS ===== */
    .ordered-items {
        margin-bottom: 40px;
    }

    .ordered-items table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 30px;
        border-radius: 12px;
        overflow: hidden;
    }

    .ordered-items th,
    .ordered-items td {
        padding: 18px 15px;
        border-bottom: 1px solid #f0e6d8;
        text-align: center;
        font-size: 0.95rem;
    }

    .ordered-items th {
        background: linear-gradient(135deg, #5d4037 0%, #4e342e 100%);
        color: white;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .ordered-items tbody tr {
        transition: all 0.3s ease;
    }

    .ordered-items tbody tr:hover {
        background-color: #faf7f2;
        box-shadow: inset 0 0 10px rgba(212, 165, 116, 0.1);
    }

    .ordered-items tbody tr:last-child {
        border-bottom: 2px solid #d4a574;
        background-color: #faf7f2;
        font-weight: 600;
    }

    .ordered-items tbody tr:last-child td {
        padding: 20px 15px;
        font-size: 1.1rem;
        color: #5d4037;
    }

    .ordered-items tbody tr:last-child td:first-child {
        text-align: left;
    }

    /* ===== CONFIRMATION ACTIONS ===== */
    .confirmation-actions {
        text-align: center;
        padding-top: 20px;
    }

    .btn {
        display: inline-block;
        padding: 16px 40px;
        background: linear-gradient(135deg, #d4a574 0%, #c9935f 100%);
        color: #2c1810;
        border-radius: 10px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.23, 1, 0.320, 1);
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-family: 'Lato', sans-serif;
    }

    .btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(212, 165, 116, 0.3);
        background: linear-gradient(135deg, #e0b589 0%, #d4a574 100%);
    }

    .btn:active {
        transform: translateY(0);
    }

    /* ===== RESPONSIVE ===== */
    @media screen and (max-width: 768px) {
        .order-confirmation {
            padding: 30px 20px;
            margin: 40px auto;
        }

        .confirmation-header h2 {
            font-size: 2rem;
        }

        .confirmation-message {
            font-size: 1rem;
        }

        .success-icon {
            width: 70px;
            height: 70px;
            font-size: 2.5rem;
        }

        .details-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .ordered-items th,
        .ordered-items td {
            padding: 12px 8px;
            font-size: 0.85rem;
        }

        .btn {
            padding: 14px 30px;
            font-size: 0.9rem;
        }
    }

    @media screen and (max-width: 480px) {
        .order-confirmation {
            padding: 20px 15px;
            margin: 30px auto;
            border-radius: 15px;
        }

        .confirmation-header h2 {
            font-size: 1.6rem;
        }

        .confirmation-message {
            font-size: 0.95rem;
        }

        .success-icon {
            width: 60px;
            height: 60px;
            font-size: 2rem;
            margin-bottom: 15px;
        }

        .order-details h3,
        .ordered-items h3 {
            font-size: 1.3rem;
            margin-bottom: 20px;
        }

        .detail-item {
            padding: 15px;
        }

        .detail-label {
            font-size: 0.8rem;
        }

        .detail-value {
            font-size: 1rem;
        }

        .ordered-items th,
        .ordered-items td {
            padding: 10px 6px;
            font-size: 0.75rem;
        }

        .btn {
            padding: 12px 20px;
            font-size: 0.8rem;
            width: 100%;
        }
    }
</style>
