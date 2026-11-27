<?php include_once('templates/header.php'); ?>

    <!-- Header -->
    <header class="py-12 brand-purple text-white text-center">
        <div class="container mx-auto">
            <h1 class="text-5xl font-bold mb-2">Get in Touch</h1>
            <p class="text-xl">We'd love to hear from you!</p>
        </div>
    </header>

    <div class="container mx-auto p-8">
        <!-- Contact Info Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 text-center transform hover:scale-105 transition-transform duration-300">
                <div class="text-4xl text-brand-blue mb-4">&#9742;</div>
                <h3 class="text-xl font-semibold mb-2">Phone</h3>
                <p>+1 (123) 456-7890</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 text-center transform hover:scale-105 transition-transform duration-300">
                <div class="text-4xl text-brand-blue mb-4">&#9993;</div>
                <h3 class="text-xl font-semibold mb-2">Email</h3>
                <p>info@vedantdigital.com</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 text-center transform hover:scale-105 transition-transform duration-300">
                <div class="text-4xl text-brand-blue mb-4">&#127968;</div>
                <h3 class="text-xl font-semibold mb-2">Address</h3>
                <p>123 Cyber St, Digital City, DC 45678</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 text-center transform hover:scale-105 transition-transform duration-300">
                <div class="text-4xl text-brand-blue mb-4">&#127760;</div>
                <h3 class="text-xl font-semibold mb-2">Website</h3>
                <p>www.vedantdigital.com</p>
            </div>
        </div>

        <!-- Contact Form & Map -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-12">
            <!-- Contact Form -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8">
                <h2 class="text-3xl font-bold mb-6">Send us a Message</h2>
                <form>
                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium mb-2">Name</label>
                        <input type="text" id="name" class="w-full bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-4 focus:outline-none focus:ring-2 focus:ring-brand-blue" required>
                    </div>
                    <div class="mb-4">
                        <label for="email" class="block text-sm font-medium mb-2">Email</label>
                        <input type="email" id="email" class="w-full bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-4 focus:outline-none focus:ring-2 focus:ring-brand-blue" required>
                    </div>
                    <div class="mb-4">
                        <label for="phone" class="block text-sm font-medium mb-2">Phone</label>
                        <input type="text" id="phone" class="w-full bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-4 focus:outline-none focus:ring-2 focus:ring-brand-blue">
                    </div>
                    <div class="mb-4">
                        <label for="subject" class="block text-sm font-medium mb-2">Subject</label>
                        <input type="text" id="subject" class="w-full bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-4 focus:outline-none focus:ring-2 focus:ring-brand-blue">
                    </div>
                    <div class="mb-6">
                        <label for="message" class="block text-sm font-medium mb-2">Message</label>
                        <textarea id="message" rows="5" class="w-full bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-4 focus:outline-none focus:ring-2 focus:ring-brand-blue" required></textarea>
                    </div>
                    <button type="submit" class="brand-blue text-white font-bold py-3 px-6 rounded-lg hover:brand-purple transition-colors duration-300">Send Message</button>
                </form>
            </div>

            <!-- Embedded Map -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3153.2100000000004!2d144.9630576!3d-37.8136279!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad642af0f11fd81%3A0xf57721e2d0f0d3e!2sFederation%20Square!5e0!3m2!1sen!2sau!4v1678912345678!5m2!1sen!2sau" width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>

        <!-- Support Section -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8 text-center">
            <h2 class="text-3xl font-bold mb-6">Need More Support?</h2>
            <div class="flex justify-center space-x-6">
                <a href="https://wa.me/1234567890" target="_blank" class="brand-blue text-white font-bold py-3 px-6 rounded-lg flex items-center hover:brand-purple transition-colors duration-300">
                    <span class="text-2xl mr-2">&#128172;</span> WhatsApp Us
                </a>
                <button class="brand-purple text-white font-bold py-3 px-6 rounded-lg flex items-center hover:brand-blue transition-colors duration-300">
                    <span class="text-2xl mr-2">&#128222;</span> Open a Helpdesk Ticket
                </button>
            </div>
        </div>
    </div>

<?php include_once('templates/footer.php'); ?>