<?php
// Header / Sidebar partial for admin pages
// This file expects to be included after _init.php so $pdo and session are available
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Rental Mobil</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="admin-container">
        <aside class="sidebar">
                <div class="sidebar-header">
                <h2>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" style="vertical-align:middle;margin-right:6px;">
                        <path d="M3 13l1.5-4.5A3 3 0 0 1 7.4 7h9.2a3 3 0 0 1 2.9 1.5L22 13v6a1 1 0 0 1-1 1h-1a2 2 0 0 1-4 0H8a2 2 0 0 1-4 0H3a1 1 0 0 1-1-1v-6z" stroke="currentColor" stroke-width="0" fill="currentColor"/>
                    </svg>
                    Rental Admin
                </h2>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li class="<?php echo (basename($_SERVER['PHP_SELF']) === 'index.php') ? 'active' : ''; ?>">
                        <a href="index.php">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M12 3v3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M5 12h3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M12 21v-3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M19 12h-3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Dashboard
                        </a>
                    </li>
                    <li class="<?php echo (basename($_SERVER['PHP_SELF']) === 'mobil.php') ? 'active' : ''; ?>">
                        <a href="mobil.php">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M3 13l1.5-4.5A3 3 0 0 1 7.4 7h9.2a3 3 0 0 1 2.9 1.5L22 13v6a1 1 0 0 1-1 1h-1a2 2 0 0 1-4 0H8a2 2 0 0 1-4 0H3a1 1 0 0 1-1-1v-6z" stroke="currentColor" stroke-width="0" fill="currentColor"/>
                            </svg>
                            Kelola Mobil
                        </a>
                    </li>
                    <li class="<?php echo (basename($_SERVER['PHP_SELF']) === 'pemesanan.php') ? 'active' : ''; ?>">
                        <a href="pemesanan.php">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.5" fill="none"/>
                                <path d="M16 11l-3 3-2-2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Pemesanan
                        </a>
                    </li>
                    <li class="<?php echo (basename($_SERVER['PHP_SELF']) === 'pelanggan.php') ? 'active' : ''; ?>">
                        <a href="pelanggan.php">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="1.5" fill="none"/>
                            </svg>
                            Pelanggan
                        </a>
                    </li>
                    <li class="<?php echo (basename($_SERVER['PHP_SELF']) === 'chat_history.php') ? 'active' : ''; ?>">
                        <a href="chat_history.php">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" stroke="currentColor" stroke-width="1.2" fill="none"/>
                            </svg>
                            Riwayat Chat
                        </a>
                    </li>
                    <li class="<?php echo (basename($_SERVER['PHP_SELF']) === 'laporan.php') ? 'active' : ''; ?>">
                        <a href="laporan.php">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M3 3v18h18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M12 17V9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M18 17V5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Laporan
                        </a>
                    </li>
                </ul>
            </nav>
            <div class="sidebar-footer">
                <a href="logout.php" class="logout-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M16 17l5-5-5-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M21 12H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M9 19H7a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Logout
                </a>
            </div>
        </aside>

        <main class="main-content">

<!-- Toast container -->
<div class="toast-container" id="toastContainer" aria-live="polite" aria-atomic="true"></div>

<?php
// output flash payload for JS if available
if (function_exists('get_flash')) {
    $flash = get_flash();
    if ($flash) {
        $jsPayload = json_encode($flash, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP);
        echo "<script>window.__RM_FLASH = $jsPayload;</script>\n";
    }
}
?>

<script>
// improved toast helper: variants, dismiss, pause-on-hover
(function(){
    const DEFAULT_DURATION = 4500;
    function createToast(type, message) {
        const t = document.createElement('div');
        t.className = 'toast ' + (type || '');
        t.innerHTML = '<span class="icon">' + (type === 'success' ? '&#10003;' : '&#9888;') + '</span><div class="msg">' + message + '</div><button class="toast-close" aria-label="Tutup">&times;</button>';
        return t;
    }

    function showToast(type, message) {
        const container = document.getElementById('toastContainer');
        if (!container) return;
        const t = createToast(type, message);
        container.appendChild(t);
        // show
        requestAnimationFrame(() => t.classList.add('show'));

        let removed = false;
        let timeout = setTimeout(() => dismiss(), DEFAULT_DURATION);

        function dismiss() {
            if (removed) return;
            removed = true;
            t.classList.remove('show');
            setTimeout(()=>{ t.remove(); }, 300);
        }

        t.addEventListener('mouseenter', () => { clearTimeout(timeout); });
        t.addEventListener('mouseleave', () => { timeout = setTimeout(dismiss, 1800); });
        t.querySelector('.toast-close').addEventListener('click', dismiss);
    }

    if (window.__RM_FLASH) {
        showToast(window.__RM_FLASH.type, window.__RM_FLASH.message);
        delete window.__RM_FLASH;
    }
    window.RM_showToast = showToast;
})();
</script>
<?php // The including page should close the main/content and body/html tags ?>
