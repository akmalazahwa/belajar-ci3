<head>
    <title><?php echo (isset($title) ? $title : 'Login') . ' - ' . ($_ENV['APP_NAME'] ?? 'My App'); ?></title>
</head>

<?php $this->load->view('layout/header'); ?>



<div class="flex items-center justify-center">
    <div class="w-full max-w-lg bg-white rounded-lg shadow-md p-8">
        <h2 class="text-center text-3xl font-bold mb-12 text-gray-900">Login to Your Account</h2>
        <?php if ($this->session->flashdata('error')): ?>
            <div class="max-w-lg mx-auto mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg justify-between flex items-center">
                <?= $this->session->flashdata('error'); ?>
                <button class="ml-4 rounded-full px-2 bg-red-400 text-white" onclick="this.parentElement.style.display='none';">×</button>
            </div>
        <?php endif; ?>
        <form action="/login_action" method="POST" class="space-y-6">
            <div>
                <input type="email" name="email" id="email" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-full shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Email Address">
            </div>
            <div>
                <input type="password" name="password" id="password" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-full shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Password">
            </div>
            <span class="block mb-4">Forgot password?
                <a href="/forgot_password" class="text-blue-600 hover:text-blue-800">Click here</a>
            </span> 
            <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-full font-semibold hover:bg-blue-700 transition">
                Sign in
            </button>
            <a href="/register" class="block text-center text-blue-600 hover:text-blue-800">Don't have an account? Register</a>
        </form>
    </div>
</div>