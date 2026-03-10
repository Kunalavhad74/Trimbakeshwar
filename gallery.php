<?php
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Photo Gallery - Trimbakeshwar Temple</title>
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

.gallery-grid { columns: 3 300px; gap: 20px; }
.gallery-item { margin-bottom: 20px; break-inside: avoid; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.15); position: relative; cursor: zoom-in; }
.gallery-item img { width: 100%; display: block; transition: transform 0.4s; }
.gallery-item:hover img { transform: scale(1.05); }
.gallery-overlay { position: absolute; bottom: -50px; left: 0; right: 0; padding: 15px; background: linear-gradient(transparent, rgba(0,0,0,0.8)); color: white; text-align: center; font-weight: 500; transition: bottom 0.3s; }
.gallery-item:hover .gallery-overlay { bottom: 0; }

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
            <li><a href="gallery.php" class="active"><i class="fas fa-images"></i> Gallery</a></li>
            <li><a href="info.php"><i class="fas fa-info-circle"></i> Info</a></li>
            <li><a href="contact.php"><i class="fas fa-phone"></i> Contact</a></li>
            <li><a href="admin.php"><i class="fas fa-user-cog"></i> Admin</a></li>
        </ul>
    </div>
</nav>

<main class="page-container">
    <div class="page-header">
        <h2>Temple Photo Gallery</h2>
        <p style="margin-top: 15px; color:#555; text-align: center;">View glimpses of the black stone architecture and surrounding Brahmagiri hills.</p>
    </div>
    
    <div class="gallery-grid">
        <div class="gallery-item">
            <img src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEimHP4BhNmteCv6XXgPJ-zS05IxGgsZ0bTt2_PSI42g9mfOqekr_ikomZG6FuUfiyu7tWXM73lRb2tzWGedGNj3S9ZaJF-wD-lH5awwWTmBBAO8hyXyNlmi7GsJrCpFvxdqQGpPpmsy448emsCe2cM5lDLzZAc22NT6HLp-6D2rPFys1H1plEAp0HwT/s770/02%20Trimbakeshwar%20Jyotirlinga%20Temple.jpg" alt="Trimbakeshwar Jyotirlinga Temple">
            <div class="gallery-overlay">Jyotirlinga Temple Facade</div>
        </div>
        <div class="gallery-item">
            <img src="https://upload.wikimedia.org/wikipedia/commons/5/5d/Goda_Ghat%2C_Nashik.jpg" alt="Goda Ghat, Nashik">
            <div class="gallery-overlay">Godavari River Ghat</div>
        </div>
        <div class="gallery-item">
            <img src="https://upload.wikimedia.org/wikipedia/commons/8/82/Trimbakeshwar_Temple_%28side_view%29.jpg" alt="Side View of Temple">
            <div class="gallery-overlay">Ancient Nagara Architecture</div>
        </div>
        <!-- Placeholders to simulate masonry -->
        <div class="gallery-item">
            <img src="https://via.placeholder.com/400x600/f8f3e6/8b0000?text=Kushavarta+Kund" alt="Kushavarta Kund">
            <div class="gallery-overlay">Kushavarta Kund</div>
        </div>
        <div class="gallery-item">
            <img src="https://via.placeholder.com/400x400/fff9e6/b8860b?text=Brahmagiri+Hills" alt="Brahmagiri Hills">
            <div class="gallery-overlay">Brahmagiri Hills</div>
        </div>
        <div class="gallery-item">
            <img src="https://via.placeholder.com/400x500/0a0400/ffcc33?text=Aarti+Darshan" alt="Aarti Darshan">
            <div class="gallery-overlay">Evening Aarti Darshan</div>
        </div>
    </div>
</main>

<footer class="main-footer">
    <p>© <?php echo date('Y'); ?> Shri Trimbakeshwar Jyotirlinga Temple Trust</p>
</footer>

</body>
</html>
