<head>
    <title><?php echo ($title ?? 'Admin Dashboard') . ' - My Website'; ?></title>
</head>
<h1 class="text-3xl font-bold mb-6 text-gray-900">Admin Dashboard</h1>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-xl font-semibold mb-4 text-gray-800">Total Users</h2>
        <p class="text-3xl font-bold text-blue-600">1,234</p>
    </div>
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-xl font-semibold mb-4 text-gray-800">Active Sessions</h2>
        <p class="text-3xl font-bold text-green-600">567</p>
    </div>
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-xl font-semibold mb-4 text-gray-800">New Signups</h2>
        <p class="text-3xl font-bold text-purple-600">89</p>
    </div>
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-xl font-semibold mb-4 text-gray-800">Server Uptime</h2>
        <p class="text-3xl font-bold text-yellow-600">99.9%</p>
    </div>
</div>