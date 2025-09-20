<?php
require_once __DIR__ . '/_init.php';
require_once __DIR__ . '/_header.php';
?>

            <header class="content-header"><h1>Laporan</h1></header>
            <div class="content-section">
                <?php
                // Total bookings done
                try {
                    $stmt = $pdo->query("SELECT COUNT(*) as total_done FROM pemesanan WHERE status = 'done'");
                    $totalDone = (int)$stmt->fetch(PDO::FETCH_ASSOC)['total_done'];

                    // Breakdown by mobil jenis (join pemesanan->mobil)
                    $stmt = $pdo->query("SELECT m.jenis, COUNT(*) as cnt FROM pemesanan p JOIN mobil m ON p.id_mobil = m.id WHERE p.status = 'done' GROUP BY m.jenis ORDER BY cnt DESC");
                    $breakdown = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    // Monthly bookings (last 12 months)
                    $stmt = $pdo->query("SELECT DATE_FORMAT(created_at, '%Y-%m') as ym, COUNT(*) as cnt FROM pemesanan WHERE status = 'done' GROUP BY ym ORDER BY ym DESC LIMIT 12");
                    $monthly = $stmt->fetchAll(PDO::FETCH_ASSOC);
                } catch (PDOException $e) {
                    $totalDone = 0;
                    $breakdown = [];
                    $monthly = [];
                }
                ?>

                <div class="report-cards">
                    <div class="report-card">
                        <h3>Total Pesanan</h3>
                        <p class="report-number"><?php echo $totalDone; ?></p>
                    </div>
                    <div class="report-card">
                        <h3>Jenis Mobil Terpesan</h3>
                        <ul>
                            <?php if (empty($breakdown)): ?>
                                <li>Tidak ada data</li>
                            <?php else: ?>
                                <?php foreach ($breakdown as $b): ?>
                                    <li><?php echo htmlspecialchars($b['jenis']); ?>: <?php echo $b['cnt']; ?></li>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>

                <div class="chart-section">
                    <h3>Grafik Pemesanan (per bulan)</h3>
                    <canvas id="bookingsChart" width="600" height="250"></canvas>
                </div>

                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                <script>
                    const monthlyData = <?php echo json_encode(array_reverse($monthly)); ?>;
                    const labels = monthlyData.map(r => r.ym);
                    const data = monthlyData.map(r => parseInt(r.cnt));

                    const ctx = document.getElementById('bookingsChart').getContext('2d');
                    new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Jumlah Pemesanan',
                                data: data,
                                borderColor: 'rgba(54, 162, 235, 1)',
                                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                                tension: 0.3
                            }]
                        },
                        options: {
                            scales: {
                                y: { beginAtZero: true }
                            }
                        }
                    });
                </script>
            </div>
        </main>
    </div>
    </body>
    </html>
