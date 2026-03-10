<?php
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Information - Trimbakeshwar Temple</title>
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
.page-container { max-width: 1000px; margin: 50px auto; padding: 0 20px; }
.page-header { text-align: center; margin-bottom: 50px; }
.page-header h2 { font-family: 'Playfair Display', serif; font-size: 2.5rem; color: var(--maroon); border-bottom: 3px solid var(--gold); display: inline-block; padding-bottom: 15px; margin-bottom: 15px;}

.info-section { background: white; border-radius: 12px; padding: 40px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); margin-bottom: 30px; border-left: 5px solid var(--maroon); }
.info-section h3 { color: var(--brown); font-family: 'Playfair Display', serif; font-size: 1.8rem; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
.info-section h3 i { color: var(--saffron); }
.info-section p { color: #555; margin-bottom: 15px; font-size: 1.1rem; }
.info-list { list-style: none; padding-left: 20px; margin-bottom: 15px; }
.info-list li { margin-bottom: 10px; position: relative; color: #555; font-size: 1.1rem; }
.info-list li::before { content: '🕉'; position: absolute; left: -25px; color: var(--gold); font-size: 0.9em; }

/* Timing Table */
.timing-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
.timing-table th, .timing-table td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
.timing-table th { background: var(--cream); color: var(--maroon); font-weight: 600; }
.timing-table tr:hover { background: #fafafa; }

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
            <li><a href="info.php" class="active"><i class="fas fa-info-circle"></i> Info</a></li>
            <li><a href="contact.php"><i class="fas fa-phone"></i> Contact</a></li>
            <li><a href="admin.php"><i class="fas fa-user-cog"></i> Admin</a></li>
        </ul>
    </div>
</nav>

<main class="page-container">
    <div class="page-header">
        <h2>Temple Information</h2>
        <p style="color:#555; font-size: 1.1rem;">Everything you need to know before visiting.</p>
    </div>
    
    <div class="info-section">
        <h3><i class="fas fa-clock"></i> Temple Timings</h3>
        <p>The temple opens early in the morning for Aarti and closes late at night. Darshan timings may vary during festivals and special occasions.</p>
        <table class="timing-table">
            <tr>
                <th>Event / Darshan</th>
                <th>Timings</th>
            </tr>
            <tr>
                <td>General Darshan</td>
                <td>05:30 AM to 09:00 PM</td>
            </tr>
            <tr>
                <td>Mangala Aarti</td>
                <td>05:30 AM to 06:00 AM</td>
            </tr>
            <tr>
                <td>Madhyanha Pooja</td>
                <td>01:00 PM to 01:30 PM</td>
            </tr>
            <tr>
                <td>Evening Aarti</td>
                <td>07:00 PM to 08:00 PM</td>
            </tr>
            <tr>
                <td>Mukut Darshan (Jeweled Crown)</td>
                <td>04:30 PM to 05:00 PM (Every Monday)</td>
            </tr>
        </table>
    </div>

    <div class="info-section">
        <h3><i class="fas fa-tshirt"></i> Dress Code & Rules</h3>
        <p>To maintain the spiritual sanctity of the temple, all devotees are requested to strictly adhere to traditional Indian attire.</p>
        <ul class="info-list">
            <li><strong>Men:</strong> Dhoti, Kurta, or full formal trousers and shirts. No shorts or sleeveless shirts.</li>
            <li><strong>Women:</strong> Saree, Salwar Kameez, or fully covered traditional dresses.</li>
            <li>Gents performing specific poojas inside the Garbhagriha must wear only a silk dhoti (sovala) without a shirt or vest.</li>
            <li>Photography and mobiles are strictly prohibited inside the main temple premises.</li>
            <li>Leather items (belts, wallets, jackets) must be deposited outside before entering.</li>
        </ul>
    </div>

    <div class="info-section">
        <h3><i class="fas fa-book-open"></i> Temple History</h3>
        <p>Shri Trimbakeshwar Temple is located at a distance of about 28 km from Nashik, Maharashtra near the mountain named Brahmagiri from which the river Godavari flows. It was constructed by the third Peshwa Balaji Baji Rao (1740-1760) on the site of an old temple.</p>
        <p>The extraordinary feature of the Jyotirlinga located here is its three faces embodying Lord Brahma, Lord Vishnu, and Lord Rudra. This is unique among all the 12 Jyotirlingas in India.</p>
    </div>
</main>

<footer class="main-footer">
    <p>© <?php echo date('Y'); ?> Shri Trimbakeshwar Jyotirlinga Temple Trust</p>
</footer>

</body>
</html>
