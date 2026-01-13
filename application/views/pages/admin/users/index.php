<head>
    <title><?php echo ($title ?? 'Users Data') . ' - My Website'; ?></title>
</head>
<h1 class="text-3xl font-bold mb-6 text-gray-900">Users Management</h1>
<table class="min-w-full bg-white shadow rounded-lg">
    <thead>
        <tr>
            <th class="px-6 py-3 border-b border-gray-200 bg-gray-50 text-left text-sm font-semibold text-gray-700">
                ID
            </th>
            <th class="px-6 py-3 border-b border-gray-200 bg-gray-50 text-left text-sm font-semibold text-gray-700">
                Name
            </th>
            <th class="px-6 py-3 border-b border-gray-200 bg-gray-50 text-left text-sm font-semibold text-gray-700">
                Email
            </th>
            <th class="px-6 py-3 border-b border-gray-200 bg-gray-50 text-left text-sm font-semibold text-gray-700">
                Role
            </th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td class="px-6 py-4 border-b border-gray-200 text-sm text-gray-900">
                    <?php echo $user->id; ?>
                </td>
                <td class="px-6 py-4 border-b border-gray-200 text-sm text-gray-900">
                    <?php echo $user->name; ?>
                </td>
                <td class="px-6 py-4 border-b border-gray-200 text-sm text-gray-900">
                    <?php echo $user->email; ?>
                </td>
                <td class="px-6 py-4 border-b border-gray-200 text-sm text-gray-900">
                    <?php echo $user->role; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>