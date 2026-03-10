<?php
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Special Sevas - Trimbakeshwar Temple</title>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;500;600&family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600&family=Tangerine:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
:root { --saffron: #ff6b00; --gold: #ffcc33; --maroon: #8b0000; --dark: #0a0400; --cream: #f8f3e6; --brown: #3a2618; }
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Poppins', sans-serif; background-color: #f8f5f0; color: #333; line-height: 1.6; }

/* Header & Nav */
.temple-header { background: linear-gradient(135deg, var(--maroon) 0%, #a52a2a 100%); color: white; padding: 15px 0; text-align: center; }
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
.page-header { text-align: center; margin-bottom: 50px; }
.page-header h2 { font-family: 'Playfair Display', serif; font-size: 2.5rem; color: var(--maroon); border-bottom: 3px solid var(--gold); display: inline-block; padding-bottom: 15px; margin-bottom: 15px;}

.seva-hero { background: linear-gradient(rgba(10,4,0,0.7), rgba(10,4,0,0.7)), url('https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEimHP4BhNmteCv6XXgPJ-zS05IxGgsZ0bTt2_PSI42g9mfOqekr_ikomZG6FuUfiyu7tWXM73lRb2tzWGedGNj3S9ZaJF-wD-lH5awwWTmBBAO8hyXyNlmi7GsJrCpFvxdqQGpPpmsy448emsCe2cM5lDLzZAc22NT6HLp-6D2rPFys1H1plEAp0HwT/s770/02%20Trimbakeshwar%20Jyotirlinga%20Temple.jpg') center/cover; color: white; padding: 60px 40px; border-radius: 12px; text-align: center; margin-bottom: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
.seva-hero h3 { font-family: 'Playfair Display', serif; font-size: 2.2rem; color: var(--gold); margin-bottom: 20px; }
.seva-hero p { font-size: 1.2rem; max-width: 800px; margin: 0 auto 30px; line-height: 1.8; }
.btn-book-seva { display: inline-block; padding: 15px 40px; background: linear-gradient(135deg, var(--saffron), var(--gold)); color: white; text-decoration: none; border-radius: 8px; font-weight: 600; font-size: 1.2rem; transition: transform 0.3s, box-shadow 0.3s; }
.btn-book-seva:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(255,107,0,0.3); }

.sevas-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; }
.seva-card { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-top: 4px solid var(--saffron); padding: 30px; text-align: center; transition: transform 0.3s; }
.seva-card:hover { transform: translateY(-5px); }
.seva-icon { font-size: 3rem; color: var(--maroon); margin-bottom: 20px; }
.seva-card h4 { color: var(--brown); font-size: 1.4rem; font-family: 'Playfair Display', serif; margin-bottom: 15px; }
.seva-card p { color: #666; font-size: 0.95rem; margin-bottom: 20px; }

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
            <li><a href="online.php"><i class="fas fa-globe"></i> Online Services</a></li>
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
        <h2>Special Temple Sevas</h2>
        <p style="color:#555; font-size: 1.1rem;">Participate in the divine grace by offering your Seva to the Jyotirlinga.</p>
    </div>
    
    <div class="seva-hero">
        <h3>Om Namah Shivaya</h3>
        <p>"Seva" is selfless service performed to Lord Shiva without an expectation of reward. The Trimbakeshwar Temple Trust organizes various daily and specialized Sevas for the widespread benefit of devotees and society.</p>
        <a href="seva_booking.php" class="btn-book-seva">Book Your Seva Online</a>
    </div>

    <div class="sevas-grid">
        <div class="seva-card">
            <div class="seva-icon"><i class="fas fa-bowl-rice"></i></div>
            <h4>Annadana Seva</h4>
            <p>Contribute towards the free meals provided daily to thousands of pilgrims and sadhus visiting Trimbakeshwar.</p>
        </div>
        
        <div class="seva-card">
            <div class="seva-icon"><i class="fas fa-cow"></i></div>
            <h4>Gau Seva (Cow Protection)</h4>
            <p>Donate for the maintenance, fodder, and medical care of the cows in the temple Go-shala.</p>
        </div>
        
        <div class="seva-card">
            <div class="seva-icon"><i class="fas fa-book-open"></i></div>
            <div class="seva-icon" style="display:none;"><i class="fas fa-om"></i></div>
            <h4>Veda Pathashala Support</h4>
            <p>Sponsor the education, stay, and traditional upbringing of young Brahmin students preserving the ancient Vedas.</p>
        </div>
    </div>
</main>

<footer class="main-footer">
    <p>© <?php echo date('Y'); ?> Shri Trimbakeshwar Jyotirlinga Temple Trust</p>
</footer>

</body>
</html>
