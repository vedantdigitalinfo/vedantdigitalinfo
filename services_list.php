<?php
// Since external includes like header.php are not possible in a single-file canvas,
// this file is structured as a self-contained page with styling.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discover Our Services - VEDANT DIGITAL INFO</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f8fafc; color: #1e293b; }
        .brand-purple { background-color: #6F4BB0; }
        .brand-blue { background-color: #3D7BF3; }
        .text-brand-blue { color: #3D7BF3; }
        .brand-purple-text { color: #6F4BB0; }
        .hero-bg {
             background: linear-gradient(135deg, #6F4BB0, #3D7BF3);
        }
        .shadow-lg-custom {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        .modal-card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }
        .input-style {
            background-color: #f1f5f9;
            border: 1px solid #cbd5e1;
            padding: 0.75rem;
            border-radius: 0.5rem;
            width: 100%;
            transition: border-color 0.2s;
        }
        .input-style:focus {
            border-color: #3D7BF3;
            outline: none;
            box-shadow: 0 0 0 2px rgba(61, 123, 243, 0.2);
        }
    </style>
</head>
<body>

    <!-- Mock Header for Self-Contained File -->
    <nav class="bg-white shadow-md p-4 sticky top-0 z-20">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-800">VEDANT DIGITAL INFO</h1>
            <div class="flex items-center space-x-4">
                <!-- NEW: Mock Login/Logout Button -->
                <button id="auth-toggle" class="text-sm font-semibold py-1 px-3 rounded-full transition-colors"></button>
                
                <!-- Admin Mode Toggle - HIDDEN by default until mock login -->
                <button id="admin-toggle" class="text-sm font-semibold py-1 px-3 rounded-full transition-colors hidden"></button>
                
                <a href="http://localhost/VedantaDigitalInfo" class="text-sm font-semibold text-brand-blue hover:brand-purple-text transition-colors" onclick="showMessage('Simulating navigation to the Home Page: http://localhost/VedantaDigitalInfo', 'info'); return true;">Go to Home</a>
            </div>
        </div>
    </nav>

    <!-- Hero Header -->
    <section class="hero-bg text-white py-20 text-center relative overflow-hidden">
        <div class="container mx-auto px-4 relative z-10">
            <h1 class="text-5xl md:text-6xl font-bold mb-4">Discover Our Services</h1>
            <p class="text-xl md:text-2xl mb-8 opacity-90">Tailored solutions for your digital needs.</p>
        </div>
        <div class="absolute inset-0 opacity-20" style="background-image: url('https://www.transparenttextures.com/patterns/cubes.png');"></div>
    </section>

    <div class="container mx-auto p-8">
        <!-- Search and Filter Bar -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-12 bg-white rounded-lg shadow-lg-custom p-6">
            <div class="relative w-full md:w-1/2 mb-4 md:mb-0">
                <input type="text" placeholder="Search services..." class="input-style w-full">
                <span class="absolute right-3 top-2 text-gray-400">&#128269;</span>
            </div>
            <div class="w-full md:w-1/3">
                <select class="input-style w-full">
                    <option value="">All Categories</option>
                    <option value="internet">Internet</option>
                    <option value="printing">Printing</option>
                    <option value="gaming">Gaming</option>
                </select>
            </div>
        </div>

        <!-- Service Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="service-grid">
            <!-- Service Card 1 -->
            <div class="service-card bg-white rounded-lg shadow-lg-custom p-8 text-center transform hover:scale-[1.03] transition-transform duration-300 border-t-4 border-brand-blue" 
                 data-id="1" data-name="High-Speed Internet" data-desc="Blazing fast internet for browsing, streaming, and working.">
                <div class="text-6xl text-brand-blue mb-4">&#128187;</div>
                <h3 class="text-2xl font-semibold mb-2 service-name">High-Speed Internet</h3>
                <p class="text-gray-600 mb-4 service-desc">Blazing fast internet for browsing, streaming, and working.</p>
                <button class="service-card-button bg-gradient-to-r from-brand-blue to-brand-purple text-white font-bold py-2 px-6 rounded-full hover:opacity-90 transition-all duration-300 shadow-md">Learn More</button>
            </div>
            <!-- Service Card 2 -->
            <div class="service-card bg-white rounded-lg shadow-lg-custom p-8 text-center transform hover:scale-[1.03] transition-transform duration-300 border-t-4 border-brand-blue"
                 data-id="2" data-name="Professional Printing" data-desc="High-quality black & white and color printing services.">
                <div class="text-6xl text-brand-blue mb-4">&#128437;</div>
                <h3 class="text-2xl font-semibold mb-2 service-name">Professional Printing</h3>
                <p class="text-gray-600 mb-4 service-desc">High-quality black & white and color printing services.</p>
                <button class="service-card-button bg-gradient-to-r from-brand-blue to-brand-purple text-white font-bold py-2 px-6 rounded-full hover:opacity-90 transition-all duration-300 shadow-md">Learn More</button>
            </div>
            <!-- Service Card 3 -->
            <div class="service-card bg-white rounded-lg shadow-lg-custom p-8 text-center transform hover:scale-[1.03] transition-transform duration-300 border-t-4 border-brand-blue"
                 data-id="3" data-name="Immersive Gaming" data-desc="Experience the latest games on our high-performance machines.">
                <div class="text-6xl text-brand-blue mb-4">&#127918;</div>
                <h3 class="text-2xl font-semibold mb-2 service-name">Immersive Gaming</h3>
                <p class="text-gray-600 mb-4 service-desc">Experience the latest games on our high-performance machines.</p>
                <button class="service-card-button bg-gradient-to-r from-brand-blue to-brand-purple text-white font-bold py-2 px-6 rounded-full hover:opacity-90 transition-all duration-300 shadow-md">Learn More</button>
            </div>
            <!-- Service Card 4 -->
            <div class="service-card bg-white rounded-lg shadow-lg-custom p-8 text-center transform hover:scale-[1.03] transition-transform duration-300 border-t-4 border-brand-blue"
                 data-id="4" data-name="Scanning & Photocopy" data-desc="Digitize your documents with our fast scanning services.">
                <div class="text-6xl text-brand-blue mb-4">&#128247;</div>
                <h3 class="text-2xl font-semibold mb-2 service-name">Scanning & Photocopy</h3>
                <p class="text-gray-600 mb-4 service-desc">Digitize your documents with our fast scanning services.</p>
                <button class="service-card-button bg-gradient-to-r from-brand-blue to-brand-purple text-white font-bold py-2 px-6 rounded-full hover:opacity-90 transition-all duration-300 shadow-md">Learn More</button>
            </div>
            <!-- Service Card 5 -->
            <div class="service-card bg-white rounded-lg shadow-lg-custom p-8 text-center transform hover:scale-[1.03] transition-transform duration-300 border-t-4 border-brand-blue"
                 data-id="5" data-name="Software Installation" data-desc="Get essential software installed by our expert technicians.">
                <div class="text-6xl text-brand-blue mb-4">&#128188;</div>
                <h3 class="text-2xl font-semibold mb-2 service-name">Software Installation</h3>
                <p class="text-gray-600 mb-4 service-desc">Get essential software installed by our expert technicians.</p>
                <button class="service-card-button bg-gradient-to-r from-brand-blue to-brand-purple text-white font-bold py-2 px-6 rounded-full hover:opacity-90 transition-all duration-300 shadow-md">Learn More</button>
            </div>
            <!-- Service Card 6 -->
            <div class="service-card bg-white rounded-lg shadow-lg-custom p-8 text-center transform hover:scale-[1.03] transition-transform duration-300 border-t-4 border-brand-blue"
                 data-id="6" data-name="Project Assistance" data-desc="Help with school or work projects, research, and presentations.">
                <div class="text-6xl text-brand-blue mb-4">&#128161;</div>
                <h3 class="text-2xl font-semibold mb-2 service-name">Project Assistance</h3>
                <p class="text-gray-600 mb-4 service-desc">Help with school or work projects, research, and presentations.</p>
                <button class="service-card-button bg-gradient-to-r from-brand-blue to-brand-purple text-white font-bold py-2 px-6 rounded-full hover:opacity-90 transition-all duration-300 shadow-md">Learn More</button>
            </div>
        </div>
    </div>

    <!-- Edit/Update Modal -->
    <div id="edit-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="modal-card p-8 w-full max-w-lg transform scale-95 transition-all duration-300">
            <h2 class="text-3xl font-bold text-gray-800 mb-6 border-b pb-2 border-gray-200">✏️ Edit Service</h2>
            <form id="edit-form">
                <input type="hidden" id="modal-service-id">
                
                <div class="mb-6">
                    <label for="modal-service-name" class="block text-lg font-semibold text-gray-700 mb-2">Service Name</label>
                    <input type="text" id="modal-service-name" class="input-style" required>
                </div>
                
                <div class="mb-6">
                    <label for="modal-service-desc" class="block text-lg font-semibold text-gray-700 mb-2">Description / Write-up</label>
                    <textarea id="modal-service-desc" rows="4" class="input-style" required></textarea>
                </div>
                
                <div class="flex justify-end space-x-4">
                    <button type="button" id="cancel-edit" class="bg-gray-300 text-gray-800 font-bold py-2 px-6 rounded-full hover:bg-gray-400 transition-colors">Cancel</button>
                    <button type="submit" class="bg-gradient-to-r from-brand-blue to-brand-purple text-white font-bold py-2 px-6 rounded-full hover:opacity-90 transition-all duration-300 shadow-md">Update Service</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Mock Footer for Self-Contained File -->
    <footer class="bg-gray-100 p-6 mt-12">
        <div class="container mx-auto text-center text-gray-500">
            &copy; 2025 VEDANT DIGITAL INFO. All rights reserved.
        </div>
    </footer>

    <script>
        // --- AUTH & ADMIN MODE LOGIC ---
        
        const ADMIN_MODE_KEY = 'VEDANT_AdminMode';
        const LOGGED_IN_KEY = 'VEDANT_IsLoggedIn'; // New key for login status
        
        const adminToggle = document.getElementById('admin-toggle');
        const authToggle = document.getElementById('auth-toggle'); // New auth toggle element
        const serviceCards = document.querySelectorAll('.service-card');
        const editModal = document.getElementById('edit-modal');
        const cancelEditButton = document.getElementById('cancel-edit');
        const editForm = document.getElementById('edit-form');
        
        let isAdminMode = localStorage.getItem(ADMIN_MODE_KEY) === 'true';
        let isLoggedIn = localStorage.getItem(LOGGED_IN_KEY) === 'true'; // Initialize login state


        // Custom function to show status messages (replaces alert)
        function showMessage(message, type = 'success') {
            const toast = document.createElement('div');
            toast.textContent = message;
            toast.className = `fixed bottom-4 left-1/2 transform -translate-x-1/2 p-3 rounded-lg shadow-xl text-white z-50 ${type === 'success' ? 'bg-green-500' : type === 'info' ? 'bg-blue-500' : 'bg-red-500'} transition-opacity duration-300`;
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 300);
            }, 2500);
        }
        
        function updateAdminModeUI() {
            if (isAdminMode) {
                adminToggle.textContent = 'Admin Mode: On 🔒';
                adminToggle.classList.add('bg-red-500', 'text-white');
                adminToggle.classList.remove('bg-gray-200', 'text-gray-700');
                updateServiceButtons(true);
            } else {
                adminToggle.textContent = 'Admin Mode: Off 🔓';
                adminToggle.classList.add('bg-gray-200', 'text-gray-700');
                adminToggle.classList.remove('bg-red-500', 'text-white');
                updateServiceButtons(false);
            }
            // Only show admin toggle if logged in
            if (isLoggedIn) {
                adminToggle.classList.remove('hidden');
            } else {
                adminToggle.classList.add('hidden');
            }
        }
        
        function updateLoginStatusUI() {
            if (isLoggedIn) {
                authToggle.textContent = 'Mock Logout';
                authToggle.classList.add('bg-red-500', 'text-white');
                authToggle.classList.remove('bg-gray-200', 'text-gray-700');
                showMessage('Mock Admin Logged In!', 'success');
            } else {
                authToggle.textContent = 'Mock Login';
                authToggle.classList.add('bg-gray-200', 'text-gray-700');
                authToggle.classList.remove('bg-red-500', 'text-white');
                // Ensure Admin Mode is off if user logs out
                isAdminMode = false;
                localStorage.setItem(ADMIN_MODE_KEY, isAdminMode);
                showMessage('Mock Admin Logged Out!', 'info');
            }
            updateAdminModeUI(); // Update admin toggle visibility
        }


        function updateServiceButtons(isAdmin) {
            serviceCards.forEach(card => {
                const button = card.querySelector('.service-card-button');
                
                // Clear existing event listeners to prevent duplication
                const newButton = button.cloneNode(true);
                button.parentNode.replaceChild(newButton, button);

                if (isAdmin) {
                    newButton.textContent = '✏️ Edit Service';
                    newButton.classList.add('bg-red-500', 'hover:bg-red-600');
                    newButton.classList.remove('from-brand-blue', 'to-brand-purple');
                    newButton.addEventListener('click', () => openEditModal(card));
                } else {
                    newButton.textContent = 'Learn More';
                    newButton.classList.add('from-brand-blue', 'to-brand-purple');
                    newButton.classList.remove('bg-red-500', 'hover:bg-red-600');
                    // Add default action for public mode (optional: navigate to a detail page)
                    newButton.addEventListener('click', () => showMessage(`Learning more about ${card.querySelector('.service-name').textContent}...`));
                }
            });
        }

        function openEditModal(card) {
            document.getElementById('modal-service-id').value = card.dataset.id;
            document.getElementById('modal-service-name').value = card.dataset.name;
            document.getElementById('modal-service-desc').value = card.dataset.desc;
            
            editModal.classList.remove('hidden');
            editModal.querySelector('.modal-card').classList.add('scale-100', 'opacity-100');
        }

        function closeEditModal() {
            editModal.querySelector('.modal-card').classList.remove('scale-100', 'opacity-100');
            setTimeout(() => {
                editModal.classList.add('hidden');
            }, 300);
        }

        // --- Event Listeners ---
        
        authToggle.addEventListener('click', () => {
            isLoggedIn = !isLoggedIn;
            localStorage.setItem(LOGGED_IN_KEY, isLoggedIn);
            updateLoginStatusUI();
        });

        adminToggle.addEventListener('click', () => {
            isAdminMode = !isAdminMode;
            localStorage.setItem(ADMIN_MODE_KEY, isAdminMode);
            updateAdminModeUI();
        });

        cancelEditButton.addEventListener('click', closeEditModal);

        editForm.addEventListener('submit', (e) => {
            e.preventDefault();
            
            const id = document.getElementById('modal-service-id').value;
            const newName = document.getElementById('modal-service-name').value;
            const newDesc = document.getElementById('modal-service-desc').value;
            
            // --- MOCK UPDATE LOGIC ---
            const targetCard = document.querySelector(`.service-card[data-id="${id}"]`);
            if (targetCard) {
                targetCard.dataset.name = newName;
                targetCard.dataset.desc = newDesc;
                targetCard.querySelector('.service-name').textContent = newName;
                targetCard.querySelector('.service-desc').textContent = newDesc;
                showMessage(`Service ID ${id} (${newName}) successfully updated!`, 'success');
            } else {
                showMessage('Error: Could not find service to update.', 'error');
            }
            
            closeEditModal();
        });

        // Initialize UI on load
        updateLoginStatusUI();
    </script>
</body>
</html>
