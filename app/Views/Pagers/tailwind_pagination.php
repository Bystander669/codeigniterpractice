<?php if ($pager->hasPages()): ?>
    <nav class="flex items-center justify-center space-x-2">
        <?php if ($pager->hasPrevious()): ?>
            <a href="<?= $pager->getFirst() ?>" class="px-3 py-1 rounded bg-gray-200 hover:bg-gray-300">&laquo; First</a>
            <a href="<?= $pager->getPrevious() ?>" class="px-3 py-1 rounded bg-gray-200 hover:bg-gray-300">‹ Prev</a>
        <?php endif; ?>

        <?php foreach ($pager->links() as $link): ?>
            <a href="<?= $link['uri'] ?>"
               class="px-3 py-1 rounded <?= $link['active'] ? 'bg-blue-600 text-white' : 'bg-gray-200 hover:bg-gray-300' ?>">
               <?= $link['title'] ?>
            </a>
        <?php endforeach; ?>

        <?php if ($pager->hasNext()): ?>
            <a href="<?= $pager->getNext() ?>" class="px-3 py-1 rounded bg-gray-200 hover:bg-gray-300">Next ›</a>
            <a href="<?= $pager->getLast() ?>" class="px-3 py-1 rounded bg-gray-200 hover:bg-gray-300">Last &raquo;</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>
