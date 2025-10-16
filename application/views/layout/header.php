<!-- HEADER -->
<header class="fixed top-0 left-0 z-50 w-full transition-all shadow-sm bg-white/90 backdrop-blur-sm">
    <div class="flex items-center justify-between px-6 py-4 mx-auto max-w-7xl">

        <!-- Logo -->
        <a href="<?= base_url('/'); ?>" class="flex items-center justify-center space-x-2">
            <img src="<?= base_url('assets/img/default.png'); ?>" alt="Logo SISTA" class="w-12 h-10">
            <span class="text-3xl font-semibold tracking-tight text-sky-700">SISTA</span>
        </a>

        <!-- Desktop Menu -->
        <nav class="items-center hidden space-x-8 font-medium text-gray-700 md:flex">
            <a href="<?= base_url('/'); ?>" class="nav-link">Beranda</a>
            <a href="<?= base_url(''); ?>#tentang" class="nav-link">Tentang</a>
            <a href="<?= base_url(''); ?>#fitur" class="nav-link">Fitur</a>
            <a href="<?= base_url(''); ?>#kontak" class="nav-link">Kontak</a>
            <a href="<?= base_url('auth/login'); ?>"
                class="ml-4 bg-sky-500 hover:bg-sky-600 text-white px-5 py-2.5 rounded-full shadow-sm hover:shadow-md transition-all duration-300">
                Masuk
            </a>
        </nav>

        <!-- Mobile Button -->
        <button id="menu-btn" class="md:hidden text-sky-700 focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden bg-white border-t border-gray-100 shadow-lg md:hidden animate-slide-down">
        <nav class="flex flex-col px-6 py-5 space-y-3 font-medium text-gray-700">
            <a href="<?= base_url('/'); ?>" class="mobile-link">Beranda</a>
            <a href="<?= base_url(''); ?>#tentang" class="mobile-link">Tentang</a>
            <a href="<?= base_url(''); ?>#fitur" class="mobile-link">Fitur</a>
            <a href="<?= base_url(''); ?>#kontak" class="mobile-link">Kontak</a>
            <a href="<?= base_url('auth/login'); ?>"
                class="bg-sky-500 hover:bg-sky-600 text-white text-center py-2.5 rounded-full shadow-md transition-all duration-300">
                Masuk
            </a>
        </nav>
    </div>
</header>

<style>
.nav-link {
    position: relative;
    transition: color 0.3s ease;
}

.nav-link::after {
    content: "";
    position: absolute;
    bottom: -4px;
    left: 0;
    width: 0%;
    height: 2px;
    background-color: #0ea5e9;
    transition: width 0.3s ease;
}

.nav-link:hover {
    color: #0ea5e9;
}

.nav-link:hover::after {
    width: 100%;
}

/* Mobile Links */
.mobile-link {
    padding: 0.5rem 0;
    transition: color 0.3s;
}

.mobile-link:hover {
    color: #0ea5e9;
}

/* Mobile slide animation */
@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-slide-down {
    animation: slideDown 0.3s ease-out;
}
</style>

<script>
const menuBtn = document.getElementById('menu-btn');
const mobileMenu = document.getElementById('mobile-menu');
let isOpen = false;

menuBtn.addEventListener('click', () => {
    isOpen = !isOpen;
    mobileMenu.classList.toggle('hidden');
    // Ubah ikon hamburger jadi X saat terbuka
    menuBtn.innerHTML = isOpen ?
        `<svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
         </svg>` :
        `<svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
         </svg>`;
});
</script>