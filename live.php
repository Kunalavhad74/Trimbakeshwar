<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    die("Access Denied. Admin only.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>🔴 Live Darshan - YouTube Stream</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body{
    margin:0;
    background:black;
    color:white;
    font-family: Arial, sans-serif;
}
.container{
    height:100vh;
    display:flex;
    flex-direction:column;
}
.header{
    padding:15px;
    text-align:center;
    background:linear-gradient(90deg, #8b0000, #b8860b);
    font-size:22px;
    font-weight:bold;
}
.video-wrap{
    flex:1;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
}
iframe{
    width:95%;
    height:95%;
    border:none;
    border-radius:12px;
    box-shadow:0 0 20px rgba(255,215,0,0.3);
}
.offline{
    font-size:32px;
    color:#ffcc00;
}
.footer{
    text-align:center;
    padding:10px;
    font-size:14px;
    opacity:0.8;
}
</style>
</head>
<body>

<div class="container">
    <div class="header">
        🔴 Live Darshan from Trimbakeshwar Temple
    </div>

    <div class="video-wrap" id="liveBox">
        <!-- Content loads here -->
    </div>

    <div class="footer">
        Controlled by Admin Panel | Powered by YouTube
    </div>
</div>

<script>
const liveBox = document.getElementById('liveBox');

async function checkLiveStatus() {
    try {
        const res = await fetch('live_status.txt?ts=' + Date.now());
        const status = (await res.text()).trim();

        if (status === 'ON') {
            if (!document.getElementById('liveFrame')) {
                liveBox.innerHTML = `
                    <iframe id="liveFrame"
                        src="https://www.youtube.com/embed/59MySSkC_to?autoplay=1&mute=1"
                        allow="autoplay; encrypted-media; fullscreen"
                        allowfullscreen>
                    </iframe>`;
            }
        } else {
            liveBox.innerHTML = `
                <div class="offline">
                    Live is currently OFF 🙏<br>
                    Please wait for next darshan.
                </div>`;
        }
    } catch (e) {
        console.error(e);
    }
}

// Check every 2 seconds (instant feeling)
setInterval(checkLiveStatus, 2000);

// Load immediately
checkLiveStatus();
</script>

</body>
</html>
