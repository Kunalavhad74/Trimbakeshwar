<?php
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us - Trimbakeshwar Temple</title>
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

.contact-wrapper { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; }
@media(max-width: 768px) { .contact-wrapper { grid-template-columns: 1fr; } }

.contact-info { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
.contact-info h3 { color: var(--brown); font-family: 'Playfair Display', serif; font-size: 1.8rem; margin-bottom: 25px; }
.info-item { display: flex; align-items: flex-start; gap: 15px; margin-bottom: 25px; }
.info-icon { background: var(--cream); color: var(--saffron); width: 50px; height: 50px; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 1.2rem; flex-shrink: 0; }
.info-text h4 { color: var(--brown); margin-bottom: 5px; font-size: 1.1rem; }
.info-text p { color: #666; font-size: 1rem; }

.contact-form { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); border-top: 5px solid var(--saffron); }
.submit-message { display: none; background: #e8f5e9; color: #2e7d32; padding: 15px; border-radius: 5px; margin-bottom: 20px; text-align: center; border-left: 5px solid #2e7d32; }
.form-group { margin-bottom: 20px; }
.form-group label { display: block; margin-bottom: 8px; color: var(--brown); font-weight: 500; }
.form-control { width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-family: inherit; font-size: 1rem; transition: border-color 0.3s; }
.form-control:focus { outline: none; border-color: var(--saffron); box-shadow: 0 0 0 3px rgba(255,107,0,0.1); }
textarea.form-control { min-height: 120px; resize: vertical; }
.btn-submit { background: linear-gradient(135deg, var(--saffron), var(--maroon)); color: white; border: none; padding: 15px 30px; font-size: 1.1rem; border-radius: 8px; cursor: pointer; width: 100%; font-weight: 600; transition: transform 0.3s; }
.btn-submit:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(139,0,0,0.2); }

.map-container { margin-top: 40px; border-radius: 12px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.1); height: 400px;}
.map-container iframe { width: 100%; height: 100%; border: none; }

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
            <li><a href="contact.php" class="active"><i class="fas fa-phone"></i> Contact</a></li>
            <li><a href="admin.php"><i class="fas fa-user-cog"></i> Admin</a></li>
        </ul>
    </div>
</nav>

<main class="page-container">
    <div class="page-header">
        <h2>Contact Temple Trust</h2>
        <p style="color:#555; font-size: 1.1rem;">Get in touch for spiritual inquiries, donations, and feedback.</p>
    </div>
    
    <div class="contact-wrapper">
        <div class="contact-info">
            <h3>Get In Touch</h3>
            
            <div class="info-item">
                <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                <div class="info-text">
                    <h4>Temple Address</h4>
                    <p>Shri Trimbakeshwar Sansthan Trust<br>Near Kushavarta Kund,<br>Trimbak, Nashik, Maharashtra 422212</p>
                </div>
            </div>
            
            <div class="info-item">
                <div class="info-icon"><i class="fas fa-phone-alt"></i></div>
                <div class="info-text">
                    <h4>Phone & Helpline</h4>
                    <p>General Enquiry: +91 2594 233 215<br>Toll Free (Devotees): 1800 233 4333</p>
                </div>
            </div>
            
            <div class="info-item">
                <div class="info-icon"><i class="fas fa-envelope"></i></div>
                <div class="info-text">
                    <h4>Email Address</h4>
                    <p>admin@trimbakeshwar.org<br>donations@trimbakeshwar.org</p>
                </div>
            </div>
        </div>

        <div class="contact-form">
            <div id="successMessage" class="submit-message">
                <i class="fas fa-check-circle"></i> Your message has been sent to the Trust. Om Namah Shivaya!
            </div>
            <form onsubmit="event.preventDefault(); document.getElementById('successMessage').style.display='block'; this.reset();">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" class="form-control" placeholder="Enter your name" required>
                </div>
                <div class="form-group">
                    <label>Mobile Number</label>
                    <input type="tel" class="form-control" placeholder="Enter 10-digit number" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" class="form-control" placeholder="Enter email address" required>
                </div>
                <div class="form-group">
                    <label>Subject</label>
                    <select class="form-control" required>
                        <option value="">Select an inquiry type</option>
                        <option>Darshan Information</option>
                        <option>Pooja Booking Issue</option>
                        <option>Accommodation Request</option>
                        <option>Donation Inquiry</option>
                        <option>Other Feedback</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea class="form-control" placeholder="Write your message here..." required></textarea>
                </div>
                <button type="submit" class="btn-submit">Send Message</button>
            </form>
        </div>
    </div>

    <div class="map-container">
        <!-- Interactive Google Map Embed for Trimbakeshwar -->
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3749.034543166299!2d73.52848521509176!3d19.923483986607217!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bdd1e3b6e8e8e3d%3A0x6b6a03a4c0c2e366!2sShri%20Trimbakeshwar%20Jyotirlinga%20Temple!5e0!3m2!1sen!2sin!4v1654321098765!5m2!1sen!2sin" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
</main>

<footer class="main-footer">
    <p>© <?php echo date('Y'); ?> Shri Trimbakeshwar Jyotirlinga Temple Trust</p>
</footer>

</body>
</html>
