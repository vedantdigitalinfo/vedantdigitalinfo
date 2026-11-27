<?php
// Note: This is a self-contained single file as required by the environment. 
// External includes (templates/header.php, templates/footer.php) are not used.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Latest Insights - VEDANT DIGITAL INFO</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f8fafc; color: #1e293b; }
        .brand-purple { background-color: #6F4BB0; }
        .brand-blue { background-color: #3D7BF3; }
        .text-brand-blue { color: #3D7BF3; }
        .hero-bg {
             /* VEDANT Blue/Purple Gradient */
             background: linear-gradient(135deg, #6F4BB0, #3D7BF3);
        }
        .shadow-lg-custom {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        .modal-card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease-out;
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

    <!-- Mock Header -->
    <nav class="bg-white shadow-md p-4 sticky top-0 z-20">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-800">VEDANT DIGITAL INFO</h1>
            <div class="flex items-center space-x-4">
                <!-- Mock Auth Toggle -->
                <button id="auth-toggle" class="text-sm font-semibold py-1 px-3 rounded-full transition-colors"></button>
                
                <!-- Admin Mode Toggle -->
                <button id="admin-mode-toggle" class="text-sm font-semibold py-1 px-3 rounded-full transition-colors hidden"></button>

                <a href="http://localhost/VedantaDigitalInfo" class="text-sm font-semibold text-brand-blue hover:text-[#6F4BB0] transition-colors" onclick="showMessage('Simulating navigation to the Home Page.', 'info'); return true;">Go to Home</a>
            </div>
        </div>
    </nav>

    <!-- Hero Header - Our Latest Insights -->
    <section class="hero-bg text-white py-20 text-center relative overflow-hidden">
        <div class="container mx-auto px-4 relative z-10">
            <h1 class="text-5xl md:text-6xl font-bold mb-4">Our Latest Insights</h1>
            <p class="text-xl md:text-2xl mb-8">Stay updated with the digital world.</p>
        </div>
        <div class="absolute inset-0 opacity-20" style="background-image: url('https://www.transparenttextures.com/patterns/cubes.png');"></div>
    </section>

    <div class="container mx-auto p-8">
        
        <div class="flex justify-end mb-6">
            <button id="write-new-blog-btn" class="bg-green-500 text-white font-bold py-2 px-6 rounded-lg hover:bg-green-600 transition-colors shadow-md hidden">
                + Write New Blog
            </button>
        </div>

        <!-- Featured Post Section (Renders dynamically as the first item) -->
        <div id="featured-post-container">
            <!-- Featured post will be rendered here by JavaScript -->
        </div>

        <!-- Blog Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12" id="blog-cards-grid">
            <!-- Blog posts will be rendered here by JavaScript -->
        </div>

        <!-- Newsletter Signup Footer -->
        <div class="bg-gradient-to-r from-brand-blue to-brand-purple rounded-lg shadow-lg-custom p-8 text-center text-white newsletter-signup">
            <h2 class="text-3xl font-bold mb-4">Subscribe to Our Newsletter</h2>
            <p class="text-lg mb-6">Get the latest updates and digital insights directly in your inbox.</p>
            <div class="flex justify-center">
                <input type="email" placeholder="Enter your email" class="w-full max-w-md bg-white bg-opacity-20 border border-white border-opacity-30 rounded-l-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-white placeholder-white placeholder-opacity-70 text-gray-800">
                <button class="bg-white text-brand-purple font-bold py-3 px-6 rounded-r-lg hover:bg-gray-200 transition-colors duration-300">Subscribe</button>
            </div>
        </div>
    </div>

    <!-- Mock Footer -->
    <footer class="bg-gray-100 p-6 mt-12">
        <div class="container mx-auto text-center text-gray-500">
            &copy; 2025 VEDANT DIGITAL INFO. All rights reserved.
        </div>
    </footer>

    <!-- EDIT / WRITE MODAL -->
    <div id="edit-blog-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="modal-card p-8 w-full max-w-2xl transform scale-95 transition-all duration-300">
            <h2 class="text-3xl font-bold text-gray-800 mb-6 border-b pb-2 border-gray-200" id="modal-title">Write New Blog Post</h2>
            <form id="edit-blog-form">
                <input type="hidden" id="modal-blog-id">
                
                <div class="mb-4">
                    <label for="modal-blog-title" class="block text-lg font-semibold text-gray-700 mb-2">Title</label>
                    <input type="text" id="modal-blog-title" class="input-style" required>
                </div>
                
                <div class="mb-4">
                    <label for="modal-blog-excerpt" class="block text-lg font-semibold text-gray-700 mb-2">Excerpt (Short Summary)</label>
                    <textarea id="modal-blog-excerpt" rows="2" class="input-style" required></textarea>
                </div>

                <div class="mb-6">
                    <label for="modal-blog-content" class="block text-lg font-semibold text-gray-700 mb-2">Full Content (Mock)</label>
                    <textarea id="modal-blog-content" rows="6" class="input-style" required></textarea>
                </div>
                
                <div class="flex justify-end space-x-4">
                    <button type="button" id="cancel-edit-blog" class="bg-gray-300 text-gray-800 font-bold py-2 px-6 rounded-lg hover:bg-gray-400 transition-colors">Cancel</button>
                    <button type="submit" class="bg-gradient-to-r from-brand-blue to-brand-purple text-white font-bold py-2 px-6 rounded-lg hover:opacity-90 transition-all duration-300 shadow-md">Save Post</button>
                </div>
            </form>
        </div>
    </div>

    <!-- DELETE CONFIRM MODAL -->
    <div id="delete-confirm-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="modal-card p-8 w-full max-w-sm transform scale-95 transition-all duration-300 text-center">
            <h2 class="text-2xl font-bold text-red-600 mb-4">Confirm Deletion</h2>
            <p class="text-gray-700 mb-6">Are you sure you want to delete the post: <strong id="delete-post-title"></strong>? This action cannot be undone.</p>
            <div class="flex justify-center space-x-4">
                <button type="button" id="cancel-delete-blog" class="bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-lg hover:bg-gray-400 transition-colors">Cancel</button>
                <button type="button" id="confirm-delete-blog" class="bg-red-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-red-700 transition-colors">Delete Permanently</button>
            </div>
        </div>
    </div>

    <script>
        // --- CONSTANTS AND INITIALIZATION ---
        const BLOG_DATA_KEY = 'VEDANT_BlogData';
        const LOGGED_IN_KEY = 'VEDANT_IsLoggedIn'; 
        const ADMIN_MODE_KEY = 'VEDANT_BlogAdminMode';

        const mockBlogPosts = [
            { id: 1, title: "The Rise of Seamless Digital Payment Systems", excerpt: "A deep dive into how UPI and digital wallets are transforming cyber cafes and small businesses in India, offering instant, secure transactions.", content: "Full content of post 1...", image: "FEATURED+INSIGHT", isFeatured: true, date: '2025-10-25' },
            { id: 2, title: "5 Ways to Protect Your Data Online", excerpt: "Essential cybersecurity tips for small businesses and individual users in a connected world, covering VPNs, passwords, and firewalls.", content: "Full content of post 2...", image: "Cyber+Security+Tips", isFeatured: false, date: '2025-10-24' },
            { id: 3, title: "The Hidden Costs of Slow Internet", excerpt: "Learn how upgrading your connection speed can save you time and money in the long run, increasing productivity and customer satisfaction.", content: "Full content of post 3...", image: "Networking+Basics", isFeatured: false, date: '2025-10-23' },
            { id: 4, title: "Maximizing Print Quality: A Quick Guide", excerpt: "Tips and tricks to ensure your documents always come out looking crisp and professional, from paper choice to printer settings.", content: "Full content of post 4...", image: "Printing+Quality+Guide", isFeatured: false, date: '2025-10-22' },
        ];

        let blogPosts = JSON.parse(localStorage.getItem(BLOG_DATA_KEY)) || mockBlogPosts;
        let isLoggedIn = localStorage.getItem(LOGGED_IN_KEY) === 'true';
        let isAdminMode = localStorage.getItem(ADMIN_MODE_KEY) === 'true';
        let postIdToDelete = null;

        // --- DOM ELEMENTS ---
        const authToggle = document.getElementById('auth-toggle');
        const adminModeToggle = document.getElementById('admin-mode-toggle');
        const writeNewBlogBtn = document.getElementById('write-new-blog-btn');
        const blogCardsGrid = document.getElementById('blog-cards-grid');
        const featuredPostContainer = document.getElementById('featured-post-container');

        const editModal = document.getElementById('edit-blog-modal');
        const deleteConfirmModal = document.getElementById('delete-confirm-modal');
        const editForm = document.getElementById('edit-blog-form');

        // --- UTILITY FUNCTIONS ---
        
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

        function saveBlogs() {
            localStorage.setItem(BLOG_DATA_KEY, JSON.stringify(blogPosts));
        }

        // --- UI RENDER FUNCTIONS ---

        function renderBlogCard(post, isAdmin, isFeatured = false) {
            const imageSize = isFeatured ? '400x250' : '400x250';
            const imgBg = isFeatured ? '6F4BB0/FFFFFF' : '3D7BF3/FFFFFF';
            const imageUrl = `https://placehold.co/${imageSize}/${imgBg}?text=${encodeURIComponent(post.image.replace(/ /g, '+'))}`;

            const buttonsHtml = isAdmin ? `
                <div class="flex justify-between items-center mt-4">
                    <button data-id="${post.id}" class="edit-btn text-brand-blue hover:text-brand-purple-text font-semibold">✏️ Edit</button>
                    <button data-id="${post.id}" class="delete-btn text-red-600 hover:text-red-800 font-semibold">🗑️ Delete</button>
                </div>
            ` : `
                <a href="#" class="text-brand-blue hover:underline font-semibold">Read More &rarr;</a>
            `;

            if (isFeatured) {
                return `
                    <div class="bg-white rounded-lg shadow-lg-custom p-8 mb-12 flex flex-col md:flex-row items-center post-card" data-id="${post.id}">
                        <img src="${imageUrl}" alt="Featured Blog Post" class="w-full md:w-1/2 rounded-lg mr-8 mb-4 md:mb-0 object-cover">
                        <div>
                            <h2 class="text-3xl font-bold mb-4">${post.title}</h2>
                            <p class="text-gray-600 mb-4">${post.excerpt}</p>
                            ${buttonsHtml}
                        </div>
                    </div>
                `;
            } else {
                return `
                    <div class="bg-white rounded-lg shadow-lg-custom overflow-hidden transform hover:scale-[1.03] transition-transform duration-300 post-card" data-id="${post.id}">
                        <img src="${imageUrl}" alt="Blog Post Image" class="w-full h-48 object-cover">
                        <div class="p-6">
                            <h3 class="text-xl font-semibold mb-2">${post.title}</h3>
                            <p class="text-gray-600 text-sm mb-4">${post.excerpt}</p>
                            ${buttonsHtml}
                        </div>
                    </div>
                `;
            }
        }

        function renderAllBlogs() {
            // Find and render featured post first
            const featuredPost = blogPosts.find(p => p.isFeatured) || blogPosts[0];
            const otherPosts = blogPosts.filter(p => p.id !== (featuredPost ? featuredPost.id : null));

            featuredPostContainer.innerHTML = featuredPost ? renderBlogCard(featuredPost, isAdminMode, true) : '';

            // Render remaining posts in the grid
            blogCardsGrid.innerHTML = otherPosts.map(post => renderBlogCard(post, isAdminMode)).join('');

            // Attach event listeners after rendering
            if (isAdminMode) {
                document.querySelectorAll('.edit-btn').forEach(btn => {
                    btn.addEventListener('click', (e) => openEditModal(parseInt(e.target.dataset.id)));
                });
                document.querySelectorAll('.delete-btn').forEach(btn => {
                    btn.addEventListener('click', (e) => openDeleteConfirmModal(parseInt(e.target.dataset.id)));
                });
            }
        }

        // --- AUTH & ADMIN LOGIC ---

        function updateAdminModeUI() {
            if (isAdminMode) {
                adminModeToggle.textContent = 'Admin Mode: On 🔒';
                adminModeToggle.classList.add('bg-red-500', 'text-white');
                adminModeToggle.classList.remove('bg-gray-200', 'text-gray-700');
                writeNewBlogBtn.classList.remove('hidden');
            } else {
                adminModeToggle.textContent = 'Admin Mode: Off 🔓';
                adminModeToggle.classList.add('bg-gray-200', 'text-gray-700');
                adminModeToggle.classList.remove('bg-red-500', 'text-white');
                writeNewBlogBtn.classList.add('hidden');
            }
            if (isLoggedIn) {
                adminModeToggle.classList.remove('hidden');
            } else {
                adminModeToggle.classList.add('hidden');
                isAdminMode = false; // Disable admin mode if user logs out
                localStorage.setItem(ADMIN_MODE_KEY, isAdminMode);
            }
            renderAllBlogs();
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
                showMessage('Mock Admin Logged Out!', 'info');
            }
            updateAdminModeUI();
        }

        // --- MODAL FUNCTIONS ---

        function openEditModal(postId = null) {
            const isNew = postId === null;
            document.getElementById('modal-title').textContent = isNew ? '✍️ Write New Blog Post' : '✏️ Edit Blog Post';
            document.getElementById('modal-blog-id').value = postId || '';
            
            if (!isNew) {
                const post = blogPosts.find(p => p.id === postId);
                if (post) {
                    document.getElementById('modal-blog-title').value = post.title;
                    document.getElementById('modal-blog-excerpt').value = post.excerpt;
                    document.getElementById('modal-blog-content').value = post.content;
                }
            } else {
                editForm.reset();
            }

            editModal.classList.remove('hidden');
            editModal.querySelector('.modal-card').classList.add('scale-100', 'opacity-100');
        }

        function closeEditModal() {
            editModal.querySelector('.modal-card').classList.remove('scale-100', 'opacity-100');
            setTimeout(() => { editModal.classList.add('hidden'); }, 300);
        }

        function openDeleteConfirmModal(postId) {
            postIdToDelete = postId;
            const post = blogPosts.find(p => p.id === postId);
            document.getElementById('delete-post-title').textContent = post ? post.title : 'Selected Post';
            
            deleteConfirmModal.classList.remove('hidden');
            deleteConfirmModal.querySelector('.modal-card').classList.add('scale-100', 'opacity-100');
        }

        function closeDeleteConfirmModal() {
            deleteConfirmModal.querySelector('.modal-card').classList.remove('scale-100', 'opacity-100');
            setTimeout(() => { deleteConfirmModal.classList.add('hidden'); }, 300);
            postIdToDelete = null;
        }

        // --- HANDLERS ---

        function handleEditSubmit(e) {
            e.preventDefault();
            
            const id = document.getElementById('modal-blog-id').value;
            const title = document.getElementById('modal-blog-title').value;
            const excerpt = document.getElementById('modal-blog-excerpt').value;
            const content = document.getElementById('modal-blog-content').value;
            
            if (id) {
                // UPDATE logic
                const postIndex = blogPosts.findIndex(p => p.id === parseInt(id));
                if (postIndex > -1) {
                    blogPosts[postIndex].title = title;
                    blogPosts[postIndex].excerpt = excerpt;
                    blogPosts[postIndex].content = content;
                    showMessage(`Blog post "${title}" successfully updated!`, 'success');
                }
            } else {
                // CREATE logic
                const newId = blogPosts.length > 0 ? Math.max(...blogPosts.map(p => p.id)) + 1 : 1;
                const newPost = {
                    id: newId,
                    title: title,
                    excerpt: excerpt,
                    content: content,
                    image: title.substring(0, 10).replace(/ /g, '+'), // Simple image text generation
                    isFeatured: false,
                    date: new Date().toISOString().slice(0, 10)
                };
                blogPosts.unshift(newPost); // Add to the start
                showMessage(`New blog post "${title}" created!`, 'success');
            }
            
            saveBlogs();
            renderAllBlogs();
            closeEditModal();
        }

        function handleDeleteConfirm() {
            if (postIdToDelete !== null) {
                const postTitle = blogPosts.find(p => p.id === postIdToDelete)?.title;
                blogPosts = blogPosts.filter(p => p.id !== postIdToDelete);
                saveBlogs();
                renderAllBlogs();
                showMessage(`Blog post "${postTitle}" permanently deleted.`, 'success');
            }
            closeDeleteConfirmModal();
        }

        // --- EVENT ATTACHMENTS ---

        authToggle.addEventListener('click', () => {
            isLoggedIn = !isLoggedIn;
            localStorage.setItem(LOGGED_IN_KEY, isLoggedIn);
            updateLoginStatusUI();
        });

        adminModeToggle.addEventListener('click', () => {
            isAdminMode = !isAdminMode;
            localStorage.setItem(ADMIN_MODE_KEY, isAdminMode);
            updateAdminModeUI();
        });

        writeNewBlogBtn.addEventListener('click', () => openEditModal(null));
        editForm.addEventListener('submit', handleEditSubmit);
        cancelEditButton.addEventListener('click', closeEditModal);
        document.getElementById('cancel-delete-blog').addEventListener('click', closeDeleteConfirmModal);
        document.getElementById('confirm-delete-blog').addEventListener('click', handleDeleteConfirm);

        // --- INITIAL RENDER ---
        updateLoginStatusUI();
        renderAllBlogs();
    </script>
</body>
</html>
