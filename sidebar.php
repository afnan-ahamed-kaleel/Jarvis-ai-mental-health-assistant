<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<link rel="stylesheet" href="css/responsive.css">
<style>
    :root, [data-theme="light"] {
      --sys-bg-gradient: radial-gradient(circle at center, #306f9f, #f0f7fc), linear-gradient(135deg, #063776, #eef3ff);
      --sys-panel-bg: rgba(255, 255, 255, 0.25);
      --sys-card-bg: rgba(255, 255, 255, 0.45);
      --sys-sidebar-bg: rgba(255, 255, 255, 0.3);
      --sys-text-primary: #211f3d;
      --sys-text-secondary: #4a5568;
      --sys-border-alpha: rgba(255, 255, 255, 0.4);
      --sys-input-bg: rgba(255, 255, 255, 0.65);
    }

    [data-theme="dark"] {
      --sys-bg-gradient: radial-gradient(circle at center, #111a2e, #070d19), linear-gradient(135deg, #030914, #0d1527);
      --sys-panel-bg: rgba(13, 22, 38, 0.45);
      --sys-card-bg: rgba(22, 33, 54, 0.5);
      --sys-sidebar-bg: rgba(13, 22, 38, 0.5);
      --sys-text-primary: #f0f4f8;
      --sys-text-secondary: #a0aec0;
      --sys-border-alpha: rgba(255, 255, 255, 0.08);
      --sys-input-bg: rgba(15, 23, 42, 0.6);
    }

    body, .premium-dashboard-panel, .dashboard-card, .jarvis-sidebar, #chatBox, .form-field-input, input, select, textarea {
      transition: background 0.4s cubic-bezier(0.25, 1, 0.5, 1), 
                  background-color 0.4s cubic-bezier(0.25, 1, 0.5, 1), 
                  border-color 0.4s cubic-bezier(0.25, 1, 0.5, 1), 
                  color 0.4s cubic-bezier(0.25, 1, 0.5, 1),
                  box-shadow 0.4s cubic-bezier(0.25, 1, 0.5, 1) !important;
    }

    body { 
      background: var(--sys-bg-gradient) !important; 
      color: var(--sys-text-primary) !important; 
    }
    .premium-dashboard-panel { 
      background: var(--sys-panel-bg) !important; 
      border-color: var(--sys-border-alpha) !important;
    }
    .dashboard-card { 
      background: var(--sys-card-bg) !important; 
      border-color: var(--sys-border-alpha) !important;
    }
    .jarvis-sidebar { 
      background: var(--sys-sidebar-bg) !important; 
      border-right: 1px solid var(--sys-border-alpha) !important;
    }

    .theme-switch-wrapper {
      display: flex;
      align-items: center;
      justify-content: flex-start;
      padding: 0 14px;
      margin-bottom: 24px;
      gap: 16px;
      height: 34px;
      overflow: hidden;
      flex-shrink: 0;
    }

    .premium-theme-pill {
      position: relative;
      width: 52px;
      height: 28px;
      background: rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 100px;
      cursor: pointer;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      flex-shrink: 0;
    }
    [data-theme="dark"] .premium-theme-pill {
      background: #2c7be5;
      border-color: rgba(44, 123, 229, 0.4);
    }

    .theme-knob-core {
      position: absolute;
      top: 2px;
      left: 2px;
      width: 22px;
      height: 22px;
      background: #ffffff;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.75rem;
      box-shadow: 0 2px 6px rgba(0,0,0,0.15);
      transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    [data-theme="dark"] .theme-knob-core {
      transform: translateX(24px);
      background: #111a2e;
    }

    .theme-label-text {
      font-size: 0.88rem;
      font-weight: 600;
      color: var(--sys-text-secondary);
      white-space: nowrap;
      opacity: 0;
      transition: opacity 0.2s ease;
    }
    .jarvis-sidebar:hover .theme-label-text {
      opacity: 1;
    }

  .jarvis-sidebar {
    background: var(--sidebar-bg, rgba(255, 255, 255, 0.3)) !important;
    border-right: 1px solid var(--border-color, rgba(255, 255, 255, 0.4)) !important;
    transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1), background 0.3s ease, border-color 0.3s ease !important;
  }

  .brand-text {
    color: var(--text-main, #211f3d) !important;
    transition: color 0.3s ease !important;
  }

  .sidebar-menu li a {
    color: var(--text-sub, #34495e) !important;
    transition: all 0.2s ease, color 0.3s ease !important;
  }

  .sidebar-menu li a:hover {
    background: var(--sidebar-hover, rgba(255, 255, 255, 0.5)) !important;
  }

  [data-theme="dark"] .jarvis-sidebar {
    background: rgba(15, 22, 36, 0.5) !important;
    border-right: 1px solid rgba(255, 255, 255, 0.08) !important;
  }

  [data-theme="dark"] .brand-text {
    color: #f1f2f6 !important; 
  }

  [data-theme="dark"] .sidebar-menu li a {
    color: #ced6e0 !important; 
  }

  [data-theme="dark"] .sidebar-menu li a:hover {
    background: rgba(255, 255, 255, 0.06) !important;
    color: #f1f2f6 !important;
  }

  .sidebar-menu li a.active {
    background: linear-gradient(135deg, #4da3ff, #2c7be5) !important;
    color: white !important;
  }
</style>

<script>
    const systemThemeEngine = {
      storageKey: "jarvis_sys_theme",

      init() {
        const cachedTheme = localStorage.getItem(this.storageKey) || "light";
        
        document.documentElement.setAttribute("data-theme", cachedTheme);
        
        window.addEventListener("DOMContentLoaded", () => {
          this.syncUIElements(cachedTheme);
        });
      },

      toggleTheme() {
        const currentTheme = document.documentElement.getAttribute("data-theme") || "light";
        const targetTheme = currentTheme === "light" ? "dark" : "light";
        
        document.documentElement.setAttribute("data-theme", targetTheme);
        localStorage.setItem(this.storageKey, targetTheme);
        
        this.syncUIElements(targetTheme);
      },

      syncUIElements(theme) {
        const knob = document.getElementById("themeKnob");
        const label = document.getElementById("themeLabel");
        
        if (!knob || !label) return;

        if (theme === "dark") {
          knob.textContent = "🌙";
          label.textContent = "Dark Mode";
        } else {
          knob.textContent = "☀️";
          label.textContent = "Light Mode";
        }
      }
    };

    function toggleMobileSidebar() {
      const sidebar = document.querySelector('.jarvis-sidebar');
      const btn = document.getElementById('mobileNavToggle');
      sidebar.classList.toggle('mobile-open');
      if (sidebar.classList.contains('mobile-open')) {
        btn.style.transform = 'rotate(180deg)';
      } else {
        btn.style.transform = 'rotate(0deg)';
      }
    }

    systemThemeEngine.init();
</script>

<button class="mobile-nav-toggle" id="mobileNavToggle" onclick="toggleMobileSidebar()" title="Toggle Sidebar">➔</button>
<nav class="jarvis-sidebar">
    <div>
        <div class="sidebar-brand">
            <img src="pic&animations/JARVIS-LOGOfull.jpg" alt="Jarvis Logo" class="brand-img">
            <span class="brand-text">Jarvis AI</span>
                    <div class="theme-switch-wrapper">
            <div class="premium-theme-pill" id="themeTogglePill" onclick="systemThemeEngine.toggleTheme()" title="Switch Workspace Theme">
                <div class="theme-knob-core" id="themeKnob">☀️</div>
            </div>
        </div>
        </div>



        <ul class="sidebar-menu">
            <li>
                <a href="jarvis.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'jarvis.php' ? 'active' : ''; ?>">
                    <span class="icon">🏠</span>
                    <span class="menu-text">Dashboard</span>
                </a>
            </td>
            <li>
                <a href="chatbot.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'chatbot.php' ? 'active' : ''; ?>">
                    <span class="icon">💬</span>
                    <span class="menu-text">AI Chatbot</span>
                </a>
            </td>
            <li>
                <a href="wellness.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'wellness.php' ? 'active' : ''; ?>">
                    <span class="icon">🌿</span>
                    <span class="menu-text">Wellness Hub</span>
                </a>
            </td>
            <li>
                <a href="resources.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'resources.php' ? 'active' : ''; ?>">
                    <span class="icon">📚</span>
                    <span class="menu-text">Resources</span>
                </a>
            </td>
            <li>
                <a href="emergency.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'emergency.php' ? 'active' : ''; ?>">
                    <span class="icon">🚨</span>
                    <span class="menu-text">SOS Support</span>
                </a>
            </td>
            <li>
                <a href="profile.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>">
                    <span class="icon">👤</span>
                    <span class="menu-text">My Profile</span>
                </a>
            </td>
            <li>
                <a href="settings.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>">
                    <span class="icon">⚙️</span>
                    <span class="menu-text">Settings</span>
                </a>
            </td>
            <li>
                <a href="about.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>">
                    <span class="icon">ℹ️</span>
                    <span class="menu-text">About Us</span>
                </a>
            </td>
        </ul>
    </div>

    <div class="sidebar-footer">
        <a href="logout.php" class="logout-btn-nav">
            <span class="icon">🚪</span>
            <span class="menu-text">Log Out</span>
        </a>
    </div>
</nav>

