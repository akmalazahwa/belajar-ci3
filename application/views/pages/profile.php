<?php $this->load->view('layout/header'); ?>

<div class="max-w-3xl mx-auto bg-white shadow-md rounded-lg p-8">
    <h1 class="text-4xl font-bold mb-6 text-gray-900">User Profile</h1>
    <div class="space-y-4">
        <div>
            <h2 class="text-2xl font-semibold text-gray-800">Name</h2>
            <p class="text-gray-600"><?php echo $this->session->userdata('name'); ?></p>
        </div>
        <div>
            <h2 class="text-2xl font-semibold text-gray-800">Email</h2>
            <p class="text-gray-600"><?php echo $this->session->userdata('email'); ?></p>
        </div>
        <!-- Add more profile fields as needed -->
    </div>
</div>

<?php $this->load->view('layout/footer'); ?>