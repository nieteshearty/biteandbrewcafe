<?php
include 'includes/header.php';
include 'includes/db_connect.php'; // Only include once
?>

<style>
    /* ===== GLOBAL RESET ===== */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', 'Poppins', sans-serif;
    }

    body {
        background-color: #faf7f2;
        color: #2c1810;
        line-height: 1.6;
    }

    a {
        text-decoration: none;
        color: inherit;
    }

    /* ===== HEADER ===== */
    header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 18px 60px;
        background: linear-gradient(135deg, #5d4037 0%, #4e342e 100%);
        color: #fff;
        position: sticky;
        top: 0;
        z-index: 1000;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    header .logo img {
        width: 70px;
        transition: transform 0.3s ease;
    }

    header .logo img:hover {
        transform: scale(1.05);
    }

    header nav ul {
        list-style: none;
        display: flex;
        gap: 35px;
    }

    header nav ul li a {
        color: #fff;
        font-weight: 500;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        position: relative;
        padding-bottom: 5px;
    }

    header nav ul li a::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0;
        height: 2px;
        background-color: #d4a574;
        transition: width 0.3s ease;
    }

    header nav ul li a:hover::after {
        width: 100%;
    }

    header nav ul li a:hover {
        color: #d4a574;
    }

    /* ===== HERO SECTION ===== */
    .hero {
        text-align: center;
        padding: 120px 20px 80px;
        background: linear-gradient(135deg, rgba(93, 64, 55, 0.85) 0%, rgba(78, 52, 46, 0.85) 100%), url('../images/hero.png') center/cover no-repeat;
        background-blend-mode: overlay;
        background-attachment: fixed;
        color: #fff;
        position: relative;
        overflow: hidden;
        min-height: 500px;
    }

    .hero-image {
        max-width: 260px;
        width: 100%;
        height: auto;
        border-radius: 18px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.35);
        margin-bottom: 30px;
        position: relative;
        z-index: 1;
    }

    .hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: radial-gradient(circle at 20% 50%, rgba(212, 165, 116, 0.1) 0%, transparent 50%);
        pointer-events: none;
    }

    .hero h1 {
        font-size: 3.5rem;
        margin-bottom: 20px;
        font-weight: 700;
        letter-spacing: -1px;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        position: relative;
        z-index: 1;
    }

    .hero p {
        font-size: 1.3rem;
        margin-bottom: 40px;
        font-weight: 300;
        letter-spacing: 0.5px;
        text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
        position: relative;
        z-index: 1;
    }

    .hero .btn {
        display: inline-block;
        padding: 16px 45px;
        background: linear-gradient(135deg, #d4a574 0%, #c9935f 100%);
        color: #2c1810;
        font-weight: 700;
        border-radius: 50px;
        transition: all 0.3s ease;
        font-size: 1.05rem;
        letter-spacing: 0.5px;
        box-shadow: 0 8px 20px rgba(212, 165, 116, 0.3);
        position: relative;
        z-index: 1;
        border: none;
        cursor: pointer;
    }

    .hero .btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(212, 165, 116, 0.4);
        background: linear-gradient(135deg, #e0b589 0%, #d4a574 100%);
    }

    /* ===== ABOUT HERO ===== */
    .about-hero {
        text-align: center;
        padding: 100px 20px;
        background: linear-gradient(135deg, rgba(93, 64, 55, 0.85) 0%, rgba(78, 52, 46, 0.85) 100%), url('assets/images/about.png') center/cover no-repeat;
        background-blend-mode: overlay;
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .about-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: radial-gradient(circle at 20% 50%, rgba(212, 165, 116, 0.1) 0%, transparent 50%);
        pointer-events: none;
    }

    .about-hero h1 {
        font-size: 3rem;
        margin-bottom: 20px;
        font-weight: 700;
        letter-spacing: -1px;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        position: relative;
        z-index: 1;
        font-family: 'Playfair Display', serif;
    }

    .about-hero p {
        font-size: 1.2rem;
        font-weight: 300;
        letter-spacing: 0.5px;
        text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
        position: relative;
        z-index: 1;
    }

    /* ===== OUR STORY ===== */
    .our-story {
        max-width: 900px;
        margin: 50px auto;
        padding: 0 20px;
        text-align: center;
    }

    .our-story h2 {
        font-size: 2rem;
        margin-bottom: 20px;
    }

    .our-story p {
        font-size: 1rem;
        line-height: 1.8;
    }

    /* ===== OUR VALUES / TEAM ===== */
    .our-values {
        max-width: 1200px;
        margin: 50px auto;
        padding: 0 20px;
        text-align: center;
    }

    .our-values h2 {
        font-size: 2rem;
        margin-bottom: 40px;
    }

    .values-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 30px;
    }

    .value {
        background-color: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        transition: 0.3s;
    }

    .value:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .value h3 {
        font-size: 1.2rem;
        margin-bottom: 10px;
        color: #6b3e26;
    }

    .value p {
        font-size: 1rem;
    }

    /* ===== MENU ITEMS ===== */
    #menu {
        padding: 50px 20px;
        max-width: 1200px;
        margin: auto;
    }

    #menu h2 {
        text-align: center;
        margin-bottom: 40px;
        font-size: 2rem;
    }

    .menu-items {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 30px;
        margin-bottom: 50px;
    }

    .menu-item {
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        padding: 20px;
        text-align: center;
        transition: 0.3s;
    }

    .menu-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .menu-item img {
        width: 100%;
        height: 150px;
        object-fit: cover;
        border-radius: 10px;
        margin-bottom: 15px;
    }

    .menu-item h3 {
        font-size: 1.2rem;
        margin-bottom: 10px;
    }

    .menu-item p {
        font-size: 1rem;
        margin-bottom: 10px;
    }

    .menu-item form {
        display: flex;
        justify-content: center;
        gap: 10px;
    }

    .menu-item input[type="number"] {
        width: 60px;
        padding: 5px;
        border: 1px solid #ccc;
        border-radius: 5px;
        text-align: center;
    }

    .menu-item button {
        padding: 10px 20px;
        background: linear-gradient(135deg, #d4a574 0%, #c9935f 100%);
        color: #2c1810;
        border: none;
        border-radius: 25px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .menu-item button:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(212, 165, 116, 0.3);
        background: linear-gradient(135deg, #e0b589 0%, #d4a574 100%);
    }

    /* ===== FOOTER ===== */
    footer {
        text-align: center;
        padding: 30px 20px;
        background: linear-gradient(135deg, #5d4037 0%, #4e342e 100%);
        color: #fff;
        margin-top: 50px;
        font-size: 0.95rem;
    }

    /* ===== RESPONSIVE ===== */
    @media(max-width: 768px) {
        header {
            flex-direction: column;
            gap: 15px;
            padding: 15px 30px;
        }

        header nav ul {
            gap: 20px;
        }

        .hero h1,
        .about-hero h1 {
            font-size: 2.2rem;
        }

        .hero p,
        .about-hero p {
            font-size: 1rem;
        }

        .menu-items {
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        }

        .menu-item input[type="number"] {
            width: 50px;
        }
    }
</style>

<main>
    <!-- HERO SECTION -->
    <section class="hero">
        <h1>Welcome to Bite & Brew Cafe!</h1>
        <p>Quality food and drinks, delivered fast to your door.</p>
        <a href="menu.php" class="btn">Order Now</a>
    </section>

    <!-- OUR STORY -->
    <section class="our-story">
        <h2>Our Story</h2>
        <p>
            Bite & Brew Cafe started with a simple idea: to bring freshly baked pizzas and delightful beverages to everyone’s doorstep.
            We combine quality ingredients, passion for flavor, and fast delivery to ensure every bite is memorable.
        </p>
    </section>

    <!-- OUR VALUES -->
    <section class="our-values">
        <h2>Our Values</h2>
        <div class="values-grid">
            <div class="value">
                <h3>Quality</h3>
                <p>We use only the freshest ingredients to make every pizza and drink taste amazing.</p>
            </div>
            <div class="value">
                <h3>Freshness</h3>
                <p>Every order is prepared on demand, ensuring the freshest experience for our customers.</p>
            </div>
            <div class="value">
                <h3>Fast Delivery</h3>
                <p>We value your time! Our team ensures your order reaches you hot and fresh.</p>
            </div>
            <div class="value">
                <h3>Customer Satisfaction</h3>
                <p>Your happiness is our priority. We strive to provide the best service and food quality.</p>
            </div>
        </div>
    </section>

    <!-- FULL MENU -->
    <section id="menu">
        <h2>Our Menu</h2>
        <?php
        // Fetch unique categories
        $categories_result = $conn->query("SELECT DISTINCT category FROM menu_items ORDER BY category ASC");
        while ($cat_row = $categories_result->fetch_assoc()):
            $category = $cat_row['category'];
        ?>
            <h3><?php echo htmlspecialchars($category); ?></h3>
            <div class="menu-items">
                <?php
                // Fetch items for this category
                $stmt = $conn->prepare("SELECT * FROM menu_items WHERE category = ? ORDER BY name ASC");
                $stmt->bind_param("s", $category);
                $stmt->execute();
                $items_result = $stmt->get_result();

                while ($row = $items_result->fetch_assoc()):
                    $image = !empty($row['image']) ? $row['image'] : 'assets/images/default.png';
                ?>
                    <div class="menu-item">
                        <img src="<?php echo $image; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                        <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                        <p><?php echo htmlspecialchars($row['description']); ?></p>
                        <p>₱<?php echo number_format($row['price'], 2); ?></p>
                        <form method="post" action="cart.php">
                            <input type="hidden" name="item_id" value="<?php echo $row['item_id']; ?>">
                            <input type="number" name="quantity" value="1" min="1">
                            <button type="submit" name="add_to_cart">Add to Cart</button>
                        </form>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endwhile; ?>
    </section>

</main>

<?php include 'includes/footer.php'; ?>