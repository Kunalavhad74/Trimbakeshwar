<?php
session_start();
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trimbakeshwar Jyotirlinga Temple - Official Portal</title>
    <link rel="stylesheet" href="assets/css/modern-ui.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Hero Section Styling */
        .hero {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background-color: var(--bg-dark);
        }

        .hero-slider {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            z-index: 0;
            background-color: var(--bg-dark);
        }
        
        .hero-slider .slide {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0;
            animation: kenburnsFade 25s infinite linear;
            will-change: transform, opacity;
        }

        .hero-slider .slide:nth-child(1) { background-image: url('assets/images/slide1.jpg'); animation-delay: 0s; }
        .hero-slider .slide:nth-child(2) { background-image: url('assets/images/slide2.jpg'); animation-delay: 5s; }
        .hero-slider .slide:nth-child(3) { background-image: url('assets/images/slide3.jpg'); animation-delay: 10s; }
        .hero-slider .slide:nth-child(4) { background-image: url('assets/images/slide4.jpg'); animation-delay: 15s; }
        .hero-slider .slide:nth-child(5) { background-image: url('assets/images/slide5.jpg'); animation-delay: 20s; }

        .hero-slider::after {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(rgba(5, 5, 5, 0.5), rgba(5, 5, 5, 0.95));
            z-index: 1;
            pointer-events: none;
        }

        @keyframes kenburnsFade {
            0% { opacity: 0; transform: scale(1.02) translateX(0); }
            5% { opacity: 1; }
            20% { opacity: 1; }
            25% { opacity: 0; transform: scale(1.1) translateX(-15px); }
            100% { opacity: 0; transform: scale(1.02) translateX(0); }
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: radial-gradient(circle at center, rgba(255, 107, 0, 0.15) 0%, transparent 60%);
            z-index: 2;
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            max-width: 800px;
            padding: 0 20px;
        }

        .hero-title {
            font-size: 4rem;
            font-weight: 800;
            margin-bottom: 20px;
            letter-spacing: -1px;
            background: linear-gradient(135deg, #fff 0%, #FF6B00 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            color: var(--text-secondary);
            margin-bottom: 40px;
            line-height: 1.6;
        }

        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-top: 60px;
            border-top: 1px solid rgba(255, 107, 0, 0.2);
            padding-top: 40px;
        }

        .stat-item h3 {
            font-size: 2.5rem;
            color: var(--primary-orange);
            margin-bottom: 5px;
        }

        .stat-item p {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
        }

        /* Nav specific overrides */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 40px;
        }
        
        .nav-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .nav-brand i { color: var(--primary-orange); }

        .nav-links {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        /* Services Grid */
        .services-section {
            padding: 100px 0;
            background-color: var(--bg-surface);
            position: relative;
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .service-card {
            padding: 40px 30px;
            text-align: center;
            transition: all 0.4s ease;
            text-decoration: none;
            display: block;
            color: var(--text-primary);
        }

        .service-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary-orange);
            background: rgba(255, 107, 0, 0.05);
        }

        .service-icon {
            font-size: 3rem;
            color: var(--primary-orange);
            margin-bottom: 25px;
            display: inline-block;
            transition: transform 0.4s ease;
        }
        
        .service-card:hover .service-icon {
            transform: scale(1.1);
        }

        .service-card h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        .service-card p {
            color: var(--text-secondary);
            font-size: 0.95rem;
        }
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="glass-nav">
    <div class="navbar">
        <a href="index.php" class="nav-brand">
            <i class="fa-solid fa-om"></i> TRIMBAKESHWAR
        </a>
        <div class="nav-links">
            <a href="index.php" class="nav-link active">Home</a>
            <a href="history.php" class="nav-link">History</a>
            <a href="darshan_booking.php" class="nav-link">Darshan</a>
            <a href="seva_booking.php" class="nav-link">Seva & Pooja</a>
            <a href="accommodations.php" class="nav-link">Rooms</a>
            <a href="donation_form.php" class="nav-link">Donate</a>
            
            <?php if(isset($_SESSION['user_id'])): ?>
                <?php if($_SESSION['role'] === 'admin'): ?>
                    <a href="admin_dashboard.php" class="btn btn-outline">Admin Panel</a>
                <?php else: ?>
                    <a href="user_dashboard.php" class="btn btn-outline">My Dashboard</a>
                <?php endif; ?>
                <a href="logout.php" class="btn btn-outline" style="border-color: var(--text-muted); color: var(--text-muted);">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline">Sign In</a>
                <a href="register.php" class="btn btn-primary">Sign Up</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-slider">
        <div class="slide"></div>
        <div class="slide"></div>
        <div class="slide"></div>
        <div class="slide"></div>
        <div class="slide"></div>
    </div>
    
    <div class="hero-content animate-fade-in">
        <h1 class="hero-title">Divine Journey Awaits</h1>
        <p class="hero-subtitle">Experience the spiritual aura of one of the twelve Jyotirlingas. Book your Darshan, Seva, and accommodations securely through our modernized portal.</p>
        
        <div style="display: flex; gap: 20px; justify-content: center;">
            <a href="darshan_booking.php" class="btn btn-primary">Book Darshan Now</a>
            <a href="seva_booking.php" class="btn btn-outline">Explore Sevas</a>
        </div>

        <div class="hero-stats">
            <div class="stat-item">
                <h3>12th</h3>
                <p>Jyotirlinga</p>
            </div>
            <div class="stat-item">
                <h3>500+</h3>
                <p>Daily Sevas</p>
            </div>
            <div class="stat-item">
                <h3>100k+</h3>
                <p>Devotees Monthly</p>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section style="padding: 100px 0; background-color: var(--bg-dark); position: relative; border-bottom: 1px solid var(--border-color);">
    <div class="container">
        <div style="display: flex; flex-wrap: wrap; gap: 50px; align-items: center;">
            <div style="flex: 1; min-width: 300px;" class="animate-fade-in">
                <div style="position: relative; border-radius: 20px; overflow: hidden; border: 1px solid var(--border-color); box-shadow: 0 20px 50px rgba(0,0,0,0.5);">
                    <img src="assets/images/slide3.jpg" alt="Trimbakeshwar Temple" style="width: 100%; display: block; filter: brightness(0.85);">
                    <div style="position: absolute; bottom: 0; left: 0; right: 0; padding: 30px; background: linear-gradient(transparent, rgba(5,5,5,0.9));">
                        <h3 style="margin-bottom: 5px; color: var(--primary-orange);">Built 1740 - 1760</h3>
                        <p style="color: #fff; font-size: 0.9rem;">By Peshwa Balaji Bajirao</p>
                    </div>
                </div>
            </div>
            <div style="flex: 1; min-width: 300px;" class="animate-fade-in">
                <h2 class="text-gradient" style="font-size: 2.5rem; margin-bottom: 20px;">Shri Trimbakeshwar Devasthan Trust</h2>
                <p style="color: var(--text-secondary); margin-bottom: 20px; font-size: 1.1rem; line-height: 1.8;">
                    Trimbakeshwar town is an ancient Hindu Pilgrim centre located at the source of the Godavari River, the longest river in peninsular India. It is the sacred abode of one of the twelve Jyotirlingas.
                </p>
                <p style="color: var(--text-secondary); margin-bottom: 30px; font-size: 1rem; line-height: 1.8;">
                    The extraordinary feature of the Jyotirlinga located here is its three-faced form embodying Lord Brahma, Lord Vishnu, and Lord Rudra (Shiva). Established in 1954, the Sansthan takes care of the daily three-time poojas, all festivals, and gala carnivals of the year.
                </p>
                <a href="history.php" class="btn btn-outline" style="gap: 10px;">Read Full History <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- Services Grid -->
<section class="services-section">
    <div class="container">
        <div class="section-header animate-fade-in">
            <h2 class="text-gradient" style="font-size: 2.5rem;">Temple Services</h2>
            <p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto;">Access all temple facilities remotely. Securely book your slots and receive instant confirmations via our QR payment gateway.</p>
        </div>

        <div class="services-grid">
            <!-- Darshan -->
            <a href="darshan_booking.php" class="glass-panel service-card">
                <i class="fa-solid fa-hands-praying service-icon"></i>
                <h3>e-Darshan</h3>
                <p>Book VIP or regular Darshan slots to avoid the long queues and ensure a peaceful viewing.</p>
            </a>

            <!-- Seva -->
            <a href="seva_booking.php" class="glass-panel service-card">
                <i class="fa-solid fa-fire-flame-curved service-icon"></i>
                <h3>Online Seva</h3>
                <p>Perform Rudrabhishek, Kalsarp Shanti, and other rituals remotely or in-person.</p>
            </a>

            <!-- Accommodation -->
            <a href="accommodations.php" class="glass-panel service-card">
                <i class="fa-solid fa-bed service-icon"></i>
                <h3>Accommodations</h3>
                <p>Reserve clean and affordable rooms within the temple premises for your stay.</p>
            </a>

            <!-- Donation -->
            <a href="donation_form.php" class="glass-panel service-card">
                <i class="fa-solid fa-hand-holding-heart service-icon"></i>
                <h3>e-Donation</h3>
                <p>Contribute to temple maintenance, Annadanam, and medical camps safely.</p>
            </a>
        </div>
    </div>
</section>

<!-- Footer -->
<footer style="background-color: var(--bg-dark); padding: 60px 0 30px; border-top: 1px solid var(--border-color);">
    <div class="container" style="text-align: center;">
        <i class="fa-solid fa-om" style="font-size: 3rem; color: var(--primary-orange); margin-bottom: 20px;"></i>
        <h3 style="color: var(--text-primary); margin-bottom: 10px;">Shri Trimbakeshwar Temple</h3>
        <p style="color: var(--text-secondary); margin-bottom: 30px;">Nashik, Maharashtra - 422212</p>
        
        <p style="color: var(--text-muted); font-size: 0.9rem;">&copy; <?php echo date('Y'); ?> Trimbakeshwar Temple. All rights reserved.</p>
    </div>
</footer>

</body>
</html>