<?php
session_start();
include 'includes/db_connect.php';
include 'includes/header.php';

// Redirect if user not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch all menu items
$stmt = $conn->prepare("SELECT * FROM menu_items ORDER BY category, name");
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Menu - Bite & Brew Café</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">

    <style>
        /* ===== GLOBAL RESET ===== */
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

        /* ===== MENU HERO SECTION ===== */
        #menu {
            padding: 60px 20px 50px;
            background: linear-gradient(135deg, rgba(93, 64, 55, 0.9) 0%, rgba(78, 52, 46, 0.9) 100%), url('assets/images/hero.jpg') center/cover no-repeat;
            background-blend-mode: overlay;
            color: white;
            text-align: center;
            position: relative;
            margin-top: 0;
        }

        #menu::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 50%, rgba(212, 165, 116, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        #menu h2 {
            font-size: 2.8rem;
            font-family: 'Playfair Display', serif;
            font-weight: 800;
            margin-bottom: 12px;
            text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 1;
            letter-spacing: -1px;
        }

        #menu > p {
            font-size: 1rem;
            font-weight: 300;
            letter-spacing: 0.5px;
            position: relative;
            z-index: 1;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.2);
        }

        /* ===== MENU CONTAINER ===== */
        .menu-container {
            max-width: 1600px;
            margin: -30px auto 0;
            padding: 40px 15px;
            position: relative;
            z-index: 10;
        }

        /* ===== CATEGORY SECTION ===== */
        .menu-category {
            margin-bottom: 45px;
        }

        .menu-category h3 {
            font-size: 1.6rem;
            font-family: 'Playfair Display', serif;
            color: #5d4037;
            margin-bottom: 25px;
            text-align: center;
            position: relative;
            padding-bottom: 12px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .menu-category h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 2px;
            background: linear-gradient(90deg, transparent, #d4a574, transparent);
        }

        /* ===== MENU GRID ===== */
        .menu-items {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 35px;
        }

        /* ===== INDIVIDUAL MENU ITEM ===== */
        .menu-item {
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.23, 1, 0.320, 1);
            position: relative;
            display: flex;
            flex-direction: column;
        }

        .menu-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #d4a574, #c9935f);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s ease;
            z-index: 2;
        }

        .menu-item:hover::before {
            transform: scaleX(1);
        }

        .menu-item:hover {
            transform: translateY(-15px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }

        .menu-item-image {
            width: 100%;
            height: 180px;
            overflow: hidden;
            position: relative;
        }

        .menu-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .menu-item:hover img {
            transform: scale(1.08);
        }

        .menu-item-content {
            padding: 18px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .menu-item h4 {
            font-size: 1.1rem;
            color: #2c1810;
            margin-bottom: 6px;
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            letter-spacing: -0.3px;
            line-height: 1.3;
        }

        .menu-item-description {
            font-size: 0.8rem;
            color: #5d4037;
            margin-bottom: 12px;
            line-height: 1.4;
            flex: 1;
            font-weight: 300;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .menu-item-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }

        .menu-item-price {
            font-size: 1.1rem;
            font-weight: 700;
            color: #d4a574;
            font-family: 'Playfair Display', serif;
            white-space: nowrap;
        }

        .menu-item-form {
            display: flex;
            gap: 5px;
            align-items: center;
        }

        .menu-item input[type="number"] {
            width: 45px;
            padding: 6px 4px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            text-align: center;
            font-size: 0.8rem;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        .menu-item input[type="number"]:focus {
            outline: none;
            border-color: #d4a574;
            box-shadow: 0 0 0 2px rgba(212, 165, 116, 0.1);
        }

        .menu-item button {
            padding: 8px 12px;
            background: linear-gradient(135deg, #d4a574 0%, #c9935f 100%);
            color: #2c1810;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            white-space: nowrap;
            font-family: inherit;
        }

        .menu-item button:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(212, 165, 116, 0.3);
            background: linear-gradient(135deg, #e0b589 0%, #d4a574 100%);
        }

        .menu-item button:active {
            transform: translateY(0);
        }

        /* ===== RESPONSIVE ===== */
        /* Large Desktop: 4 columns */
        @media screen and (min-width: 1400px) {
            .menu-items {
                grid-template-columns: repeat(4, 1fr);
                gap: 18px;
            }
        }

        /* Desktop: 3 columns */
        @media screen and (max-width: 1399px) and (min-width: 1025px) {
            .menu-items {
                grid-template-columns: repeat(3, 1fr);
                gap: 18px;
            }
        }

        /* Tablet: 2 columns */
        @media screen and (max-width: 1024px) and (min-width: 769px) {
            .menu-items {
                grid-template-columns: repeat(2, 1fr);
                gap: 16px;
            }

            #menu h2 {
                font-size: 2.5rem;
            }

            .menu-category h3 {
                font-size: 1.5rem;
            }

            .menu-container {
                padding: 35px 15px;
            }

            .menu-category {
                margin-bottom: 40px;
            }
        }

        /* Mobile: 1 column */
        @media screen and (max-width: 768px) {
            #menu {
                padding: 50px 20px 40px;
            }

            #menu h2 {
                font-size: 2rem;
            }

            #menu > p {
                font-size: 0.95rem;
            }

            .menu-container {
                padding: 30px 12px;
                margin-top: -20px;
            }

            .menu-items {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .menu-item-image {
                height: 200px;
            }

            .menu-item-content {
                padding: 16px;
            }

            .menu-category h3 {
                font-size: 1.3rem;
                margin-bottom: 20px;
            }

            .menu-category {
                margin-bottom: 35px;
            }

            .menu-item h4 {
                font-size: 1rem;
                margin-bottom: 5px;
            }

            .menu-item-description {
                font-size: 0.75rem;
                margin-bottom: 10px;
            }

            .menu-item-price {
                font-size: 1rem;
            }

            .menu-item-footer {
                flex-direction: row;
                align-items: center;
            }

            .menu-item-form {
                width: auto;
                justify-content: flex-end;
            }

            .menu-item button {
                padding: 6px 10px;
                font-size: 0.7rem;
            }

            .menu-item input[type="number"] {
                width: 40px;
                padding: 5px 3px;
                font-size: 0.75rem;
            }
        }

        /* Small Mobile: Optimized */
        @media screen and (max-width: 480px) {
            #menu h2 {
                font-size: 1.6rem;
                margin-bottom: 8px;
            }

            #menu > p {
                font-size: 0.9rem;
            }

            .menu-container {
                padding: 25px 10px;
            }

            .menu-items {
                gap: 12px;
            }

            .menu-item-image {
                height: 160px;
            }

            .menu-item-content {
                padding: 14px;
            }

            .menu-category h3 {
                font-size: 1.2rem;
                margin-bottom: 18px;
            }

            .menu-category {
                margin-bottom: 30px;
            }

            .menu-item h4 {
                font-size: 0.95rem;
            }

            .menu-item-description {
                font-size: 0.7rem;
                margin-bottom: 8px;
            }

            .menu-item-price {
                font-size: 0.95rem;
            }

            .menu-item button {
                padding: 5px 8px;
                font-size: 0.65rem;
            }

            .menu-item input[type="number"] {
                width: 35px;
                padding: 4px 2px;
                font-size: 0.7rem;
            }
        }
    </style>

</head>

<body>

    <section id="menu">
        <h2>Our Menu</h2>
        <p>Discover our carefully curated selection of delicious pizzas, pastas, and beverages</p>
    </section>

    <div class="menu-container">
        <?php
        // Group items by category
        $categories = [];
        $result->data_seek(0);
        while ($row = $result->fetch_assoc()) {
            $category = $row['category'];
            if (!isset($categories[$category])) {
                $categories[$category] = [];
            }
            $categories[$category][] = $row;
        }

        // Display each category
        foreach ($categories as $category => $items):
        ?>
            <div class="menu-category">
                <h3><?php echo htmlspecialchars($category); ?></h3>
                <div class="menu-items">
                    <?php foreach ($items as $row):
                        $image = !empty($row['image']) ? $row['image'] : 'assets/images/default.png';
                    ?>
                        <div class="menu-item">
                            <div class="menu-item-image">
                                <img src="<?php echo $image; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                            </div>
                            <div class="menu-item-content">
                                <h4><?php echo htmlspecialchars($row['name']); ?></h4>
                                <p class="menu-item-description"><?php echo htmlspecialchars($row['description']); ?></p>
                                <div class="menu-item-footer">
                                    <span class="menu-item-price">₱<?php echo number_format($row['price'], 2); ?></span>
                                    <form method="post" action="cart.php" class="menu-item-form">
                                        <input type="hidden" name="item_id" value="<?php echo $row['item_id']; ?>">
                                        <input type="number" name="quantity" value="1" min="1" max="10">
                                        <button type="submit" name="add_to_cart">Add</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</body>

</html>

<?php include 'includes/footer.php'; ?>