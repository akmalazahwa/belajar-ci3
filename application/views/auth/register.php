<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'Register'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<?php $this->load->view('layout/navbar'); ?>
<div class="flex items-center justify-center pt-12 bg-gray-100">
    <div class="w-full max-w-lg bg-white rounded-lg shadow-md p-8">
        <h2 class="text-3xl font-bold mb-6 text-gray-900">Create a New Account</h2>
        <form action="/register_action" method="POST" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="text" class="block text-sm font-medium text-gray-700">Full Name</label>
                    <input type="text" name="name" id="name" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                    <input type="email" name="email" id="email" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" name="password" id="password" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                <span id="password_match" class="text-sm mt-1 hidden"></span>
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg font-semibold hover:bg-blue-700 transition">
                Register
            </button>
            <a href="/login" class="block text-center text-blue-600 hover:text-blue-800">Already have an account? Login</a>
        </form>
    </div>
</div>
            
<script>
    const password = document.getElementById('password');
    const passwordConfirmation = document.getElementById('password_confirmation');
    const matchSpan = document.getElementById('password_match');

    passwordConfirmation.addEventListener('input', function() {
        if (password.value === passwordConfirmation.value) {
            matchSpan.textContent = 'Password cocok';
            matchSpan.className = 'text-sm mt-1 text-green-600';
        } else {
            matchSpan.textContent = 'Password tidak cocok';
            matchSpan.className = 'text-sm mt-1 text-red-600';
        }
    });
</script>