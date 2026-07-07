<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workspace System Settings</title>
    <style>
        /* Central architectural system token mappings mapped via dynamic variable controls */
        :root {
            --bg-gradient: radial-gradient(circle at center, #306f9f, #f0f7fc), linear-gradient(135deg, #063776, #eef3ff);
            --panel-bg: rgba(255, 255, 255, 0.25);
            --card-bg: rgba(255, 255, 255, 0.45);
            --text-main: #211f3d;
            --text-sub: #34495e;
            --border-color: rgba(255, 255, 255, 0.4);
            --sidebar-bg: rgba(255, 255, 255, 0.3);
            --sidebar-hover: rgba(255, 255, 255, 0.5);
        }

        [data-theme="dark"] {
            --bg-gradient: radial-gradient(circle at center, #1e272e, #0f141c), linear-gradient(135deg, #0b0f19, #161f30);
            --panel-bg: rgba(15, 22, 36, 0.45);
            --card-bg: rgba(255, 255, 255, 0.04);
            --text-main: #f1f2f6;
            --text-sub: #ced6e0;
            --border-color: rgba(255, 255, 255, 0.08);
            --sidebar-bg: rgba(15, 22, 36, 0.5);
            --sidebar-hover: rgba(255, 255, 255, 0.06);
        }

        * { box-sizing: border-box; font-family: "SF Pro Display", "Segoe UI", Inter, sans-serif; margin: 0; padding: 0; transition: background 0.3s cubic-bezier(0.4, 0, 0.2, 1), border-color 0.3s ease, color 0.2s ease; }
        
        body { 
            height: 100vh; 
            background: var(--bg-gradient); 
            color: var(--text-main); 
            display: flex; 
            overflow: hidden; 
        }
        
        .dashboard-layout { 
            display: flex; 
            width: 100vw; 
            height: 100vh; 
            overflow: hidden; 
        }
        
        .main-content-area { 
            flex: 1; 
            padding: 40px; 
            height: 100vh;
            overflow: hidden; 
            display: flex;
            flex-direction: column;
        }
        
        .premium-dashboard-panel { 
            background: var(--panel-bg); 
            backdrop-filter: blur(30px) saturate(170%); 
            border-radius: 32px; 
            padding: 40px; 
            box-shadow: 0 40px 80px rgba(0, 0, 0, 0.08), inset 0 1px 0 rgba(255, 255, 255, 0.2); 
            height: calc(100vh - 80px); 
            display: flex; 
            flex-direction: column; 
        }
        
        /* Expandable Theme-Aware Sidebar Frame */
        .jarvis-sidebar { 
            width: 80px; 
            height: 100vh;
            background: var(--sidebar-bg); 
            backdrop-filter: blur(25px); 
            border-right: 1px solid var(--border-color); 
            display: flex; 
            flex-direction: column; 
            justify-content: space-between; 
            padding: 24px 12px; 
            transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
            overflow: hidden; 
            z-index: 100; 
            flex-shrink: 0;
        }
        .jarvis-sidebar:hover { width: 260px; }
        .sidebar-brand { display: flex; align-items: center; gap: 16px; padding-left: 10px; margin-bottom: 40px; }
        .brand-img { width: 40px; height: 40px; object-fit: contain; }
        .brand-text { font-size: 1.3rem; font-weight: 700; white-space: nowrap; opacity: 0; transition: opacity 0.2s ease; }
        .jarvis-sidebar:hover .brand-text { opacity: 1; }
        
        .sidebar-menu { list-style: none; display: flex; flex-direction: column; gap: 12px; flex: 1; }
        .sidebar-menu li a, .logout-btn-nav { display: flex; align-items: center; gap: 20px; padding: 14px; border-radius: 16px; text-decoration: none; color: var(--text-sub); font-size: 0.95rem; font-weight: 500; transition: all 0.2s ease; white-space: nowrap; }
        .sidebar-menu li a .icon, .logout-btn-nav .icon { font-size: 1.4rem; display: inline-block; text-align: center; width: 30px; flex-shrink: 0; }
        .menu-text { opacity: 0; transition: opacity 0.2s ease; }
        .jarvis-sidebar:hover .menu-text { opacity: 1; }
        .sidebar-menu li a:hover { background: var(--sidebar-hover); transform: translateX(4px); }
        .sidebar-menu li a.active { background: linear-gradient(135deg, #4da3ff, #2c7be5); color: white; box-shadow: 0 8px 20px rgba(44, 123, 229, 0.3); }
        
        .sidebar-footer { margin-top: auto; }
        .logout-btn-nav { color: #d63031; background: rgba(214, 48, 49, 0.08); display: flex; }
        .logout-btn-nav:hover { background: #d63031 !important; color: white !important; }

        .app-header { text-align: left; margin-bottom: 30px; flex-shrink: 0; }
        .app-header h1 { font-size: 2.3rem; }
        .app-header p { color: var(--text-sub); font-size: 1.05rem; margin-top: 4px; }

        /* Scrolled Panel Box Core Area */
        .panel-content-scroll { flex: 1; overflow-y: auto; padding-right: 8px; }
        .panel-content-scroll::-webkit-scrollbar { width: 6px; }
        .panel-content-scroll::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.1); border-radius: 10px; }

        .settings-card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 24px; padding: 30px; margin-bottom: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.01); }
        .settings-card h2 { font-size: 1.25rem; color: #4da3ff; margin-bottom: 20px; font-weight: 600; }

        .setting-row { display: flex; align-items: center; justify-content: space-between; padding: 18px 0; border-bottom: 1px solid var(--border-color); }
        .setting-row:last-child { border-bottom: none; }
        .setting-info h3 { font-size: 1rem; font-weight: 600; margin-bottom: 4px; }
        .setting-info p { font-size: 0.88rem; color: var(--text-sub); }

        /* Industrial UI Toggle Elements */
        .switch { position: relative; display: inline-block; width: 50px; height: 28px; flex-shrink: 0; }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ced6e0; transition: .3s cubic-bezier(0.4, 0, 0.2, 1); border-radius: 34px; }
        .slider::before { position: absolute; content: ""; height: 22px; width: 22px; left: 3px; bottom: 3px; background-color: white; transition: .3s cubic-bezier(0.4, 0, 0.2, 1); border-radius: 50%; box-shadow: 0 2px 6px rgba(0,0,0,0.15); }
        input:checked + .slider { background: linear-gradient(135deg, #4da3ff, #2c7be5); }
        input:checked + .slider::before { transform: translateX(22px); }

        .select-input { padding: 12px 18px; border-radius: 14px; border: 1px solid var(--border-color); background: var(--panel-bg); color: var(--text-main); outline: none; font-size: 0.95rem; cursor: pointer; font-weight: 500; }

    </style>
</head>
<body>

  <div class="dashboard-layout">
    <?php include 'sidebar.php'; ?>

    <main class="main-content-area">
        <div class="premium-dashboard-panel">
            <div class="app-header" style="display: flex; justify-content: space-between; align-items: center; gap: 20px; flex-wrap: wrap;">
                <div>
                    <h1>System Preferences</h1>
                    <p>Configure global dark/light viewport structures, typography layers, and operational monitors</p>
                </div>
                <div>
                    <a href="logout.php" style="padding: 10px 18px; border-radius: 12px; font-weight: 600; text-decoration: none; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 6px; border: none; cursor: pointer; transition: all 0.2s ease; box-shadow: 0 4px 12px rgba(0,0,0,0.05); background: rgba(214, 48, 49, 0.1); color: #d63031; border: 1px solid rgba(214, 48, 49, 0.2);">🚪 Log Out</a>
                </div>
            </div>

            <div class="panel-content-scroll">
                
                <div class="settings-card">
                    <h2>Visual Aesthetics</h2>
                    <div class="setting-row">
                        <div class="setting-info">
                            <h3>Dark Theme Integration</h3>
                            <p>Invert structural workspace matrices into dark mode layers</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" id="themeToggle" onchange="toggleSystemTheme(this)">
                            <span class="slider"></span>
                        </label>
                    </div>
                    <div class="setting-row">
                        <div class="setting-info">
                            <h3>Interface Viewport Typography</h3>
                            <p>Adjust master viewport scale and character rendering values</p>
                        </div>
                        <select class="select-input">
                            <option>Default (SF Pro core scaling)</option>
                            <option>Compact Workspace</option>
                            <option>High-Contrast Magnified Deck</option>
                        </select>
                    </div>
                </div>

                <div class="settings-card">
                    <h2>System Event Notifications</h2>
                    <div class="setting-row">
                        <div class="setting-info">
                            <h3>Gateway Transaction Receipts</h3>
                            <p>Dispatch transactional database payload signatures directly to email</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span class="slider"></span>
                        </label>
                    </div>
                    <div class="setting-row">
                        <div class="setting-info">
                            <h3>Asynchronous Trace Diagnostics</h3>
                            <p>Track network pipeline logs directly on the background dashboard console</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox">
                            <span class="slider"></span>
                        </label>
                    </div>
                </div>

            </div>
        </div>
    </main>

  </div>

  <script>
    // Enforce persistence by tracking client theme profiles within LocalStorage
    document.addEventListener("DOMContentLoaded", () => {
        const activeTheme = localStorage.getItem("workspace-theme") || "light";
        if (activeTheme === "dark") {
            document.documentElement.setAttribute("data-theme", "dark");
            document.getElementById("themeToggle").checked = true;
        }
    });

    function toggleSystemTheme(checkbox) {
        if (checkbox.checked) {
            document.documentElement.setAttribute("data-theme", "dark");
            localStorage.setItem("workspace-theme", "dark");
        } else {
            document.documentElement.removeAttribute("data-theme");
            localStorage.setItem("workspace-theme", "light");
        }
    }
  </script>
</body>
</html>