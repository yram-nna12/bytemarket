<?= view('header') ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Us</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* {
    font-family: 'Poppins', sans-serif;
    box-sizing: border-box;
}

body {
    margin: 0;
    background: #0f172a;
    color: #fff;
}

/* HERO */
.hero {
    padding: 100px 100px;
    margin-top: 80px;
    text-align: center;
    background: linear-gradient(180deg, #111827 0%, #020617 100%);
}

.hero h1 {
    font-size: 36px;
    font-weight: 800;
}

.hero span {
    color: #22c55e;
}

.hero p {
    max-width: 700px;
    margin: 20px auto 0;
    font-size: 14px;
    color: #cbd5f5;
}

/* WHAT WE OFFER */
.offer {
    padding: 60px 20px;
    text-align: center;
}

.offer h2 {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 30px;
}

.offer-cards {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
}

.offer-card {
    width: 200px;
    padding: 20px;
    border-radius: 10px;
    color: #fff;
}

.offer-card.blue { background: #3b82f6; }
.offer-card.green { background: #22c55e; }
.offer-card.light { background: #60a5fa; }

.offer-card h3 {
    font-size: 12px;
    margin-top: 10px;
}

/* MISSION */
.mission {
    text-align: center;
    padding: 40px 20px;
    max-width: 700px;
    margin: auto;
    font-size: 13px;
    color: #cbd5f5;
}

/* WHY CHOOSE */
.why {
    background: #f9fafb;
    color: #111827;
    padding: 60px 20px;
}

.why h2 {
    text-align: center;
    margin-bottom: 40px;
}

.why-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    max-width: 900px;
    margin: auto;
}

.why-item {
    text-align: center;
}

.why-item img {
    width: 80px;
    margin-bottom: 10px;
}

.why-item h3 {
    font-size: 14px;
}

.why-item p {
    font-size: 12px;
    color: #6b7280;
}

/* CTA */
.cta {
    background: #111827;
    padding: 60px 20px;
    text-align: center;
}

.cta img {
    width: 120px;
    margin-bottom: 20px;
}

.cta h2 {
    font-size: 20px;
}

.cta span {
    color: #22c55e;
}

.cta p {
    font-size: 13px;
    color: #cbd5f5;
    max-width: 600px;
    margin: 10px auto;
}

.cta button {
    margin-top: 20px;
    padding: 10px 20px;
    background: #22c55e;
    border: none;
    color: #fff;
    border-radius: 6px;
    cursor: pointer;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .why-grid {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<!-- HERO -->
<section class="hero">
    <h1>Your <span>marketplace</span> for digital goods.</h1>
    <p>
        At Byte Market, we're revolutionizing the way you access digital products. Whether you're looking for eBooks, software, tutorials, or digital art, Byte Market offers a fast, secure, and straightforward platform to discover and download a growing collection of digital goods. We’re focused on providing a seamless experience, ensuring that you get instant access to high-quality products, anytime and anywhere.
    </p>
</section>

<!-- WHAT WE OFFER -->
<section class="offer">
    <h2>What We Offer<span>Offer</span></h2>

    <div class="offer-cards">
        <div class="offer-card blue">
            Browse a wide selection of digital products
        </div>

        <div class="offer-card green">
            Fast and secure payment – enjoy instant access
        </div>

        <div class="offer-card light">
            Partnered sellers offer high-quality products
        </div>
    </div>
</section>

<!-- MISSION -->
<section class="mission">
    <p>
        Our mission is to create the most reliable, fast, and secure platform for digital goods. By working directly with creators and sellers, we ensure that our marketplace is filled with a diverse range of high-quality, ready-to-use products. We’re here to serve customers who value convenience, speed, and quality, making your digital purchasing experience simple and enjoyable.
    </p>
</section>

<!-- WHY CHOOSE -->
<section class="why">
    <h2>Why Choose Byte Market?</h2>

    <div class="why-grid">

        <div class="why-item">
            <img src="<?= base_url('public/uploads/boutusassets/SecurePayment.png') ?>">
            <h3>Secure Payments</h3>
            <p>Enjoy safe transactions with trusted systems</p>
        </div>

        <div class="why-item">
            <img src="<?= base_url('public/uploads/aboutusassets/VastProduct.png') ?>">
            <h3>Vast Product Range</h3>
            <p>Explore a wide variety of digital products</p>
        </div>

        <div class="why-item">
            <img src="<?= base_url('public/uploads/aboutusassets/Support.png') ?>">
            <h3>24/7 Support</h3>
            <p>Our support team is always ready to help</p>
        </div>

        <div class="why-item">
            <img src="<?= base_url('public/uploads/aboutusassets/InstantAccess.png') ?>">
            <h3>Instant Access</h3>
            <p>Get your products immediately after purchase</p>
        </div>

        <div class="why-item">
            <img src="<?= base_url('public/uploads/aboutusassets/easy.png') ?>">
            <h3>Easy to Use</h3>
            <p>Simple and user-friendly experience</p>
        </div>

    </div>
</section>

<!-- CTA -->
<section class="cta">
    <img src="<?= base_url('public/uploads/aboutusassets/whitelogo.png') ?>">

    <h2>Join the <span>Byte Market</span> Community</h2>

    <p>
        Get started with Byte Market today. 
Sign up to explore, purchase, and download your favorite digital products in seconds. We're here to simplify the way you shop for digital goods.
    </p>

    <button onclick="window.location.href='<?= base_url('home') ?>'">
        START NOW
    </button>
</section>

<?= view('footer') ?>

</body>
</html>