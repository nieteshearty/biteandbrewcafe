<?php include 'includes/header.php'; ?>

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

    /* ===== HEADER ===== */
    header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 50px;
        background: linear-gradient(135deg, #5d4037 0%, #4e342e 100%);
        color: #fff;
        position: sticky;
        top: 0;
        z-index: 1000;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }

    header .logo img {
        width: 80px;
        transition: transform 0.3s ease;
    }

    header .logo img:hover {
        transform: scale(1.05);
    }

    header nav ul {
        list-style: none;
        display: flex;
        gap: 30px;
    }

    header nav ul li a {
        color: #fff;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        position: relative;
    }

    header nav ul li a::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 0;
        width: 0;
        height: 2px;
        background: linear-gradient(90deg, #d4a574, #c9935f);
        transition: width 0.3s ease;
    }

    header nav ul li a:hover::after {
        width: 100%;
    }

    header nav ul li a:hover {
        color: #d4a574;
    }

    /* ===== HERO SECTION ===== */
    .about-hero {
        text-align: center;
        padding: 120px 40px;
        background: linear-gradient(135deg, rgba(93, 64, 55, 0.9), rgba(78, 52, 46, 0.9)), url('assets/images/about-cafe.jpg') center/cover no-repeat;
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
        background: radial-gradient(circle at 20% 50%, rgba(212, 165, 116, 0.1), transparent);
        pointer-events: none;
    }

    .about-hero h1 {
        font-size: 3.5rem;
        margin-bottom: 20px;
        font-family: 'Playfair Display', serif;
        font-weight: 800;
        letter-spacing: -1px;
        position: relative;
        z-index: 1;
    }

    .about-hero p {
        font-size: 1.2rem;
        font-weight: 300;
        letter-spacing: 0.5px;
        position: relative;
        z-index: 1;
        max-width: 600px;
        margin: 0 auto;
    }

    /* ===== OUR STORY ===== */
    .our-story {
        max-width: 900px;
        margin: 80px auto;
        padding: 60px 40px;
        text-align: center;
        background: white;
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
    }

    .our-story h2 {
        font-size: 2.8rem;
        margin-bottom: 30px;
        color: #5d4037;
        font-family: 'Playfair Display', serif;
        font-weight: 800;
        letter-spacing: -1px;
        position: relative;
        padding-bottom: 20px;
    }

    .our-story h2::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 3px;
        background: linear-gradient(90deg, transparent, #d4a574, transparent);
    }

    .our-story p {
        font-size: 1.05rem;
        line-height: 1.9;
        color: #5d4037;
        font-weight: 300;
    }

    /* ===== OUR VALUES / TEAM ===== */
    .our-values {
        max-width: 1200px;
        margin: 80px auto;
        padding: 0 40px;
        text-align: center;
    }

    .our-values h2 {
        font-size: 2.8rem;
        margin-bottom: 50px;
        color: #5d4037;
        font-family: 'Playfair Display', serif;
        font-weight: 800;
        letter-spacing: -1px;
        position: relative;
        padding-bottom: 20px;
    }

    .our-values h2::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 3px;
        background: linear-gradient(90deg, transparent, #d4a574, transparent);
    }

    .values-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
    }

    .value {
        background: white;
        padding: 40px 30px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        transition: all 0.3s cubic-bezier(0.23, 1, 0.320, 1);
        border-top: 4px solid #d4a574;
        position: relative;
        overflow: hidden;
    }

    .value::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(212, 165, 116, 0.05), transparent);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .value:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 50px rgba(212, 165, 116, 0.2);
    }

    .value:hover::before {
        opacity: 1;
    }

    .value h3 {
        font-size: 1.5rem;
        margin-bottom: 15px;
        color: #5d4037;
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        letter-spacing: -0.5px;
    }

    .value p {
        font-size: 0.95rem;
        line-height: 1.8;
        color: #8d6e63;
        font-weight: 300;
    }

    /* ===== FOOTER ===== */
    footer {
        text-align: center;
        padding: 30px 20px;
        background: linear-gradient(135deg, #5d4037 0%, #4e342e 100%);
        color: #fff;
        margin-top: 80px;
        box-shadow: 0 -5px 20px rgba(0, 0, 0, 0.1);
    }

    footer p {
        font-size: 0.9rem;
        font-weight: 300;
        letter-spacing: 0.5px;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        header {
            padding: 15px 20px;
        }

        header nav ul {
            gap: 15px;
        }

        header nav ul li a {
            font-size: 0.85rem;
        }

        .about-hero {
            padding: 80px 20px;
        }

        .about-hero h1 {
            font-size: 2.5rem;
        }

        .about-hero p {
            font-size: 1rem;
        }

        .our-story {
            margin: 60px auto;
            padding: 40px 20px;
        }

        .our-story h2 {
            font-size: 2rem;
        }

        .our-values {
            padding: 0 20px;
        }

        .our-values h2 {
            font-size: 2rem;
        }

        .values-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .value {
            padding: 30px 20px;
        }

        .value h3 {
            font-size: 1.3rem;
        }

        .value p {
            font-size: 0.9rem;
        }
    }

    @media (max-width: 480px) {
        header {
            padding: 12px 15px;
        }

        header .logo img {
            width: 60px;
        }

        header nav ul {
            gap: 10px;
        }

        header nav ul li a {
            font-size: 0.75rem;
        }

        .about-hero {
            padding: 60px 15px;
        }

        .about-hero h1 {
            font-size: 1.8rem;
        }

        .about-hero p {
            font-size: 0.9rem;
        }

        .our-story {
            margin: 40px auto;
            padding: 30px 15px;
        }

        .our-story h2 {
            font-size: 1.5rem;
        }

        .our-story p {
            font-size: 0.95rem;
        }

        .our-values {
            padding: 0 15px;
        }

        .our-values h2 {
            font-size: 1.5rem;
        }

        .value {
            padding: 20px 15px;
        }

        .value h3 {
            font-size: 1.1rem;
        }

        .value p {
            font-size: 0.85rem;
        }
    }
</style>

<main>
    <!-- HERO SECTION -->
    <section class="about-hero">
        <h1>About Bite and Brew Cafe</h1>
        <p>Your cozy spot for freshly brewed coffee and delicious pastries.</p>
    </section>

    <!-- OUR STORY SECTION -->
    <section class="our-story">
        <h2>Our Story</h2>
        <p>
            Bite and Brew Cafe was founded with a simple mission: to create a warm and inviting space 
            where coffee lovers can enjoy premium coffee and freshly baked pastries. 
            Every cup and every bite is crafted with passion and care.
        </p>
    </section>

    <!-- OUR VALUES / TEAM SECTION -->
    <section class="our-values">
        <h2>Our Values</h2>
        <div class="values-grid">
            <div class="value">
                <h3>Quality</h3>
                <p>We use only the freshest ingredients and premium coffee beans.</p>
            </div>
            <div class="value">
                <h3>Freshness</h3>
                <p>Everything is prepared fresh daily to ensure the best taste.</p>
            </div>
            <div class="value">
                <h3>Cozy Ambience</h3>
                <p>Our cafe is designed for comfort, relaxation, and good vibes.</p>
            </div>
            <div class="value">
                <h3>Customer Satisfaction</h3>
                <p>Your happiness is our priority — every visit should be memorable.</p>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
