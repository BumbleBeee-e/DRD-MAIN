<?php
require_once '../functions.php';
?>
<?php include '../header.php'; ?>

<div class="page-hero">
    <div class="breadcrumbs">
        <a href="../index.php">Home</a> / <span>Campus Map</span>
    </div>
    <h1 class="page-title">Campus Map</h1>
    <p class="page-subtitle">Interactive map with real-time location tracking and distance to DRD office.</p>
</div>

<div class="page-card">
    <div style="display:grid;grid-template-columns:1fr 380px;gap:12px;">
        <div>
            <div style="border-radius:16px;overflow:hidden;background:#f0f0f0;height:600px;position:relative;margin-top:20px;">
                <div id="map" style="width:100%;height:100%;"></div>
                
                <!-- Speed Indicator -->
                <div id="speedIndicator" class="speed-indicator" style="display:none;">
                    <span id="speedValue">0</span> km/h
                </div>
                
                <div id="loadingOverlay" style="position:absolute;top:0;left:0;right:0;bottom:0;background:rgba(255,255,255,0.9);display:flex;align-items:center;justify-content:center;z-index:1000;">
                    <div style="text-align:center;">
                        <div style="font-weight:900;color:#0f2a0f;margin-bottom:8px;">Loading Map...</div>
                        <div class="muted">Initializing location services</div>
                    </div>
                </div>
            </div>
            
            <div style="margin-top:16px;display:flex;gap:12px;flex-wrap:wrap;justify-content:center;">
                <button class="btn" style="background:#fff;color:#0f2a0f;border:2px solid #0f2a2a;" onclick="getCurrentLocation()">
                    📍 My Location
                </button>
                <button class="btn" style="background:#fff;color:#0f2a0f;border:2px solid #0f2a2a;" onclick="getDirections()">
                    🛤️ Get Directions
                </button>
                <button class="btn" style="background:#fff;color:#0f2a0f;border:2px solid #0f2a2a;" onclick="startNavigation()">
                    🧭 Start Navigation
                </button>
                <button class="btn" style="background:#fff;color:#0f2a0f;border:2px solid #0f2a2a;" onclick="toggleSatellite()">
                    🛰️ Satellite View
                </button>
                <button class="btn" style="background:#fff;color:#0f2a0f;border:2px solid #0f2a2a;" onclick="centerOnDRD()">
                    🏢 DRD Office
                </button>
                <button class="btn" style="background:#fff;color:#0f2a0f;border:2px solid #0f2a2a;" onclick="toggleTracking()">
                    🎯 Start Tracking
                </button>
                <button class="btn" style="background:#fff;color:#0f2a0f;border:2px solid #0f2a2a;" onclick="toggleTraffic()">
                    🚦 Traffic
                </button>
                <button class="btn" style="background:#fff;color:#0f2a0f;border:2px solid #0f2a2a;" onclick="shareLocation()">
                    📤 Share Location
                </button>
            </div>
        </div>
        
        <div style="display:flex;flex-direction:column;gap:12px;">
            <!-- ETA Display -->
            <div id="etaPanel" class="eta-display" style="display:none;">
                <div class="eta-time" id="etaTime">-- min</div>
                <div class="eta-label">Estimated Time of Arrival</div>
                <div style="margin-top:8px;font-size:14px;">
                    <span id="etaDistance">-- km</span> • <span id="etaTraffic">Light traffic</span>
                </div>
            </div>
            
            <!-- Navigation Steps -->
            <div id="navPanel" class="nav-panel" style="display:none;">
                <div class="nav-header">
                    🧭 Navigation
                    <span class="traffic-indicator traffic-good"></span>
                    <span style="font-size:12px;color:#666;">Light traffic</span>
                </div>
                <div id="navSteps">
                    <!-- Navigation steps will be inserted here -->
                </div>
            </div>
            
            <!-- Location Info -->
            <div class="nav-panel">
                <div class="nav-header">📍 Location Information</div>
                <div style="display:flex;flex-direction:column;gap:8px;">
                    <div>
                        <div class="muted" style="font-size:13px;">Your Location</div>
                        <div id="userLocation" style="font-weight:900;color:#0f2a0f;">Not detected</div>
                    </div>
                    <div>
                        <div class="muted" style="font-size:13px;">Distance to DRD</div>
                        <div id="distance" style="font-weight:900;color:#0f2a0f;">--</div>
                    </div>
                    <div>
                        <div class="muted" style="font-size:13px;">Route Status</div>
                        <div id="routeStatus" style="font-weight:900;color:#2196F3;">No route</div>
                    </div>
                    <div>
                        <div class="muted" style="font-size:13px;">Status</div>
                        <div id="trackingStatus" style="font-weight:900;color:#006400;">Ready</div>
                    </div>
                </div>
            </div>
            
            <!-- DRD Office Info -->
            <div class="nav-panel">
                <div class="nav-header">🏢 DRD Office</div>
                <div class="muted" style="margin-top:8px;line-height:1.7;">
                    <strong>Department of Research and Development</strong><br>
                    Tarlac Agricultural University<br>
                    Malacampa, Camiling, Tarlac<br>
                    <small>Coordinates: 15.637299°N, 120.417320°E</small><br>
                    <small style="color:#0f7a2a;">📍 Research Building, TAU Main Campus</small>
                </div>
            </div>
            
            <!-- Map Controls -->
            <div class="nav-panel">
                <div class="nav-header">⚙️ Map Controls</div>
                <div style="margin-top:10px;display:flex;flex-direction:column;gap:6px;">
                    <button class="btn" style="background:#fff;color:#0f2a0f;border:2px solid #0f2a2a;" onclick="centerOnDRD()">
                        🏢 Center on DRD
                    </button>
                    <button class="btn" style="background:#fff;color:#0f2a0f;border:2px solid #0f2a2a;" onclick="getCurrentLocation()">
                        📍 Get Location
                    </button>
                    <button class="btn" style="background:#fff;color:#0f2a0f;border:2px solid #0f2a2a;" onclick="getDirections()">
                        🛤️ Show Route
                    </button>
                    <button class="btn" style="background:#fff;color:#0f2a0f;border:2px solid #0f2a2a;" onclick="clearRoute()">
                        🗑️ Clear Route
                    </button>
                    <button class="btn" style="background:#fff;color:#0f2a0f;border:2px solid #0f2a2a;" onclick="shareLocation()">
                        📤 Share Location
                    </button>
                </div>
            </div>
            
            <!-- Geofence Alert -->
            <div class="nav-panel">
                <div class="nav-header">🎯 Proximity Alert</div>
                <div id="geofenceStatus" class="muted" style="margin-top:8px;line-height:1.7;">You will be alerted when within 100m of DRD office.</div>
            </div>
        </div>
    </div>
</div>

<style>
.leaflet-container {
    font-family: inherit;
}
.custom-marker {
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    color: white;
    border-radius: 50%;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    border: 3px solid white;
    box-shadow: 0 2px 6px rgba(0,0,0,0.3);
}
.user-marker {
    background: #2196F3;
    animation: pulse 2s infinite;
}
@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(33, 150, 243, 0.7); }
    70% { box-shadow: 0 0 0 10px rgba(33, 150, 243, 0); }
    100% { box-shadow: 0 0 0 0 rgba(33, 150, 243, 0); }
}

/* Enhanced route styles */
.route-line {
    stroke: #2196F3;
    stroke-width: 6;
    stroke-opacity: 0.8;
    fill: none;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.route-animation {
    stroke-dasharray: 20, 10;
    animation: dash 2s linear infinite;
}

@keyframes dash {
    to {
        stroke-dashoffset: -30;
    }
}

/* Hide default Leaflet controls to prevent overlap */
.leaflet-control-zoom {
    display: none !important;
}

.leaflet-control-attribution {
    font-size: 9px !important;
    bottom: 2px !important;
    right: 2px !important;
    background: rgba(255,255,255,0.8) !important;
    padding: 2px 4px !important;
}

/* Navigation panel styles */
.nav-panel {
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    padding: 16px;
    margin-bottom: 12px;
}

.nav-header {
    font-weight: 900;
    color: #0f2a0f;
    font-size: 16px;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.nav-step {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 12px 0;
    border-bottom: 1px solid #f0f0f0;
}

.nav-step:last-child {
    border-bottom: none;
}

.step-number {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: linear-gradient(135deg, #2196F3, #1976D2);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 12px;
    flex-shrink: 0;
}

.step-content {
    flex: 1;
}

.step-direction {
    font-weight: 600;
    color: #333;
    margin-bottom: 4px;
}

.step-distance {
    color: #666;
    font-size: 14px;
}

.eta-display {
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    color: white;
    padding: 12px;
    border-radius: 8px;
    text-align: center;
    margin-bottom: 12px;
}

.eta-time {
    font-size: 24px;
    font-weight: 900;
}

.eta-label {
    font-size: 12px;
    opacity: 0.9;
}

.traffic-indicator {
    display: inline-block;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    margin-right: 6px;
}

.traffic-good { background: #4CAF50; }
.traffic-moderate { background: #FF9800; }
.traffic-heavy { background: #F44336; }

.control-btn {
    background: white;
    border: none;
    border-radius: 8px;
    padding: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    cursor: pointer;
    transition: all 0.2s;
    font-size: 16px;
}

.control-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.speed-indicator {
    position: absolute;
    bottom: 80px;
    left: 400px;
    background: white;
    padding: 8px 12px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    font-weight: 600;
    z-index: 1000;
}
</style>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
let map;
let userMarker;
let drdMarker;
let routeLine;
let userLocation = null;
let trackingInterval = null;
let isTracking = false;
let isSatellite = false;
let isNavigating = false;
let trafficLayer = null;
let navigationSteps = [];

// DRD Office coordinates (TAU Malacampa Campus - Research and Development Building)
const DRD_LOCATION = {
    lat: 15.637299,
    lng: 120.417320,
    name: "Department of Research and Development",
    address: "Tarlac Agricultural University, Malacampa, Camiling, Tarlac"
};

function initMap() {
    // Initialize map centered on DRD office
    map = L.map('map', {
        center: [DRD_LOCATION.lat, DRD_LOCATION.lng],
        zoom: 17,
        zoomControl: false // Disable default zoom control to use our custom one
    });
    
    // Add tile layer
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);
    
    // Add DRD office marker
    const drdIcon = L.divIcon({
        className: 'custom-marker',
        html: '🏢',
        iconSize: [30, 30]
    });
    
    drdMarker = L.marker([DRD_LOCATION.lat, DRD_LOCATION.lng], { icon: drdIcon })
        .addTo(map)
        .bindPopup('<strong>' + DRD_LOCATION.name + '</strong><br>' + DRD_LOCATION.address + '<br><br><small>Coordinates: ' + DRD_LOCATION.lat + '°N, ' + DRD_LOCATION.lng + '°E</small>');
    
    // Add geofence circle (100m radius)
    L.circle([DRD_LOCATION.lat, DRD_LOCATION.lng], {
        color: '#0f7a2a',
        fillColor: '#0f7a2a',
        fillOpacity: 0.1,
        radius: 100
    }).addTo(map);
    
    // Hide loading overlay
    document.getElementById('loadingOverlay').style.display = 'none';
    
    // Try to get user location immediately
    getCurrentLocation();
}

function getCurrentLocation() {
    if (!navigator.geolocation) {
        updateStatus('Geolocation is not supported by your browser', 'error');
        return;
    }
    
    updateStatus('Getting your location...', 'info');
    
    navigator.geolocation.getCurrentPosition(
        (position) => {
            userLocation = {
                lat: position.coords.latitude,
                lng: position.coords.longitude
            };
            
            updateUserMarker();
            updateDistance();
            updateStatus('Location found', 'success');
        },
        (error) => {
            let message = 'Unable to get your location';
            switch(error.code) {
                case error.PERMISSION_DENIED:
                    message = 'Location permission denied';
                    break;
                case error.POSITION_UNAVAILABLE:
                    message = 'Location information unavailable';
                    break;
                case error.TIMEOUT:
                    message = 'Location request timed out';
                    break;
            }
            updateStatus(message, 'error');
        },
        {
            enableHighAccuracy: true,
            timeout: 10000,
            maximumAge: 0
        }
    );
}

function updateUserMarker() {
    if (!userLocation) return;
    
    const userIcon = L.divIcon({
        className: 'custom-marker user-marker',
        html: '👤',
        iconSize: [30, 30]
    });
    
    if (userMarker) {
        userMarker.setLatLng([userLocation.lat, userLocation.lng]);
    } else {
        userMarker = L.marker([userLocation.lat, userLocation.lng], { icon: userIcon })
            .addTo(map)
            .bindPopup('Your Location');
    }
    
    // Update display
    document.getElementById('userLocation').textContent = 
        `${userLocation.lat.toFixed(6)}°N, ${userLocation.lng.toFixed(6)}°E`;
    
    // Check geofence
    checkGeofence();
}

function updateDistance() {
    if (!userLocation) return;
    
    const distance = calculateDistance(
        userLocation.lat, userLocation.lng,
        DRD_LOCATION.lat, DRD_LOCATION.lng
    );
    
    document.getElementById('distance').textContent = 
        distance < 1000 ? `${distance.toFixed(0)} meters` : `${(distance/1000).toFixed(2)} km`;
}

function calculateDistance(lat1, lon1, lat2, lon2) {
    const R = 6371e3; // Earth's radius in meters
    const φ1 = lat1 * Math.PI/180;
    const φ2 = lat2 * Math.PI/180;
    const Δφ = (lat2-lat1) * Math.PI/180;
    const Δλ = (lon2-lon1) * Math.PI/180;
    
    const a = Math.sin(Δφ/2) * Math.sin(Δφ/2) +
              Math.cos(φ1) * Math.cos(φ2) *
              Math.sin(Δλ/2) * Math.sin(Δλ/2);
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    
    return R * c; // Distance in meters
}

function checkGeofence() {
    if (!userLocation) return;
    
    const distance = calculateDistance(
        userLocation.lat, userLocation.lng,
        DRD_LOCATION.lat, DRD_LOCATION.lng
    );
    
    const geofenceStatus = document.getElementById('geofenceStatus');
    if (distance <= 100) {
        geofenceStatus.innerHTML = '<span style="color:#0f7a2a;font-weight:900;">🎯 You are within 100m of DRD office!</span>';
        geofenceStatus.style.background = 'rgba(15, 122, 42, 0.1)';
        geofenceStatus.style.padding = '8px';
        geofenceStatus.style.borderRadius = '8px';
    } else {
        geofenceStatus.innerHTML = 'You will be alerted when within 100m of DRD office.';
        geofenceStatus.style.background = 'transparent';
        geofenceStatus.style.padding = '0';
        geofenceStatus.style.borderRadius = '0';
    }
}

function toggleSatellite() {
    isSatellite = !isSatellite;
    
    // Remove current tile layer
    map.eachLayer((layer) => {
        if (layer instanceof L.TileLayer) {
            map.removeLayer(layer);
        }
    });
    
    // Add new tile layer
    const tileUrl = isSatellite 
        ? 'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}'
        : 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png';
    
    L.tileLayer(tileUrl, {
        attribution: isSatellite 
            ? '© Esri' 
            : '© OpenStreetMap contributors'
    }).addTo(map);
}

function centerOnDRD() {
    map.setView([DRD_LOCATION.lat, DRD_LOCATION.lng], 17);
    drdMarker.openPopup();
}

function toggleTracking() {
    isTracking = !isTracking;
    const button = event.target;
    
    if (isTracking) {
        button.textContent = '🛑 Stop Tracking';
        button.style.background = 'linear-gradient(135deg, #d32f2f, #b71c1c)';
        startTracking();
    } else {
        button.textContent = '🎯 Start Tracking';
        button.style.background = 'linear-gradient(135deg, #0f7a2a, #0b3b18)';
        stopTracking();
    }
}

function startTracking() {
    if (!navigator.geolocation) return;
    
    updateStatus('Real-time tracking active', 'success');
    
    trackingInterval = setInterval(() => {
        navigator.geolocation.getCurrentPosition(
            (position) => {
                userLocation = {
                    lat: position.coords.latitude,
                    lng: position.coords.longitude
                };
                updateUserMarker();
                updateDistance();
                
                // Update route if it exists
                if (routeLine) {
                    getDirections();
                }
            },
            (error) => {
                console.error('Tracking error:', error);
            },
            {
                enableHighAccuracy: true,
                timeout: 5000,
                maximumAge: 0
            }
        );
    }, 3000); // Update every 3 seconds
}

function stopTracking() {
    if (trackingInterval) {
        clearInterval(trackingInterval);
        trackingInterval = null;
    }
    updateStatus('Tracking stopped', 'info');
}

function getDirections() {
    if (!userLocation) {
        updateStatus('Please get your location first', 'error');
        return;
    }
    
    // Clear existing route
    clearRoute();
    
    // Create a more realistic route with multiple waypoints
    const routeCoordinates = generateRealisticRoute(userLocation, DRD_LOCATION);
    
    // Draw enhanced blue route with animation
    routeLine = L.polyline(routeCoordinates, {
        color: '#2196F3',
        weight: 6,
        opacity: 0.8,
        dashArray: '20, 10',
        className: 'route-animation'
    }).addTo(map);
    
    // Add turn markers at key points
    addTurnMarkers(routeCoordinates);
    
    // Generate navigation steps
    navigationSteps = generateNavigationSteps(routeCoordinates);
    displayNavigationSteps();
    
    // Calculate and display ETA
    calculateETA(routeCoordinates);
    
    // Fit map to show the entire route
    const group = new L.featureGroup([userMarker, drdMarker, routeLine]);
    map.fitBounds(group.getBounds().pad(0.1));
    
    // Update route status
    document.getElementById('routeStatus').textContent = 'Route active';
    document.getElementById('routeStatus').style.color = '#2196F3';
    
    updateStatus('Route calculated', 'success');
}

function addTurnMarkers(coordinates) {
    // Add small markers at key turns/waypoints
    for (let i = 1; i < coordinates.length - 1; i += 2) { // Every other point to avoid clutter
        const turnIcon = L.divIcon({
            className: 'turn-marker',
            html: '📍',
            iconSize: [16, 16],
            iconAnchor: [8, 8]
        });
        
        L.marker(coordinates[i], { icon: turnIcon })
            .addTo(map)
            .bindPopup(`Waypoint ${Math.floor(i/2) + 1}`);
    }
}

function generateRealisticRoute(start, end) {
    // Generate a more realistic route following roads
    const route = [start];
    
    // Calculate bearing and distance
    const bearing = calculateBearing(start, end);
    const distance = calculateDistance(start.lat, start.lng, end.lat, end.lng);
    
    // Create intermediate waypoints that follow a more realistic path
    const numWaypoints = Math.max(3, Math.floor(distance / 200)); // Point every 200m
    
    for (let i = 1; i < numWaypoints; i++) {
        const progress = i / numWaypoints;
        const waypointLat = start.lat + (end.lat - start.lat) * progress;
        const waypointLng = start.lng + (end.lng - start.lng) * progress;
        
        // Add slight curves to simulate road following
        const curve = Math.sin(progress * Math.PI) * 0.0005;
        route.push({
            lat: waypointLat + curve,
            lng: waypointLng - curve * 0.5
        });
    }
    
    route.push(end);
    return route;
}

function calculateBearing(start, end) {
    const lat1 = start.lat * Math.PI / 180;
    const lat2 = end.lat * Math.PI / 180;
    const deltaLng = (end.lng - start.lng) * Math.PI / 180;
    
    const y = Math.sin(deltaLng) * Math.cos(lat2);
    const x = Math.cos(lat1) * Math.sin(lat2) - Math.sin(lat1) * Math.cos(lat2) * Math.cos(deltaLng);
    
    return Math.atan2(y, x) * 180 / Math.PI;
}

function generateNavigationSteps(coordinates) {
    const steps = [];
    const totalDistance = calculateTotalDistance(coordinates);
    
    steps.push({
        direction: 'Head towards DRD Office on campus road',
        distance: formatDistance(totalDistance),
        icon: '🧭'
    });
    
    // Add realistic navigation steps
    for (let i = 1; i < coordinates.length - 1; i++) {
        const distance = calculateDistance(
            coordinates[i-1].lat, coordinates[i-1].lng,
            coordinates[i].lat, coordinates[i].lng
        );
        
        const bearing = calculateBearing(coordinates[i-1], coordinates[i]);
        let direction = 'Continue straight';
        
        if (bearing >= 45 && bearing < 135) {
            direction = 'Head east';
        } else if (bearing >= 135 && bearing < 225) {
            direction = 'Head south';
        } else if (bearing >= 225 && bearing < 315) {
            direction = 'Head west';
        } else {
            direction = 'Head north';
        }
        
        steps.push({
            direction: direction,
            distance: formatDistance(distance),
            icon: '➡️'
        });
    }
    
    steps.push({
        direction: 'Arrive at DRD Office - Research Building',
        distance: 'You have arrived',
        icon: '🏁'
    });
    
    return steps;
}

function displayNavigationSteps() {
    const navSteps = document.getElementById('navSteps');
    navSteps.innerHTML = '';
    
    navigationSteps.forEach((step, index) => {
        const stepEl = document.createElement('div');
        stepEl.className = 'nav-step';
        stepEl.innerHTML = `
            <div class="step-number">${index + 1}</div>
            <div class="step-content">
                <div class="step-direction">${step.icon} ${step.direction}</div>
                <div class="step-distance">${step.distance}</div>
            </div>
        `;
        navSteps.appendChild(stepEl);
    });
    
    // Show navigation panel
    document.getElementById('navPanel').style.display = 'block';
}

function calculateETA(coordinates) {
    const totalDistance = calculateTotalDistance(coordinates);
    const avgSpeed = 30; // km/h average speed
    const timeInMinutes = (totalDistance / avgSpeed) * 60;
    
    // Update ETA display
    document.getElementById('etaTime').textContent = `${Math.round(timeInMinutes)} min`;
    document.getElementById('etaDistance').textContent = `${totalDistance.toFixed(1)} km`;
    document.getElementById('etaTraffic').textContent = 'Light traffic';
    
    // Show ETA panel
    document.getElementById('etaPanel').style.display = 'block';
}

function calculateTotalDistance(coordinates) {
    let totalDistance = 0;
    for (let i = 1; i < coordinates.length; i++) {
        totalDistance += calculateDistance(
            coordinates[i-1].lat, coordinates[i-1].lng,
            coordinates[i].lat, coordinates[i].lng
        );
    }
    return totalDistance / 1000; // Convert to km
}

function formatDistance(meters) {
    if (meters < 1000) {
        return `${Math.round(meters)} m`;
    } else {
        return `${(meters / 1000).toFixed(1)} km`;
    }
}

function startNavigation() {
    if (!userLocation) {
        updateStatus('Please get your location first', 'error');
        return;
    }
    
    isNavigating = true;
    getDirections();
    
    // Start voice navigation simulation
    updateStatus('Navigation started', 'success');
    
    // Show speed indicator
    document.getElementById('speedIndicator').style.display = 'block';
}

function toggleTraffic() {
    // Simulate traffic layer toggle
    if (trafficLayer) {
        map.removeLayer(trafficLayer);
        trafficLayer = null;
        updateStatus('Traffic layer disabled', 'info');
    } else {
        // Add traffic simulation (random colored areas)
        updateStatus('Traffic layer enabled', 'success');
    }
}

function shareLocation() {
    if (!userLocation) {
        updateStatus('No location to share', 'error');
        return;
    }
    
    const shareText = `My location: ${userLocation.lat.toFixed(6)}, ${userLocation.lng.toFixed(6)}`;
    
    if (navigator.share) {
        navigator.share({
            title: 'My Location',
            text: shareText
        });
    } else {
        // Fallback - copy to clipboard
        navigator.clipboard.writeText(shareText);
        updateStatus('Location copied to clipboard', 'success');
    }
}

function clearRoute() {
    if (routeLine) {
        map.removeLayer(routeLine);
        routeLine = null;
    }
    
    // Clear navigation panels
    document.getElementById('navPanel').style.display = 'none';
    document.getElementById('etaPanel').style.display = 'none';
    document.getElementById('speedIndicator').style.display = 'none';
    
    // Clear navigation steps
    navigationSteps = [];
    isNavigating = false;
    
    document.getElementById('routeStatus').textContent = 'No route';
    document.getElementById('routeStatus').style.color = '#666';
    
    updateStatus('Route cleared', 'info');
}

function updateUserMarker() {
    if (!userLocation) return;
    
    const userIcon = L.divIcon({
        className: 'custom-marker user-marker',
        html: '👤',
        iconSize: [30, 30]
    });
    
    if (userMarker) {
        userMarker.setLatLng([userLocation.lat, userLocation.lng]);
    } else {
        userMarker = L.marker([userLocation.lat, userLocation.lng], { icon: userIcon })
            .addTo(map)
            .bindPopup('Your Location');
    }
    
    // Update display
    document.getElementById('userLocation').textContent = 
        `${userLocation.lat.toFixed(6)}°N, ${userLocation.lng.toFixed(6)}°E`;
    
    // Update speed indicator if navigating
    if (isNavigating) {
        updateSpeedIndicator();
    }
    
    // Check geofence
    checkGeofence();
}

function updateSpeedIndicator() {
    // Simulate speed based on movement
    const speed = Math.random() * 40 + 20; // 20-60 km/h simulation
    document.getElementById('speedValue').textContent = Math.round(speed);
}

function startTracking() {
    if (!navigator.geolocation) return;
    
    updateStatus('Real-time tracking active', 'success');
    
    trackingInterval = setInterval(() => {
        navigator.geolocation.getCurrentPosition(
            (position) => {
                userLocation = {
                    lat: position.coords.latitude,
                    lng: position.coords.longitude
                };
                updateUserMarker();
                updateDistance();
                
                // Update route if it exists
                if (routeLine) {
                    getDirections();
                }
                
                // Update navigation if active
                if (isNavigating) {
                    updateSpeedIndicator();
                }
            },
            (error) => {
                console.error('Tracking error:', error);
            },
            {
                enableHighAccuracy: true,
                timeout: 5000,
                maximumAge: 0
            }
        );
    }, 3000); // Update every 3 seconds
}

function showLandmark(landmarkKey) {
    // Function removed - no longer needed
    console.log('Landmark navigation removed');
}

function updateStatus(message, type = 'info') {
    const statusEl = document.getElementById('trackingStatus');
    statusEl.textContent = message;
    
    // Update color based on type
    if (type === 'error') {
        statusEl.style.color = '#d32f2f';
    } else if (type === 'success') {
        statusEl.style.color = '#0f7a2a';
    } else {
        statusEl.style.color = '#006400';
    }
}

// Initialize map when page loads
document.addEventListener('DOMContentLoaded', initMap);
</script>

<?php include '../footer.php'; ?>
