<?= $this->extend('layout/header') ?>
<?= $this->section('content') ?>

<div class="max-w-md mx-auto bg-white shadow-md rounded-xl p-8 mt-10">
    <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Create an Account</h2>

    <!-- ✅ Flashdata messages -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= base_url('register') ?>" class="space-y-4">
        <div>
            <label for="first_name" class="block text-gray-700 font-medium">First Name</label>
            <input type="text" id="first_name" name="first_name" value="<?= old('first_name') ?>" required
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <?php if (validation_show_error('first_name')): ?>
                <p class="text-red-600 text-sm mt-1"><?= validation_show_error('first_name') ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="last_name" class="block text-gray-700 font-medium">Last Name</label>
            <input type="text" id="last_name" name="last_name" value="<?= old('last_name') ?>" required
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <?php if (validation_show_error('last_name')): ?>
                <p class="text-red-600 text-sm mt-1"><?= validation_show_error('last_name') ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="username" class="block text-gray-700 font-medium">Username</label>
            <input type="text" id="username" name="username" value="<?= old('username') ?>" required
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <?php if (validation_show_error('username')): ?>
                <p class="text-red-600 text-sm mt-1"><?= validation_show_error('username') ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="password" class="block text-gray-700 font-medium">Password</label>
            <input type="password" id="password" name="password" required
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <?php if (validation_show_error('password')): ?>
                <p class="text-red-600 text-sm mt-1"><?= validation_show_error('password') ?></p>
            <?php endif; ?>
        </div>

        <button type="submit"
            class="w-full bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700 transition">
            Register
        </button>
    </form>

    <p class="text-center text-sm text-gray-600 mt-4">
        Already have an account?
        <a href="<?= base_url('login') ?>" class="text-blue-600 hover:underline font-medium">Login here</a>
    </p>
</div>

<?= $this->endSection() ?>