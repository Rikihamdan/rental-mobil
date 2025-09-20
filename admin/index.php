<?php
require_once __DIR__ . '/_init.php';
require_once __DIR__ . '/_header.php';

// Get statistics
$stats = [];
try {
    // Total cars
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM mobil");
    $stats['total_cars'] = $stmt->fetch()['total'];
    
    // Available cars
    $stmt = $pdo->query("SELECT COUNT(*) as available FROM mobil WHERE status = 'tersedia' AND stok > 0");
    $stats['available_cars'] = $stmt->fetch()['available'];
    
    // Total bookings (only 'done')
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM pemesanan WHERE status = 'done'");
    $stats['total_bookings'] = $stmt->fetch()['total'];
    
    // Pending bookings (those 'incomplete')
    $stmt = $pdo->query("SELECT COUNT(*) as pending FROM pemesanan WHERE status = 'incomplete'");
    $stats['pending_bookings'] = $stmt->fetch()['pending'];
    
    // Total customers
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM pelanggan");
    $stats['total_customers'] = $stmt->fetch()['total'];
    
    // Recent bookings
    $stmt = $pdo->query("
        SELECT p.*, pl.nama as customer_name, m.nama as car_name 
        FROM pemesanan p 
        JOIN pelanggan pl ON p.id_pelanggan = pl.id 
        JOIN mobil m ON p.id_mobil = m.id 
        ORDER BY p.created_at DESC 
        LIMIT 5
    ");
    $recent_bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    $stats = [
        'total_cars' => 0,
        'available_cars' => 0,
        'total_bookings' => 0,
        'pending_bookings' => 0,
        'total_customers' => 0
    ];
    $recent_bookings = [];
}
?>
            <!-- Header -->
            <header class="content-header">
                <h1>Dashboard</h1>
                <div class="header-actions">
                    <span class="welcome-text">Selamat datang, Admin!</span>
                    <div class="notifications">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge"><?php echo $stats['pending_bookings']; ?></span>
                    </div>
                </div>
            </header>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M3 13l1.5-4.5A3 3 0 0 1 7.4 7h9.2a3 3 0 0 1 2.9 1.5L22 13v6a1 1 0 0 1-1 1h-1a2 2 0 0 1-4 0H8a2 2 0 0 1-4 0H3a1 1 0 0 1-1-1v-6z" stroke="currentColor" stroke-width="0" fill="currentColor"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $stats['total_cars']; ?></h3>
                        <p>Total Mobil</p>
                    </div>
                </div>
                
                <!-- 'Mobil Tersedia' card removed as requested -->
                
                <div class="stat-card">
                    <div class="stat-icon bookings">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.2" fill="none"/>
                            <path d="M16 11l-3 3-2-2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $stats['total_bookings']; ?></h3>
                        <p>Total Pemesanan</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon pending">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5" fill="none"/>
                            <path d="M12 7v6l4 2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $stats['pending_bookings']; ?></h3>
                        <p>Menunggu Konfirmasi</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon customers">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="1.5" fill="none"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $stats['total_customers']; ?></h3>
                        <p>Total Pelanggan</p>
                    </div>
                </div>
            </div>

            <!-- Recent Bookings -->
            <div class="content-section">
                <div class="section-header">
                    <h2>Pemesanan Terbaru</h2>
                    <a href="pemesanan.php" class="btn-icon-label" title="Lihat Semua Pemesanan">
                        <i class="fas fa-list"></i>
                        <span>Lihat Semua</span>
                    </a>
                </div>
                
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pelanggan</th>
                                <th>Mobil</th>
                                <th>Tanggal</th>
                                <th>Durasi</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recent_bookings)): ?>
                                <tr>
                                    <td colspan="8" class="text-center">Tidak ada pemesanan terbaru</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recent_bookings as $booking): ?>
                                    <tr>
                                        <td>#<?php echo $booking['id']; ?></td>
                                        <td><?php echo htmlspecialchars($booking['customer_name']); ?></td>
                                        <td><?php echo htmlspecialchars($booking['car_name']); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($booking['tanggal_mulai'])); ?></td>
                                        <td><?php echo $booking['durasi_hari']; ?> hari</td>
                                        <td>Rp <?php echo number_format($booking['total_harga'], 0, ',', '.'); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $booking['status']; ?>">
                                                <?php echo ucfirst($booking['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-icon" onclick="viewBooking(<?php echo $booking['id']; ?>)" title="Lihat" aria-label="Lihat">
                                                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                        <path d="M2.5 12s3.5-7.5 9.5-7.5S21.5 12 21.5 12s-3.5 7.5-9.5 7.5S2.5 12 2.5 12z" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <circle cx="12" cy="12" r="2.5" fill="currentColor"/>
                                                    </svg>
                                                </button>
                                                <?php if ($booking['status'] === 'incomplete' || $booking['status'] === 'pending'): ?>
                                                    <button class="btn-icon success" onclick="confirmBooking(<?php echo $booking['id']; ?>)" title="Konfirmasi" aria-label="Konfirmasi" style="margin-left:6px;">
                                                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                            <path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                        </svg>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="content-section">
                <div class="section-header">
                    <h2>Aksi Cepat</h2>
                </div>
                
                <div class="quick-actions">
                    <a href="mobil.php?action=add" class="quick-action-btn btn-icon-label">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <span>Tambah Mobil</span>
                    </a>
                    
                    <a href="pemesanan.php?status=pending" class="quick-action-btn btn-icon-label">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.6" fill="none"/><path d="M12 7v6l4 2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <span>Konfirmasi Pemesanan</span>
                    </a>
                    
                    <a href="laporan.php" class="quick-action-btn btn-icon-label">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M3 3v18h18" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/><path d="M12 17V9" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><path d="M18 17V5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <span>Lihat Laporan</span>
                    </a>
                    
                    <a href="../index.html" class="quick-action-btn btn-icon-label" target="_blank">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/><path d="M15 3h6v6" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/><path d="M10 14L21 3" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <span>Lihat Website</span>
                    </a>
                </div>
            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script src="../assets/js/admin.js"></script>
</body>
</html>