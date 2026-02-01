<?= $this->extend('layout/header') ?>
<?= $this->section('content') ?>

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


<!-- 📰 Recent Posts Section -->
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
        <i data-lucide="newspaper" class="w-6 h-6 text-blue-600"></i>
        Recent Posts
    </h2>

    <?php if (session()->get('isLoggedIn')): ?>
        <a href="<?= base_url('post/add') ?>"
            class="flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            <i data-lucide="plus-circle" class="w-5 h-5"></i>
            Add New Post
        </a>
    <?php endif; ?>
</div>

<!-- 🧱 Post Cards -->
<?php if (!empty($posts) && is_array($posts)): ?>
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 pb-10">
        <?php foreach ($posts as $post): ?>
            <div class="bg-white shadow-md rounded-xl p-5 hover:shadow-lg transition-shadow">
                <div class="flex justify-between items-center mb-2 text-sm text-gray-500">
                    <div class="flex items-center gap-1">
                        <i data-lucide="user" class="w-4 h-4 text-gray-600"></i>
                        <span class="font-semibold text-gray-700"><?= esc($post['username'] ?? 'Unknown User') ?></span>
                    </div>
                    <div class="flex items-center gap-1">
                        <i data-lucide="calendar" class="w-4 h-4 text-gray-600"></i>
                        <span><?= date('M j, Y g:i a', strtotime($post['created_at'])) ?></span>
                    </div>
                </div>

                <?php if (!empty($post['title'])): ?>
                    <a href="<?= base_url('post/view/' . $post['encrypted_id']) ?>" class="block mb-2">
                        <h3 class="text-lg font-semibold text-blue-600 hover:underline">
                            <?= esc($post['title']) ?>
                        </h3>
                    </a>
                <?php endif; ?>

                <p class="text-gray-700 mb-4">
                    <?= character_limiter(strip_tags($post['content']), 100) ?>
                </p>

                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-3">
                        <?php if (session()->get('isLoggedIn') && $post['user_id'] == session()->get('user_id')): ?>
                            <a href="<?= base_url('post/edit/' . $post['encrypted_id']) ?>"
                                class="flex items-center gap-1 text-sm text-blue-600 hover:underline">
                                <i data-lucide="edit" class="w-4 h-4"></i>
                                Edit
                            </a>
                        <?php else: ?>
                            <div class="flex items-center gap-1 text-gray-400 text-sm italic">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                                Read-only
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- ❤️ Like Count -->
                    <div class="flex items-center gap-1 text-sm text-gray-600">
                        <i data-lucide="heart" class="w-4 h-4 text-red-500"></i>
                        <span><?= $post['like_count'] ?? 0 ?></span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="text-center py-10 text-gray-500">
        <i data-lucide="file-text" class="w-10 h-10 mx-auto mb-3 text-gray-400"></i>
        <p>No posts yet. Be the first to share something!</p>

        <?php if (session()->get('isLoggedIn')): ?>
            <a href="<?= base_url('post/add') ?>"
                class="inline-flex items-center gap-2 mt-4 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                <i data-lucide="plus-circle" class="w-5 h-5"></i>
                Add New Post
            </a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>