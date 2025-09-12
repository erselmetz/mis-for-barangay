<div>
    <!-- Simplicity is the essence of happiness. - Cedric Bledsoe -->
    <button x-data="themeToggle()" x-init="init()" @click="toggle()"
        class="p-2 rounded-lg border dark:border-gray-600 border-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
        <span x-show="isDark" class="text-yellow-400">🌙</span>
        <span x-show="!isDark" class="text-gray-800">☀️</span>
    </button>
    <script>
        function themeToggle() {
            return {
                isDark: false,
                init() {
                    if (localStorage.theme === 'dark' ||
                        (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                        this.isDark = true
                        document.documentElement.classList.add('dark')
                    } else {
                        this.isDark = false
                        document.documentElement.classList.remove('dark')
                    }
                },
                toggle() {
                    this.isDark = !this.isDark
                    if (this.isDark) {
                        document.documentElement.classList.add('dark')
                        localStorage.theme = 'dark'
                    } else {
                        document.documentElement.classList.remove('dark')
                        localStorage.theme = 'light'
                    }
                }
            }
        }
    </script>
</div>