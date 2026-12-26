<?php
// ==========================================================
// Device & Browser Info (JavaScript ተጠቅመን)
// ==========================================================
// PHP ($_SERVER) ብቻውን ጥልቅ device info ማምጣት አይችልም
// (screen size, battery, exact device model...)
// ስለዚህ JavaScript (client-side, browser ራሱ ላይ የሚሮጥ) እንጠቀማለን
// JS "navigator" እና "screen" objects ተጠቅመን መረጃ እናወጣለን
//
// ማስታወሻ: ISP name እና exact GPS location ማምጣት INTERNET
// ያስፈልገዋል (external API) - ካንተ AWebServer offline ከሆነ
// እነዚያ ክፍሎች ላይሰሩ ይችላሉ (ኮድ ግን ተዘጋጅቷል፣ internet ሲኖር ይሰራል)
// ==========================================================
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Device Info</title>
</head>
<body>

<h2>📱 Device & Browser Info (via JavaScript)</h2>

<div id="output">Loading...</div>

<br>
<h3>📍 Location & ISP (Internet ካለ ብቻ ይሰራል)</h3>
<div id="location_output">Click button below (ፍቃድ ይጠየቃል)</div><br>
<button onclick="getLocation()">📍 Get My Location</button>
<div id="isp_output"></div>

<br><br>
<a href="index.php">⬅️ Back to Menu</a>

<script>
// ==========================================================
// navigator object - browser ራሱ ስለራሱ የሚያውቀውን መረጃ ይይዛል
// ==========================================================

// userAgent: ሙሉ raw string (browser + OS ሁሉም ተቀላቅሎ)
let userAgent = navigator.userAgent;

// platform: operating system (Linux armv8l ለ Android, Win32 ለ Windows...)
let platform = navigator.platform;

// language: browser/phone default language setting
let language = navigator.language;

// onLine: internet connection አለ/የለም (true/false)
let online = navigator.onLine;

// cookieEnabled: browser cookies ይፈቅዳል እንደሆነ
let cookieEnabled = navigator.cookieEnabled;

// hardwareConcurrency: CPU cores ብዛት (device ምን ያክል ጠንካራ እንደሆነ ፍንጭ ይሰጣል)
let cpuCores = navigator.hardwareConcurrency || "Unknown";

// ==========================================================
// screen object - ስክሪን size መረጃ
// ==========================================================
let screenWidth = screen.width;
let screenHeight = screen.height;
let colorDepth = screen.colorDepth;

// ==========================================================
// Simple browser name detection (userAgent string ውስጥ እየፈለግን)
// ==========================================================
let browserName = "Unknown";
if (userAgent.includes("Chrome")) {
    browserName = "Chrome";
} else if (userAgent.includes("Firefox")) {
    browserName = "Firefox";
} else if (userAgent.includes("Safari")) {
    browserName = "Safari";
} else if (userAgent.includes("Edge")) {
    browserName = "Edge";
}

// ==========================================================
// ውጤቱን HTML ውስጥ እናሳያለን (document.getElementById + innerHTML)
// ==========================================================
document.getElementById("output").innerHTML =
    "Browser Name: " + browserName + "<br>" +
    "Platform (OS): " + platform + "<br>" +
    "Language: " + language + "<br>" +
    "Online Status: " + (online ? "Connected ✅" : "Offline ❌") + "<br>" +
    "Cookies Enabled: " + (cookieEnabled ? "Yes" : "No") + "<br>" +
    "CPU Cores: " + cpuCores + "<br>" +
    "Screen Size: " + screenWidth + " x " + screenHeight + " px<br>" +
    "Color Depth: " + colorDepth + "-bit<br>" +
    "Full User Agent (Raw): " + userAgent + "<br>";

// ==========================================================
// Geolocation - ተጠቃሚው ፍቃድ ከሰጠ GPS location ማምጣት
// ==========================================================
function getLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(showPosition, showError);
    } else {
        document.getElementById("location_output").innerHTML = "Geolocation not supported.";
    }
}

function showPosition(position) {
    let lat = position.coords.latitude;
    let lon = position.coords.longitude;
    document.getElementById("location_output").innerHTML =
        "Latitude: " + lat + "<br>Longitude: " + lon;

    // ==========================================================
    // ISP/Location Name ማምጣት (INTERNET ያስፈልገዋል! ip-api.com free service)
    // fetch() ተጠቅመን external API እንጠይቃለን
    // ==========================================================
    fetch("http://ip-api.com/json/")
        .then(response => response.json())
        .then(data => {
            document.getElementById("isp_output").innerHTML =
                "ISP: " + data.isp + "<br>" +
                "City: " + data.city + "<br>" +
                "Country: " + data.country + "<br>" +
                "Your Public IP: " + data.query;
        })
        .catch(error => {
            document.getElementById("isp_output").innerHTML =
                "(Internet ስለሌለ ISP info ማምጣት አልተቻለም)";
        });
}

function showError(error) {
    document.getElementById("location_output").innerHTML =
        "Location Permission Denied or Error.";
}
</script>

</body>
</html>
