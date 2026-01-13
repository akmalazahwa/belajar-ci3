<head>
    <title><?php echo (isset($title) ? $title : 'Home') . ' - ' . $_ENV['APP_NAME']; ?></title>
</head>

<?php $this->load->view('layout/header', array('title' => isset($title) ? $title : 'Home')); ?>

<!-- Hero Section -->
<section class="mb-12">
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-lg shadow-lg p-8 md:p-12 text-white">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Welcome to My Website</h1>
        <p class="text-lg mb-6 opacity-90">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Architecto modi voluptatum hic dignissimos blanditiis nostrum?</p>
        <button class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
            Get Started
        </button>
    </div>
</section>

<!-- Content Section -->
<section class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
    <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
            </svg>
        </div>
        <h3 class="text-xl font-semibold mb-2 text-gray-900">Lorem Ipsum</h3>
        <p class="text-gray-600">Lorem ipsum dolor sit amet consectetur adipisicing elit. Accusantium, ipsum!</p>
    </div>

    <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        <h3 class="text-xl font-semibold mb-2 text-gray-900">Lorem Ipsum</h3>
        <p class="text-gray-600">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nisi, laborum?</p>
    </div>

    <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
            </svg>
        </div>
        <h3 class="text-xl font-semibold mb-2 text-gray-900">Lorem Ipsum</h3>
        <p class="text-gray-600">Lorem ipsum dolor sit amet consectetur adipisicing elit. Culpa, ducimus?</p>
    </div>
</section>

<!-- Main Content -->
<section class="bg-white rounded-lg shadow p-8">
    <h2 class="text-3xl font-bold mb-4 text-gray-900">About This Template</h2>
    <p class="text-gray-600 leading-relaxed mb-4">
        This layout uses CodeIgniter 3 with Tailwind CSS for a modern, responsive design. 
        It includes a navigation bar, hero section, feature cards, and a flexible content area.
    </p>
    <p class="text-gray-600 leading-relaxed">
        You can customize this home page by editing this file and adding your own content, 
        or extend it with additional views and controllers for your application.
    </p>
</section>

<?php
// Include layout footer
$this->load->view('layout/footer');
?>

