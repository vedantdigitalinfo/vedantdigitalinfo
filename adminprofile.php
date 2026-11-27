<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile Dashboard</title>
    <!-- Load Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Inter Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --color-primary: #4f46e5; /* Indigo */
            --color-secondary: #7C3AED; /* Purple */
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F3F4F6; /* Light Gray Base */
            transition: background-color 0.3s;
        }
        /* Custom soft shadow */
        .soft-shadow {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.03);
        }
        .dark .soft-shadow {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1);
        }
        /* Custom Scrollbar for Sidebar */
        .custom-scroll::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scroll::-webkit-scrollbar-thumb {
            background-color: #e5e7eb;
            border-radius: 4px;
        }
        .dark .custom-scroll::-webkit-scrollbar-thumb {
            background-color: #4b5563;
        }
        /* Hide default number arrows */
        input[type=number]::-webkit-inner-spin-button, 
        input[type=number]::-webkit-outer-spin-button { 
            -webkit-appearance: none;
            margin: 0;
        }
        input[type=number] {
            -moz-appearance: textfield;
        }
    </style>
</head>
<body class="antialiased min-h-screen">
    <!-- Main Dashboard Container -->
    <div class="flex h-screen bg-gray-100 dark:bg-gray-900 transition-colors duration-300">

        <!-- Sidebar Navigation (Hidden on mobile, visible on tablet/desktop) -->
        <aside id="sidebar" class="hidden md:flex flex-col w-64 bg-white dark:bg-gray-800 soft-shadow transition-transform duration-300 transform md:translate-x-0 overflow-y-auto custom-scroll border-r dark:border-gray-700">
            <div class="p-6 text-2xl font-extrabold text-indigo-600 dark:text-indigo-400 border-b dark:border-gray-700">
                Vedanta Admin
            </div>
            <nav class="flex-grow p-4 space-y-2">
                <!-- Navigation Items -->
                <a href="#" class="flex items-center p-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-indigo-50 hover:text-indigo-600 dark:hover:bg-gray-700 dark:hover:text-white transition duration-150">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Dashboard
                </a>
                <a href="#" class="flex items-center p-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-indigo-50 hover:text-indigo-600 dark:hover:bg-gray-700 dark:hover:text-white transition duration-150">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M12 20a9.001 9.001 0 004.975-1.47A7.995 7.995 0 0012 12c-3.132 0-6.104 1.512-7.975 4.022A9.001 9.001 0 0012 20z"></path></svg>
                    Users
                </a>
                <a href="#" class="flex items-center p-3 rounded-xl text-indigo-600 bg-indigo-50 dark:bg-gray-700 dark:text-white font-semibold transition duration-150">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317C10.643 4.124 11.026 4 11.414 4h.172c.388 0 .771.124 1.089.317l.006.004L18.6 8.35c.44.275.6.862.38 1.341l-2.6 5.8c-.22.479-.657.85-1.168.971L8.5 17.5c-.511.122-.948-.152-1.168-.631l-2.6-5.8c-.22-.479-.064-1.066.38-1.341l5.973-3.719z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15a3 3 0 100-6 3 3 0 000 6z"></path></svg>
                    Settings
                </a>
                <a href="#" class="flex items-center p-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-indigo-50 hover:text-indigo-600 dark:hover:bg-gray-700 dark:hover:text-white transition duration-150">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12 6-12 6z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12h-6"></path></svg>
                    Reports
                </a>
            </nav>
            <div class="p-4 border-t dark:border-gray-700">
                <a href="#" class="flex items-center p-3 rounded-xl text-red-500 hover:bg-red-50 dark:hover:bg-gray-700 transition duration-150">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3v-4a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Logout
                </a>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Bar -->
            <header class="flex items-center justify-between p-4 bg-white dark:bg-gray-800 soft-shadow border-b dark:border-gray-700">
                <div class="flex items-center space-x-4">
                    <!-- Hamburger Menu for Mobile (Hidden on Desktop) -->
                    <button class="md:hidden text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                    </button>
                    <!-- Search Bar -->
                    <div class="relative hidden md:block">
                        <input type="text" placeholder="Search dashboard..." class="pl-10 pr-4 py-2 border border-gray-200 rounded-xl w-64 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
                        <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                </div>

                <!-- User Actions -->
                <div class="flex items-center space-x-4">
                    <!-- Dark Mode Toggle -->
                    <button id="darkModeToggle" class="p-2 rounded-full text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white transition duration-150">
                        <!-- Sun Icon (Light Mode) / Moon Icon (Dark Mode) -->
                        <svg id="sunIcon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <svg id="moonIcon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                    </button>

                    <!-- Notifications -->
                    <button class="p-2 rounded-full text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white transition duration-150 relative">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.438L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        <span class="absolute top-0 right-0 block h-2 w-2 rounded-full ring-2 ring-white bg-red-500"></span>
                    </button>

                    <!-- User Avatar & Dropdown -->
                    <div class="relative">
                        <button class="flex items-center space-x-2 p-1 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition duration-150">
                            <img id="avatarImage" class="w-8 h-8 rounded-full object-cover" src="https://placehold.co/100x100/A78BFA/ffffff?text=AD" onerror="this.src='https://placehold.co/100x100/A78BFA/ffffff?text=AD';" alt="Admin Avatar">
                            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                    </div>
                </div>
            </header>

            <!-- Page Content (Scrollable) -->
            <div class="flex-1 overflow-x-hidden overflow-y-auto p-4 md:p-6 custom-scroll">
                <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-6">Profile Settings</h2>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    <!-- Column 1: Profile Overview Card -->
                    <div class="lg:col-span-1">
                        <div class="bg-white dark:bg-gray-800 rounded-2xl soft-shadow p-6 space-y-4">
                            <!-- Gradient Header -->
                            <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-t-xl -mt-6 -mx-6 h-24 flex items-center justify-center">
                                <span class="text-white text-lg font-bold">Admin Profile</span>
                            </div>
                            
                            <!-- Profile Picture -->
                            <div class="flex flex-col items-center -mt-12">
                                <div class="relative">
                                    <img id="profilePicture" class="w-28 h-28 rounded-full object-cover border-4 border-white dark:border-gray-800 soft-shadow" src="https://placehold.co/100x100/A78BFA/ffffff?text=AD" onerror="this.src='https://placehold.co/100x100/A78BFA/ffffff?text=AD';" alt="Profile Picture">
                                    <button onclick="openModal()" class="absolute bottom-0 right-0 bg-white dark:bg-gray-700 p-2 rounded-full soft-shadow text-indigo-600 hover:bg-indigo-50 dark:text-indigo-400 transition duration-150">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Profile Details -->
                            <div class="text-center mt-4">
                                <h3 id="profileName" class="text-xl font-bold text-gray-900 dark:text-white">Jane Doe</h3>
                                <p id="profileEmail" class="text-sm text-gray-500 dark:text-gray-400">jane.doe@admin.com</p>
                                <span id="profileRole" class="inline-block mt-2 px-3 py-1 text-xs font-medium bg-purple-100 text-purple-600 rounded-full dark:bg-purple-900 dark:text-purple-300">Super Admin</span>
                            </div>

                            <button onclick="document.getElementById('editProfileTab').click()" class="w-full mt-4 py-2 bg-indigo-600 text-white font-semibold rounded-xl hover:bg-indigo-700 transition duration-150 soft-shadow">
                                Edit Profile
                            </button>
                        </div>
                    </div>

                    <!-- Column 2 & 3: Tabs and Content -->
                    <div class="lg:col-span-2">
                        <div class="bg-white dark:bg-gray-800 rounded-2xl soft-shadow p-6">
                            <!-- Tab Navigation -->
                            <div class="border-b border-gray-200 dark:border-gray-700 mb-6 flex space-x-2 md:space-x-4 overflow-x-auto pb-2">
                                <button id="personalInfoTab" data-tab="personalInfo" class="tab-button text-sm md:text-base px-3 py-2 md:px-4 md:py-2 text-indigo-600 dark:text-indigo-400 font-semibold border-b-2 border-indigo-600 dark:border-indigo-400 transition duration-150">Personal Information</button>
                                <button id="accountSettingsTab" data-tab="accountSettings" class="tab-button text-sm md:text-base px-3 py-2 md:px-4 md:py-2 text-gray-500 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-white border-b-2 border-transparent hover:border-indigo-300 transition duration-150">Account Settings</button>
                                <button id="activityLogTab" data-tab="activityLog" class="tab-button text-sm md:text-base px-3 py-2 md:px-4 md:py-2 text-gray-500 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-white border-b-2 border-transparent hover:border-indigo-300 transition duration-150">Activity Log</button>
                            </div>

                            <!-- Tab Content: Personal Information -->
                            <div id="personalInfo" class="tab-content space-y-6">
                                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Personal Details</h3>
                                <form id="personalInfoForm" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- Name -->
                                    <div>
                                        <label for="pName" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Full Name</label>
                                        <input type="text" id="pName" value="Jane Doe" required class="mt-1 block w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg px-3 py-2 soft-shadow focus:ring-indigo-500 focus:border-indigo-500">
                                    </div>
                                    <!-- Email (Readonly) -->
                                    <div>
                                        <label for="pEmail" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email Address</label>
                                        <input type="email" id="pEmail" value="jane.doe@admin.com" readonly class="mt-1 block w-full border border-gray-200 dark:border-gray-700 bg-gray-100 dark:bg-gray-900 dark:text-gray-400 rounded-lg px-3 py-2 cursor-not-allowed">
                                    </div>
                                    <!-- Phone -->
                                    <div>
                                        <label for="pPhone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Phone Number</label>
                                        <input type="tel" id="pPhone" value="+1 (555) 123-4567" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg px-3 py-2 soft-shadow focus:ring-indigo-500 focus:border-indigo-500">
                                    </div>
                                    <!-- Date of Birth -->
                                    <div>
                                        <label for="pDob" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Date of Birth</label>
                                        <input type="date" id="pDob" value="1985-06-15" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg px-3 py-2 soft-shadow focus:ring-indigo-500 focus:border-indigo-500">
                                    </div>
                                    <!-- Address -->
                                    <div class="md:col-span-2">
                                        <label for="pAddress" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Address</label>
                                        <textarea id="pAddress" rows="3" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg px-3 py-2 soft-shadow focus:ring-indigo-500 focus:border-indigo-500">123 Admin Lane, Metropolis, 10001</textarea>
                                    </div>
                                </form>
                            </div>

                            <!-- Tab Content: Account Settings -->
                            <div id="accountSettings" class="tab-content space-y-6 hidden">
                                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Security and Preferences</h3>
                                
                                <!-- Change Password -->
                                <div class="p-4 border border-gray-200 dark:border-gray-700 rounded-xl flex items-center justify-between dark:bg-gray-700/50">
                                    <div>
                                        <p class="font-medium text-gray-900 dark:text-white">Change Password</p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Update your account password regularly for security.</p>
                                    </div>
                                    <button class="px-4 py-2 text-sm bg-purple-500 text-white rounded-lg hover:bg-purple-600 transition duration-150 soft-shadow">
                                        Change
                                    </button>
                                </div>

                                <!-- 2FA Toggle -->
                                <div class="p-4 border border-gray-200 dark:border-gray-700 rounded-xl flex items-center justify-between dark:bg-gray-700/50">
                                    <div>
                                        <p class="font-medium text-gray-900 dark:text-white">Two-Factor Authentication (2FA)</p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Add an extra layer of security to your account.</p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" id="2faToggle">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                                
                                <!-- Login Sessions -->
                                <div class="p-4 border border-gray-200 dark:border-gray-700 rounded-xl flex items-center justify-between dark:bg-gray-700/50">
                                    <div>
                                        <p class="font-medium text-gray-900 dark:text-white">Manage Login Sessions</p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">See devices logged into your account.</p>
                                    </div>
                                    <button class="px-4 py-2 text-sm text-indigo-600 border border-indigo-600 rounded-lg hover:bg-indigo-50 dark:hover:bg-gray-700 transition duration-150">
                                        View Sessions
                                    </button>
                                </div>

                                <!-- Custom Switch CSS (Inline for single-file mandate) -->
                                <style>
                                    .switch { position: relative; display: inline-block; width: 48px; height: 24px; }
                                    .switch input { opacity: 0; width: 0; height: 0; }
                                    .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ccc; transition: .4s; }
                                    .slider:before { position: absolute; content: ""; height: 16px; width: 16px; left: 4px; bottom: 4px; background-color: white; transition: .4s; }
                                    input:checked + .slider { background-color: var(--color-primary); }
                                    input:focus + .slider { box-shadow: 0 0 1px var(--color-primary); }
                                    input:checked + .slider:before { transform: translateX(24px); }
                                    .slider.round { border-radius: 24px; }
                                    .slider.round:before { border-radius: 50%; }
                                </style>
                            </div>

                            <!-- Tab Content: Activity Log -->
                            <div id="activityLog" class="tab-content space-y-4 hidden">
                                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Recent Account Activity</h3>
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                        <thead class="bg-gray-50 dark:bg-gray-700">
                                            <tr>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider rounded-tl-xl">Action</th>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Timestamp</th>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider rounded-tr-xl">Device / IP</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                            <!-- Row 1 -->
                                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition duration-100">
                                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                                    <span class="text-green-600 dark:text-green-400">Login Successful</span>
                                                </td>
                                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">2025-10-28 10:15 AM</td>
                                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">Chrome (192.168.1.1)</td>
                                            </tr>
                                            <!-- Row 2 -->
                                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition duration-100">
                                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                                    <span class="text-indigo-600 dark:text-indigo-400">Profile Updated</span>
                                                </td>
                                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">2025-10-28 09:30 AM</td>
                                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">Firefox (10.0.0.5)</td>
                                            </tr>
                                            <!-- Row 3 -->
                                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition duration-100">
                                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                                    <span class="text-red-600 dark:text-red-400">Failed Login Attempt</span>
                                                </td>
                                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">2025-10-27 03:00 AM</td>
                                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">Unknown (172.58.2.1)</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            
            <!-- Floating Save/Cancel Buttons -->
            <div id="floatingActions" class="fixed bottom-4 right-4 md:right-8 p-3 bg-white dark:bg-gray-800 rounded-full soft-shadow flex space-x-3 transition-all duration-300">
                <button onclick="showToast('Profile changes saved!', true)" class="px-5 py-3 text-sm font-semibold bg-indigo-600 text-white rounded-full hover:bg-indigo-700 transition duration-150 soft-shadow">
                    <svg class="w-4 h-4 mr-1 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Save Changes
                </button>
                <button onclick="showToast('Changes discarded.', false, false)" class="px-5 py-3 text-sm font-semibold text-gray-700 dark:text-gray-300 bg-gray-200 dark:bg-gray-700 rounded-full hover:bg-gray-300 dark:hover:bg-gray-600 transition duration-150">
                    Cancel
                </button>
            </div>
        </main>
    </div>

    <!-- Upload/Change Profile Picture Modal -->
    <div id="profileModal" class="fixed inset-0 bg-gray-900 bg-opacity-75 z-50 hidden flex items-center justify-center p-4 transition-opacity duration-300" onclick="if(event.target.id === 'profileModal') closeModal()">
        <div class="bg-white dark:bg-gray-800 rounded-2xl soft-shadow w-full max-w-lg p-6 space-y-6 transform transition-transform duration-300 translate-y-4" id="modalContent">
            <h3 class="text-2xl font-bold text-gray-900 dark:text-white border-b pb-3 dark:border-gray-700">Change Profile Picture</h3>
            
            <!-- Preview Area -->
            <div class="flex flex-col items-center space-y-4">
                <img id="modalPreview" class="w-32 h-32 rounded-full object-cover border-4 border-indigo-200 dark:border-indigo-800" src="https://placehold.co/100x100/A78BFA/ffffff?text=AD" alt="Preview">
                <p id="fileNameDisplay" class="text-sm text-gray-500 dark:text-gray-400">No file selected.</p>
            </div>

            <!-- File Input -->
            <div class="flex items-center justify-center bg-gray-50 dark:bg-gray-700 rounded-xl p-6 border-2 border-dashed border-gray-300 dark:border-gray-600 hover:border-indigo-400 transition duration-150 cursor-pointer">
                <label for="fileInput" class="cursor-pointer text-center">
                    <svg class="w-8 h-8 mx-auto text-indigo-500 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                    <span class="mt-2 block text-sm font-medium text-gray-900 dark:text-white">Click to upload or drag and drop</span>
                    <span class="text-xs text-gray-500 dark:text-gray-400">PNG, JPG, up to 5MB</span>
                    <input type="file" id="fileInput" class="hidden" accept="image/png, image/jpeg" onchange="previewFile(event)">
                </label>
            </div>

            <!-- Actions -->
            <div class="flex justify-end space-x-3 pt-3 border-t dark:border-gray-700">
                <button onclick="closeModal()" class="px-4 py-2 text-sm text-gray-600 dark:text-gray-400 bg-gray-100 dark:bg-gray-700 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150">Cancel</button>
                <button onclick="savePicture()" id="savePictureButton" disabled class="px-4 py-2 text-sm text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 transition duration-150 soft-shadow disabled:opacity-50">Save Picture</button>
            </div>
        </div>
    </div>
    
    <!-- Toast Notification Container -->
    <div id="toastContainer" class="fixed top-4 right-4 z-50 space-y-3">
        <!-- Toast messages will be injected here -->
    </div>


    <script>
        // --- DATA (Simulated) ---
        let profileData = {
            name: "Jane Doe",
            email: "jane.doe@admin.com",
            role: "Super Admin",
            phone: "+1 (555) 123-4567",
            dob: "1985-06-15",
            address: "123 Admin Lane, Metropolis, 10001",
            pictureUrl: "https://placehold.co/100x100/A78BFA/ffffff?text=AD"
        };
        let currentTab = 'personalInfo';

        // --- DOM ELEMENTS ---
        const tabButtons = document.querySelectorAll('.tab-button');
        const tabContents = document.querySelectorAll('.tab-content');
        const root = document.documentElement;
        const sunIcon = document.getElementById('sunIcon');
        const moonIcon = document.getElementById('moonIcon');
        const toastContainer = document.getElementById('toastContainer');
        const profileModal = document.getElementById('profileModal');
        const modalPreview = document.getElementById('modalPreview');
        const fileInput = document.getElementById('fileInput');
        const fileNameDisplay = document.getElementById('fileNameDisplay');
        const savePictureButton = document.getElementById('savePictureButton');
        const personalInfoForm = document.getElementById('personalInfoForm');


        // --- UI & STATE FUNCTIONS ---

        /**
         * Initializes the UI with simulated profile data.
         */
        function initializeUI() {
            // Populate overview card
            document.getElementById('profileName').textContent = profileData.name;
            document.getElementById('profileEmail').textContent = profileData.email;
            document.getElementById('profilePicture').src = profileData.pictureUrl;
            document.getElementById('avatarImage').src = profileData.pictureUrl;
            
            // Populate form
            document.getElementById('pName').value = profileData.name;
            document.getElementById('pEmail').value = profileData.email;
            document.getElementById('pPhone').value = profileData.phone;
            document.getElementById('pDob').value = profileData.dob;
            document.getElementById('pAddress').value = profileData.address;

            // Initialize dark mode based on preference
            const isDarkMode = localStorage.getItem('darkMode') === 'true';
            setDarkMode(isDarkMode);
        }

        /**
         * Handles switching between tabs.
         * @param {string} targetId - The ID of the tab content to show.
         */
        function switchTab(targetId) {
            currentTab = targetId;

            tabButtons.forEach(btn => {
                const isSelected = btn.dataset.tab === targetId;
                btn.classList.toggle('text-indigo-600', isSelected);
                btn.classList.toggle('dark:text-indigo-400', isSelected);
                btn.classList.toggle('font-semibold', isSelected);
                btn.classList.toggle('border-indigo-600', isSelected);
                btn.classList.toggle('dark:border-indigo-400', isSelected);
                
                btn.classList.toggle('text-gray-500', !isSelected);
                btn.classList.toggle('dark:text-gray-400', !isSelected);
                btn.classList.toggle('border-transparent', !isSelected);
            });

            tabContents.forEach(content => {
                content.classList.toggle('hidden', content.id !== targetId);
            });
        }

        /**
         * Toggles dark mode on the document root.
         */
        function toggleDarkMode() {
            const isDarkMode = root.classList.toggle('dark');
            localStorage.setItem('darkMode', isDarkMode);
            setDarkMode(isDarkMode);
        }

        /**
         * Sets the dark mode state and updates icons.
         * @param {boolean} isDarkMode - True to enable dark mode, false otherwise.
         */
        function setDarkMode(isDarkMode) {
            if (isDarkMode) {
                root.classList.add('dark');
                sunIcon.classList.add('hidden');
                moonIcon.classList.remove('hidden');
            } else {
                root.classList.remove('dark');
                sunIcon.classList.remove('hidden');
                moonIcon.classList.add('hidden');
            }
        }
        
        // --- MODAL FUNCTIONS ---

        function openModal() {
            modalPreview.src = profileData.pictureUrl;
            fileInput.value = ''; // Reset file input
            fileNameDisplay.textContent = 'No file selected.';
            savePictureButton.disabled = true;
            profileModal.classList.remove('hidden');
            // Animate in
            document.getElementById('modalContent').classList.remove('translate-y-4');
            document.getElementById('modalContent').classList.add('translate-y-0');
        }

        function closeModal() {
             // Animate out
            document.getElementById('modalContent').classList.remove('translate-y-0');
            document.getElementById('modalContent').classList.add('translate-y-4');
            setTimeout(() => {
                profileModal.classList.add('hidden');
            }, 300);
        }

        function previewFile(event) {
            const file = event.target.files[0];
            if (file) {
                if (file.size > 5 * 1024 * 1024) { // Check file size (5MB limit)
                    fileNameDisplay.textContent = 'File too large (Max 5MB)!';
                    savePictureButton.disabled = true;
                    return;
                }
                fileNameDisplay.textContent = file.name;
                modalPreview.src = URL.createObjectURL(file);
                savePictureButton.disabled = false;
            } else {
                fileNameDisplay.textContent = 'No file selected.';
                modalPreview.src = profileData.pictureUrl;
                savePictureButton.disabled = true;
            }
        }

        function savePicture() {
            showToast('Profile picture upload simulated successfully!', true);
            
            // In a real app:
            // 1. Send file to server
            // 2. Get new URL back
            // 3. Update profileData.pictureUrl
            
            const newUrl = modalPreview.src;
            profileData.pictureUrl = newUrl;
            document.getElementById('profilePicture').src = newUrl;
            document.getElementById('avatarImage').src = newUrl;
            
            closeModal();
        }

        // --- TOAST NOTIFICATION ---

        /**
         * Shows a temporary toast notification.
         * @param {string} message - The message content.
         * @param {boolean} isSuccess - True for success (green), false for error/info (red/blue).
         */
        function showToast(message, isSuccess, autoClose = true) {
            const colorClass = isSuccess 
                ? 'bg-green-500' 
                : (isSuccess === false ? 'bg-red-500' : 'bg-indigo-500');

            const iconSvg = isSuccess 
                ? '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>' // Check
                : (isSuccess === false ? '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>' : '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>'); // Info

            const toast = document.createElement('div');
            toast.className = `flex items-center p-4 rounded-xl text-white soft-shadow ${colorClass} transform transition-all duration-300 translate-x-full opacity-0`;
            toast.innerHTML = `
                <div class="mr-3">${iconSvg}</div>
                <div class="text-sm font-medium">${message}</div>
            `;
            
            toastContainer.appendChild(toast);

            // Animate in
            setTimeout(() => {
                toast.classList.remove('translate-x-full', 'opacity-0');
                toast.classList.add('translate-x-0', 'opacity-100');
            }, 10);

            if (autoClose) {
                setTimeout(() => {
                    // Animate out
                    toast.classList.remove('translate-x-0', 'opacity-100');
                    toast.classList.add('translate-x-full', 'opacity-0');
                    // Remove from DOM after transition
                    setTimeout(() => {
                        toast.remove();
                    }, 300);
                }, 4000);
            }
        }
        
        // --- EVENT LISTENERS ---

        document.addEventListener('DOMContentLoaded', () => {
            initializeUI();
            
            // Set up tab listeners
            tabButtons.forEach(button => {
                button.addEventListener('click', () => {
                    switchTab(button.dataset.tab);
                });
            });
            
            // Initial tab load
            switchTab(currentTab);
            
            // Dark mode listener
            document.getElementById('darkModeToggle').addEventListener('click', toggleDarkMode);
            
            // Form submission simulation (Personal Info)
            personalInfoForm.addEventListener('submit', (e) => {
                e.preventDefault();
                
                // Simulate saving data (in a real app, this would be an AJAX call)
                profileData.name = document.getElementById('pName').value.trim();
                profileData.phone = document.getElementById('pPhone').value.trim();
                profileData.dob = document.getElementById('pDob').value.trim();
                profileData.address = document.getElementById('pAddress').value.trim();
                
                // Update overview card
                document.getElementById('profileName').textContent = profileData.name;
                
                // Show success toast (using the floating button's logic here)
                showToast('Personal Information updated and saved!', true);
            });
            
            // 2FA Toggle listener
            document.getElementById('2faToggle').addEventListener('change', (e) => {
                const state = e.target.checked ? 'enabled' : 'disabled';
                showToast(`Two-Factor Authentication ${state}.`, true);
            });
        });

    </script>
</body>
</html>
