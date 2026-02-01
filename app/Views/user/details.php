<?= $this->extend('layout/header') ?>
<?= $this->section('content') ?>

<div class="max-w-2xl mx-auto bg-white p-8 mt-10 rounded-2xl shadow-md">
    <h2 class="text-2xl font-semibold text-gray-800 mb-6 flex items-center gap-2">
        <i data-lucide="user" class="w-6 h-6 text-blue-600"></i>
        User Details
    </h2>

    <?php if (isset($user)): ?>
        <!-- ✅ Flash Messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div id="success-message"
                class="relative border border-green-400 bg-green-100 text-green-700 px-4 py-3 rounded mb-4 flex items-start justify-between">
                <div class="flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-5 h-5 text-green-600"></i>
                    <span><?= session()->getFlashdata('success') ?></span>
                </div>
                <button onclick="document.getElementById('success-message').style.display='none'"
                    class="text-green-700 hover:text-green-900 text-lg font-bold leading-none ml-4">
                    ✕
                </button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div id="error-message"
                class="relative border border-red-400 bg-red-100 text-red-700 px-4 py-3 rounded mb-4 flex items-start justify-between">
                <div class="flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-red-600"></i>
                    <span><?= session()->getFlashdata('error') ?></span>
                </div>
                <button onclick="document.getElementById('error-message').style.display='none'"
                    class="text-red-700 hover:text-red-900 text-lg font-bold leading-none ml-4">
                    ✕
                </button>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('user/details/' . $encryptedId) ?>" method="POST" class="space-y-5">
            <?= csrf_field() ?>

            <!-- Editable fields -->
            <div>
                <label for="username" class="block text-gray-700 font-medium">Username</label>
                <input type="text" id="username" name="username"
                    value="<?= old('username', $user['username']) ?>"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <?php if (validation_show_error('username')): ?>
                    <p class="text-red-600 text-sm mt-1"><?= validation_show_error('username') ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="first_name" class="block text-gray-700 font-medium">First Name</label>
                <input type="text" id="first_name" name="first_name"
                    value="<?= old('first_name', $user['first_name']) ?>"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <?php if (validation_show_error('first_name')): ?>
                    <p class="text-red-600 text-sm mt-1"><?= validation_show_error('first_name') ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="last_name" class="block text-gray-700 font-medium">Last Name</label>
                <input type="text" id="last_name" name="last_name"
                    value="<?= old('last_name', $user['last_name']) ?>"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <?php if (validation_show_error('last_name')): ?>
                    <p class="text-red-600 text-sm mt-1"><?= validation_show_error('last_name') ?></p>
                <?php endif; ?>
            </div>

            <!-- Non-editable user info -->

            <div>
                <label class="block text-gray-700 font-medium">Created At</label>
                <p class="text-gray-800"><?= esc($user['created_at'] ?? '—') ?></p>
            </div>

            <div>
                <label class="block text-gray-700 font-medium">Updated At</label>
                <p class="text-gray-800"><?= esc($user['updated_at'] ?? '—') ?></p>
            </div>

            <div class="flex items-center gap-3 mt-8">
                <button type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition">
                    Update User Details
                </button>
                <a href="<?= base_url('/') ?>"
                    class="bg-gray-300 text-gray-700 px-5 py-2 rounded-lg hover:bg-gray-400 transition">
                    Go Back
                </a>
            </div>
        </form>
    <?php else: ?>
        <p class="text-red-500">User not found.</p>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>