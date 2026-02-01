<?= $this->extend('layout/header') ?>
<?= $this->section('content') ?>

<!-- Include QuillJS only if not already loaded globally -->
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet" />

<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>


<div class="max-w-2xl mx-auto mt-10 bg-white p-8 rounded-2xl shadow-md">

    <h2 class="text-2xl font-semibold text-gray-800 mb-6 flex items-center gap-2">
        <i data-lucide="edit-3" class="w-6 h-6 text-blue-600"></i>
        Edit Post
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

    <!-- ✅ Edit Form -->
    <form action="<?= base_url('post/edit/' . $encryptedId) ?>" method="POST" class="space-y-5">
        <?= csrf_field() ?>

        <div>
            <label for="title" class="block text-gray-700 font-medium mb-2">Title</label>
            <input type="text" name="title" id="title"
                value="<?= esc($post['title']) ?>"
                required
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none">
        </div>

        <div>
            <label for="editor" class="block text-gray-700 font-medium mb-2">Content</label>

            <!-- Quill Editor Container -->
            <div id="editor" class="border border-gray-300 rounded-lg bg-white" style="min-height: 200px;">
                <?= $post['content'] ?>
            </div>

            <!-- Hidden Textarea (for form submission) -->
            <textarea name="content" id="content" hidden required><?= esc($post['content']) ?></textarea>
        </div>

        <div class="flex justify-between items-center mt-6">
            <button type="submit"
                class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition flex items-center gap-2">
                <i data-lucide="save"></i> Update Post
            </button>

            <a href="<?= base_url('/') ?>"
                class="text-gray-600 hover:underline flex items-center gap-1">
                <i data-lucide="arrow-left"></i> Back to Home
            </a>
        </div>
    </form>

    <!-- ✅ Delete Button -->
    <form action="<?= base_url('post/delete/' . $encryptedId) ?>" method="POST"
        onsubmit="return confirm('Are you sure you want to delete this post? This action cannot be undone.');"
        class="mt-6">
        <?= csrf_field() ?>
        <button type="submit"
            class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg transition flex items-center gap-2">
            <i data-lucide="trash-2"></i> Delete Post
        </button>
    </form>

</div>

<script>
    lucide.createIcons();

    // ✅ Initialize Quill
    var quill = new Quill('#editor', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{
                    'header': [1, 2, 3, false]
                }],
                ['bold', 'italic', 'underline'],
                ['link', 'blockquote', 'code-block'],
                [{
                    'list': 'ordered'
                }, {
                    'list': 'bullet'
                }]
            ]
        },
        formats: [
            'header',
            'bold', 'italic', 'underline',
            'link', 'blockquote', 'code-block',
            'list', 'bullet'
        ]
    });

    // ✅ Load existing HTML content into Quill
    quill.root.innerHTML = <?= json_encode($post['content']) ?>;

    // ✅ On form submit, copy Quill HTML to textarea
    document.querySelector('form').onsubmit = function() {
        document.getElementById('content').value = quill.root.innerHTML;
    };
</script>

<?= $this->endSection() ?>