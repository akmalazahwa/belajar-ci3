<head>
    <title><?php echo (isset($title) ? $title : 'Profile') . ' - ' . $_ENV['APP_NAME']; ?></title>
</head>

<?php $this->load->view('layout/header'); ?>

<?php if ($this->session->flashdata('success')): ?>
    <div class="max-w-3xl mx-auto mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg justify-between flex items-center">
        <?= $this->session->flashdata('success'); ?>
        <button class="ml-4 rounded-full px-2 bg-green-400 text-white" onclick="this.parentElement.style.display='none';">×</button>
    </div>
<?php elseif ($this->session->flashdata('error')): ?>
    <div class="max-w-3xl mx-auto mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg justify-between flex items-center">
        <?= $this->session->flashdata('error'); ?>
        <button class="ml-4 rounded-full px-2 bg-red-400 text-white" onclick="this.parentElement.style.display='none';">×</button>
    </div>
<?php endif; ?>

<div class="max-w-3xl mx-auto bg-white shadow-md rounded-lg p-8">   
    <form action="<?= base_url('profile_update') ?>" method="post" enctype="multipart/form-data">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-4xl font-bold text-gray-900">User Profile</h1>

            <div class="flex gap-3">
                <button type="button" id="btnEdit"
                    class="text-blue-600 text-md flex items-center gap-2 hover:underline">
                    Edit Profile
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-pencil-square" viewBox="0 0 16 16">
                        <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293z"/>
                        <path d="M13.752 4.396 4.939 13.21l-2.414.805a.25.25 0 0 1-.316-.316l.805-2.414L11.828 2.47z"/>
                    </svg>
                </button>

                <button type="submit" id="btnSave"
                    class="hidden bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
                    Save
                </button>

                <button type="button" id="btnCancel"
                    class="hidden bg-gray-300 px-5 py-2 rounded-lg">
                    Cancel
                </button>
            </div>
        </div>
        <div class="space-y-6">

            <!-- IMAGE -->
            <div>
                <img src="<?= base_url($user->image_path ?? 'assets/images/profiles/default.png'); ?>"
                    class="w-32 h-32 rounded-full object-cover mb-4 border">

                <input type="file" name="profile_image" id="profile_image"
                    class="hidden">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- NAME -->
                <div>
                    <h2 class="text-md">Name</h2>
                    <p class="view-mode text-gray-600"><?= $user->name ?></p>
                    <input type="text" name="name" value="<?= $user->name ?>"
                        class="edit-mode hidden w-full mt-2 px-4 py-2 border rounded-lg">
                </div>

                <!-- EMAIL -->
                <div>
                    <h2 class="text-md">Email</h2>
                    <p class="view-mode text-gray-600"><?= $user->email ?></p>
                    <input type="email" name="email" value="<?= $user->email ?>"
                        class="edit-mode hidden w-full mt-2 px-4 py-2 border rounded-lg">
                </div>
            </div>

            <!-- PASSWORD SECTION -->
            <div class="edit-mode hidden space-y-4 mt-6">
                <div>
                    <h2 class="text-md">Old Password</h2>
                    <input type="password" name="old_password"
                        placeholder="Kosongi jika tidak ingin mengubah password"
                        class="w-full mt-2 px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <h2 class="text-md">New Password</h2>
                    <input type="password" name="password"
                        placeholder="New password"
                        class="w-full mt-2 px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <h2 class="text-md">Confirm Password</h2>
                    <input type="password" name="password_confirmation"
                        placeholder="Confirm new password"
                        class="w-full mt-2 px-4 py-2 border rounded-lg">
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    const btnEdit   = document.getElementById('btnEdit');
    const btnSave   = document.getElementById('btnSave');
    const btnCancel = document.getElementById('btnCancel');

    const viewMode  = document.querySelectorAll('.view-mode');
    const editMode  = document.querySelectorAll('.edit-mode');
    const imageInput = document.getElementById('profile_image');

    btnEdit.addEventListener('click', () => {
        viewMode.forEach(el => el.classList.add('hidden'));
        editMode.forEach(el => el.classList.remove('hidden'));

        imageInput.classList.remove('hidden');

        btnEdit.classList.add('hidden');
        btnSave.classList.remove('hidden');
        btnCancel.classList.remove('hidden');
    });

    btnCancel.addEventListener('click', () => {
        viewMode.forEach(el => el.classList.remove('hidden'));
        editMode.forEach(el => el.classList.add('hidden'));

        imageInput.classList.add('hidden');

        btnEdit.classList.remove('hidden');
        btnSave.classList.add('hidden');
        btnCancel.classList.add('hidden');
    });
</script>

<?php $this->load->view('layout/footer'); ?>
