<html>
<head>
<title>Green Mission Resolutions</title>
<style>
    body {
        margin: 0;
font-family: Arial,Helvetica , sans-serif;
        background: linear-gradient(#e7f7eb, #c8eed1);
          background-color: #2e7d32;
        color:blue;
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

    .quiz-box {
        background: white;
        padding: 25px;
        border-radius: 20px;
        width: 60%;
        margin: auto;
        box-shadow: 0 0 15px rgba(0,0,0,0.2);
    }

    h2 {
        color: #1b4332;
        font-size: 28px;
    }

    .question {
        font-size: 20px;
        margin: 15px 0;
    }

    button {
        background: #2d6a4f;
        color: white;
        border: none;
        padding: 12px 25px;
        margin: 20px;
        font-size: 18px;
        border-radius: 10px;
        cursor: pointer;
    }

 #result {
        font-size: 22px;
        color: #d00000;
        font-weight: bold;
    }


    .container {
        max-width: 900px;
        margin: auto;
        padding: 20px;
    }

    .card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        margin-bottom: 20px;
        transition: transform 0.3s;
    }

    .card:hover {
        transform: translateY(-6px);
    }

    .title {
        font-size: 1.8rem;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .btn {
        display: inline-block;
        margin-top: 15px;
        background: #2b8a3e;
        color: white;
        padding: 12px 20px;
        text-decoration: none;
        border-radius: 8px;
        font-size: 1rem;
        transition: 0.3s;
        border: none;
        cursor: pointer;
    }

    .btn:hover {
        background: #1e622c;
    }

    .hidden {
        display: none;
        padding-top: 10px;
        font-size: 1.1rem;
    }

    footer {
        text-align: center;
        padding: 20px;
        background: #1e622c;
        color: white;
        margin-top: 30px;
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

    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(30px);}
        to {opacity: 1; transform: translateY(0);}
    }

</style>
</head>

<body>

<header>
<img src="greenmissionlogo1.jpg" alt="Green Mission Logo">
    🌿 Green Mission – Resolution and Precautions we can take to handle Climate Change 
</header>

<div class="quiz-box">
    <h2>♻ How Eco-Friendly Are You?</h2>

    <div class="question">1️⃣ What will you do with plastic bottles?</div>
    <input type="radio" name="q1" value="1"> Throw away
    <input type="radio" name="q1" value="3"> Recycle<br>

    <div class="question">2️⃣ Best way to go to school?</div>
    <input type="radio" name="q2" value="3"> Bicycle/Walk
    <input type="radio" name="q2" value="1"> Bike/Car<br>

    <div class="question">3️⃣ What should you do before leaving your room?</div>
    <input type="radio" name="q3" value="3"> Turn off lights & fan
    <input type="radio" name="q3" value="1"> Leave everything ON<br>

    <div class="question">4️⃣ How do you save paper?</div>
    <input type="radio" name="q4" value="3"> Use both sides while writing
    <input type="radio" name="q4" value="1"> Tear pages without reason<br>

    <div class="question">5️⃣ One best thing for nature?</div>
    <input type="radio" name="q5" value="3"> Plant trees 🌱
    <input type="radio" name="q5" value="1"> Cut trees 🌳❌<br>

    <button onclick="calculateScore()">Submit</button>

    <p id="result"></p>
</div>

<div class="container">

    <!-- Card 1 -->
    <div class="card">
        <div class="title">🌱 Plant More Trees</div>
        <button class="btn" onclick="toggleInfo(1)">Show Resolution</button>
        <div id="info1" class="hidden">
         Planting trees provides numerous environmental and social benefits: Carbon Sequestration: Trees absorb carbon dioxide ), a major greenhouse gas, which helps mitigate climate change.<br>
         Improved Ecosystem Services: Efforts focus on restoring degraded ecosystems, including grasslands and wetlands, which enhances biodiversity and hydrological services.<br>
         Better Public Health: Green spaces and improved air quality (by filtering pollutants and reducing temperatures) have been linked to better physical and mental well-being.<br>
         Socio-economic Benefits: Tree planting initiatives can create jobs in forestry management and provide sustainable livelihoods for communities.    
        </div>
    </div>

    <!-- Card 2 -->
    <div class="card">
        <div class="title">♻️ Reduce, Reuse, Recycle</div>
        <button class="btn" onclick="toggleInfo(2)">Show Resolution</button>
        <div id="info2" class="hidden">
          Reduce<br>
Buy in bulk: Purchase items with minimal packaging to decrease waste.<br>
Use reusable bags and bottles: Carry reusable shopping bags and a reusable water bottle to avoid single-use plastics.
Reuse<br>
Donate unwanted items: Give away old clothes, furniture, or electronics to charities and second-hand stores.<br>
Repurpose containers: Use glass jars and plastic or cardboard containers for storage or projects.   
Recycle<br>
Compost organic waste: Compost food scraps and yard waste to create nutrient-rich soil.<br>
Recycle correctly: Separate recyclable materials like paper, plastic, glass, and metal into the correct bins for your local recycling program.<br>    
  </div>
    </div>

    <!-- Card 3 -->
    <div class="card">
        <div class="title">🔌 Save Energy Daily</div>
        <button class="btn" onclick="toggleInfo(3)">Show Resolution</button>
        <div id="info3" class="hidden">
        
Lighting: Switch to energy-efficient LED bulbs, use natural daylight, and turn off lights when not in use. <br>
Heating and cooling: Install a smart thermostat, improve insulation, and seal air leaks around windows and doors with caulk and weather stripping. Use fans to supplement air conditioning and only cool the rooms you are using. 

        </div>
    </div>

    <!-- Card 4 -->
    <div class="card">
        <div class="title">🚲 Choose Green Travel</div>
        <button class="btn" onclick="toggleInfo(4)">Show Resolution</button>
        <div id="info4" class="hidden">
Reduced Greenhouse Gas Emissions: Green vehicles, particularly all-electric vehicles (EVs), produce zero tailpipe emissions, which drastically lowers their carbon footprint and helps combat climate change.<br>
Improved Air Quality: By eliminating harmful pollutants like nitrogen oxides and particulate matter from tailpipes, these vehicles improve urban air quality, leading to public health benefits such as lower rates of respiratory and cardiovascular diseases.<br>
Reduced Noise Pollution: Electric motors operate nearly silently, especially at lower speeds, which significantly decreases noise pollution in cities and residential areas, creating a more peaceful environment.

                    </div>
    </div>

    <!-- Card 5 -->
    <div class="card">
        <div class="title">💧 Conserve Water</div>
        <button class="btn" onclick="toggleInfo(5)">Show Resolution</button>
        <div id="info5" class="hidden">
            Fix leaks, take shorter showers, and use water wisely.<br>  
Don't let water run continuously when rinsing vegetables or handwashing.<br>
Wash your car with a bucket and sponge instead of a hose.<br> 

        </div>
    </div>

    <!-- New Card for Precautions -->
    <div class="card">
        <div class="title">🛡️ Precautions to Handle Climate Change</div>
        <button class="btn" onclick="toggleInfo(6)">Show Precautions</button>
        <div id="info6" class="hidden">
            Prepare for Extreme Weather: Create an emergency kit with essentials like water, food, medications, and flashlights. Stay informed about weather alerts and have evacuation plans for floods, heatwaves, or storms.<br>
            Build Resilient Homes: Reinforce structures against rising sea levels and storms by elevating buildings, using flood-resistant materials, and installing green roofs to manage rainwater.<br>
            Adapt to Heat: Stay hydrated, avoid outdoor activities during peak heat, and use cooling centers or fans. Plant trees for shade and reduce urban heat islands.<br>
            Conserve Resources: Implement water-saving measures like rainwater harvesting and drought-resistant landscaping. Diversify food sources to withstand crop failures due to changing climates.<br>
            Community and Policy Actions: Support policies for climate adaptation, such as infrastructure improvements and renewable energy transitions. Join local groups for disaster preparedness and sustainable practices.
        </div>
    </div>

<!-- SDG Goals Section -->
<div class="card">
    <div class="title">🌍 United Nations Sustainable Development Goals (SDGs)</div>
    <button class="btn" onclick="toggleInfo(7)">Show SDG Goals</button>

    <div id="info7" class="hidden">
        <h3>📘 SDGs Supported by Green Mission:</h3>

        <p><b>💧 SDG 6 – Clean Water & Sanitation</b><br>
        Water conservation tips like fixing leaks, shorter showers, and wise usage support this goal.</p>

        <p><b>🔌 SDG 7 – Affordable & Clean Energy</b><br>
        Switching to LED bulbs and saving energy supports cleaner and efficient energy use.</p>
    </div>
</div>


<div class="button-container">
    <button class="nav-btn" onclick="location.href='GreenMission1.php'">Home Page</button>
    <button class="nav-btn" onclick="location.href='GreenMission2.php'">Go to Page 2</button>
    <button class="nav-btn" onclick="location.href='GreenMission4.php'">Go to Page 4</button>
</div>

</div>

<footer>
© 2025 Green Mission — Save Earth, Go Green 🍃
</footer>

<script>

    function calculateScore() {
        let score = 0;

        for (let i = 1; i <= 5; i++) {
            let answer = document.querySelector('input[name="q' + i + '"]:checked');
            if (answer) score += parseInt(answer.value);
        }

        let message = "";
        
        if (score >= 12) {
            message = "🌟 Excellent! You are an Eco Hero! 🌍💚";
        } 
        else if (score >= 8) {
            message = "👍 Good! But you can improve more!";
        } 
        else {
            message = "⚠️ You need to adopt greener habits!";
        }

        document.getElementById("result").textContent = "Your Score: " + score + "/15 — " + message;
    }

    function toggleInfo(id) {
        const element = document.getElementById("info" + id);
        element.classList.toggle("hidden");
    }
</script>

</body>
</html>