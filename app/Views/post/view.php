<?= $this->extend('layout/header') ?>
<?= $this->section('content') ?>

<div class="max-w-3xl mx-auto bg-white shadow-md rounded-xl p-8 mt-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-4 flex items-center gap-2">
        <i data-lucide="book-open" class="w-7 h-7 text-blue-600"></i>
        <?= esc($post['title']) ?>
    </h1>

    <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 mb-6">
        <div class="flex items-center gap-1">
            <i data-lucide="user" class="w-4 h-4 text-gray-600"></i>
            <span><strong><?= esc($post['username'] ?? 'Unknown') ?></strong></span>
        </div>
        <div class="flex items-center gap-1">
            <i data-lucide="calendar" class="w-4 h-4 text-gray-600"></i>
            <span><?= date('F j, Y, g:i a', strtotime($post['created_at'])) ?></span>
        </div>
    </div>

    <!-- 🧩 Quill Read-only Viewer -->
    <div id="quill-viewer" class="max-w-none"></div>

    <!-- ❤️ Like Button Section -->
    <div class="mt-6 flex items-center gap-4 pt-4 border-t">
        <?php if (session()->get('isLoggedIn')): ?>
            <form action="<?= base_url('like/toggle/' . $post['id']) ?>" method="POST" class="inline">
                <?= csrf_field() ?>
                <button type="submit"
                    class="flex items-center gap-2 px-4 py-2 rounded-lg transition <?= $userHasLiked ? 'bg-red-500 text-white hover:bg-red-600' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' ?>">
                    <i data-lucide="<?= $userHasLiked ? 'heart' : 'heart' ?>"
                        class="w-5 h-5 <?= $userHasLiked ? 'fill-current' : '' ?>"></i>
                    <span class="font-medium"><?= $userHasLiked ? 'Unlike' : 'Like' ?></span>
                    <span class="bg-white/20 px-2 py-0.5 rounded-full text-sm"><?= $likeCount ?></span>
                </button>
            </form>
        <?php else: ?>
            <div class="flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg">
                <i data-lucide="heart" class="w-5 h-5"></i>
                <span class="font-medium"><?= $likeCount ?> <?= $likeCount == 1 ? 'Like' : 'Likes' ?></span>
            </div>
            <p class="text-sm text-gray-600">
                <a href="<?= base_url('login') ?>" class="text-blue-600 hover:underline">Log in</a> to like this post
            </p>
        <?php endif; ?>
    </div>

    <div class="mt-6">
        <a href="<?= base_url('/') ?>"
            class="inline-flex items-center gap-2 text-blue-600 hover:underline">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to Home
        </a>
    </div>
</div>

<!-- ✅ QuillJS (same version you used in the editor) -->
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        lucide.createIcons();

        // Initialize Quill in read-only mode
        const quill = new Quill('#quill-viewer', {
            theme: 'snow',
            readOnly: true,
            modules: {
                toolbar: false
            }
        });

        // Load your saved HTML into the Quill editor
        quill.root.innerHTML = <?= json_encode($post['content']) ?>;
    });
</script>

<!-- 💬 Comment Section -->
<div class="max-w-3xl mx-auto mt-10 bg-white shadow-md rounded-xl p-8">
    <h3 class="text-xl font-semibold mb-4 flex items-center gap-2">
        <i data-lucide="message-circle" class="w-5 h-5 text-blue-600"></i>
        Comments (<?= count($comments ?? []) ?>)
    </h3>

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

    <!-- ✏️ Comment Form (only for logged-in users) -->
    <?php if (session()->get('isLoggedIn')): ?>
        <form action="<?= base_url('comment/add/' . $post['encrypted_id']) ?>" method="POST" class="mb-6">
            <?= csrf_field() ?>
            <textarea name="content" rows="4"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Write your comment here..." required></textarea>
            <button type="submit"
                class="mt-3 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center gap-2">
                <i data-lucide="send" class="w-4 h-4"></i>
                Post Comment
            </button>
        </form>
    <?php else: ?>
        <p class="text-gray-600">
            You must be
            <a href="<?= base_url('login') ?>" class="text-blue-600 hover:underline">logged in</a>
            to leave a comment.
        </p>
    <?php endif; ?>

    <hr class="my-6">

    <!-- 💭 Display Comments -->
    <?php if (!empty($comments) && is_array($comments)): ?>
        <div class="space-y-6">
            <?php foreach ($comments as $comment): ?>
                <div class="border-b pb-4">
                    <div class="flex justify-between items-center text-sm text-gray-500 mb-2">
                        <div class="flex items-center gap-1">
                            <i data-lucide="user" class="w-4 h-4 text-gray-600"></i>
                            <strong><?= esc($comment['username'] ?? 'Unknown User') ?></strong>
                        </div>
                        <div class="flex items-center gap-1">
                            <i data-lucide="clock" class="w-4 h-4 text-gray-600"></i>
                            <?= date('F j, Y, g:i a', strtotime($comment['created_at'])) ?>
                        </div>
                    </div>

                    <p class="text-gray-700"><?= nl2br(esc($comment['content'])) ?></p>

                    <!-- ✍️ Edit/Delete Buttons (if comment belongs to user) -->
                    <?php if (session()->get('isLoggedIn') && $comment['user_id'] == session()->get('user_id')): ?>
                        <div class="mt-3 flex items-center gap-3">
                            <a href="<?= base_url('comment/edit/' . $comment['encrypted_id']) ?>"
                                class="flex items-center gap-1 text-blue-600 hover:underline text-sm">
                                <i data-lucide="edit" class="w-4 h-4"></i>
                                Edit
                            </a>
                            <form action="<?= base_url('comment/delete/' . $comment['encrypted_id']) ?>" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this comment?');"
                                class="inline-flex items-center gap-1">
                                <?= csrf_field() ?>
                                <button type="submit" class="text-red-600 hover:underline text-sm flex items-center gap-1">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    Delete
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="text-gray-500 text-center py-4">
            <i data-lucide="message-square" class="w-8 h-8 mx-auto mb-2 text-gray-400"></i>
            <p>No comments yet. Be the first to comment!</p>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>