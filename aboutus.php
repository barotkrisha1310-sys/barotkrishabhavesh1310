<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rakshk - Women's Safety App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="aboutus.css">
    <style>
          body {
      font-family: Arial, sans-serif;
      background: url('https://assets.entrepreneur.com/content/3x2/2000/20200307064735-WD10copy.jpeg') no-repeat center center fixed;
      background-size: cover;
      margin: 0;
      padding: 0;
      color: #fff;
    }

        .sos-button {
            background: radial-gradient(circle, rgba(255,0,0,1) 0%, rgba(200,0,0,1) 100%);
            box-shadow: 0 0 20px rgba(255, 0, 0, 0.5);
            transition: all 0.3s ease;
        }
        .sos-button:hover {
            transform: scale(1.05);
            box-shadow: 0 0 30px rgba(255, 0, 0, 0.7);
        }
        .sos-button:active {
            transform: scale(0.95);
        }
        .map-container {
            border-radius: 16px;
            overflow: hidden;
        }
        .alert-ripple {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            background: radial-gradient(circle, rgba(255,0,0,0.3) 0%, rgba(255,0,0,0) 70%);
            opacity: 0;
            border-radius: 50%;
        }
        .emergency-active .alert-ripple {
            animation: ripple 1.5s infinite;
        }
        @keyframes ripple {
            0% {
                transform: scale(0.8);
                opacity: 0.5;
            }
            100% {
                transform: scale(1.5);
                opacity: 0;
            }
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">
    <!-- Header -->
    <!-- Tailwind Navbar Matching index.php -->
     
<header class="fixed top-0 left-0 w-full z-50 bg-black bg-opacity-90 shadow text-white">
  <div class="container mx-auto flex justify-between items-center px-4 py-3">
    <a href="index.php" class="text-2xl font-bold text-white">Rakshak</a>
    <nav class="hidden md:flex space-x-6 text-sm font-medium">
      <a href="index.php" class="hover:text-red-400">Home</a>
      <a href="aboutus.php" class="hover:text-red-400">About</a>
      <a href="contactus.php" class="hover:text-red-400">Contact Us</a>
    </nav>
    <div class="hidden md:flex space-x-4 items-center text-sm font-medium">
      <?php if(isset($_SESSION['login_user1'])) { ?>
        <span class="text-white">👤 Welcome <?php echo $_SESSION['login_user1']; ?></span>
        <a href="myrakshak.php" class="hover:text-red-400">Police Panel</a>
        <a href="logout_m.php" class="hover:text-red-400">Log Out</a>
      <?php } else { ?>
        <div class="relative group">
          <button class="hover:text-red-400">Sign Up ▼</button>
          <div class="absolute hidden group-hover:block bg-white text-black mt-1 rounded shadow-lg">
            <a href="customersignup.php" class="block px-4 py-2 hover:bg-gray-200">User Sign-up</a>
            <a href="managersignup.php" class="block px-4 py-2 hover:bg-gray-200">Police Sign-up</a>
          </div>
        </div>
        <div class="relative group">
          <button class="hover:text-red-400">Login ▼</button>
          <div class="absolute hidden group-hover:block bg-white text-black mt-1 rounded shadow-lg">
            <a href="customerlogin.php" class="block px-4 py-2 hover:bg-gray-200">User Login</a>
            <a href="policelogin.php" class="block px-4 py-2 hover:bg-gray-200">Police Login</a>
          </div>
        </div>
      <?php } ?>
    </div>
    <div class="md:hidden">
      <button id="mobileMenuBtn">
        <i class="fas fa-bars text-xl"></i>
      </button>
    </div>
  </div>

  <!-- Mobile Menu -->
  <div id="mobileMenu" class="hidden md:hidden bg-black bg-opacity-95 text-white px-4 pb-4">
    <a href="index.php" class="block py-2 hover:text-red-400">Home</a>
    <a href="aboutus.php" class="block py-2 hover:text-red-400">About</a>
    <a href="contactus.php" class="block py-2 hover:text-red-400">Contact Us</a>

    <?php if(isset($_SESSION['login_user1'])) { ?>
      <span class="block py-2">👤 Welcome <?php echo $_SESSION['login_user1']; ?></span>
      <a href="myrakshak.php" class="block py-2 hover:text-red-400">Police Panel</a>
      <a href="logout_m.php" class="block py-2 hover:text-red-400">Log Out</a>
    <?php } else { ?>
      <a href="customersignup.php" class="block py-2 hover:text-red-400">User Sign-up</a>
      <a href="managersignup.php" class="block py-2 hover:text-red-400">Police Sign-up</a>
      <a href="customerlogin.php" class="block py-2 hover:text-red-400">User Login</a>
      <a href="managerlogin.php" class="block py-2 hover:text-red-400">Police Login</a>
    <?php } ?>
  </div>
</header>

<script>
  document.getElementById("mobileMenuBtn").addEventListener("click", function () {
    document.getElementById("mobileMenu").classList.toggle("hidden");
  });
</script>

    <main class="container mx-auto px-4 py-6">
        <!-- Emergency SOS Section -->
        <section class="mb-8">
            <h2 class="text-xl font-semibold mb-4 text-gray-800">Emergency Alert</h2>
            <div class="relative flex justify-center">
                <button id="sosBtn" 
                        class="sos-button w-32 h-32 rounded-full text-white font-bold text-xl relative emergency-active">
                    <span class="alert-ripple"></span>
                    <i class="fas fa-bell"></i>
                    <div>SOS</div>
                </button>
            </div>
            <div class="mt-4 text-center text-red-600">
                Tap and hold for 3 seconds to send alert to emergency contacts
            </div>
        </section>

        <!-- Quick Actions -->
        <section class="mb-8 grid grid-cols-2 gap-4">
            <button id="fakeCallBtn" class="bg-black p-4 rounded-xl shadow hover:shadow-md transition flex flex-col items-center justify-center space-y-2">
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-phone text-blue-600"></i>
                </div>
                <span>Fake Call</span>
            </button>
            
            <button id="locationBtn" class="bg-black p-4 rounded-xl shadow hover:shadow-md transition flex flex-col items-center justify-center space-y-2">
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-map-marker-alt text-green-600"></i>
                </div>
                <span>Share Location</span>
            </button>
            
            <button id="tipsBtn" class="bg-black p-4 rounded-xl shadow hover:shadow-md transition flex flex-col items-center justify-center space-y-2">
                <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-lightbulb text-yellow-600"></i>
                </div>
                <span>Safety Tips</span>
            </button>
            
            <button id="contactsBtn" class="bg-black p-4 rounded-xl shadow hover:shadow-md transition flex flex-col items-center justify-center space-y-2">
                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-user-friends text-purple-600"></i>
                </div>
                <span>Emergency Contacts</span>
            </button>
        </section>

        <!-- Current Location Map -->
        <section class="mb-8">
            <h2 class="text-xl font-semibold mb-4 text-gray-800">Your Location</h2>
            <div class="map-container bg-white shadow rounded-xl overflow-hidden h-48">
                <img src="img1.jpg" alt="Interactive map showing current location in city center with streets and landmarks marked" id="mapImage"/>
            </div>
            <div class="mt-2 text-right text-sm text-gray-600" id="locationText">
                Location not available
            </div>
        </section>

        <!-- Emergency Contacts -->
        <section class="mb-8">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold text-gray-800">Emergency Contacts</h2>
                <button id="addContactBtn" class="text-purple-600 hover:text-purple-800">
                    <i class="fas fa-plus-circle"></i> Add
                </button>
            </div>
            <div class="bg-white rounded-xl shadow overflow-hidden" id="contactsList">
                <!-- Contacts will be added dynamically -->
                <div class="p-4 text-center text-gray-400">No contacts added yet</div>
            </div>
        </section>
    </main>

    <!-- Modals -->
    <!-- Fake Call Modal -->
    <div id="fakeCallModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-xl p-6 w-full max-w-md">
            <h3 class="text-xl font-bold mb-4">Generate Fake Call</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-gray-700 mb-2">Caller Name</label>
                    <input type="text" class="w-full px-4 py-2 border rounded-lg" placeholder="e.g. Mom, Friend" id="fakeCallName">
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">Delay (seconds)</label>
                    <input type="number" min="5" max="120" value="10" class="w-full px-4 py-2 border rounded-lg" id="fakeCallDelay">
                </div>
                <div class="flex justify-end space-x-3 pt-2">
                    <button class="px-4 py-2 text-gray-600 hover:text-gray-800" id="cancelFakeCall">Cancel</button>
                    <button class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700" id="startFakeCall">Start Call</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Contact Modal -->
    <div id="contactModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-xl p-6 w-full max-w-md">
            <h3 class="text-xl font-bold mb-4">Add Emergency Contact</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-gray-700 mb-2">Name</label>
                    <input type="text" class="w-full px-4 py-2 border rounded-lg" placeholder="Full Name" id="contactName">
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">Phone Number</label>
                    <input type="tel" class="w-full px-4 py-2 border rounded-lg" placeholder="+91xxxxxxxxxx" id="contactPhone">
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">Relationship</label>
                    <input type="text" class="w-full px-4 py-2 border rounded-lg" placeholder="e.g. Mother, Friend" id="contactRelation">
                </div>
                <div class="flex justify-end space-x-3 pt-2">
                    <button class="px-4 py-2 text-gray-600 hover:text-gray-800" id="cancelContact">Cancel</button>
                    <button class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700" id="saveContact">Save Contact</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Safety Tips Modal -->
    <div id="tipsModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-xl p-6 w-full max-w-md max-h-screen overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold">Safety Tips</h3>
                <button id="closeTips" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="space-y-4">
                <div class="p-4 bg-purple-50 rounded-lg">
                    <h4 class="font-semibold text-purple-800 mb-2">When Walking Alone</h4>
                    <ul class="list-disc pl-5 text-gray-700 space-y-1">
                        <li>Stay in well-lit, populated areas</li>
                        <li>Be aware of your surroundings - avoid headphones at night</li>
                        <li>Walk confidently - appear like you know where you're going</li>
                        <li>Keep your phone easily accessible</li>
                    </ul>
                </div>
                
                <div class="p-4 bg-blue-50 rounded-lg">
                    <h4 class="font-semibold text-blue-800 mb-2">Public Transport Safety</h4>
                    <ul class="list-disc pl-5 text-gray-700 space-y-1">
                        <li>Try to sit near the driver or in crowded areas</li>
                        <li>Have your travel card/money ready to avoid digging in your bag</li>
                        <li>If feeling unsafe, get off at the next stop and call someone</li>
                        <li>Know your route beforehand</li>
                    </ul>
                </div>
                
                <div class="p-4 bg-green-50 rounded-lg">
                    <h4 class="font-semibold text-green-800 mb-2">At Social Events</h4>
                    <ul class="list-disc pl-5 text-gray-700 space-y-1">
                        <li>Never leave your drink unattended</li>
                        <li>Use the buddy system - arrive and leave with friends</li>
                        <li>Have a code word with friends to signal distress</li>
                        <li>Plan your transportation home in advance</li>
                    </ul>
                </div>
                
                <div class="p-4 bg-yellow-50 rounded-lg">
                    <h4 class="font-semibold text-yellow-800 mb-2">Home Safety</h4>
                    <ul class="list-disc pl-5 text-gray-700 space-y-1">
                        <li>Keep doors and windows locked, especially at night</li>
                        <li>Don't open the door to strangers - use peephole or chain</li>
                        <li>Have emergency numbers programmed in your phone</li>
                        <li>Keep a flashlight and phone charger by your bed</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- SOS Confirmation Modal -->
    <div id="sosConfirmModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-xl p-6 w-full max-w-md text-center">
            <div class="text-red-600 mb-4">
                <i class="fas fa-exclamation-triangle text-4xl"></i>
            </div>
            <h3 class="text-xl font-bold mb-2">Emergency Alert!</h3>
            <p class="text-gray-700 mb-6">You are about to send an emergency alert to all your contacts with your current location.</p>
            <p class="font-semibold mb-6">Are you sure you want to proceed?</p>
            <div class="flex justify-center space-x-4">
                <button id="cancelSOS" class="px-6 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">Cancel</button>
                <button id="confirmSOS" class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">Send Alert</button>
            </div>
        </div>
    </div>

    <script>
        // DOM Elements
        const sosBtn = document.getElementById('sosBtn');
        const fakeCallBtn = document.getElementById('fakeCallBtn');
        const locationBtn = document.getElementById('locationBtn');
        const tipsBtn = document.getElementById('tipsBtn');
        const contactsBtn = document.getElementById('contactsBtn');
        const addContactBtn = document.getElementById('addContactBtn');
        const contactsList = document.getElementById('contactsList');
        const locationText = document.getElementById('locationText');
        const mapImage = document.getElementById('mapImage');

        // Modal elements
        const fakeCallModal = document.getElementById('fakeCallModal');
        const contactModal = document.getElementById('contactModal');
        const tipsModal = document.getElementById('tipsModal');
        const sosConfirmModal = document.getElementById('sosConfirmModal');

        // Local storage for contacts
        let emergencyContacts = JSON.parse(localStorage.getItem('rakshk-contacts')) || [];

        // Initialize the app
        function initApp() {
            updateContactsList();
            loadLocation();
            
            // Check if notification permission is granted
            if ('Notification' in window) {
                if (Notification.permission !== 'granted') {
                    Notification.requestPermission();
                }
            }
        }

        // Load and display user location
        function loadLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    position => {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        
                        // Update map image with static map (in a real app, use Google Maps API)
                        mapImage.src = `https://maps.googleapis.com/maps/api/staticmap?center=${lat},${lng}&zoom=15&size=800x400&markers=color:red%7C${lat},${lng}&key=YOUR_API_KEY`;
                        
                        // Reverse geocoding to get address (in a real app, use Google Maps API)
                        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
                            .then(response => response.json())
                            .then(data => {
                                const address = data.display_name || "Your current location";
                                locationText.textContent = address;
                            })
                            .catch(() => {
                                locationText.textContent = `Lat: ${lat.toFixed(4)}, Long: ${lng.toFixed(4)}`;
                            });
                    },
                    error => {
                        console.error("Error getting location:", error);
                        locationText.textContent = "Location access denied";
                    }
                );
            } else {
                locationText.textContent = "Geolocation not supported";
            }
        }

        // Update emergency contacts list
        function updateContactsList() {
            if (emergencyContacts.length === 0) {
                contactsList.innerHTML = '<div class="p-4 text-center text-gray-400">No contacts added yet</div>';
                return;
            }

            contactsList.innerHTML = '';
            emergencyContacts.forEach((contact, index) => {
                const contactElement = document.createElement('div');
                contactElement.className = 'p-4 border-b flex justify-between items-center';
                contactElement.innerHTML = `
                    <div>
                        <div class="font-semibold">${contact.name}</div>
                        <div class="text-gray-600">${contact.phone}</div>
                        <div class="text-sm text-gray-500">${contact.relation}</div>
                    </div>
                    <button class="delete-contact text-red-500 hover:text-red-700" data-index="${index}">
                        <i class="fas fa-trash"></i>
                    </button>
                `;
                contactsList.appendChild(contactElement);
            });

            // Add event listeners to delete buttons
            document.querySelectorAll('.delete-contact').forEach(button => {
                button.addEventListener('click', (e) => {
                    const index = e.currentTarget.getAttribute('data-index');
                    emergencyContacts.splice(index, 1);
                    localStorage.setItem('rakshk-contacts', JSON.stringify(emergencyContacts));
                    updateContactsList();
                });
            });
        }

        // Send emergency alert
        function sendEmergencyAlert() {
            if (emergencyContacts.length === 0) {
                alert('Please add at least one emergency contact first');
                return;
            }
            
            // Get current location
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    position => {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        
                        // In a real app, this would send to actual contacts via SMS/API
                        console.log(`Emergency alert sent to contacts with location: ${lat}, ${lng}`);
                        
                        // Show notification
                        if ('Notification' in window && Notification.permission === 'granted') {
                            new Notification('Rakshk Alert', {
                                body: 'Emergency alert has been sent to your contacts!',
                                icon: '/icon.png'
                            });
                        }
                        
                        // Show alert that it was sent
                        alert('Emergency alert sent to all contacts with your location!');
                    },
                    error => {
                        console.error("Error getting location for alert:", error);
                        alert('Could not get current location. Sending alert without location data.');
                        
                        // In a real app, would still send alert without location
                        console.log('Emergency alert sent to contacts without location');
                    }
                );
            } else {
                alert('Emergency alert sent to contacts without location (location not supported)');
            }
        }

        // Generate fake call
        function generateFakeCall(name, delay) {
            setTimeout(() => {
                // In a real app, this would initiate a phone call simulation
                console.log(`Fake call from ${name}`);
                
                // Show notification
                if ('Notification' in window && Notification.permission === 'granted') {
                    new Notification(`Incoming call: ${name}`, {
                        body: 'Fake safety call is incoming...',
                        icon: '/icon.png'
                    });
                }
                
                // Play ringtone (silent in this demo)
                const audio = new Audio('https://assets.mixkit.co/sfx/preview/mixkit-classic-alarm-995.mp3');
                audio.play().catch(e => console.error("Could not play sound:", e));
                
                // Show call screen (simplified)
                alert(`Incoming call from ${name}. When you answer, this will sound like a real phone call for 30 seconds.`);
                
            }, delay * 1000);
        }

        // Event Listeners
        sosBtn.addEventListener('click', () => {
            // Show confirmation modal
            sosConfirmModal.classList.remove('hidden');
        });

        document.getElementById('confirmSOS').addEventListener('click', () => {
            sosConfirmModal.classList.add('hidden');
            sendEmergencyAlert();
        });

        document.getElementById('cancelSOS').addEventListener('click', () => {
            sosConfirmModal.classList.add('hidden');
        });

        fakeCallBtn.addEventListener('click', () => {
            fakeCallModal.classList.remove('hidden');
        });

        document.getElementById('cancelFakeCall').addEventListener('click', () => {
            fakeCallModal.classList.add('hidden');
        });

        document.getElementById('startFakeCall').addEventListener('click', () => {
            const name = document.getElementById('fakeCallName').value || 'Unknown';
            const delay = parseInt(document.getElementById('fakeCallDelay').value) || 10;
            fakeCallModal.classList.add('hidden');
            generateFakeCall(name, delay);
        });

        locationBtn.addEventListener('click', () => {
            loadLocation();
            alert('Current location refreshed');
        });

        tipsBtn.addEventListener('click', () => {
            tipsModal.classList.remove('hidden');
        });

        document.getElementById('closeTips').addEventListener('click', () => {
            tipsModal.classList.add('hidden');
        });

        addContactBtn.addEventListener('click', () => {
            // Clear any previous values
            document.getElementById('contactName').value = '';
            document.getElementById('contactPhone').value = '';
            document.getElementById('contactRelation').value = '';
            
            // Show modal
            contactModal.classList.remove('hidden');
        });

        document.getElementById('cancelContact').addEventListener('click', () => {
            contactModal.classList.add('hidden');
        });

        document.getElementById('saveContact').addEventListener('click', () => {
            const name = document.getElementById('contactName').value.trim();
            const phone = document.getElementById('contactPhone').value.trim();
            const relation = document.getElementById('contactRelation').value.trim();
            
            if (!name || !phone) {
                alert('Please enter both name and phone number');
                return;
            }
            
            // Add new contact
            emergencyContacts.push({
                name,
                phone,
                relation: relation || 'Emergency Contact'
            });
            
            // Save to local storage
            localStorage.setItem('rakshk-contacts', JSON.stringify(emergencyContacts));
            
            // Update UI and close modal
            updateContactsList();
            contactModal.classList.add('hidden');
        });

        // Long press for SOS
        let pressTimer;
        sosBtn.addEventListener('mousedown', startPress);
        sosBtn.addEventListener('touchstart', startPress);
        sosBtn.addEventListener('mouseup', cancelPress);
        sosBtn.addEventListener('mouseleave', cancelPress);
        sosBtn.addEventListener('touchend', cancelPress);

        function startPress(e) {
            e.preventDefault();
            pressTimer = setTimeout(() => {
                sosBtn.classList.add('animate-pulse');
                sosConfirmModal.classList.remove('hidden');
            }, 3000); // 3 seconds
        }

        function cancelPress() {
            clearTimeout(pressTimer);
            sosBtn.classList.remove('animate-pulse');
        }

        // Initialize the app
        document.addEventListener('DOMContentLoaded', initApp);
    </script>
</body>
</html>

