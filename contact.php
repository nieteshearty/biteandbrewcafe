<?php
include 'includes/db_connect.php';
include 'includes/header.php';

// Create contact_messages table if it doesn't exist
$create_table_sql = "CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message LONGTEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$conn->query($create_table_sql);

if(isset($_POST['send_message'])){
    $fullname = $conn->real_escape_string($_POST['fullname']);
    $email = $conn->real_escape_string($_POST['email']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO contact_messages (fullname, email, subject, message) 
            VALUES ('$fullname', '$email', '$subject', '$message')";

    if($conn->query($sql)){
        $success = "Your message has been sent successfully!";
    } else {
        $error = "Failed to send message. Please try again.";
    }
}
?>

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
    .contact-hero {
        text-align: center;
        padding: 120px 40px;
        background: linear-gradient(135deg, rgba(93, 64, 55, 0.9), rgba(78, 52, 46, 0.9)), url('assets/images/contact.png') center/cover no-repeat;
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .contact-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: radial-gradient(circle at 20% 50%, rgba(212, 165, 116, 0.1), transparent);
        pointer-events: none;
    }

    .contact-hero h1 {
        font-size: 3.5rem;
        margin-bottom: 20px;
        font-family: 'Playfair Display', serif;
        font-weight: 800;
        letter-spacing: -1px;
        position: relative;
        z-index: 1;
    }

    .contact-hero p {
        font-size: 1.2rem;
        font-weight: 300;
        letter-spacing: 0.5px;
        position: relative;
        z-index: 1;
        max-width: 600px;
        margin: 0 auto;
    }

    /* ===== CONTACT FORM ===== */
    .contact-form-section {
        max-width: 700px;
        margin: 80px auto;
        padding: 60px 40px;
        text-align: center;
        background: white;
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
    }

    .contact-form-section h2 {
        font-size: 2.8rem;
        margin-bottom: 40px;
        color: #5d4037;
        font-family: 'Playfair Display', serif;
        font-weight: 800;
        letter-spacing: -1px;
        position: relative;
        padding-bottom: 20px;
    }

    .contact-form-section h2::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 3px;
        background: linear-gradient(90deg, transparent, #d4a574, transparent);
    }

    .contact-form-section form {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .contact-form-section input,
    .contact-form-section textarea {
        padding: 16px 18px;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 0.95rem;
        font-family: 'Lato', sans-serif;
        color: #2c1810;
        background: #fafafa;
        transition: all 0.3s ease;
        outline: none;
    }

    .contact-form-section input:hover,
    .contact-form-section textarea:hover {
        border-color: #d4a574;
    }

    .contact-form-section input:focus,
    .contact-form-section textarea:focus {
        border-color: #d4a574;
        background: white;
        box-shadow: 0 0 0 3px rgba(212, 165, 116, 0.1);
    }

    .contact-form-section textarea {
        resize: vertical;
        min-height: 150px;
        font-family: 'Lato', sans-serif;
    }

    .contact-form-section button {
        padding: 16px 40px;
        background: linear-gradient(135deg, #d4a574 0%, #c9935f 100%);
        color: #2c1810;
        border: none;
        border-radius: 10px;
        font-size: 0.95rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.23, 1, 0.320, 1);
        font-family: 'Lato', sans-serif;
    }

    .contact-form-section button:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(212, 165, 116, 0.3);
        background: linear-gradient(135deg, #e0b589 0%, #d4a574 100%);
    }

    .contact-form-section button:active {
        transform: translateY(0);
    }

    /* Success & Error Messages */
    .success {
        background: #d4edda;
        color: #155724;
        padding: 15px 20px;
        border-radius: 10px;
        margin-bottom: 25px;
        border-left: 4px solid #28a745;
        font-weight: 500;
    }

    .error {
        background: #f8d7da;
        color: #721c24;
        padding: 15px 20px;
        border-radius: 10px;
        margin-bottom: 25px;
        border-left: 4px solid #dc3545;
        font-weight: 500;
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

        .contact-hero {
            padding: 80px 20px;
        }

        .contact-hero h1 {
            font-size: 2.5rem;
        }

        .contact-hero p {
            font-size: 1rem;
        }

        .contact-form-section {
            margin: 60px auto;
            padding: 40px 20px;
        }

        .contact-form-section h2 {
            font-size: 2rem;
        }

        .contact-form-section input,
        .contact-form-section textarea {
            padding: 14px 16px;
            font-size: 0.9rem;
        }

        .contact-form-section button {
            padding: 14px 30px;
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

        .contact-hero {
            padding: 60px 15px;
        }

        .contact-hero h1 {
            font-size: 1.8rem;
        }

        .contact-hero p {
            font-size: 0.9rem;
        }

        .contact-form-section {
            margin: 40px auto;
            padding: 30px 15px;
        }

        .contact-form-section h2 {
            font-size: 1.5rem;
        }

        .contact-form-section input,
        .contact-form-section textarea {
            padding: 12px 14px;
            font-size: 0.85rem;
        }

        .contact-form-section button {
            padding: 12px 20px;
            font-size: 0.8rem;
        }

        .success,
        .error {
            padding: 12px 15px;
            font-size: 0.85rem;
        }
    }
</style>

<main>
    <section class="contact-hero">
        <h1>Contact Us</h1>
        <p>Have questions or feedback? We’d love to hear from you!</p>
    </section>

    <section class="contact-form-section">
        <h2>Send Us a Message</h2>

        <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

        <form method="post">
            <input type="text" name="fullname" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="subject" placeholder="Subject" required>
            <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
            <button type="submit" name="send_message">Send Message</button>
        </form>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
