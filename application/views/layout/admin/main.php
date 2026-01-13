<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <?php $this->load->view('layout/admin/header'); ?>

    <!-- Main Layout Container -->
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-lg">
            <div class="p-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-8">Admin Panel</h2>
                <nav class="space-y-2">
                    <?php 
                        $current_page = isset($current_page) ? $current_page : '';
                        
                        $menu_items = [
                            ['label' => 'Dashboard', 'href' => '/admin/dashboard', 'icon' => null, 'page' => 'dashboard'],
                            ['label' => 'Users', 'href' => '/admin/users', 'icon' => null, 'page' => 'users'],
                        ];
                        
                        foreach ($menu_items as $item):
                            $is_active = $current_page === $item['page'];
                            $this->load->view('layout/components/button', [
                                'label' => $item['label'],
                                'href' => $item['href'],
                                'icon' => $item['icon'],
                                'active' => $is_active
                            ]);
                        endforeach;
                    ?>
                </nav>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col">
            <!-- Top Bar -->
            <div class="bg-white border-b border-gray-200 px-6 py-4 shadow-sm">
                <h1 class="text-gray-800 font-semibold">Welcome to Admin Dashboard</h1>
            </div>

            <!-- Page Content -->
            <main class="flex-1 p-6">
                <?php $this->load->view($content_view); ?>
            </main>

            <?php $this->load->view('layout/admin/footer'); ?>
        </div>
    </div>
</body>
</html>