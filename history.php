<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Temple History - Trimbakeshwar Jyotirlinga</title>
    <link rel="stylesheet" href="assets/css/modern-ui.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .history-hero {
            padding: 120px 20px 60px;
            text-align: center;
            background: linear-gradient(to bottom, rgba(5,5,5,0.9), var(--bg-dark)), url('assets/images/slide5.jpg') center/cover;
            position: relative;
        }

        .timeline-container {
            max-width: 900px;
            margin: 0 auto;
            position: relative;
            padding: 40px 0;
        }

        .timeline-container::before {
            content: '';
            position: absolute;
            width: 2px;
            background: var(--primary-orange);
            top: 0;
            bottom: 0;
            left: 50%;
            margin-left: -1px;
            opacity: 0.3;
        }

        .timeline-item {
            padding: 20px 40px;
            position: relative;
            background-color: inherit;
            width: 50%;
        }

        .timeline-item::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            right: -10px;
            background-color: var(--bg-surface);
            border: 4px solid var(--primary-orange);
            top: 25px;
            border-radius: 50%;
            z-index: 1;
            box-shadow: 0 0 10px var(--primary-orange-glow);
        }

        .left {
            left: 0;
        }

        .right {
            left: 50%;
        }

        .right::after {
            left: -10px;
        }

        .timeline-content {
            padding: 30px;
            background: rgba(18, 18, 18, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border-color);
            position: relative;
            border-radius: 16px;
            transition: all 0.3s ease;
        }
        
        .timeline-content:hover {
            transform: translateY(-5px);
            border-color: var(--primary-orange);
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .timeline-content h3 {
            color: var(--primary-orange);
            font-size: 1.5rem;
            margin-bottom: 10px;
        }
        
        .timeline-content h4 {
            color: #fff;
            margin-bottom: 15px;
            font-size: 1.2rem;
        }

        .timeline-content p {
            color: var(--text-secondary);
            font-size: 1rem;
            line-height: 1.6;
        }

        @media screen and (max-width: 768px) {
            .timeline-container::before {
                left: 31px;
            }
            .timeline-item {
                width: 100%;
                padding-left: 70px;
                padding-right: 25px;
            }
            .timeline-item::after {
                left: 21px;
            }
            .right {
                left: 0%;
            }
        }
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="glass-nav">
    <div class="container" style="display: flex; justify-content: space-between; align-items: center; padding: 15px 0;">
        <a href="index.php" style="font-size: 1.5rem; font-weight: 700; color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-om" style="color: var(--primary-orange);"></i> TRIMBAKESHWAR
        </a>
        <div style="display: flex; gap: 30px; align-items: center;">
            <a href="index.php" class="nav-link">Home</a>
            <a href="history.php" class="nav-link active">History</a>
            <a href="darshan_booking.php" class="nav-link">Darshan</a>
            <a href="seva_booking.php" class="nav-link">Seva & Pooja</a>
            <a href="accommodations.php" class="nav-link">Rooms</a>
            <a href="donation_form.php" class="nav-link">Donate</a>
            
            <?php if(isset($_SESSION['user_id'])): ?>
                <?php if($_SESSION['role'] === 'admin'): ?>
                    <a href="admin_dashboard.php" class="btn btn-outline" style="padding: 8px 16px; font-size: 0.9rem;">Admin Panel</a>
                <?php else: ?>
                    <a href="user_dashboard.php" class="btn btn-outline" style="padding: 8px 16px; font-size: 0.9rem;">My Dashboard</a>
                <?php endif; ?>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline" style="padding: 8px 16px; font-size: 0.9rem;">Sign In</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Hero -->
<section class="history-hero animate-fade-in">
    <div class="container">
        <i class="fa-solid fa-scroll" style="font-size: 3rem; color: var(--primary-orange); margin-bottom: 20px;"></i>
        <h1 class="text-gradient" style="font-size: 3.5rem; margin-bottom: 20px;">Ancient Roots & Heritage</h1>
        <p style="color: var(--text-secondary); max-width: 700px; margin: 0 auto; font-size: 1.2rem; line-height: 1.6;">
            Discover the profound story of the 12th Jyotirlinga, the origin of the sacred Godavari river, and the enduring architectural marvel of Shri Trimbakeshwar.
        </p>
    </div>
</section>

<!-- Timeline Section -->
<section style="padding: 60px 20px; background-color: var(--bg-dark);">
    <div class="timeline-container">
        
        <div class="timeline-item left animate-fade-in">
            <div class="timeline-content">
                <h3>The 12th Jyotirlinga</h3>
                <h4>The Three-Faced Tridev</h4>
                <p>Unlike other Jyotirlingas which feature Lord Shiva alone, the extraordinary feature of the Trimbakeshwar Jyotirlinga is its three-faced form. This unique Linga embodies the entire Tridev: Lord Brahma (the Creator), Lord Vishnu (the Preserver), and Lord Rudra/Shiva (the Destroyer).</p>
            </div>
        </div>

        <div class="timeline-item right animate-fade-in" style="animation-delay: 0.2s;">
            <div class="timeline-content">
                <h3>Origin of Godavari</h3>
                <h4>Peninsular India's Longest River</h4>
                <p>Trimbakeshwar is situated at the source of the Godavari River, often referred to as the "Ganga of the South" (Dakshin Ganga). Its waters have nourished the region and served as a sacred tirtha for pilgrims seeking spiritual purification for millennia.</p>
            </div>
        </div>

        <div class="timeline-item left animate-fade-in" style="animation-delay: 0.4s;">
            <div class="timeline-content">
                <h3>1740 - 1760</h3>
                <h4>Peshwa Balaji Bajirao</h4>
                <p>The magnificent black-stone structure of the present Trimbakeshwar temple was constructed during the reign of the third Peshwa, Balaji Bajirao (Nana Saheb). Built on the site of an older, dilapidated temple, its stunning Hemadpanthi architecture features beautifully carved gates on all four sides denoting beginning, maturity, fulfillment, and revelation.</p>
            </div>
        </div>

        <div class="timeline-item right animate-fade-in" style="animation-delay: 0.6s;">
            <div class="timeline-content">
                <h3>1954</h3>
                <h4>Formation of the Sansthan</h4>
                <p>In 1954, the Trimbakeshwar Sansthan was officially registered under the Public Trust Registration Act. Today, the Trust meticulously manages the daily three-time pooja, maintenance of the temple grounds, massive local festivals, and provides amenities like the Bhaktniwas for thousands of visiting devotees.</p>
            </div>
        </div>

    </div>
</section>

<!-- Footer -->
<footer style="background-color: var(--bg-surface); padding: 60px 0 30px; border-top: 1px solid var(--border-color); text-align: center;">
    <div class="container">
        <i class="fa-solid fa-om" style="font-size: 2.5rem; color: var(--primary-orange); margin-bottom: 20px;"></i>
        <h3 style="color: var(--text-primary); margin-bottom: 5px;">Shri Trimbakeshwar Temple</h3>
        <p style="color: var(--text-secondary); margin-bottom: 20px;">Nashik, Maharashtra - 422212</p>
        <p style="color: var(--text-muted); font-size: 0.9rem;">&copy; <?php echo date('Y'); ?> Trimbakeshwar Temple. All rights reserved.</p>
    </div>
</footer>

</body>
</html>
