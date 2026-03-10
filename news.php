<?php
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>News & Events - Trimbakeshwar Temple</title>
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
.page-header h2 { font-family: 'Playfair Display', serif; font-size: 2.5rem; color: var(--maroon); border-bottom: 3px solid var(--gold); display: inline-block; padding-bottom: 15px; }

.news-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px; }
.news-card { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.1); border: 1px solid #eee; display: flex; flex-direction: column; }
.news-thumb { height: 200px; background-color: #ddd; background-size: cover; background-position: center; position: relative; }
.news-date { position: absolute; top: 15px; left: 15px; background: var(--maroon); color: white; padding: 8px 15px; border-radius: 5px; font-weight: bold; text-align: center; line-height: 1.2; box-shadow: 0 2px 10px rgba(0,0,0,0.3); }
.news-date span { display: block; font-size: 1.4rem; }
.news-date small { font-size: 0.8rem; text-transform: uppercase; }
.news-content { padding: 25px; flex-grow: 1; display: flex; flex-direction: column; }
.news-title { color: var(--brown); font-size: 1.3rem; margin-bottom: 15px; font-family: 'Playfair Display', serif; }
.news-desc { color: #555; margin-bottom: 20px; font-size: 0.95rem; flex-grow: 1; }
.read-more { color: var(--maroon); font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 8px; font-size: 0.95rem; transition: color 0.3s; }
.read-more:hover { color: var(--saffron); }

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
            <li><a href="news.php" class="active"><i class="fas fa-newspaper"></i> News</a></li>
            <li><a href="gallery.php"><i class="fas fa-images"></i> Gallery</a></li>
            <li><a href="info.php"><i class="fas fa-info-circle"></i> Info</a></li>
            <li><a href="contact.php"><i class="fas fa-phone"></i> Contact</a></li>
            <li><a href="admin.php"><i class="fas fa-user-cog"></i> Admin</a></li>
        </ul>
    </div>
</nav>

<main class="page-container">
    <div class="page-header">
        <h2>Latest Temple Updates & Festivals</h2>
        <p style="margin-top: 15px; color:#555; text-align: center;">Stay informed about the holiest activities occurring in Trimbakeshwar</p>
    </div>
    
    <div class="news-grid">
        <div class="news-card">
            <div class="news-thumb" style="background-image: url('https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEimHP4BhNmteCv6XXgPJ-zS05IxGgsZ0bTt2_PSI42g9mfOqekr_ikomZG6FuUfiyu7tWXM73lRb2tzWGedGNj3S9ZaJF-wD-lH5awwWTmBBAO8hyXyNlmi7GsJrCpFvxdqQGpPpmsy448emsCe2cM5lDLzZAc22NT6HLp-6D2rPFys1H1plEAp0HwT/s770/02%20Trimbakeshwar%20Jyotirlinga%20Temple.jpg');">
                <div class="news-date"><span>08</span><small>Mar</small></div>
            </div>
            <div class="news-content">
                <h3 class="news-title">Maha Shivaratri Preparations in Full Swing</h3>
                <p class="news-desc">The temple administration has announced massive logistical setups for the upcoming Maha Shivaratri. Expect special Darshan timings and strict crowd control measures around the temple premises.</p>
                <a href="#" class="read-more">Read Full Story <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

        <div class="news-card">
            <div class="news-thumb" style="background-image: url('https://upload.wikimedia.org/wikipedia/commons/5/5d/Goda_Ghat%2C_Nashik.jpg');">
                <div class="news-date"><span>24</span><small>Feb</small></div>
            </div>
            <div class="news-content">
                <h3 class="news-title">Kushavarta Kund Cleanliness Drive Concluded</h3>
                <p class="news-desc">Volunteers from Nashik recently concluded a massive cleanliness drive of the Kushavarta Kund. The sacred origin point of the Godavari river now features pristine waters for pilgrims taking a holy dip.</p>
                <a href="#" class="read-more">Read Full Story <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

        <div class="news-card">
            <div class="news-thumb" style="background-color: var(--gold);">
                <div class="news-date"><span>10</span><small>Jan</small></div>
            </div>
            <div class="news-content">
                <h3 class="news-title">New Online Registration Portal Active</h3>
                <p class="news-desc">The Shri Trimbakeshwar Temple Trust is happy to officially launch its real-time digital booking portal. You can now easily queue for accommodations, special Sevas, and Narayan Nagbali Poojas fully online.</p>
                <a href="#" class="read-more">Read Full Story <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</main>

<footer class="main-footer">
    <p>© <?php echo date('Y'); ?> Shri Trimbakeshwar Jyotirlinga Temple Trust</p>
</footer>

</body>
</html>
