<?= view('header') ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - ByteMarket</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,600,0,0">

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            background: #0f1117;
            color: #fff;
        }

        .about-page {
            overflow: hidden;
        }

        .hero-section,
        .cta-section {
            position: relative;
            background: #171a22;
            padding: 150px 90px;
            margin-top: 60px
        }

        .hero-section::before,
        .hero-section::after,
        .cta-section::before,
        .cta-section::after {
            content: "";
            position: absolute;
            opacity: 0.12;
            pointer-events: none;
        }

        .hero-section::before {
            width: 220px;
            height: 220px;
            left: -30px;
            top: 90px;
            background: url('<?= base_url('uploads/aboutusassets/white logo.png') ?>') no-repeat center/contain;
            transform: rotate(-12deg);
            filter: brightness(0) invert(1);
        }

        .hero-section::after {
            width: 120px;
            height: 12px;
            right: 90px;
            bottom: 80px;
            background: #4ade80;
            transform: rotate(-22deg);
            border-radius: 999px;
        }

        .cta-section::before {
            width: 200px;
            height: 200px;
            left: 20px;
            top: 70px;
            background: url('<?= base_url('uploads/aboutusassets/white logo.png') ?>') no-repeat center/contain;
            filter: brightness(0) invert(1);
            opacity: 0.18;
        }

        .cta-section::after {
            width: 120px;
            height: 12px;
            right: 120px;
            top: 60px;
            background: #4ade80;
            transform: rotate(-18deg);
            border-radius: 999px;
        }

        .container {
            max-width: 1040px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .hero-title {
            text-align: center;
            font-size: clamp(34px, 6vw, 56px);
            line-height: 1.05;
            font-weight: 800;
            margin: 0 0 30px;
            text-shadow: 0 5px 0 rgba(0,0,0,0.20);
        }

        .hero-title .green {
            color: #22c55e;
        }

        .hero-title .blue {
            color: #5ab0ff;
        }

        .hero-text,
        .mission-text,
        .cta-text {
            max-width: 760px;
            margin: 0 auto;
            text-align: center;
            font-size: 18px;
            line-height: 1.7;
            color: rgba(255,255,255,0.82);
            margin-top: 40px;
        }

        .section-title {
            text-align: center;
            font-size: 48px;
            font-weight: 800;
            margin: 0 0 10px;
        }

        .section-subtext {
            text-align: center;
            max-width: 740px;
            margin: 0 auto 60px;
            font-size: 18px;
            line-height: 1.7;
            color: rgba(255,255,255,0.80);
        }

        .offer-section {
            background: #171a22;
            padding: 10px 20px 55px;
        }

        .offer-cards {
            display: flex;
            justify-content: center;
            gap: 90px;
            flex-wrap: wrap;
            margin-top: 100px;
        }

        .offer-card {
            width: 250px;
            min-height: 208px;
            border-radius: 10px;
            color: #fff;
            padding: 16px 14px;
            text-align: center;
            box-shadow: 0 10px 24px rgba(0,0,0,.22);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .offer-card.blue {
            background: #3b82f6;
        }

        .offer-card.green {
            background: #22c55e;
        }

        .offer-card.light {
            background: #4ea8ff;
        }

        .offer-icon {
            font-size: 70px;
            line-height: 1;
        }

        .offer-card h3 {
            margin: 0;
            font-size: 15px;
            line-height: 1.45;
            font-weight: 600;
        }

        .mission-section {
            background: #171a22;
            padding: 90px 20px 250px;
        }

        .why-section {
            background: #ffffff;
            color: #101828;
            padding: 150px 20px;
        }

        .why-section .section-title {
            color: #101828;
            margin-bottom: 34px;
        }

        .why-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 28px 26px;
            max-width: 920px;
            margin: 0 auto;
        }

        .why-item {
            text-align: center;
        }

        .why-item img {
            width: 200px;
            height: 200px;
            object-fit: contain;
            margin-bottom: 10px;
        }

        .why-item h3 {
            margin: 0 0 8px;
            font-size: 14px;
            font-weight: 700;
        }

        .why-item p {
            margin: 0;
            font-size: 11px;
            line-height: 1.6;
            color: #5f6675;
            max-width: 220px;
            margin-inline: auto;
        }

        .cta-inner {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 42px;
            flex-wrap: wrap;
        }

        .cta-logo {
            width: 410px;
            max-width: 100%;
            filter: brightness(0) invert(1);
        }

        .cta-content {
            max-width: 520px;
            text-align: left;
        }

        .cta-content .section-title {
            text-align: left;
            margin-bottom: 12px;
        }

        .cta-content .section-title .blue {
            color: #5ab0ff;
        }

        .cta-content .section-title .green {
            color: #22c55e;
        }

        .cta-text {
            text-align: left;
            margin: 0;
        }

        .cta-button {
            display: inline-block;
            margin-top: 22px;
            padding: 12px 24px;
            border-radius: 8px;
            background: #22c55e;
            color: #fff;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 10px 18px rgba(34, 197, 94, .22);
            transition: transform .18s ease;
        }

        .cta-button:hover {
            transform: translateY(-2px);
        }

        @media (max-width: 900px) {
            .why-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .cta-content,
            .cta-content .section-title,
            .cta-text {
                text-align: center;
            }
        }

        @media (max-width: 640px) {
            .hero-section,
            .offer-section,
            .mission-section,
            .why-section,
            .cta-section {
                padding-left: 16px;
                padding-right: 16px;
            }

            .why-grid {
                grid-template-columns: 1fr;
            }

            .offer-card {
                width: 100%;
                max-width: 280px;
            }

            .cta-logo {
                width: 120px;
            }
        }
    </style>
</head>
<body>
<div class="about-page">

    <section class="hero-section">
        <div class="container">
            <h1 class="hero-title">
                Your <span class="green">marketplace</span> for <span class="blue">digital goods.</span>
            </h1>

            <p class="hero-text">
                At Byte Market, we're revolutionizing the way you access digital products. Whether you're looking for eBooks, software, tutorials, or digital art, Byte Market offers a fast, secure, and straightforward platform to discover and download a growing collection of digital goods. We’re focused on providing a seamless experience, ensuring that you get instant access to high-quality products, anytime and anywhere.
            </p>
        </div>
    </section>

    <section class="offer-section">
        <div class="container">
            <h2 class="section-title">What We Offer</h2>
            <p class="section-subtext">
                Byte Market is more than just a digital product store – we’re a community dedicated to bringing you the best in digital innovation. Here, you can:
            </p>

            <div class="offer-cards">
                <div class="offer-card blue">
                    <span class="material-symbols-outlined offer-icon">search</span>
                    <h3>Browse a wide selection of digital products</h3>
                </div>

                <div class="offer-card green">
                    <span class="material-symbols-outlined offer-icon">bolt</span>
                    <h3>Fast and secure payment — enjoy instant access</h3>
                </div>

                <div class="offer-card light">
                    <span class="material-symbols-outlined offer-icon">verified</span>
                    <h3>Partnered sellers offer high-quality products you can trust</h3>
                </div>
            </div>
        </div>
    </section>

    <section class="mission-section">
        <div class="container">
            <h2 class="section-title">Our Mission</h2>
            <p class="mission-text">
                Our mission is to create the most reliable, fast, and secure platform for digital goods. By working directly with creators and sellers, we ensure that our marketplace is filled with a diverse range of high-quality, ready-to-use products. We’re here to serve customers who value convenience, speed, and quality, making your digital purchasing experience simple and enjoyable.
            </p>
        </div>
    </section>

    <section class="why-section">
        <div class="container">
            <h2 class="section-title">Why Choose Byte Market?</h2>

            <div class="why-grid">
                <div class="why-item">
                    <img src="<?= base_url('uploads/aboutusassets/SecurePayment.png') ?>" alt="Secure Payments">
                    <h3>Secure Payments</h3>
                    <p>Enjoy safe transactions with trusted systems for every purchase you make.</p>
                </div>

                <div class="why-item">
                    <img src="<?= base_url('uploads/aboutusassets/VastProduct.png') ?>" alt="Vast Product Range">
                    <h3>Vast Product Range</h3>
                    <p>Explore a wide variety of digital products made to fit your needs.</p>
                </div>

                <div class="why-item">
                    <img src="<?= base_url('uploads/aboutusassets/Support.png') ?>" alt="24/7 Support">
                    <h3>24/7 Support</h3>
                    <p>Our support team is always available when you need help.</p>
                </div>

                <div class="why-item">
                    <img src="<?= base_url('uploads/aboutusassets/InstantAccess.png') ?>" alt="Instant Access">
                    <h3>Instant Access</h3>
                    <p>Get your purchased digital products immediately after successful payment.</p>
                </div>

                <div class="why-item">
                    <img src="<?= base_url('uploads/aboutusassets/easy.png') ?>" alt="Easy to Use">
                    <h3>Easy to Use</h3>
                    <p>A simple and user-friendly marketplace designed for smooth navigation.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container">
            <div class="cta-inner">
                <img class="cta-logo" src="<?= base_url('uploads/aboutusassets/whitelogo.png') ?>" alt="ByteMarket Logo">

                <div class="cta-content">
                    <h2 class="section-title">
                        Join the <span class="blue">Byte</span> <span class="green">Market</span> Community
                    </h2>

                    <p class="cta-text">
                        Get started with Byte Market today. 
Sign up to explore, purchase, and download your favorite digital products in seconds. We're here to simplify the way you shop for digital goods..
                    </p>

                    <a class="cta-button" href="<?= base_url('home') ?>">START NOW</a>
                </div>
            </div>
        </div>
    </section>

</div>

<?= view('footer') ?>
</body>
</html>