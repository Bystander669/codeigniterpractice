<?= $this->extend('layout/header') ?>
<?= $this->section('content') ?>

<div class="max-w-2xl mx-auto mt-10 bg-white p-8 rounded-2xl shadow-md">

    <h2 class="text-2xl font-semibold text-gray-800 mb-6 flex items-center gap-2">
        <i data-lucide="message-square" class="w-6 h-6 text-blue-600"></i>
        Edit Comment
    </h2>

    <!-- ✅ Flash Message -->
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

    <!-- ✅ Edit Comment Form -->
    <form action="<?= base_url('comment/edit/' . $encryptedId) ?>" method="POST" class="space-y-5">
        <?= csrf_field() ?>

        <div>
            <label for="content" class="block text-gray-700 font-medium mb-2">Edit your comment:</label>
            <textarea name="content" id="content" rows="6" required
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"><?= esc($comment['content']) ?></textarea>
        </div>

        <div class="flex justify-between items-center mt-6">
            <button type="submit"
                class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition flex items-center gap-2">
                <i data-lucide="save"></i> Update Comment
            </button>

            <a href="<?= base_url('post/view/' . $encryptedPostId) ?>"
                class="text-gray-600 hover:underline flex items-center gap-1">
                <i data-lucide="arrow-left"></i> Cancel
            </a>
        </div>
    </form>
</div>

<script>
    lucide.createIcons();
</script>

<?= $this->endSection() ?>