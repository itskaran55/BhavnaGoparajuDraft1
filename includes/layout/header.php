<header id="global-header" class="fixed top-0 inset-x-0 z-50 transition-all duration-500 font-['Poppins',_sans-serif] px-4 sm:px-6 md:px-8 pt-4">
    
    <div class="max-w-7xl mx-auto bg-[#111812]/50 backdrop-blur-xl border border-white/10 rounded-full px-6 md:px-10 py-4 transition-all duration-300 shadow-[0_20px_40px_-15px_rgba(0,0,0,0.3)]" id="header-inner">
        <div class="flex justify-between items-center">
            
            <a href="#" class="group flex flex-col tracking-[0.25em] text-white select-none relative z-50">
                <span class="text-xs font-semibold transition-colors duration-300 group-hover:text-[#E6C594]">BHAVANA GOPARAJU</span>
                <span class="text-[8px] opacity-40 uppercase tracking-[0.3em] mt-0.5 group-hover:opacity-70 transition-opacity duration-300">Strategy & Film</span>
            </a>
            
            <nav class="hidden lg:flex items-center space-x-10 text-[11px] uppercase tracking-[0.2em] font-medium text-white/70 relative z-50">
                <a href="#portfolio" class="nav-link hover:text-[#E6C594] transition-colors duration-300 relative py-1">
                    Portfolio
                    <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-px bg-[#E6C594] transition-all duration-300 link-underline"></span>
                </a>
                <a href="#work" class="nav-link hover:text-[#E6C594] transition-colors duration-300 relative py-1">
                    Work With Me
                    <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-px bg-[#E6C594] transition-all duration-300 link-underline"></span>
                </a>
                <a href="#writing" class="nav-link hover:text-[#E6C594] transition-colors duration-300 relative py-1">
                    Writing & Gallery
                    <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-px bg-[#E6C594] transition-all duration-300 link-underline"></span>
                </a>
                <a href="#mycelium-network" class="nav-link hover:text-[#E6C594] transition-colors duration-300 relative py-1">
                    The Map
                    <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-px bg-[#E6C594] transition-all duration-300 link-underline"></span>
                </a>
            </nav>

            <div class="hidden lg:block relative z-50">
                <a href="#contact" class="group relative inline-flex items-center justify-center border border-[#E6C594]/30 hover:border-[#E6C594] bg-white/[0.02] text-[#E6C594] hover:text-black px-5 py-2 text-[10px] font-semibold uppercase tracking-[0.2em] rounded-full transition-all duration-500 overflow-hidden">
                    <span class="absolute inset-0 w-full h-full bg-[#E6C594] -translate-x-full group-hover:translate-x-0 transition-transform duration-500 ease-out -z-10"></span>
                    Contact Desk
                    <i data-lucide="arrow-up-right" class="w-3.5 h-3.5 ml-1.5 transform group-hover:rotate-45 transition-transform duration-300"></i>
                </a>
            </div>

            <button id="mobile-menu-trigger" type="button" class="lg:hidden text-white/80 hover:text-[#E6C594] focus:outline-none transition-colors duration-300 relative z-50 p-2" aria-label="Toggle Menu">
                <div class="w-5 h-4 relative flex flex-col justify-between transform transition-all duration-300" id="hamburger-bars-container">
                    <span class="w-full h-px bg-current transform transition-all duration-300 origin-left" id="bar-top"></span>
                    <span class="w-3/4 h-px bg-current self-end transform transition-all duration-300" id="bar-mid"></span>
                    <span class="w-full h-px bg-current transform transition-all duration-300 origin-left" id="bar-bottom"></span>
                </div>
            </button>

        </div>
    </div>
</header>

<div id="mobile-drawer" class="fixed inset-0 bg-[#111812]/95 backdrop-blur-2xl z-40 opacity-0 pointer-events-none transition-opacity duration-500 ease-in-out lg:hidden flex flex-col justify-between p-8 pt-40">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(139,62,47,0.12),transparent_70%)] pointer-events-none"></div>

    <nav class="flex flex-col space-y-8 text-center relative z-10 max-w-sm mx-auto w-full">
        <span class="text-[9px] tracking-[0.4em] uppercase text-white/30 font-bold block border-b border-white/5 pb-3">Menu Navigation</span>
        <a href="#portfolio" class="mobile-drawer-link text-3xl font-light text-white/80 hover:text-[#E6C594] tracking-wide transition-colors duration-300">My Work</a>
        <a href="#work" class="mobile-drawer-link text-3xl font-light text-white/80 hover:text-[#E6C594] tracking-wide transition-colors duration-300">Work With Me</a>
        <a href="#writing" class="mobile-drawer-link text-3xl font-light text-white/80 hover:text-[#E6C594] tracking-wide transition-colors duration-300">Writing & Gallery</a>
        <a href="#mycelium-network" class="mobile-drawer-link text-3xl font-light text-white/80 hover:text-[#E6C594] tracking-wide transition-colors duration-300">The Map</a>
    </nav>

    <div class="space-y-6 relative z-10 max-w-sm mx-auto w-full pb-8">
        <a href="#contact" class="mobile-drawer-link w-full bg-[#E6C594] hover:bg-white text-black py-4 text-xs font-semibold uppercase tracking-widest text-center flex items-center justify-center gap-2 rounded-full transition-colors duration-300 shadow-md">
            Start Conversation
            <i data-lucide="message-square" class="w-4 h-4"></i>
        </a>
        <div class="text-center">
            <span class="text-[9px] tracking-widest text-white/20 uppercase font-mono">Bhavana Goparaju &copy; 2026</span>
        </div>
    </div>
</div>

<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    // --- LOGIC LOOP 1: Floating Capsule Shrink on Scroll Mechanics ---
    const headerElement = document.getElementById('global-header');
    const innerHeaderBox = document.getElementById('header-inner');
    let lastScrollCoordinate = 0;

    window.addEventListener('scroll', () => {
        const currentScrollCoordinate = window.scrollY;

        // Compress padding and borders softly upon downscroll actions
        if (currentScrollCoordinate > 40) {
            innerHeaderBox.classList.remove('py-4', 'bg-[#111812]/50');
            innerHeaderBox.classList.add('py-2.5', 'bg-[#111812]/85', 'shadow-2xl');
        } else {
            innerHeaderBox.classList.remove('py-2.5', 'bg-[#111812]/85', 'shadow-2xl');
            innerHeaderBox.classList.add('py-4', 'bg-[#111812]/50');
        }

        // Smart Reveal: Hides navbar on scroll down, pulls down cleanly on scroll up
        if (currentScrollCoordinate > 160 && currentScrollCoordinate > lastScrollCoordinate) {
            headerElement.classList.add('-translate-y-full');
        } else {
            headerElement.classList.remove('-translate-y-full');
        }
        lastScrollCoordinate = currentScrollCoordinate;
    });

    // --- LOGIC LOOP 2: Responsive Full-Curtain Overlay Controller ---
    const menuTrigger = document.getElementById('mobile-menu-trigger');
    const mobileDrawer = document.getElementById('mobile-drawer');
    const drawerLinks = document.querySelectorAll('.mobile-drawer-link');
    
    // Burger vectors segments
    const barTop = document.getElementById('bar-top');
    const barMid = document.getElementById('bar-mid');
    const barBottom = document.getElementById('bar-bottom');
    
    let isMenuDrawerOpen = false;

    function toggleMenuState() {
        isMenuDrawerOpen = !isMenuDrawerOpen;

        if (isMenuDrawerOpen) {
            // Unveil Full Screen Curtain Frame
            mobileDrawer.classList.remove('opacity-0', 'pointer-events-none');
            mobileDrawer.classList.add('opacity-100', 'pointer-events-auto');
            document.body.classList.add('overflow-hidden');
            
            // Transform hamburger icon bars into a clean modern vector 'X'
            barTop.classList.add('rotate-45', 'translate-x-[2px]', 'translate-y-[1px]');
            barMid.classList.add('opacity-0', 'scale-0');
            barBottom.classList.add('-rotate-45', 'translate-x-[2px]', '-translate-y-[1px]');
        } else {
            // Fade out the Full Curtain Layout Array cleanly
            mobileDrawer.classList.add('opacity-0', 'pointer-events-none');
            mobileDrawer.classList.remove('opacity-100', 'pointer-events-auto');
            document.body.classList.remove('overflow-hidden');
            
            // Revert modern close vector configuration straight back to initial states
            barTop.classList.remove('rotate-45', 'translate-x-[2px]', 'translate-y-[1px]');
            barMid.classList.remove('opacity-0', 'scale-0');
            barBottom.classList.remove('-rotate-45', 'translate-x-[2px]', '-translate-y-[1px]');
        }
    }

    menuTrigger.addEventListener('click', toggleMenuState);
    drawerLinks.forEach(link => link.addEventListener('click', () => {
        if (isMenuDrawerOpen) toggleMenuState();
    }));
</script>

<style>
    /* Premium Inline Underline Tracking Effect Configuration Hooks */
    .nav-link .link-underline {
        width: 0%;
    }
    .nav-link:hover .link-underline {
        width: 100%;
    }
    html {
        scroll-behavior: smooth;
        scroll-padding-top: 110px; /* Enhanced dynamic safety space for floating capsule headers */
    }
</style>