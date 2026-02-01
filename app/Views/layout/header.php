<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= esc($title ?? 'My Blog') ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

    <!-- Navbar (Fixed Top) -->
    <header class="bg-white shadow-sm fixed top-0 left-0 w-full z-50">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <a href="<?= base_url('/') ?>" class="text-2xl font-semibold text-blue-600">MyBlog</a>

            <nav class="space-x-4">
                <?php if (session()->get('isLoggedIn')): ?>
                    <div class="relative inline-block text-left">
                        <button type="button"
                            class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg"
                            id="userMenuButton"
                            onclick="toggleUserMenu()">
                            <i data-lucide="user" class="w-5 h-5"></i>
                            <span>Hi, <strong><?= esc(session()->get('username')) ?></strong></span>
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- Dropdown -->
                        <div id="userDropdown"
                            class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-100 z-50">
                            <div class="py-2">
                                <?php
                                $encrypter = \Config\Services::encrypter();
                                $encryptedId = bin2hex($encrypter->encrypt(session()->get('user_id')));
                                ?>

                                <?php if (session()->get('role') !== 'admin'): ?>
                                    <a href="<?= base_url('user/posts/' . bin2hex(service('encrypter')->encrypt(session()->get('user_id')))) ?>"
                                        class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                        <i data-lucide="file-text" class="inline w-4 h-4 mr-2"></i>
                                        My Posts
                                    </a>

                                    <hr class="my-1 border-gray-200">
                                <?php endif; ?>

                                <a href="<?= base_url('user/details/' . $encryptedId) ?>"
                                    class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                    <i data-lucide="user-circle" class="inline w-4 h-4 mr-2 text-blue-600"></i>
                                    User Details
                                </a>

                                <hr class="my-1 border-gray-200">

                                <a href="<?= base_url('logout') ?>"
                                    class="block px-4 py-2 text-red-600 hover:bg-gray-100"
                                    onclick="return confirmLogout(event)">
                                    <i data-lucide="log-out" class="inline w-4 h-4 mr-2"></i>
                                    Logout
                                </a>
                            </div>
                        </div>

                    </div>

                    <script>
                        function toggleUserMenu() {
                            const menu = document.getElementById('userDropdown');
                            menu.classList.toggle('hidden');
                        }

                        // Close dropdown when clicking outside
                        document.addEventListener('click', (e) => {
                            const button = document.getElementById('userMenuButton');
                            const menu = document.getElementById('userDropdown');
                            if (!button.contains(e.target) && !menu.contains(e.target)) {
                                menu.classList.add('hidden');
                            }
                        });
                    </script>
                <?php else: ?>
                    <a href="<?= base_url('login') ?>" class="text-blue-600 hover:underline">Login</a>
                    <a href="<?= base_url('register') ?>" class="text-blue-600 hover:underline">Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <!-- Main Content (Scrollable) -->
    <main class="flex-grow container mx-auto px-4 mt-24 mb-20 overflow-y-auto">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer (Fixed Bottom) -->
    <footer class="bg-gray-100 text-center py-3 text-sm text-gray-500 fixed bottom-0 left-0 w-full shadow-inner">
        &copy; <?= date('Y') ?> MyBlog
    </footer>

    <!-- Scripts -->
    <script>
        lucide.createIcons();

        // Custom logout confirmation
        function confirmLogout(event) {
            event.preventDefault();
            if (confirm("Are you sure you want to log out?")) {
                window.location.href = event.target.href;
            }
        }
    </script>
</body>

</html>