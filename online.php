<?php
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Online Services - Trimbakeshwar Temple</title>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;500;600&family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600&family=Tangerine:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
:root { --saffron: #ff6b00; --gold: #ffcc33; --maroon: #8b0000; --dark: #0a0400; --cream: #f8f3e6; --brown: #3a2618; }
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Poppins', sans-serif; background-color: #f8f5f0; color: #333; line-height: 1.6; }

/* Header & Nav */
.temple-header { background: linear-gradient(135deg, var(--maroon) 0%, #a52a2a 100%); color: white; padding: 15px 0; text-align: center; position: relative; overflow: hidden; }
.temple-title h1 { font-family: 'Noto Sans Devanagari', sans-serif; font-size: 2.8rem; font-weight: 600; margin-bottom: 5px; }
.temple-title h2 { font-family: 'Tangerine', cursive; font-size: 2.5rem; color: var(--gold); }
.main-nav { background: linear-gradient(to right, var(--brown), #5a3921); padding: 0; box-shadow: 0 4px 20px rgba(0,0,0,0.15); position: sticky; top: 0; z-index: 1000; }
.nav-container { max-width: 1400px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; padding: 0 20px; }
.nav-logo-text { color: var(--gold); font-family: 'Playfair Display', serif; font-size: 1.8rem; font-weight: 700; padding: 15px 0;}
.nav-menu { display: flex; list-style: none; gap: 5px; }
.nav-menu a { color: white; text-decoration: none; padding: 18px 22px; display: block; font-weight: 500; transition: all 0.3s ease; }
.nav-menu a:hover, .nav-menu a.active { background: linear-gradient(to bottom, var(--saffron), #e65c00); color: white; }

/* Page Content */
.page-container { max-width: 1200px; margin: 50px auto; padding: 0 20px; }
.page-header { text-align: center; margin-bottom: 40px; }
.page-header h2 { font-family: 'Playfair Display', serif; font-size: 2.5rem; color: var(--maroon); border-bottom: 3px solid var(--gold); display: inline-block; padding-bottom: 15px; }

.services-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px; }
.service-card { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.1); text-align: center; transition: all 0.3s; border-top: 5px solid var(--maroon); }
.service-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.15); }
.service-icon { background: var(--cream); padding: 30px; font-size: 4rem; color: var(--maroon); }
.service-info { padding: 30px 20px; }
.service-info h3 { color: var(--brown); margin-bottom: 15px; font-size: 1.5rem; }
.service-info p { color: #666; margin-bottom: 25px; }
.service-btn { display: inline-block; padding: 12px 30px; background: linear-gradient(to right, var(--saffron), var(--gold)); color: white; text-decoration: none; border-radius: 6px; font-weight: 600; transition: all 0.3s; }
.service-btn:hover { background: var(--maroon); box-shadow: 0 5px 15px rgba(139,0,0,0.2); }

/* Footer */
.main-footer { background: linear-gradient(135deg, #2c1810, #1a0f08); color: white; padding: 40px 0 20px; margin-top: 60px; text-align: center; }
</style>
</head>
<body>

<header class="temple-header">
    <div class="temple-title">
        <h1>श्री त्र्यंबकेश्वर ज्योतिर्लिंग मंदिर</h1>
        <h2>Trimbakeshwar Jyotirlinga Temple, Nashik</h2>
    </div>
</header>

<nav class="main-nav">
    <div class="nav-container">
        <div class="nav-logo-text">त्र्यंबकेश्वर</div>
        <ul class="nav-menu">
            <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="darshan_register.php"><i class="fas fa-eye"></i> Darshan</a></li>
            <li><a href="online.php" class="active"><i class="fas fa-globe"></i> Online Services</a></li>
            <li><a href="news.php"><i class="fas fa-newspaper"></i> News</a></li>
            <li><a href="gallery.php"><i class="fas fa-images"></i> Gallery</a></li>
            <li><a href="info.php"><i class="fas fa-info-circle"></i> Info</a></li>
            <li><a href="contact.php"><i class="fas fa-phone"></i> Contact</a></li>
            <li><a href="admin.php"><i class="fas fa-user-cog"></i> Admin</a></li>
        </ul>
    </div>
</nav>

<main class="page-container">
    <div class="page-header">
        <h2>Digital Pilgrim Services</h2>
        <p style="margin-top: 15px; color:#555; font-size: 1.1rem;">Experience the divine from anywhere. Book your services securely online.</p>
    </div>
    
    <div class="services-grid">
        <div class="service-card">
            <div class="service-icon"><i class="fas fa-pray"></i></div>
            <div class="service-info">
                <h3>VIP Darshan</h3>
                <p>Book your time slot for a seamless and quick Darshan experience at the Jyotirlinga.</p>
                <a href="darshan_register.php" class="service-btn">Book Darshan</a>
            </div>
        </div>
        
        <div class="service-card">
            <div class="service-icon"><i class="fas fa-fire"></i></div>
            <div class="service-info">
                <h3>Pooja Booking</h3>
                <p>Register for traditional Poojas like Narayan Nagbali, Kaal Sarp, and Maha Mrityunjay.</p>
                <a href="pooja.php" class="service-btn">Book Pooja</a>
            </div>
        </div>
        
        <div class="service-card">
            <div class="service-icon"><i class="fas fa-hands"></i></div>
            <div class="service-info">
                <h3>Special Sevas</h3>
                <p>Participate in Annadanam, Gau Seva, and other righteous offerings to the temple trust.</p>
                <a href="seva.php" class="service-btn">Explore Sevas</a>
            </div>
        </div>

        <div class="service-card">
            <div class="service-icon"><i class="fas fa-donate"></i></div>
            <div class="service-info">
                <h3>Make a Donation</h3>
                <p>Contribute to temple maintenance, Vedic pathashala, and festival organizations.</p>
                <a href="donation_form.php" class="service-btn">Donate Now</a>
            </div>
        </div>
        
        <div class="service-card">
            <div class="service-icon"><i class="fas fa-bed"></i></div>
            <div class="service-info">
                <h3>Accommodation</h3>
                <p>Reserve comfortable standard and AC rooms at the Bhakta Niwas securely.</p>
                <a href="rooms.php" class="service-btn">Book Room</a>
            </div>
        </div>
    </div>
</main>

<footer class="main-footer">
    <p>© <?php echo date('Y'); ?> Shri Trimbakeshwar Jyotirlinga Temple Trust</p>
</footer>

</body>
</html>
