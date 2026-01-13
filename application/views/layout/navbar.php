<nav class="top-0 z-50 sticky bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-blue-600"><?php echo $_ENV['APP_NAME'] ?? 'My App'; ?></span>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="/" class="text-gray-700 hover:text-blue-600 transition">Home</a>
                    <a href="#" class="text-gray-700 hover:text-blue-600 transition">About</a>
                    <a href="#" class="text-gray-700 hover:text-blue-600 transition">Services</a>
                    <a href="#" class="text-gray-700 hover:text-blue-600 transition">Contact</a>
                </div>
                <div>
                    <?php if ($this->session->userdata('logged_in')): ?>
                        <div class="relative">
                            <button type="button" class="flex items-center text-gray-700 mr-4 hover:text-blue-600 transition font-semibold" onclick="toggleDropdown(event)">
                                <svg id="dropdown-icon" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z" clip-rule="evenodd" />
                                </svg>
                                <div class="flex flex-col items-end ml-2">
                                    <p class="mr-2"><?php echo $this->session->userdata('name'); ?></p>
                                    <p class="mr-2 text-xs text-gray-500"><?php echo $this->session->userdata('email'); ?></p>
                                </div>
                                <img src="<?php echo $this->session->userdata('image_path') ?? base_url('assets/images/profiles/default.png') ?>" alt="profile" class="w-8 h-8 rounded-full object-cover mr-3 border">
                            </button>
                            <div id="dropdown" class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-lg shadow-lg hidden text-sm">
                                <a href="profile" class="flex justify-between items-center block px-4 py-2 text-gray-700 hover:bg-blue-50 rounded-t-lg">
                                    Profile
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
                                        <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                                        <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/>
                                    </svg>
                                </a>
                                <a href="logout" class="flex justify-between items-center block px-4 py-2 text-gray-700 hover:bg-red-50 rounded-b-lg text-red-600">
                                    Logout
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box-arrow-right" viewBox="0 0 16 16">
                                        <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0z"/>
                                        <path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                    <a href="login" class="bg-blue-600 text-white px-5 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                        Login
                    </a>
                    <a href="register" class="ml-4 bg-gray-200 text-gray-800 px-5 py-3 rounded-lg font-semibold hover:bg-gray-300 transition">
                        Register
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

<style>
    #dropdown-icon { transition: transform .3s ease; transform-origin: center; }
    #dropdown-icon.rotated { transform: rotate(180deg); }
</style>

<script>
    function toggleDropdown(event) {
        event.preventDefault();
        const dropdown = document.getElementById('dropdown');
        const icon = document.getElementById('dropdown-icon');
        dropdown.classList.toggle('hidden');
        if (icon) icon.classList.toggle('rotated');
    }
    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('dropdown');
        const btn = event.target.closest('button');
        const icon = document.getElementById('dropdown-icon');
        if (!btn) {
            dropdown.classList.add('hidden');
            if (icon) icon.classList.remove('rotated');
        }
    });
</script>