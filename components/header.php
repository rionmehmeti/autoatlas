<style>
    .header-premium {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 9999;
        background: linear-gradient(135deg, rgba(10, 10, 10, 0.98) 0%, rgba(0, 0, 0, 0.95) 100%);
        backdrop-filter: blur(20px);
        border-bottom: 1px solid rgba(212, 175, 55, 0.15);
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.5);
        transition: all 0.3s ease;
    }

    .header-premium.scrolled {
        background: linear-gradient(135deg, rgba(10, 10, 10, 0.99) 0%, rgba(0, 0, 0, 0.98) 100%);
        border-bottom-color: rgba(212, 175, 55, 0.3);
        box-shadow: 0 8px 40px rgba(0, 0, 0, 0.7);
    }

    .header-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 1rem 1.5rem;
    }

    .header-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .logo-link {
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
    }

    .logo-link:hover {
        transform: scale(1.05);
    }

    .logo-img {
        height: 3.5rem;
        width: auto;
        filter: drop-shadow(0 0 10px rgba(212, 175, 55, 0.3));
    }

    /* Desktop Navigation */
    .nav-desktop {
        display: none;
        align-items: center;
        gap: 2.5rem;
    }

    @media (min-width: 1024px) {
        .nav-desktop {
            display: flex;
        }
    }

    .nav-link {
        position: relative;
        font-weight: 600;
        font-size: 0.9rem;
        letter-spacing: 0.05em;
        color: #fff;
        text-decoration: none;
        transition: all 0.3s ease;
        padding: 0.5rem 0;
    }

    .nav-link::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0;
        height: 2px;
        background: linear-gradient(90deg, #d4af37, #f6e2b3);
        transition: width 0.3s ease;
    }

    .nav-link:hover {
        color: #d4af37;
    }

    .nav-link:hover::after {
        width: 100%;
    }

    /* Dropdown */
    .nav-dropdown {
        position: relative;
    }

    .dropdown-trigger {
        display: flex;
        align-items: center;
        gap: 0.375rem;
        font-weight: 600;
        font-size: 0.9rem;
        letter-spacing: 0.05em;
        color: #fff;
        background: none;
        border: none;
        cursor: pointer;
        padding: 0.5rem 0;
        transition: all 0.3s ease;
    }

    .dropdown-trigger:hover {
        color: #d4af37;
    }

    .dropdown-icon {
        width: 16px;
        height: 16px;
        transition: transform 0.3s ease;
    }

    .nav-dropdown:hover .dropdown-icon {
        transform: rotate(180deg);
    }

    .dropdown-menu {
        position: absolute;
        top: calc(100% + 1rem);
        left: 0;
        min-width: 200px;
        background: linear-gradient(135deg, rgba(26, 26, 26, 0.98) 0%, rgba(13, 13, 13, 0.98) 100%);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(212, 175, 55, 0.2);
        border-radius: 16px;
        padding: 0.75rem;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-10px);
        transition: all 0.3s ease;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.8);
    }

    .nav-dropdown:hover .dropdown-menu {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .dropdown-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 1rem;
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 500;
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .dropdown-item:hover {
        background: rgba(212, 175, 55, 0.1);
        color: #d4af37;
        transform: translateX(5px);
    }

    .dropdown-item svg {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
    }

    /* Mobile Menu Button */
    .mobile-menu-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        background: rgba(212, 175, 55, 0.1);
        border: 1.5px solid rgba(212, 175, 55, 0.3);
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .mobile-menu-btn:hover {
        background: rgba(212, 175, 55, 0.2);
        border-color: #d4af37;
    }

    @media (min-width: 1024px) {
        .mobile-menu-btn {
            display: none;
        }
    }

    .hamburger-icon,
    .close-icon {
        width: 24px;
        height: 24px;
        color: #d4af37;
    }

    .close-icon {
        display: none;
    }

    .mobile-menu-btn.active .hamburger-icon {
        display: none;
    }

    .mobile-menu-btn.active .close-icon {
        display: block;
    }

    /* Mobile Menu */
    .mobile-menu {
        position: fixed;
        top: 88px;
        left: 0;
        right: 0;
        background: linear-gradient(135deg, rgba(10, 10, 10, 0.98) 0%, rgba(0, 0, 0, 0.95) 100%);
        backdrop-filter: blur(20px);
        border-top: 1px solid rgba(212, 175, 55, 0.2);
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.4s ease;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.8);
    }

    .mobile-menu.active {
        max-height: calc(100vh - 88px);
        overflow-y: auto;
    }

    .mobile-menu-content {
        padding: 1.5rem;
    }

    .mobile-nav-link {
        display: block;
        padding: 1rem;
        color: #fff;
        text-decoration: none;
        font-weight: 600;
        font-size: 1rem;
        letter-spacing: 0.05em;
        border-radius: 12px;
        transition: all 0.3s ease;
        margin-bottom: 0.5rem;
    }

    .mobile-nav-link:hover {
        background: rgba(212, 175, 55, 0.1);
        color: #d4af37;
        transform: translateX(5px);
    }

    .mobile-dropdown {
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid rgba(212, 175, 55, 0.2);
    }

    .mobile-dropdown-title {
        font-weight: 700;
        font-size: 1rem;
        color: #d4af37;
        margin-bottom: 1rem;
        letter-spacing: 0.05em;
    }

    .mobile-dropdown-items {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .mobile-dropdown-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.875rem 1rem;
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 500;
        background: rgba(212, 175, 55, 0.05);
        border: 1px solid rgba(212, 175, 55, 0.15);
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .mobile-dropdown-item:hover {
        background: rgba(212, 175, 55, 0.1);
        border-color: rgba(212, 175, 55, 0.3);
        color: #d4af37;
        transform: translateX(5px);
    }

    .mobile-dropdown-item svg {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
    }

    /* Scrollbar for mobile menu */
    .mobile-menu::-webkit-scrollbar {
        width: 6px;
    }

    .mobile-menu::-webkit-scrollbar-track {
        background: rgba(0, 0, 0, 0.2);
    }

    .mobile-menu::-webkit-scrollbar-thumb {
        background: rgba(212, 175, 55, 0.3);
        border-radius: 3px;
    }

    .mobile-menu::-webkit-scrollbar-thumb:hover {
        background: rgba(212, 175, 55, 0.5);
    }
</style>

<header class="header-premium" id="header">
    <nav class="header-container">
        <div class="header-content">
            <!-- Logo -->
            <a href="/" class="logo-link">
                <img src="./assets/images/logo.png" alt="Auto Atlas Logo" class="logo-img">
            </a>

            <!-- Desktop Navigation -->
            <div class="nav-desktop">
                <a href="index.php" class="nav-link">BALLINA</a>
                <a href="index.php#rrethNesh" class="nav-link">RRETH NESH</a>
                
                <!-- Dropdown -->
                <div class="nav-dropdown">
                    <button class="dropdown-trigger">
                        KONTAKTI
                        <svg class="dropdown-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="dropdown-menu">
                        <a href="https://wa.me/38348702207" target="_blank" class="dropdown-item">
                            <svg fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893-.001-3.189-1.248-6.189-3.515-8.452"/>
                            </svg>
                            WhatsApp
                        </a>
                        <a href="https://www.facebook.com/autoatlas.ks/" target="_blank" class="dropdown-item">
                            <svg fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                            Facebook
                        </a>
                        <a href="https://www.instagram.com/autoatlas.ks" target="_blank" class="dropdown-item">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <rect width="20" height="20" x="2" y="2" rx="5" ry="5"/>
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                                <line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>
                            </svg>
                            Instagram
                        </a>
                    </div>
                </div>
            </div>

            <!-- Mobile Menu Button -->
            <button class="mobile-menu-btn" id="mobileMenuBtn">
                <svg class="hamburger-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <line x1="3" x2="21" y1="6" y2="6"/>
                    <line x1="3" x2="21" y1="12" y2="12"/>
                    <line x1="3" x2="21" y1="18" y2="18"/>
                </svg>
                <svg class="close-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path d="M18 6 6 18"/>
                    <path d="m6 6 12 12"/>
                </svg>
            </button>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobileMenu">
        <div class="mobile-menu-content">
            <a href="index.php" class="mobile-nav-link">BALLINA</a>
            <a href="index.php#rrethNesh" class="mobile-nav-link">RRETH NESH</a>
            
            <div class="mobile-dropdown">
                <div class="mobile-dropdown-title">KONTAKTI</div>
                <div class="mobile-dropdown-items">
                    <a href="https://wa.me/38348702207" target="_blank" class="mobile-dropdown-item">
                        <svg fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893-.001-3.189-1.248-6.189-3.515-8.452"/>
                        </svg>
                        WhatsApp
                    </a>
                    <a href="https://www.facebook.com/autoatlas.ks/" target="_blank" class="mobile-dropdown-item">
                        <svg fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                        Facebook
                    </a>
                    <a href="https://www.instagram.com/autoatlas.ks" target="_blank" class="mobile-dropdown-item">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <rect width="20" height="20" x="2" y="2" rx="5" ry="5"/>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                            <line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>
                        </svg>
                        Instagram
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<script>
// Mobile menu toggle
const mobileMenuBtn = document.getElementById('mobileMenuBtn');
const mobileMenu = document.getElementById('mobileMenu');

mobileMenuBtn.addEventListener('click', () => {
    mobileMenuBtn.classList.toggle('active');
    mobileMenu.classList.toggle('active');
    document.body.style.overflow = mobileMenu.classList.contains('active') ? 'hidden' : '';
});

// Close mobile menu when clicking on a link
const mobileLinks = document.querySelectorAll('.mobile-nav-link, .mobile-dropdown-item');
mobileLinks.forEach(link => {
    link.addEventListener('click', () => {
        mobileMenuBtn.classList.remove('active');
        mobileMenu.classList.remove('active');
        document.body.style.overflow = '';
    });
});

// Header scroll effect
let lastScroll = 0;
const header = document.getElementById('header');

window.addEventListener('scroll', () => {
    const currentScroll = window.pageYOffset;
    
    if (currentScroll > 50) {
        header.classList.add('scrolled');
    } else {
        header.classList.remove('scrolled');
    }
    
    lastScroll = currentScroll;
});
</script>