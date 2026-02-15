<!-- Header -->
<header class="header">
    <div class="topbar">
        <div class="container">
            <div class="topbar-content">
                <div class="topbar-item">
                    <i class="fas fa-phone"></i>
                    <span>०२३२-२३४५६७८ / 0232-2345678</span>
                </div>
                <div class="topbar-item">
                    <i class="fas fa-envelope"></i>
                    <span>sarpanch@thikpurli.gov.in</span>
                </div>
                <div class="topbar-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>ठिकपुरली, राधानगरी, कोल्हापूर / Thikpurli, Radhanagri, Kolhapur</span>
                </div>
            </div>
        </div>
    </div>
    
    <nav class="navbar">
        <div class="container">
            <div class="navbar-content">
                <div class="logo">
                    <img src="https://cdn-icons-png.flaticon.com/512/2991/2991235.png" alt="Logo">
                    <div>
                        <div style="font-size: 1.5rem; line-height: 1;">ग्रामपंचायत</div>
                        <div style="font-size: 0.875rem; font-weight: 400;">ठिकपुरली, राधानगरी</div>
                    </div>
                </div>
                
                <button class="mobile-toggle" onclick="toggleMobileMenu()">
                    <i class="fas fa-bars"></i>
                </button>
                
                <ul class="nav-menu" id="navMenu">
                    <li class="mobile-close-wrapper">
                        <button class="mobile-close" onclick="toggleMobileMenu()" aria-label="Close menu">
                            <i class="fas fa-times"></i>
                        </button>
                    </li>
                    <li>
                        <a href="<?php echo SITE_URL; ?>" class="nav-link">
                            <span class="nav-link-text">
                                <span class="nav-mr">मुख्यपृष्ठ</span>
                                <span class="nav-en">Home</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo SITE_URL; ?>pages/about.php" class="nav-link">
                            <span class="nav-link-text">
                                <span class="nav-mr">माहिती</span>
                                <span class="nav-en">About</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo SITE_URL; ?>pages/schemes.php" class="nav-link">
                            <span class="nav-link-text">
                                <span class="nav-mr">योजना</span>
                                <span class="nav-en">Schemes</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo SITE_URL; ?>pages/complaints.php" class="nav-link">
                            <span class="nav-link-text">
                                <span class="nav-mr">तक्रार</span>
                                <span class="nav-en">Complaints</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo SITE_URL; ?>pages/notices.php" class="nav-link">
                            <span class="nav-link-text">
                                <span class="nav-mr">सूचना</span>
                                <span class="nav-en">Notices</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo SITE_URL; ?>pages/events.php" class="nav-link">
                            <span class="nav-link-text">
                                <span class="nav-mr">कार्यक्रम</span>
                                <span class="nav-en">Events</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo SITE_URL; ?>pages/gallery.php" class="nav-link">
                            <span class="nav-link-text">
                                <span class="nav-mr">गॅलरी</span>
                                <span class="nav-en">Gallery</span>
                            </span>
                        </a>
                    </li>
                    
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                            <li>
                                <a href="<?php echo SITE_URL; ?>admin/" class="btn btn-primary btn-sm">
                                    <span class="nav-mr">व्यवस्थापक</span>
                                    <span class="nav-en">Admin</span>
                                </a>
                            </li>
                        <?php else: ?>
                            <li>
                                <a href="<?php echo SITE_URL; ?>pages/dashboard.php" class="btn btn-primary btn-sm">
                                    <span class="nav-mr">डॅशबोर्ड</span>
                                    <span class="nav-en">Dashboard</span>
                                </a>
                            </li>
                        <?php endif; ?>
                        <li>
                            <a href="<?php echo SITE_URL; ?>pages/logout.php" class="btn btn-outline btn-sm">
                                <span class="nav-mr">बाहेर पडा</span>
                                <span class="nav-en">Logout</span>
                            </a>
                        </li>
                    <?php else: ?>
                        <li>
                            <a href="<?php echo SITE_URL; ?>pages/login.php" class="btn btn-primary btn-sm">
                                <span class="nav-mr">लॉगिन</span>
                                <span class="nav-en">Login</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo SITE_URL; ?>pages/register.php" class="btn btn-outline btn-sm">
                                <span class="nav-mr">नोंदणी</span>
                                <span class="nav-en">Register</span>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>

<style>
/* Enhanced Navbar Styles */
.nav-link {
    display: block;
    padding: 0.5rem 1rem;
    color: var(--text-primary);
    text-decoration: none;
    transition: var(--transition);
    border-radius: var(--radius-md);
}

.nav-link:hover {
    background: rgba(37, 99, 235, 0.05);
    color: var(--primary);
}

.nav-link-text {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.125rem;
    line-height: 1.2;
}

.nav-mr {
    font-size: 0.95rem;
    font-weight: 600;
}

.nav-en {
    font-size: 0.75rem;
    opacity: 0.7;
    font-weight: 400;
}

/* Button styles in navbar */
.nav-menu .btn {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.125rem;
    padding: 0.625rem 1.25rem;
    font-size: 0.875rem;
    line-height: 1.2;
}

.nav-menu .btn .nav-mr {
    font-size: 0.9rem;
    font-weight: 600;
}

.nav-menu .btn .nav-en {
    font-size: 0.7rem;
    opacity: 0.9;
}

/* Mobile close button - hidden by default */
.mobile-close-wrapper {
    display: none;
}

.mobile-close {
    background: none;
    border: none;
    font-size: 1.5rem;
    color: var(--text-primary);
    cursor: pointer;
    padding: 0.5rem;
    border-radius: var(--radius-md);
    transition: var(--transition);
}

.mobile-close:hover {
    background: rgba(239, 68, 68, 0.1);
    color: #ef4444;
}

/* Mobile responsive */
@media (max-width: 1023px) {
    .mobile-close-wrapper {
        display: flex;
        justify-content: flex-end;
        padding: 0.5rem;
        border-bottom: 1px solid #e2e8f0;
        margin-bottom: 0.5rem;
    }
    
    .nav-menu {
        position: fixed;
        top: var(--header-height, 140px);
        left: 0;
        right: 0;
        background: white;
        flex-direction: column;
        padding: 0;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        transform: translateY(-100%);
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        z-index: 999;
        max-height: calc(100vh - var(--header-height, 140px));
        overflow-y: auto;
    }
    
    .nav-menu.active {
        transform: translateY(0);
        opacity: 1;
        visibility: visible;
    }
    
    .nav-menu li {
        width: 100%;
        padding: 0 1rem;
    }
    
    .nav-menu li:not(.mobile-close-wrapper) {
        margin-bottom: 0.25rem;
    }
    
    .nav-link,
    .nav-menu .btn {
        width: 100%;
        padding: 0.875rem 1rem;
        justify-content: center;
    }
    
    .nav-link-text {
        flex-direction: row;
        gap: 0.5rem;
    }
    
    .nav-mr::after {
        content: ' / ';
        margin: 0 0.25rem;
    }
    
    .nav-en {
        font-size: 0.85rem;
    }
    
    .nav-menu .btn {
        flex-direction: row;
        gap: 0.5rem;
        margin-top: 0.5rem;
    }
    
    .nav-menu .btn .nav-mr {
        font-size: 0.95rem;
    }
    
    .nav-menu .btn .nav-en {
        font-size: 0.85rem;
    }
    
    .nav-menu .btn .nav-mr::after {
        content: ' / ';
        margin: 0 0.25rem;
    }
}

@media (max-width: 767px) {
    .topbar-item {
        font-size: 0.75rem;
    }
    
    .topbar-item:last-child {
        display: none;
    }
}
</style>

<script>
function toggleMobileMenu() {
    const navMenu = document.getElementById('navMenu');
    navMenu.classList.toggle('active');
}

// Close menu when clicking outside
document.addEventListener('click', function(event) {
    const navMenu = document.getElementById('navMenu');
    const mobileToggle = document.querySelector('.mobile-toggle');
    
    if (navMenu && mobileToggle) {
        if (!navMenu.contains(event.target) && !mobileToggle.contains(event.target)) {
            navMenu.classList.remove('active');
        }
    }
});
</script>
