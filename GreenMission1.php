<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: Loginwebpage.php");
    exit();
}
?>

<html>
<head>
<title>Green Mission – Climate Awareness Portal</title>

<marquee behavior="alternate" direction="left" scrollamount="7">
✨ SAKEC WHITE THEME GARBA NIGHT 2025 — Register Now & Get Your Event Pass! ✨
</marquee>


<style>

marquee {
    font-family: Arial, sans-serif;
    font-size: 26px;
    padding: 10px;
    font-weight: bold;
}

/* Smooth Fade Animation */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

body {
    margin: 0;
    font-family: Arial, Helvetica, sans-serif;
    background-color: #88F891;
    animation: fadeIn 1s ease-in-out;
        scroll-behavior: smooth;
}

/* Header with Soft Glow */
header {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 14px 20px;
    background: linear-gradient(90deg, #1b4332, #2d6a4f);
    color: white;
    font-size: 28px;
    font-weight: bold;
    box-shadow: 0 0 15px rgba(0,0,0,0.3);
}

header img {
    height: 60px;
    width: 60px;
    border-radius: 6px;
}

/* Hero Section */
.hero {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 40px;
    background-color: #D4E8C5;
    border-bottom: 4px solid #2d6a4f;
}

.hero-text {
    max-width: 45%;
}

h1 {
    font-size: 36px;
    color: #1b4332;
    margin-bottom: 10px;
}

p {
    font-size: 17px;
    margin-bottom: 20px;
    line-height: 1.4;
}

/* Hero Image Enhancement */
.hero-image {
    background-image: url("https://img.freepik.com/premium-photo/climate-change-concept-generative-ai-design_351967-737.jpg");
    background-size: cover;
    background-position: center;
    width: 50%;
    height: 350px;
    border-radius: 15px;
    transition: transform 0.4s;
    box-shadow: 0 4px 10px rgba(0,0,0,0.25);
}

.hero-image:hover {
    transform: scale(1.03);
}

/* Section Box */
.section-box {
    background: #ffffff;
    padding: 20px;
    width: 60%;
    border-radius: 12px;
    border-left: 6px solid #2d6a4f;
    margin-bottom: 35px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

/* Image Slider */
.image-gallery img {
    border-radius: 10px;
     width: 100%;
}

button {
    width: 40%;
    background-color: #2d6a4f;
    color: white;
    padding: 12px;
    margin-top: 18px;
    border: none;
    border-radius: 6px;
    font-size: 17px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background-color: #1e522f;
}

/* Navigation Buttons */
.button-container {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin: 50px 0;
}

.nav-btn {
    width: 180px;
    background-color: #2d6a4f;
    padding: 12px;
    border-radius: 8px;
    font-size: 16px;
    border: none;
    color: white;
    cursor: pointer;
}

.nav-btn:hover {
    background: #154d36;
}

/* NEW — Climate Facts Ticker */
.facts-bar {
    background: #2d6a4f;
    color: white;
    padding: 12px;
    font-size: 20px;
    margin: 30px 0;
    font-weight: bold;
    text-align: center;
}

/* SDG Goals Strip */
.sdg-strip {
    background: #ffffff;
    border-left: 5px solid #1b4332;
    padding: 25px;
    width: 85%;
    margin: auto;
    border-radius: 12px;
    animation: fadeIn 1s ease;
}

.sdg-strip h2 {
    color: #1b4332;
}

.sdg-item {
    font-size: 18px;
    margin-bottom: 10px;
    padding: 10px;
    background: #e8f7ea;
    border-radius: 8px;
}

/* Footer */
footer {
text-align: center;
background-color: #2d6a4f;
padding: 20px;
color: white;
margin-top: 40px;
}
</style>

<script>
let images=[
"https://im.indiatimes.in/facebook/2019/Jul/climate_change_1562824627.jpg",
"https://im.indiatimes.in/facebook/2017/Aug/fa_1503746666.jpg",
"https://media.indiatimes.in/media/facebook/2017/Apr/fb_1491730390_800x420.jpg",
"https://im.indiatimes.in/content/2019/Jul/climate_change_1562824700.jpg",
"https://media.indiatimes.in/media/facebook/2018/Jan/before_and_after_images_of_climate_change_1515754603_800x420.jpg",
"https://media.cnn.com/api/v1/images/stellar/prod/140619115135-great-barrier-reef-split-image.jpg?q=x_0,y_0,h_576,w_1024,c_fill/h_720,w_1280",
"https://img.freepik.com/premium-photo/global-warming-pollution_1282598-88046.jpg",
"https://thumbs.dreamstime.com/b/global-warming-city-barren-land-green-meadow-global-warming-city-barren-land-green-meadow-collage-319003270.jpg"];

let index=0;

function showImage() {
    document.getElementById("slide").src = images[index];
}

function next(){
    index = (index+1) % images.length;
    showImage();
}

function prev(){
    index = (index-1 + images.length) % images.length;
    showImage();
}
</script>

</head>

<body>

<header>
<img src="greenmissionlogo1.jpg" alt="Green Mission Logo">
🌿 Green Mission – Home Page
</header>

<!-- NEW Climate Facts Bar -->
<div class="facts-bar">
    🌎 Every year, Earth loses 10 million hectares of forest. | 🌡 Global temperature has risen by 1.1°C since 1880.
</div>

<div class="hero">
<div class="hero-text">
<h1>Be a Part of the Change 🌍</h1>
<p>Join the Green Mission initiative to fight climate change through awareness, responsible choices, and community action.</p>
</div>

<div class="hero-image"></div>
</div><br><br>

<!-- WHY CLIMATE ACTION MATTERS -->
<div class="sdg-strip">
<h2>⭐ Why Climate Action Matters</h2>
<div class="sdg-item">🔥 Rising temperatures are causing droughts, heatwaves, and wildfires.</div>
<div class="sdg-item">🌊 Melting glaciers are raising ocean levels and flooding cities.</div>
<div class="sdg-item">🐾 Thousands of species are going extinct faster than ever.</div>
<div class="sdg-item">🌫 Pollution is causing health problems for millions.</div>
</div>
<br><br>

<h1>Before and After Images of Climate Change</h1><br>
<div class="image-gallery">
<div class="section-box">
<img id="slide" src="https://media.cnn.com/api/v1/images/stellar/prod/140619115135-great-barrier-reef-split-image.jpg?q=x_0,y_0,h_576,w_1024,c_fill/h_720,w_1280" width="300" height="250">
<br><br>
<button onclick="prev()">Previous</button>
<button onclick="next()">Next</button>
</div>
</div>

<div class="button-container">
<button class="nav-btn" onclick="location.href='GreenMission2.php'">Go to Page 2</button>
<button class="nav-btn" onclick="location.href='GreenMission3.php'">Go to Page 3</button>
<button class="nav-btn" onclick="location.href='GreenMission4.php'">Go to Page 4</button>
</div>

<footer>
© 2025 Green Mission — Save Earth, Go Green 🍃
</footer>

</body>
</html>




