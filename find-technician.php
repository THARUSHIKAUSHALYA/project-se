<?php
session_start();

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'customer'
) {
    header("Location: login.html");
    exit();
}
?>


<html>
<head>
	<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Find a Technician-SmartFix</title>
	<link rel="stylesheet" href="style.css">
	<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
</head>
<body class="find-tech">

    <form id="requestForm" action="submit_request.php" method="POST">

        <h1>Find a Technician</h1>
		
		<?php
			if (isset($_SESSION['success_message'])) {
			echo "<p class='success-message'>" .
				 htmlspecialchars($_SESSION['success_message']) .
				 "</p>";

			unset($_SESSION['success_message']);
		}
		?>
		
        <p>Select a Service Category</p>

        <div class="sercive-catergory">

    <label class="Category" onclick="selectCategory(this)">
        <input type="radio" name="category" value="Electrical" required>
        ⚡
        <h3>Electrical</h3>
    </label>

    <label class="Category" onclick="selectCategory(this)">
        <input type="radio" name="category" value="Plumbing">
        🚰
        <h3>Plumbing</h3>
    </label>

    <label class="Category" onclick="selectCategory(this)">
        <input type="radio" name="category" value="AC Repair">
        ❄️
        <h3>AC Repair</h3>
    </label>

    <label class="Category" onclick="selectCategory(this)">
        <input type="radio" name="category" value="Appliance Repair">
        🔌
        <h3>Appliance Repair</h3>
    </label>

    <label class="Category" onclick="selectCategory(this)">
        <input type="radio" name="category" value="Carpentry">
        🪚
        <h3>Carpentry</h3>
    </label>

    <label class="Category" onclick="selectCategory(this)">
        <input type="radio" name="category" value="Painting">
        🎨
        <h3>Painting</h3>
    </label>

    <label class="Category" onclick="selectCategory(this)">
        <input type="radio" name="category" value="Masonry">
        🧱
        <h3>Masonry</h3>
    </label>

    <label class="Category" onclick="selectCategory(this)">
        <input type="radio" name="category" value="CCTV & Security">
        📹
        <h3>CCTV & Security</h3>
    </label>

</div>
        <!--<input type="hidden" id="category" name="category"> -->

        <p>Describe the Problem</p>

        <textarea id="problem" name="problem"
            placeholder="Describe your problem"></textarea>

        
		<p>Select Service Area</p>

		<select id="service_area" name="service_area" required>
			<option value="">Select your area</option>
			
			<option value="ampara">Ampara</option>
			<option value="anuradhapura">Anuradhapura</option>
			<option value="badulla">Badulla</option>
			<option value="batticaloa">Batticaloa</option>
			<option value="colombo">Colombo</option>
			<option value="galle">Galle</option>
			<option value="gampaha">Gampaha</option>
			<option value="hambantota">Hambantota</option>
			<option value="jaffna">Jaffna</option>
			<option value="kalutara">Kalutara</option>
			<option value="kandy">Kandy</option>
			<option value="kegalle">Kegalle</option>
			<option value="kilinochchi">Kilinochchi</option>
			<option value="kurunegala">Kurunegala</option>
			<option value="mannar">Mannar</option>
			<option value="matale">Matale</option>
			<option value="matara">Matara</option>
			<option value="monaragala">Monaragala</option>
			<option value="mullaitivu">Mullaitivu</option>
			<option value="nuwara_eliya">Nuwara Eliya</option>
			<option value="polonnaruwa">Polonnaruwa</option>
			<option value="puttalam">Puttalam</option>
			<option value="ratnapura">Ratnapura</option>
			<option value="trincomalee">Trincomalee</option>
			<option value="vavuniya">Vavuniya</option>
		</select>

		<p>Enter Your Exact Address</p>

		<input type="text" id="exact_address" name="exact_address"
			placeholder="Enter your house or street address" required>

		<p>Search Your Location</p>

		<div class="location-search">
			<input type="text" id="locationSearch"
				   placeholder="Enter your location">

			<button type="button" onclick="searchLocation()">
				Search
			</button>
		</div>

		<p>Select Exact Location on Map</p>

		<div id="map"></div>

		<input type="text" id="location" name="location"
			placeholder="Select location on map" readonly required>

		<button type="button" class="location" onclick="getLocation()">
			Use My Location
		</button>


        <button type="submit" class="find-btn">
			Find Technician
		</button>

    </form>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="script.js"></script>

</body>
</html>