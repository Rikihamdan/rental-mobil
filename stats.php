<?php
// Statistik Website Rental Mobil
require_once 'config.php';

try {
    $pdo = getDbConnection();
    
    // Get statistics
    $stats = [];
    
    // Total cars
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM mobil");
    $stats['total_cars'] = $stmt->fetch()['total'];
    
    // Available cars
    $stmt = $pdo->query("SELECT COUNT(*) as available FROM mobil WHERE status = 'tersedia' AND stok > 0");
    $stats['available_cars'] = $stmt->fetch()['available'];
    
    // Total bookings
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM pemesanan");
    $stats['total_bookings'] = $stmt->fetch()['total'];
    
    // Pending bookings
    $stmt = $pdo->query("SELECT COUNT(*) as pending FROM pemesanan WHERE status = 'pending'");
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
        LIMIT 10
    ");
    $recent_bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Car types distribution
    $stmt = $pdo->query("
        SELECT jenis, COUNT(*) as count 
        FROM mobil 
        GROUP BY jenis 
        ORDER BY count DESC
    ");
    $car_types = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Monthly bookings
    $stmt = $pdo->query("
        SELECT 
            DATE_FORMAT(created_at, '%Y-%m') as month,
            COUNT(*) as count
        FROM pemesanan 
        WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
        GROUP BY month 
        ORDER BY month
    ");
    $monthly_bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    $error = 'Database error: ' . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistik Website - Rental Mobil</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8fafc;
            color: #334155;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .header {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .header h1 {
            font-size: 2.5rem;
            color: #1e293b;
            margin-bottom: 1rem;
        }
        
        .header p {
            color: #6b7280;
            font-size: 1.1rem;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }
        
        .stat-card {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            text-align: center;
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin: 0 auto 1rem;
        }
        
        .stat-icon.cars { background: #2563eb; }
        .stat-icon.available { background: #10b981; }
        .stat-icon.bookings { background: #f59e0b; }
        .stat-icon.customers { background: #8b5cf6; }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #6b7280;
            font-size: 1rem;
        }
        
        .charts-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .chart-card {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .chart-card h3 {
            margin-bottom: 1.5rem;
            color: #1e293b;
            font-size: 1.25rem;
        }
        
        .chart-container {
            position: relative;
            height: 300px;
        }
        
        .recent-bookings {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .recent-bookings h3 {
            margin-bottom: 1.5rem;
            color: #1e293b;
            font-size: 1.25rem;
        }
        
        .booking-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .booking-item:last-child {
            border-bottom: none;
        }
        
        .booking-info h4 {
            color: #1e293b;
            margin-bottom: 0.25rem;
        }
        
        .booking-info p {
            color: #6b7280;
            font-size: 0.875rem;
        }
        
        .booking-status {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }
        
        .status-dikonfirmasi {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .status-selesai {
            background: #d1fae5;
            color: #065f46;
        }
        
        .status-dibatalkan {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .actions {
            text-align: center;
            margin-top: 3rem;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 1rem 2rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: #2563eb;
            color: white;
        }
        
        .btn-primary:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: #6b7280;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #4b5563;
        }
        
        @media (max-width: 768px) {
            .charts-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-chart-bar"></i> Statistik Website</h1>
            <p>Data dan analisis performa website rental mobil</p>
        </div>
        
        <?php if (isset($error)): ?>
            <div style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 2rem;">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon cars">
                    <i class="fas fa-car"></i>
                </div>
                <div class="stat-number"><?php echo $stats['total_cars']; ?></div>
                <div class="stat-label">Total Mobil</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon available">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-number"><?php echo $stats['available_cars']; ?></div>
                <div class="stat-label">Mobil Tersedia</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon bookings">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-number"><?php echo $stats['total_bookings']; ?></div>
                <div class="stat-label">Total Pemesanan</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon customers">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number"><?php echo $stats['total_customers']; ?></div>
                <div class="stat-label">Total Pelanggan</div>
            </div>
        </div>
        
        <!-- Charts -->
        <div class="charts-grid">
            <div class="chart-card">
                <h3>Distribusi Jenis Mobil</h3>
                <div class="chart-container">
                    <canvas id="carTypesChart"></canvas>
                </div>
            </div>
            
            <div class="chart-card">
                <h3>Pemesanan Bulanan</h3>
                <div class="chart-container">
                    <canvas id="monthlyBookingsChart"></canvas>
                </div>
            </div>
        </div>
        
        <!-- Recent Bookings -->
        <div class="recent-bookings">
            <h3>Pemesanan Terbaru</h3>
            <?php if (empty($recent_bookings)): ?>
                <p style="text-align: center; color: #6b7280; padding: 2rem;">Tidak ada pemesanan terbaru</p>
            <?php else: ?>
                <?php foreach ($recent_bookings as $booking): ?>
                    <div class="booking-item">
                        <div class="booking-info">
                            <h4><?php echo htmlspecialchars($booking['customer_name']); ?></h4>
                            <p><?php echo htmlspecialchars($booking['car_name']); ?> - <?php echo date('d/m/Y', strtotime($booking['tanggal_mulai'])); ?></p>
                        </div>
                        <div class="booking-status status-<?php echo $booking['status']; ?>">
                            <?php echo ucfirst($booking['status']); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <!-- Actions -->
        <div class="actions">
            <a href="index.html" class="btn btn-primary">
                <i class="fas fa-home"></i>
                Kembali ke Website
            </a>
            <a href="admin/" class="btn btn-secondary">
                <i class="fas fa-cog"></i>
                Admin Panel
            </a>
        </div>
    </div>
    
    <script>
        // Car Types Chart
        const carTypesData = <?php echo json_encode($car_types); ?>;
        const carTypesCtx = document.getElementById('carTypesChart').getContext('2d');
        new Chart(carTypesCtx, {
            type: 'doughnut',
            data: {
                labels: carTypesData.map(item => item.jenis.toUpperCase()),
                datasets: [{
                    data: carTypesData.map(item => item.count),
                    backgroundColor: [
                        '#2563eb',
                        '#10b981',
                        '#f59e0b',
                        '#8b5cf6',
                        '#ef4444',
                        '#06b6d4'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
        
        // Monthly Bookings Chart
        const monthlyData = <?php echo json_encode($monthly_bookings); ?>;
        const monthlyCtx = document.getElementById('monthlyBookingsChart').getContext('2d');
        new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: monthlyData.map(item => item.month),
                datasets: [{
                    label: 'Pemesanan',
                    data: monthlyData.map(item => item.count),
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>