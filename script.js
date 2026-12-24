function findTechnician() {

    alert("Technician search feature will be available soon.");

}

/* register*/

// Show technician fields

let roleSelect = document.getElementById("role");

if (roleSelect) {

    roleSelect.addEventListener("change", function() {

        let technicianFields =
            document.getElementById("technicianFields");

        if (this.value === "technician") {
            technicianFields.style.display = "block";
        }
        else {
            technicianFields.style.display = "none";
        }

    });

}

function registerUser(event) {

    event.preventDefault();

    let name = document.getElementById("name").value;
    let email = document.getElementById("registerEmail").value;
    let phone = document.getElementById("phone").value;
    let password = document.getElementById("registerPassword").value;
    let confirmPassword = document.getElementById("confirmPassword").value;
    let role = document.getElementById("role").value;


    if (password !== confirmPassword) {

        alert("Passwords do not match.");

        return;
    }


    if (role === "") {

        alert("Please select an account type.");

        return;
    }


    alert("Registration successful!");

	document.querySelector("form").reset();

	document.getElementById("technicianFields").style.display = "none";
	


    console.log("Name:", name);
    console.log("Email:", email);
    console.log("Phone:", phone);
    console.log("Role:", role);
}
//customer-registwer
function showMessage(pageName) {

    alert(pageName + " feature will be available soon.");

}


function emergencyRequest() {

    alert("Emergency service request feature will be available soon.");

}

/*find technician*/
function selectCategory(card) {

    document.querySelector(".selected")
    ?.classList.remove("selected");

    card.classList.add("selected");

    let radio = card.querySelector('input[type="radio"]');

    radio.checked = true;

    selectedCategory = radio.value;

    console.log("Selected Category:", selectedCategory);
}
/*location*/
if (document.getElementById("map")) {

    let map = L.map("map").setView([7.8731, 80.7718], 7);

    L.tileLayer(
        "https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}",
        {
            attribution: "Tiles &copy; Esri"
        }
    ).addTo(map);
	
	//location Select
	 let marker;
	 
	 // Location Search
window.searchLocation = async function() {

    let query = document.getElementById("locationSearch").value.trim();

    if (query === "") {
        alert("Please enter a location");
        return;
    }

    try {

        let url = "https://nominatim.openstreetmap.org/search?format=jsonv2&q="
                  + encodeURIComponent(query)
                  + "&limit=1&countrycodes=lk";

        let response = await fetch(url);
        let results = await response.json();

        if (results.length === 0) {
            alert("Location not found. Try another location.");
            return;
        }

        let place = results[0];

        let lat = parseFloat(place.lat);
        let lng = parseFloat(place.lon);

        map.setView([lat, lng], 16);

        if (marker) {
            map.removeLayer(marker);
        }

        marker = L.marker([lat, lng]).addTo(map);

        marker.bindPopup(place.display_name).openPopup();

        document.getElementById("location").value =
            lat.toFixed(6) + ", " + lng.toFixed(6);

    } catch (error) {

        alert("Unable to search location. Please try again.");

    }
};

    map.on("click", function(e) {

        let lat = e.latlng.lat;
        let lng = e.latlng.lng;

        if (marker) {
            map.removeLayer(marker);
        }

        marker = L.marker([lat, lng]).addTo(map);

        marker.bindPopup("Selected Location").openPopup();

        document.getElementById("location").value =
            lat.toFixed(6) + ", " + lng.toFixed(6);

    });


}

//tecnicion_dashboad

function acceptRequest() {
    alert("Service request accepted!");
}

function rejectRequest() {
    alert("Service request rejected!");
}

//admin dashboard

function verifyTechnician() {
    alert("Technician verified successfully!");
}

function rejectTechnician() {
    alert("Technician verification rejected!");
}

/*tecnician dashboard location*/
document.querySelectorAll(".customer-map").forEach(function(mapElement) {

    let location = mapElement.dataset.location;
    let coordinates = location.split(",");

    let latitude = parseFloat(coordinates[0]);
    let longitude = parseFloat(coordinates[1]);

    if (!isNaN(latitude) && !isNaN(longitude)) {

        let map = L.map(mapElement.id).setView(
            [latitude, longitude],
            15
        );

        L.tileLayer(
            "https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",
            {
                attribution: "&copy; OpenStreetMap contributors"
            }
        ).addTo(map);

        L.marker([latitude, longitude])
            .addTo(map)
            .bindPopup("Customer Location")
            .openPopup();
    }
});