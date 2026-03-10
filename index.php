<?php
require_once __DIR__ . '/config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shri Trimbakeshwar Jyotirlinga Temple | Nashik</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;500;600&family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600&family=Tangerine:wght@700&display=swap" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root {
    --saffron: #ff6b00;
    --gold: #ffcc33;
    --deep-gold: #d4a017;
    --dark: #0a0400;
    --light-gold: #fff9e6;
    --maroon: #8b0000;
    --teal: #008080;
    --cream: #f8f3e6;
    --brown: #3a2618;
}

* { 
    margin: 0; 
    padding: 0; 
    box-sizing: border-box; 
}

body {
    font-family: 'Poppins', sans-serif;
    background-color: #f8f5f0;
    color: #333;
    overflow-x: hidden;
    line-height: 1.6;
}

/* ---------- HEADER WITH TEMPLE NAME ---------- */
.temple-header {
    background: linear-gradient(135deg, var(--maroon) 0%, #a52a2a 100%);
    color: white;
    padding: 15px 0;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.temple-header::before {
    content: 'ॐ';
    position: absolute;
    font-size: 8rem;
    opacity: 0.1;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-family: 'Noto Sans Devanagari', sans-serif;
}

.temple-title {
    position: relative;
    z-index: 2;
}

.temple-title h1 {
    font-family: 'Noto Sans Devanagari', sans-serif;
    font-size: 2.8rem;
    font-weight: 600;
    margin-bottom: 5px;
    letter-spacing: 1px;
}

.temple-title h2 {
    font-family: 'Tangerine', cursive;
    font-size: 2.5rem;
    color: var(--gold);
    margin-top: 5px;
}

/* ---------- MAIN NAVIGATION ---------- */
.main-nav {
    background: linear-gradient(to right, var(--brown), #5a3921);
    padding: 0;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    position: sticky;
    top: 0;
    z-index: 1000;
}

.nav-container {
    max-width: 1400px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 20px;
}

.nav-logo {
    display: flex;
    align-items: center;
    gap: 15px;
}

.nav-logo img {
    height: 60px;
    width: auto;
}

.nav-logo-text {
    color: var(--gold);
    font-family: 'Playfair Display', serif;
    font-size: 1.8rem;
    font-weight: 700;
}

.nav-menu {
    display: flex;
    list-style: none;
    gap: 5px;
}

.nav-menu li {
    position: relative;
}

.nav-menu a {
    color: white;
    text-decoration: none;
    padding: 18px 22px;
    display: block;
    font-weight: 500;
    font-size: 1.05rem;
    transition: all 0.3s ease;
    position: relative;
    border-left: 1px solid rgba(255, 255, 255, 0.1);
}

.nav-menu a:hover {
    background: linear-gradient(to bottom, var(--saffron), #e65c00);
    color: white;
}

.nav-menu a.active {
    background: linear-gradient(to bottom, var(--maroon), #700000);
    color: var(--gold);
}

.nav-menu a i {
    margin-right: 8px;
    font-size: 1.1rem;
}

/* Dropdown menu */
.dropdown {
    position: relative;
}

.dropdown-content {
    display: none;
    position: absolute;
    background: white;
    min-width: 220px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    z-index: 1000;
    border-top: 3px solid var(--gold);
}

.dropdown:hover .dropdown-content {
    display: block;
}

.dropdown-content a {
    color: #333;
    padding: 12px 20px;
    border-bottom: 1px solid #eee;
    border-left: none;
}

.dropdown-content a:hover {
    background: #fff8e1;
    color: var(--maroon);
}

/* ---------- HERO SLIDESHOW ---------- */
.hero-slideshow {
    height: 600px;
    position: relative;
    overflow: hidden;
}

.slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    transition: opacity 1.5s ease-in-out;
    background-size: cover;
    background-position: center;
}

.slide.active {
    opacity: 1;
}

.slide-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to right, rgba(10, 4, 0, 0.8) 0%, rgba(10, 4, 0, 0.4) 100%);
    display: flex;
    align-items: center;
    padding: 0 100px;
}

.slide-content {
    max-width: 600px;
    color: white;
    transform: translateY(30px);
    opacity: 0;
    transition: all 1s ease;
}

.slide.active .slide-content {
    transform: translateY(0);
    opacity: 1;
}

.slide-content h3 {
    font-family: 'Tangerine', cursive;
    font-size: 4rem;
    color: var(--gold);
    margin-bottom: 15px;
    text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.5);
}

.slide-content p {
    font-size: 1.2rem;
    margin-bottom: 25px;
    line-height: 1.8;
    color: var(--cream);
}

.slide-btn {
    display: inline-block;
    background: linear-gradient(to right, var(--saffron), var(--gold));
    color: white;
    padding: 12px 30px;
    text-decoration: none;
    border-radius: 5px;
    font-weight: 600;
    font-size: 1.1rem;
    transition: all 0.3s;
    border: none;
    cursor: pointer;
}

.slide-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(255, 107, 0, 0.3);
}

.slide-indicators {
    position: absolute;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 10px;
    z-index: 10;
}

.indicator {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.5);
    cursor: pointer;
    transition: all 0.3s;
}

.indicator.active {
    background: var(--gold);
    transform: scale(1.3);
}

/* ---------- QUICK SERVICES SECTION ---------- */
.quick-services {
    max-width: 1400px;
    margin: 40px auto;
    padding: 0 20px;
}

.services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
    margin-top: 20px;
}

.service-card {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    transition: all 0.4s ease;
    border-top: 4px solid var(--maroon);
}

.service-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
}

.service-header {
    background: linear-gradient(135deg, #f8f3e6, #fff);
    padding: 25px;
    text-align: center;
    border-bottom: 1px solid #eee;
}

.service-header i {
    font-size: 3.5rem;
    color: var(--maroon);
    margin-bottom: 15px;
}

.service-header h3 {
    color: var(--brown);
    font-size: 1.6rem;
    margin-bottom: 10px;
}

.service-body {
    padding: 25px;
}

.service-body p {
    color: #666;
    margin-bottom: 20px;
    font-size: 1rem;
}

.service-btn {
    display: inline-block;
    background: var(--maroon);
    color: white;
    padding: 10px 25px;
    text-decoration: none;
    border-radius: 5px;
    font-weight: 500;
    transition: all 0.3s;
}

.service-btn:hover {
    background: var(--saffron);
}

/* ---------- LATEST UPDATES SECTION ---------- */
.latest-updates {
    max-width: 1400px;
    margin: 60px auto;
    padding: 0 20px;
}

.section-title {
    font-family: 'Playfair Display', serif;
    font-size: 2.5rem;
    color: var(--maroon);
    margin-bottom: 30px;
    padding-bottom: 15px;
    border-bottom: 3px solid var(--gold);
    position: relative;
}

.section-title::after {
    content: '🕉️';
    position: absolute;
    right: 0;
    bottom: -10px;
    font-size: 1.5rem;
}

.updates-container {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 40px;
}

.notifications-table {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
}

.table-header {
    background: linear-gradient(135deg, var(--maroon), #a52a2a);
    color: white;
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.table-header h3 {
    font-size: 1.5rem;
    display: flex;
    align-items: center;
    gap: 10px;
}

.notification-item {
    display: flex;
    padding: 20px;
    border-bottom: 1px solid #eee;
    transition: all 0.3s;
}

.notification-item:hover {
    background: #fff8e1;
}

.notification-number {
    background: var(--maroon);
    color: white;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    margin-right: 20px;
    flex-shrink: 0;
}

.notification-content {
    flex: 1;
}

.notification-content h4 {
    color: var(--brown);
    margin-bottom: 8px;
    font-size: 1.1rem;
}

.notification-content p {
    color: #666;
    font-size: 0.95rem;
    margin-bottom: 10px;
}

.view-btn {
    color: var(--maroon);
    text-decoration: none;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.view-btn:hover {
    color: var(--saffron);
}

/* ---------- SIDEBAR LINKS ---------- */
.sidebar-links {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
}

.link-category {
    padding: 25px;
    border-bottom: 1px solid #eee;
}

.link-category:last-child {
    border-bottom: none;
}

.link-category h4 {
    color: var(--maroon);
    margin-bottom: 20px;
    font-size: 1.3rem;
    display: flex;
    align-items: center;
    gap: 10px;
}

.link-list {
    list-style: none;
}

.link-list li {
    margin-bottom: 12px;
}

.link-list a {
    color: #555;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 0;
    transition: all 0.3s;
    border-left: 3px solid transparent;
    padding-left: 10px;
}

.link-list a:hover {
    color: var(--maroon);
    border-left: 3px solid var(--gold);
    padding-left: 15px;
}

.link-list a i {
    color: var(--saffron);
}

/* ---------- CALL CENTER BANNER ---------- */
.call-center-banner {
    background: linear-gradient(135deg, var(--saffron), #ff8c00);
    color: white;
    text-align: center;
    padding: 40px 20px;
    margin: 40px 0;
    border-radius: 10px;
    position: relative;
    overflow: hidden;
}

.call-center-banner::before {
    content: '📞';
    position: absolute;
    font-size: 15rem;
    opacity: 0.1;
    right: -50px;
    top: 50%;
    transform: translateY(-50%);
}

.call-center-content {
    position: relative;
    z-index: 2;
    max-width: 800px;
    margin: 0 auto;
}

.call-center-content h2 {
    font-size: 2.5rem;
    margin-bottom: 15px;
}

.call-number {
    font-size: 3.5rem;
    font-weight: 700;
    color: white;
    text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.3);
    margin: 20px 0;
    letter-spacing: 3px;
}

.call-center-content p {
    font-size: 1.2rem;
    opacity: 0.9;
    margin-bottom: 25px;
}

/* ---------- PRODUCTS SECTION ---------- */
.products-section {
    max-width: 1400px;
    margin: 60px auto;
    padding: 0 20px;
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
    margin-top: 30px;
}

.product-card {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    transition: all 0.4s;
    text-align: center;
    padding: 30px 20px;
    border: 1px solid #eee;
}

.product-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    border-color: var(--gold);
}

.product-icon {
    font-size: 3rem;
    color: var(--maroon);
    margin-bottom: 20px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.product-card h4 {
    color: var(--brown);
    font-size: 1.4rem;
    margin-bottom: 15px;
}

.product-card p {
    color: #666;
    font-size: 0.95rem;
}

/* ---------- FOOTER ---------- */
.main-footer {
    background: linear-gradient(135deg, #2c1810, #1a0f08);
    color: white;
    padding: 60px 0 30px;
    margin-top: 60px;
}

.footer-content {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 20px;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 40px;
}

.footer-section h4 {
    color: var(--gold);
    font-size: 1.4rem;
    margin-bottom: 25px;
    padding-bottom: 10px;
    border-bottom: 2px solid rgba(255, 204, 51, 0.3);
}

.footer-links a {
    color: #ccc;
    text-decoration: none;
    display: block;
    margin-bottom: 12px;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 10px;
}

.footer-links a:hover {
    color: var(--gold);
    transform: translateX(5px);
}

.contact-info p {
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
    color: #ccc;
}

.visitor-counter {
    background: rgba(0, 0, 0, 0.3);
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    margin-top: 20px;
}

.counter-numbers {
    display: flex;
    justify-content: space-around;
    margin: 20px 0;
}

.counter-item {
    text-align: center;
}

.counter-number {
    font-size: 2.2rem;
    font-weight: 700;
    color: var(--gold);
    display: block;
}

.counter-label {
    font-size: 0.9rem;
    color: #aaa;
}

.footer-bottom {
    text-align: center;
    padding: 30px 20px 0;
    margin-top: 40px;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    color: #aaa;
    font-size: 0.9rem;
}

/* ---------- RESPONSIVE DESIGN ---------- */
@media (max-width: 1024px) {
    .updates-container {
        grid-template-columns: 1fr;
    }
    
    .nav-menu {
        display: none;
    }
    
    .mobile-menu-btn {
        display: block;
    }
}

@media (max-width: 768px) {
    .temple-title h1 {
        font-size: 2rem;
    }
    
    .temple-title h2 {
        font-size: 2rem;
    }
    
    .slide-overlay {
        padding: 0 30px;
    }
    
    .slide-content h3 {
        font-size: 3rem;
    }
    
    .call-number {
        font-size: 2.5rem;
    }
    
    .services-grid {
        grid-template-columns: 1fr;
    }
}

/* ---------- ANIMATIONS ---------- */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.fade-in {
    animation: fadeIn 0.8s ease-out;
}

/* ---------- SCROLLBAR ---------- */
::-webkit-scrollbar {
    width: 10px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
}

::-webkit-scrollbar-thumb {
    background: linear-gradient(var(--maroon), var(--saffron));
    border-radius: 5px;
}

::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(var(--saffron), var(--maroon));
}
</style>
</head>

<body>

<!-- Temple Header -->
<header class="temple-header">
    <div class="temple-title">
        <h1>श्री त्र्यंबकेश्वर ज्योतिर्लिंग मंदिर</h1>
        <h2>Trimbakeshwar Jyotirlinga Temple, Nashik</h2>
    </div>
</header>

<!-- Main Navigation -->
<nav class="main-nav">
    <div class="nav-container">
        <div class="nav-logo">
            <div class="nav-logo-text">त्र्यंबकेश्वर</div>
        </div>
        
        <ul class="nav-menu">
            <li><a href="index.php" class="active"><i class="fas fa-home"></i> Home</a></li>
            <li class="dropdown">
                <a href="#"><i class="fas fa-hands-praying"></i> Pilgrim Services <i class="fas fa-chevron-down"></i></a>
                <div class="dropdown-content">
                    <a href="darshan_register.php"><i class="fas fa-eye"></i> Darshan Booking</a>
                    <a href="pooja.php"><i class="fas fa-fire"></i> Pooja Services</a>
                    <a href="seva.php"><i class="fas fa-hands"></i> Special Sevas</a>
                </div>
            </li>
            <li><a href="online.php"><i class="fas fa-globe"></i> Online Services</a></li>
            <li><a href="news.php"><i class="fas fa-newspaper"></i> News & Events</a></li>
            <li><a href="gallery.php"><i class="fas fa-images"></i> Photo Gallery</a></li>
            <li><a href="info.php"><i class="fas fa-info-circle"></i> Information</a></li>
            <li><a href="contact.php"><i class="fas fa-phone"></i> Contact</a></li>
            <li><a href="admin.php"><i class="fas fa-user-cog "></i> Admin</a></li>
        </ul>
    </div>
</nav>

<!-- Hero Slideshow -->
<section class="hero-slideshow">
    <!-- Slide 1 -->
    <div class="slide active" style="background-image: url('https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEimHP4BhNmteCv6XXgPJ-zS05IxGgsZ0bTt2_PSI42g9mfOqekr_ikomZG6FuUfiyu7tWXM73lRb2tzWGedGNj3S9ZaJF-wD-lH5awwWTmBBAO8hyXyNlmi7GsJrCpFvxdqQGpPpmsy448emsCe2cM5lDLzZAc22NT6HLp-6D2rPFys1H1plEAp0HwT/s770/02%20Trimbakeshwar%20Jyotirlinga%20Temple.jpg');">
        <div class="slide-overlay">
            <div class="slide-content">
                <h3>त्र्यंबकेश्वर ज्योतिर्लिंग</h3>
                <p>One of the twelve sacred Jyotirlingas of Lord Shiva, located at the origin of Godavari River. Experience divine blessings in this ancient temple built in Nagara style architecture.</p>
                <a href="darshan.php" class="slide-btn">Book Darshan Now</a>
            </div>
        </div>
    </div>
    
    <!-- Slide 2 -->
    <div class="slide" style="background-image: url('https://upload.wikimedia.org/wikipedia/commons/5/5d/Goda_Ghat%2C_Nashik.jpg');">
        <div class="slide-overlay">
            <div class="slide-content">
                <h3>Godavari River Origin</h3>
                <p>The sacred Kushavarta Kund is the source of River Godavari, India's second longest river. Take a holy dip in these waters for spiritual purification.</p>
                <a href="info.php" class="slide-btn">Learn More</a>
            </div>
        </div>
    </div>
    
    <!-- Slide 3 -->
    <div class="slide" style="background-image: url('https://www.templepurohit.com/wp-content/uploads/2015/07/Trimbakeshwar-Temple-Nashik.jpg');">
        <div class="slide-overlay">
            <div class="slide-content">
                <h3>Divine Architecture</h3>
                <p>Marvel at the 18th century black stone architecture with intricate carvings, constructed by Peshwa Balaji Baji Rao. The temple complex spans over 8 acres.</p>
                <a href="gallery.php" class="slide-btn">View Gallery</a>
            </div>
        </div>
    </div>
    
    <!-- Slide 4 -->
    <div class="slide" style="background-image: url('https://media.gettyimages.com/id/1288850657/photo/trimbakeshwar-temple.jpg?s=612x612&w=0&k=20&c=O66Gx4YV1yJPMd0yM6oT-Uy2agHSkF-AF0TSygnj-8s=');">
        <div class="slide-overlay">
            <div class="slide-content">
                <h3>Spiritual Significance</h3>
                <p>The unique three-faced Lingam represents Brahma, Vishnu, and Shiva. Perform ancestral rituals (Pind Daan) and attain moksha for your ancestors.</p>
                <a href="Darshan_login.php" class="slide-btn">Book Pooja</a>
            </div>
        </div>
    </div>
    
    <div class="slide-indicators">
        <div class="indicator active" data-slide="0"></div>
        <div class="indicator" data-slide="1"></div>
        <div class="indicator" data-slide="2"></div>
        <div class="indicator" data-slide="3"></div>
    </div>
</section>

<!-- Quick Services -->
<section class="quick-services fade-in">
    <h2 class="section-title">Pilgrim Services</h2>
    <div class="services-grid">
        <div class="service-card">
            <div class="service-header">
                <i class="fas fa-eye"></i>
                <h3>Online Darshan</h3>
            </div>
            <div class="service-body">
                <p>Book your darshan slots online to avoid long queues. Special darshan tokens available for senior citizens and differently-abled devotees.</p>
                <a href="darshan.php" class="service-btn">Book Now</a>
            </div>
        </div>
        
        <div class="service-card">
            <div class="service-header">
                <i class="fas fa-fire-alt"></i>
                <h3>Pooja Booking</h3>
            </div>
            <div class="service-body">
                <p>Perform Rudrabhishek, Laghurudra, Maharudra and other Vedic rituals with experienced priests for divine blessings.</p>
                <a href="pooja.php" class="service-btn">Book Pooja</a>
            </div>
        </div>
        
        <div class="service-card">
            <div class="service-header">
                <i class="fas fa-hotel"></i>
                <h3>Accommodation</h3>
            </div>
            <div class="service-body">
                <p>Comfortable staying options including Dharamshala, Guest Houses and private hotels near temple premises.</p>
                <a href="rooms.php" class="service-btn">Book Room</a>
            </div>
        </div>
    </div>
</section>

<!-- Call Center Banner -->
<section class="call-center-banner fade-in">
    <div class="call-center-content">
        <h2><i class="fas fa-headset"></i> Temple Helpline</h2>
        <div class="call-number">1800-XXX-XXXX</div>
        <p>24/7 Toll-free number for darshan bookings, pooja inquiries, accommodation and general information</p>
        <p><strong>Email:</strong> helpdesk@trimbakeshwartemple.org</p>
    </div>
</section>

<!-- Latest Updates -->
<section class="latest-updates fade-in">
    <h2 class="section-title">Latest Updates & Notifications</h2>
    <div class="updates-container">
        <div class="notifications-table">
            <div class="table-header">
                <h3><i class="fas fa-bell"></i> Important Notifications</h3>
                <span style="opacity: 0.8;">Updated: <?php echo date('d-m-Y'); ?></span>
            </div>
            
            <div class="notification-item">
                <div class="notification-number">01</div>
                <div class="notification-content">
                    <h4>Special Darshan During Mahashivratri</h4>
                    <p>Extended darshan timings from 4:00 AM to 11:00 PM during Mahashivratri festival from March 8-10, 2024. Online booking opens on February 20.</p>
                    <a href="#" class="view-btn">View Details <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            
            <div class="notification-item">
                <div class="notification-number">02</div>
                <div class="notification-content">
                    <h4>Godavari Snan (Holy Dip) Arrangements</h4>
                    <p>Special arrangements made at Kushavarta Kund for devotees during Shravan month. Security and medical facilities enhanced.</p>
                    <a href="#" class="view-btn">View Details <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            
            <div class="notification-item">
                <div class="notification-number">03</div>
                <div class="notification-content">
                    <h4>Donations for Temple Development</h4>
                    <p>Inviting donations for temple renovation and community services. Donors eligible for tax benefits under 80G of Income Tax Act.</p>
                    <a href="#" class="view-btn">View Details <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            
            <div class="notification-item">
                <div class="notification-number">04</div>
                <div class="notification-content">
                    <h4>New Prasad Counter Opening</h4>
                    <p>New prasad distribution counter opened near Gate No. 3 for faster service. Devotees can collect Rudraksha mala, Vibhuti and Prasadam.</p>
                    <a href="#" class="view-btn">View Details <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
        
        <div class="sidebar-links">
            <div class="link-category">
                <h4><i class="fas fa-link"></i> Quick Links</h4>
                <ul class="link-list">
                    <li><a href="#"><i class="fas fa-calendar-alt"></i> Festival Calendar</a></li>
                    <li><a href="#"><i class="fas fa-ticket-alt"></i> Advance Booking</a></li>
                    <li><a href="#"><i class="fas fa-map-marked-alt"></i> Temple Map</a></li>
                    <li><a href="#"><i class="fas fa-video"></i> Live Darshan</a></li>
                    <li><a href="#"><i class="fas fa-download"></i> Downloads</a></li>
                </ul>
            </div>
            
            <div class="link-category">
                <h4><i class="fas fa-info-circle"></i> Information</h4>
                <ul class="link-list">
                    <li><a href="#"><i class="fas fa-clock"></i> Darshan Timings</a></li>
                    <li><a href="#"><i class="fas fa-rupee-sign"></i> Donation</a></li>
                    <li><a href="#"><i class="fas fa-hands-helping"></i> Volunteer</a></li>
                    <li><a href="#"><i class="fas fa-history"></i> Temple History</a></li>
                    <li><a href="#"><i class="fas fa-question-circle"></i> FAQ</a></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Temple Products -->
<section class="products-section fade-in">
    <h2 class="section-title">Temple Products & Services</h2>
    <div class="products-grid">
        <div class="product-card">
            <div class="product-icon">
                <i class="fas fa-water"></i>
            </div>
            <h4>Godavari Jal</h4>
            <p>Holy water from the source of Godavari River, sanctified at Kushavarta Kund</p>
        </div>
        
        <div class="product-card">
            <div class="product-icon">
                <i class="fas fa-praying-hands"></i>
            </div>
            <h4>Rudraksha Mala</h4>
            <p>Authentic Rudraksha beads blessed at Trimbakeshwar Temple</p>
        </div>
        
        <div class="product-card">
            <div class="product-icon">
                <i class="fas fa-book"></i>
            </div>
            <h4>Religious Books</h4>
            <p>Sacred texts, stotras and literature about Trimbakeshwar</p>
        </div>
        
        <div class="product-card">
            <div class="product-icon">
                <i class="fas fa-compact-disc"></i>
            </div>
            <h4>Audio/Video CDs</h4>
            <p>Devotional music, temple history documentaries and rituals</p>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="main-footer">
    <div class="footer-content">
        <div class="footer-section">
            <h4>Trimbakeshwar Temple</h4>
            <p style="color: #ccc; margin-bottom: 20px;">One of the twelve Jyotirlingas, representing the eternal presence of Lord Shiva at the origin of Godavari River.</p>
            <div class="contact-info">
                <p><i class="fas fa-map-marker-alt"></i> Trimbak, Nashik, Maharashtra 422212</p>
                <p><i class="fas fa-phone"></i> Temple Office: 02594-XXX-XXX</p>
                <p><i class="fas fa-envelope"></i> info@trimbakeshwartemple.org</p>
            </div>
        </div>
        
        <div class="footer-section">
            <h4>Quick Links</h4>
            <div class="footer-links">
                <a href="darshan.php"><i class="fas fa-arrow-right"></i> Darshan Booking</a>
                <a href="pooja.php"><i class="fas fa-arrow-right"></i> Pooja Services</a>
                <a href="rooms.php"><i class="fas fa-arrow-right"></i> Accommodation</a>
                <a href="transport.php"><i class="fas fa-arrow-right"></i> Transport</a>
                <a href="gallery.php"><i class="fas fa-arrow-right"></i> Photo Gallery</a>
            </div>
        </div>
        
        <div class="footer-section">
            <h4>Important Links</h4>
            <div class="footer-links">
                <a href="#"><i class="fas fa-arrow-right"></i> Temple Trust</a>
                <a href="Darshan_login.php"><i class="fas fa-arrow-right"></i> Donation</a>
                <a href="#"><i class="fas fa-arrow-right"></i> Tenders</a>
                <a href="#"><i class="fas fa-arrow-right"></i> Career</a>
                <a href="#"><i class="fas fa-arrow-right"></i> Contact Us</a>
            </div>
        </div>
        
        <div class="footer-section">
            <div class="visitor-counter">
                <h4 style="border: none; margin-bottom: 15px;">Visitor Counter</h4>
                <div class="counter-numbers">
                    <div class="counter-item">
                        <span class="counter-number" id="total-visitors">2,85,74,128</span>
                        <span class="counter-label">Total Visitors</span>
                    </div>
                    <div class="counter-item">
                        <span class="counter-number" id="today-visitors">9,508</span>
                        <span class="counter-label">Today</span>
                    </div>
                </div>
                <p style="font-size: 0.8rem; color: #aaa; margin-top: 10px;">Last updated: Today, 6:00 PM</p>
            </div>
        </div>
    </div>
    
    <div class="footer-bottom">
        <p>© <?php echo date('Y'); ?> Shri Trimbakeshwar Temple Trust, Nashik. All Rights Reserved.</p>
        <p style="margin-top: 10px; font-size: 0.8rem;">Design & Development: Temple Management System | जय भोले नाथ</p>
    </div>
</footer>

<script>
// Slideshow functionality
let currentSlide = 0;
const slides = document.querySelectorAll('.slide');
const indicators = document.querySelectorAll('.indicator');
const totalSlides = slides.length;

function showSlide(n) {
    // Hide all slides
    slides.forEach(slide => {
        slide.classList.remove('active');
    });
    
    // Remove active class from all indicators
    indicators.forEach(indicator => {
        indicator.classList.remove('active');
    });
    
    // Show current slide
    currentSlide = (n + totalSlides) % totalSlides;
    slides[currentSlide].classList.add('active');
    indicators[currentSlide].classList.add('active');
}

// Auto slide change
setInterval(() => {
    showSlide(currentSlide + 1);
}, 5000);

// Indicator click event
indicators.forEach((indicator, index) => {
    indicator.addEventListener('click', () => {
        showSlide(index);
    });
});

// Initialize animation on scroll
const fadeElements = document.querySelectorAll('.fade-in');

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.animation = 'fadeIn 0.8s ease-out forwards';
            observer.unobserve(entry.target);
        }
    });
}, {
    threshold: 0.1
});

fadeElements.forEach(el => {
    observer.observe(el);
});

// Update visitor counter (simulated)
function updateCounter() {
    const todayVisitors = document.getElementById('today-visitors');
    let count = parseInt(todayVisitors.textContent.replace(/,/g, ''));
    count += Math.floor(Math.random() * 10) + 1;
    todayVisitors.textContent = count.toLocaleString();
}

// Update counter every 30 seconds
setInterval(updateCounter, 30000);

// Mobile menu toggle
const mobileMenuBtn = document.createElement('button');
mobileMenuBtn.innerHTML = '<i class="fas fa-bars"></i>';
mobileMenuBtn.className = 'mobile-menu-btn';
mobileMenuBtn.style.cssText = `
    display: none;
    background: var(--saffron);
    color: white;
    border: none;
    padding: 15px;
    border-radius: 5px;
    font-size: 1.5rem;
    cursor: pointer;
`;

document.querySelector('.nav-container').appendChild(mobileMenuBtn);

mobileMenuBtn.addEventListener('click', () => {
    const navMenu = document.querySelector('.nav-menu');
    navMenu.style.display = navMenu.style.display === 'flex' ? 'none' : 'flex';
});

// Responsive menu
window.addEventListener('resize', () => {
    const navMenu = document.querySelector('.nav-menu');
    if (window.innerWidth <= 1024) {
        navMenu.style.display = 'none';
        mobileMenuBtn.style.display = 'block';
    } else {
        navMenu.style.display = 'flex';
        mobileMenuBtn.style.display = 'none';
    }
});

// Trigger initial resize check
window.dispatchEvent(new Event('resize'));

// Add hover effect to notification items
const notificationItems = document.querySelectorAll('.notification-item');
notificationItems.forEach(item => {
    item.addEventListener('mouseenter', function() {
        this.style.transform = 'translateX(10px)';
    });
    
    item.addEventListener('mouseleave', function() {
        this.style.transform = 'translateX(0)';
    });
});

// Current year for copyright
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('current-year').textContent = new Date().getFullYear();
});
</script>

</body>
</html>