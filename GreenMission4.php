<!DOCTYPE html>
<html>
<head> 
<title>GreenMission - Clean Drive Participation Form</title>

<style>
 body {
font-family: Arial,Helvetica , sans-serif;
        background-color: #9FF3A7;
        margin: 0;
        padding: 0;
    animation: fadeIn 1s ease-in-out;
}



header {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 14px 20px;
        background-color: #1b4332;
        color: white;
        font-size: 28px;
        font-weight: bold;
}

    header img {
        height: 60px;
        width: 60px;
        border-radius: 6px;
    }

    .content {
        width: 90%;
        margin: auto;
        padding: 20px;

    }

    .section-box {
        background: #ffffff;
        padding: 20px;
        border-radius: 12px;
        border-left: 6px solid #2d6a4f;
        margin-bottom: 35px;
    }

    h2 {
        color: #1b4332;
        margin-bottom: 10px;
    }

    .link-box {
        margin-top: 30px;
        padding: 18px;
        background-color: #d6f5da;
        border-left: 6px solid #1e5e32;
        font-size: 18px;
    margin: 0;
    font-family: "Segoe UI", sans-serif;
}

    ul {
        color: #2d6a4f;
        font-size: 16px;
        line-height: 25px;
    }

    .form-container {
        background: #ffffff;
        padding: 25px;
        width: 45%;
        border-radius: 15px;
        margin: 25px auto;
        border: 4px solid #52b788;
    }

    label {
        font-weight: bold;
        color: #1b4332;
        display: block;
        margin-top: 10px;
    }

    input, textarea, select {
        width: 100%;
        padding: 10px;
        margin-top: 6px;
        border: 2px solid #74c69d;
        border-radius: 5px;
        background: #f6fff6;
    }


        .image-gallery {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
            margin-bottom: 20px;
        }

        .image-gallery img {
            width: 60%;
            height: auto;
            max-height: 300px;
            object-fit: cover;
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
    }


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
        background-color: #1b4332;
    }

footer {
text-align: center;
background-color: #2d6a4f;
padding: 18px;
font-size: 16px;color: white;
margin-top: 40px;
}


    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(30px);}
        to {opacity: 1; transform: translateY(0);}
    }

    .pledge-container {
        background: white;
        padding: 25px;
        width: 90%;
        border-radius: 18px;
    }

    input, button {
        padding: 12px;
        width: 70%;
        margin: 12px;
        border-radius: 10px;
        border: 2px solid #2d6a4f;
        font-size: 18px;
    }

    button {
        cursor: pointer;
        background: #2d6a4f;
        color: white;
        transition: 0.3s;
    }


    #pledges {
        margin-top: 20px;
        text-align: left;
        max-height: 300px;
        overflow-y: auto;
        padding: 10px;
        background: #ffffff;
        border-radius: 12px;
        border: 2px solid #2d6a4f;
    }

    .pledge-item {
        background: #d8f3dc;
        margin: 8px 0;
        padding: 12px;
        border-radius: 10px;
        font-weight: bold;
    }

</style>


<script>
function checkData() {
    var name = document.getElementById("n1").value;
    var email = document.getElementById("n2").value;
    var contact = document.getElementById("n3").value;
    var date = document.getElementById("dt").value;
    var time = document.getElementById("tm").value;

    if(name == "") {
        alert("Please enter your name!");
        return false;
    }

    if(email == "" || email.indexOf("@") == -1) {
        alert("Enter a valid email!");
        return false;
    }

    if(contact.length != 10) {
        alert("Phone number must be 10 digits!");
        return false;
    }

    if(time < "07:00" || time > "18:00") {
        alert("Time must be between 07:00 AM and 06:00 PM");
        return false;
    }

    alert("Thank you for joining the mission 🌱!\nDate: " + date + "\nTime: " + time);
    return true;
}

let images=["https://i.pinimg.com/originals/7b/1f/18/7b1f181e7481af3b8cde9be8d2e497f3.png", "https://images.thequint.com/thequint/2017-05/2dd282d3-30e2-4cc0-921c-fd5b38e64a35/versova.jpg?rect=0%2C0%2C1920%2C1080&auto=format%2Ccompress&fmt=webp", "https://tse4.mm.bing.net/th/id/OIP.vgXqFl2ROEGkmac9vO-OHwHaEK?w=1480&h=833&rs=1&pid=ImgDetMain&o=7&rm=3", "https://tse1.mm.bing.net/th/id/OIP.KAZhVHaHbk-1-L37ETklXQHaGj?w=1036&h=917&rs=1&pid=ImgDetMain&o=7&rm=3"];

let index=0;
function showImage() {
document.getElementById("slide").src=images[index];
}

function next(){
index = (index + 1)%images.length;
showImage();
}

function prev(){
index = (index - 1 + images.length)%images.length;
showImage();
}

function addPledge() {
        const pledgeText = document.getElementById("pledgeInput").value.trim();

        if (pledgeText === "") {
            alert("Please enter a pledge!");
            return;
        }

        const container = document.getElementById("pledges");
        const newPledge = document.createElement("div");
        newPledge.className = "pledge-item";
        newPledge.textContent = pledgeText;
        
        container.prepend(newPledge);

        document.getElementById("pledgeInput").value = "";
    console.log("Climate Change Webpage Loaded Successfully");

    }

</script>

</head>
<body>

<header>
<img src="greenmissionlogo1.jpg" alt="Green Mission Logo">
🌿 GreenMission Clean Drive 🌿
</header>


<div class="content">

<div class="section-box">
<h2>Why Clean Drives?</h2>
<p style="color:#2d6a4f;">
Waste-free beaches improve marine life 🐬, boost tourism 🌍, reduce diseases 🏥 and bring peace of mind ☀️.<br>
Cleaner surroundings = Healthy people + Happy Nature 🌱
</p>
</div>

    <div class="link-box">
        📘 <b>Read More About Climate Change:</b>  
        <a href="https://iere.org/how-does-beach-clean-up-help-the-environment/">Click here to know How Does Beach Clean Up Help the Environment</a>
    </div><br>

<div class="section-box">
<h2>Guidelines for Volunteers</h2>
<ul type="square">
<li>Wear sports shoes & comfortable clothing</li>
<li>Carry a refillable water bottle</li>
<li>Use sunscreen & insect repellent</li>
<li>Gloves, masks & trash bags provided</li>
<li>Gumboots available if needed</li>
</ul>
</div>


<section>
            <h2>Before & After Clean Drive Results</h2>
            <div class="image-gallery">
<img id="slide" src="https://i.pinimg.com/originals/7b/1f/18/7b1f181e7481af3b8cde9be8d2e497f3.png" width="300" height="200">
<br><br>
<button onclick="prev()">Previous</button>
<button onclick="next()">Next</button>
            </div>
    <div class="link-box">
        📘 <b>Read More About Climate Change:</b>  
        <a href="https://youtu.be/C-39vu6mYyk?si=VXdyClt9UTwUB_T9" class="video-link" target="_blank">Beach Cleaning drive covered by Times Now World</a>
    </div>
        </section>

<div class="form-container">
<h2>Join the Mission ✍️</h2>

<form onsubmit="return checkData()">
    <label>Full Name</label>
    <input type="text" id="n1" required>

    <label>Email</label>
    <input type="email" id="n2" required>

    <label>Phone Number</label>
    <input type="tel" id="n3" required maxlength="10">

    <label>Select Location</label>
    <select id="loc" required>
        <option value="">-- Select Location --</option>
        <option>Juhu Beach</option>
        <option>Versova Beach</option>
        <option>Airoli Mangroves</option>
        <option>Mahim Beach</option>
        <option>Sanjay Gandhi National Park</option>
    </select>

    <label>Select Date</label>
    <input type="date" id="dt" required>

    <label>Select Time</label>
    <input type="time" id="tm" required>

    <label>Why do you want to join?</label>
    <textarea id="msg" rows="4"></textarea>

    <button type="submit">🌱 Submit & Volunteer</button>
</form>
</div>

<div class="section-box">
<h2>🌱 Global Goals We Support</h2>
<p style="color:#2d6a4f;">Our Clean Drive Initiative helps achieve multiple United Nations Sustainable Development Goals (SDGs):</p>

<ul type="square">
    <li><b>SDG 3 – Good Health & Well-Being</b><br>
    Cleaner surroundings reduce illness and improve community health.</li>

    <li><b>SDG 6 – Clean Water & Sanitation</b><br>
    Removing waste prevents water pollution and protects freshwater sources.</li>

    <li><b>SDG 11 – Sustainable Cities & Communities</b><br>
    We help build cleaner, safer and more resilient local areas.</li>

    <li><b>SDG 12 – Responsible Consumption & Production</b><br>
    Promoting recycling and reducing plastic use protects the environment.</li>

    <li><b>SDG 13 – Climate Action</b><br>
    Cleaning waste reduces carbon impact and protects the climate.</li>

    <li><b>SDG 14 – Life Below Water</b><br>
    Protects marine animals from plastics and pollution.</li>

    <li><b>SDG 15 – Life On Land</b><br>
    Keeps ecosystems healthy for plants, animals and humans.</li>
</ul>

<p style="color:#2d6a4f;"><b>Small actions create BIG impact 💪🌍  
Join us in making nature happy again! 🌿✨</b></p>
</div>


<div class="pledge-container">
    <h2>🌍 Take a Climate Protection Pledge</h2>
    <p>Write what you will do to save our planet!</p>

    <input type="text" id="pledgeInput" placeholder="Example: I will plant 5 trees 🌱">
    <button onclick="addPledge()">Submit Pledge</button>

    <div id="pledges">
        <p style="color:#555;">Pledges will appear here ⬇</p>
    </div>
</div>

<div class="button-container">
    <button class="nav-btn" onclick="location.href='GreenMission1.php'">Home Page</button>
    <button class="nav-btn" onclick="location.href='GreenMission2.php'">Go to Page 2</button>
    <button class="nav-btn" onclick="location.href='GreenMission3.php'">Go to Page 3</button>
</div>

</div><!-- content end -->

    <button class="nav-btn" onclick="location.href='Websitelogout.php'">Log out</button>
    

<footer>
    © 2025 Green Mission — Save Earth, Go Green 🌱🌍  
</footer>

</body>
</html>