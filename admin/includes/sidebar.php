<div class="sidebar">
    <div class="sidebar-header">
        <img src="https://cdn-icons-png.flaticon.com/512/2991/2991235.png" alt="Logo" style="width: 50px; height: 50px;">
        <div style="margin-left: 1rem;">
            <h2 style="font-size: 1.25rem; margin: 0;">Admin Panel</h2>
            <p style="font-size: 0.875rem; opacity: 0.8; margin: 0;">Grampanchayat Thikpurli</p>
        </div>
    </div>
    
    <nav class="sidebar-nav">
        <a href="index.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>
        
        <a href="manage_citizens.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'manage_citizens.php' ? 'active' : ''; ?>">
            <i class="fas fa-users"></i>
            <span>Manage Citizens</span>
        </a>
        
        <a href="manage_complaints.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'manage_complaints.php' ? 'active' : ''; ?>">
            <i class="fas fa-exclamation-circle"></i>
            <span>Manage Complaints</span>
        </a>
        
        <a href="manage_schemes.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'manage_schemes.php' ? 'active' : ''; ?>">
            <i class="fas fa-clipboard-list"></i>
            <span>Manage Schemes</span>
        </a>
        
        <a href="manage_applications.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'manage_applications.php' ? 'active' : ''; ?>">
            <i class="fas fa-file-alt"></i>
            <span>Scheme Applications</span>
        </a>
        
        <a href="manage_notices.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'manage_notices.php' ? 'active' : ''; ?>">
            <i class="fas fa-bullhorn"></i>
            <span>Manage Notices</span>
        </a>
        
        <a href="manage_events.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'manage_events.php' ? 'active' : ''; ?>">
            <i class="fas fa-calendar-alt"></i>
            <span>Manage Events</span>
        </a>
        
        <a href="manage_gallery.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'manage_gallery.php' ? 'active' : ''; ?>">
            <i class="fas fa-images"></i>
            <span>Manage Gallery</span>
        </a>
        
        <a href="../pages/logout.php" class="nav-item">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </nav>
</div>

<!-- Mobile Toggle Button -->
<button id="sidebarToggle" class="mobile-toggle">
    <i class="fas fa-bars"></i>
</button>

<!-- Backdrop for mobile -->
<div id="sidebarBackdrop" class="sidebar-backdrop"></div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.querySelector('.sidebar');
    const toggle = document.getElementById('sidebarToggle');
    const backdrop = document.getElementById('sidebarBackdrop');
    
    // Toggle sidebar
    toggle.addEventListener('click', function() {
        sidebar.classList.toggle('active');
        backdrop.classList.toggle('active');
    });
    
    // Close sidebar when clicking backdrop
    backdrop.addEventListener('click', function() {
        sidebar.classList.remove('active');
        backdrop.classList.remove('active');
    });
    
    // Close sidebar when clicking a link (on mobile)
    const navLinks = document.querySelectorAll('.nav-item');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                sidebar.classList.remove('active');
                backdrop.classList.remove('active');
            }
        });
    });
});
</script>

<style>
/* Base Styles */
.sidebar {
    width: 260px;
    height: 100vh;
    background: #1e293b; /* Fallback */
    background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
    position: fixed;
    left: 0;
    top: 0;
    color: white;
    overflow-y: auto;
    z-index: 1000;
    transition: transform 0.3s ease;
    box-shadow: 4px 0 10px rgba(0,0,0,0.1);
}

.sidebar-header {
    padding: 1.5rem;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    display: flex;
    align-items: center;
    background: rgba(0,0,0,0.2); /* Darker header */
}

.sidebar-nav {
    padding: 1rem 0;
}

.nav-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem 1.5rem;
    color: rgba(255,255,255,0.7);
    text-decoration: none;
    transition: all 0.3s ease;
    border-left: 3px solid transparent;
}

.nav-item:hover {
    background: rgba(255,255,255,0.1);
    color: white;
}

.nav-item.active {
    background: linear-gradient(90deg, rgba(37, 99, 235, 0.3) 0%, transparent 100%);
    border-left-color: #2563eb;
    color: white;
}

.nav-item i {
    width: 20px;
    font-size: 1.25rem;
    text-align: center;
}

/* Layout Content Margin */
.main-content {
    margin-left: 260px;
    min-height: 100vh;
    background: #f1f5f9;
    transition: margin-left 0.3s ease;
}

.top-bar {
    background: white;
    padding: 1rem 2rem;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: flex-end; /* Push user info to right */
    align-items: center;
    position: sticky;
    top: 0;
    z-index: 900;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.user-info {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.content-wrapper {
    padding: 2rem;
}

/* Mobile Toggle Button */
.mobile-toggle {
    display: none;
    position: fixed;
    top: 1rem;
    left: 1rem;
    z-index: 1100;
    background: #2563eb;
    color: white;
    border: none;
    border-radius: 0.5rem;
    width: 40px;
    height: 40px;
    font-size: 1.25rem;
    cursor: pointer;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    align-items: center;
    justify-content: center;
}

/* Sidebar Backdrop */
.sidebar-backdrop {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 999;
    opacity: 0;
    transition: opacity 0.3s ease;
}

/* Mobile Responsive Styles */
@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
    }
    
    .sidebar.active {
        transform: translateX(0);
    }
    
    .main-content {
        margin-left: 0;
        padding-top: 4rem; /* Space for toggle button */
    }
    
    .mobile-toggle {
        display: flex; /* Show toggle */
    }
    
    .sidebar-backdrop {
        display: block; /* Create element but hidden opacity */
        pointer-events: none;
    }
    
    .sidebar-backdrop.active {
        opacity: 1;
        pointer-events: auto;
    }
    
    .top-bar {
        padding: 1rem;
        justify-content: flex-end;
    }
    
    .top-bar h1 {
        display: none; /* Hide page title in top bar on mobile if needed, or adjust size */
    }
}
</style>
