<head>
    <title><?php echo isset($title) ? $title : 'Register'; ?></title>
</head>

<?php $this->load->view('layout/header'); ?>

<div class="flex items-center justify-center pt-12">
    <div class="w-full max-w-lg bg-white rounded-lg shadow-md p-8">
        <h2 class="text-center text-3xl font-bold mb-12 text-gray-900">Create a New Account</h2>
        
        <?php if ($this->session->flashdata('error')): ?>
            <div class="max-w-lg mx-auto mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg justify-between flex items-center">
                <?= $this->session->flashdata('error'); ?>
                <button class="ml-4 rounded-full px-2 bg-red-400 text-white" onclick="this.parentElement.style.display='none';">×</button>
            </div>
        <?php endif; ?>

        <form action="/register_action" method="POST" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <input type="text" name="name" id="name" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-full shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Full Name">
                </div>
                <div>
                    <input type="email" name="email" id="email" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-full shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Email Address">
                </div>
            </div>
            <div>
                <input type="password" name="password" id="password" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-full shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Password">
            </div>
            <div>
                <input type="password" name="password_confirmation" id="password_confirmation" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-full shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Confirm Password">
                <span id="password_match" class="text-sm mt-1 hidden"></span>
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-full font-semibold hover:bg-blue-700 transition">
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