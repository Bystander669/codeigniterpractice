<?= $this->extend('layout/header') ?>
<?= $this->section('content') ?>

<div class="max-w-6xl mx-auto bg-white p-8 mt-10 rounded-2xl shadow-md">
    <h2 class="text-3xl font-semibold text-gray-800 mb-8 flex items-center gap-3">
        <i data-lucide="users" class="w-7 h-7 text-blue-600"></i>
        Manage Users
    </h2>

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

    <?php if (!empty($users)): ?>
        <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-sm">
            <table class="min-w-full text-sm text-gray-800">
                <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                    <tr>
                        <th class="px-5 py-3 text-left">#</th>
                        <th class="px-5 py-3 text-left">Username</th>
                        <th class="px-5 py-3 text-left">First Name</th>
                        <th class="px-5 py-3 text-left">Last Name</th>

                        <th class="px-5 py-3 text-left">Role</th>
                        <th class="px-5 py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($users as $index => $user): ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-5 py-3"><?= $index + 1 ?></td>
                            <td class="px-5 py-3 font-medium"><?= esc($user['username']) ?></td>
                            <td class="px-5 py-3"><?= esc($user['first_name']) ?></td>
                            <td class="px-5 py-3"><?= esc($user['last_name']) ?></td>

                            <td class="px-5 py-3">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full
                                    <?= $user['role'] === 'admin' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700' ?>">
                                    <?= ucfirst(esc($user['role'])) ?>
                                </span>
                            </td>
                            <td class="px-5 py-3 text-center space-x-2">
                                <a href="<?= base_url('user/details/' . $user['encrypted_id']) ?>"
                                    class="inline-block bg-blue-600 text-white px-3 py-1 rounded-md text-xs font-medium hover:bg-blue-700 transition">
                                    Edit
                                </a>

                                <form action="<?= base_url('admin/delete/' . $user['id']) ?>" method="POST" class="inline-block"
                                    onsubmit="return confirm('Are you sure you want to delete this user?');">
                                    <?= csrf_field() ?>
                                    <button type="submit"
                                        class="bg-red-600 text-white px-3 py-1 rounded-md text-xs font-medium hover:bg-red-700 transition">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="text-gray-600 text-center mt-6">No users found.</p>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>