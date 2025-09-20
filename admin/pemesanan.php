<?php
require_once __DIR__ . '/_init.php';
// Pemesanan management

// Handle actions: create, update status or delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $csrf = $_POST['csrf_token'] ?? '';
    if (!validate_csrf($csrf)) {
        die('Invalid CSRF token');
    }
    if ($action === 'create') {
        $id_pelanggan = $_POST['id_pelanggan'] ?? 0;
        $id_mobil = $_POST['id_mobil'] ?? 0;
        $tanggal_mulai = $_POST['tanggal_mulai'] ?? null;
        $tanggal_selesai = $_POST['tanggal_selesai'] ?? null;
        $durasi_hari = $_POST['durasi_hari'] ?? 0;
        // compute total harga based on mobil harga_per_hari * durasi
        $total_harga = 0;
        try {
            $stmtPrice = $pdo->prepare('SELECT harga_per_hari FROM mobil WHERE id = ?');
            $stmtPrice->execute([$id_mobil]);
            $row = $stmtPrice->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                $harga = (float)$row['harga_per_hari'];
                $total_harga = $harga * (int)$durasi_hari;
            }
        } catch (PDOException $e) {
            $total_harga = $_POST['total_harga'] ?? 0;
        }
        $status = $_POST['status'] ?? 'incomplete';
        try {
            $pdo->beginTransaction();
            // If status is done, check stok and decrement
            if ($status === 'done') {
                $stmtStock = $pdo->prepare('SELECT stok FROM mobil WHERE id = ? FOR UPDATE');
                $stmtStock->execute([$id_mobil]);
                $rowStock = $stmtStock->fetch(PDO::FETCH_ASSOC);
                if (!$rowStock || $rowStock['stok'] <= 0) {
                    // Not enough stock, fallback to incomplete
                    $status = 'incomplete';
                } else {
                    $stmtDec = $pdo->prepare('UPDATE mobil SET stok = stok - 1 WHERE id = ?');
                    $stmtDec->execute([$id_mobil]);
                    // update mobil.status based on new stok
                    $stmtCheck = $pdo->prepare('SELECT stok FROM mobil WHERE id = ?');
                    $stmtCheck->execute([$id_mobil]);
                    $newStokRow = $stmtCheck->fetch(PDO::FETCH_ASSOC);
                    if ($newStokRow) {
                        $newStok = (int)$newStokRow['stok'];
                        $newStatus = $newStok > 0 ? 'tersedia' : 'tidak tersedia';
                        $stmtUpdStatus = $pdo->prepare('UPDATE mobil SET status = ? WHERE id = ?');
                        $stmtUpdStatus->execute([$newStatus, $id_mobil]);
                    }
                }
            }

            $stmt = $pdo->prepare('INSERT INTO pemesanan (id_pelanggan, id_mobil, tanggal_mulai, tanggal_selesai, durasi_hari, total_harga, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())');
            $stmt->execute([$id_pelanggan, $id_mobil, $tanggal_mulai, $tanggal_selesai, $durasi_hari, $total_harga, $status]);
                $pdo->commit();
                if (function_exists('set_flash')) set_flash('success', 'Pemesanan berhasil dibuat.');
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
        }
    header('Location: pemesanan.php');
        exit;
    } elseif ($action === 'update_status') {
        $id = $_POST['id'] ?? 0;
        $status = $_POST['status'] ?? 'incomplete';
        // Update stok logic: if switching to 'done' decrement stok; if switching from 'done' to 'incomplete' increment stok back
        try {
            $pdo->beginTransaction();
            // get current pemesanan status and id_mobil
            $stmtOld = $pdo->prepare('SELECT status, id_mobil FROM pemesanan WHERE id = ? FOR UPDATE');
            $stmtOld->execute([$id]);
            $old = $stmtOld->fetch(PDO::FETCH_ASSOC);
            $oldStatus = $old['status'] ?? null;
            $mobilId = $old['id_mobil'] ?? null;

            if ($oldStatus !== $status && $mobilId) {
                if ($status === 'done' && $oldStatus !== 'done') {
                    // decrement stok
                    $stmtUpd = $pdo->prepare('UPDATE mobil SET stok = stok - 1 WHERE id = ? AND stok > 0');
                    $stmtUpd->execute([$mobilId]);
                    // update mobil.status based on stok
                    $stmtCheck = $pdo->prepare('SELECT stok FROM mobil WHERE id = ?');
                    $stmtCheck->execute([$mobilId]);
                    $stokRow = $stmtCheck->fetch(PDO::FETCH_ASSOC);
                    if ($stokRow) {
                        $stokNow = (int)$stokRow['stok'];
                        $newStatus = $stokNow > 0 ? 'tersedia' : 'tidak tersedia';
                        $stmtSet = $pdo->prepare('UPDATE mobil SET status = ? WHERE id = ?');
                        $stmtSet->execute([$newStatus, $mobilId]);
                    }
                } elseif ($oldStatus === 'done' && $status !== 'done') {
                    // increment stok (rollback)
                    $stmtUpd = $pdo->prepare('UPDATE mobil SET stok = stok + 1 WHERE id = ?');
                    $stmtUpd->execute([$mobilId]);
                    // update mobil.status to tersedia
                    $stmtSet = $pdo->prepare('UPDATE mobil SET status = ? WHERE id = ?');
                    $stmtSet->execute(['tersedia', $mobilId]);
                }
            }

                    $stmt = $pdo->prepare('UPDATE pemesanan SET status = ? WHERE id = ?');
                    $stmt->execute([$status, $id]);
                    $pdo->commit();
                    if (function_exists('set_flash')) set_flash('success', 'Status pemesanan berhasil diperbarui.');
            } catch (PDOException $e) {
                if ($pdo->inTransaction()) $pdo->rollBack();
            }
            header('Location: pemesanan.php');
            exit;
        } elseif ($action === 'delete') {
            $id = $_POST['id'] ?? 0;
            // if this booking was 'done', increment stok back
            try {
                $stmtCheck = $pdo->prepare('SELECT status, id_mobil FROM pemesanan WHERE id = ?');
                $stmtCheck->execute([$id]);
                $r = $stmtCheck->fetch(PDO::FETCH_ASSOC);
                if ($r && $r['status'] === 'done' && $r['id_mobil']) {
                    $stmtInc = $pdo->prepare('UPDATE mobil SET stok = stok + 1 WHERE id = ?');
                    $stmtInc->execute([$r['id_mobil']]);
                    // set status to tersedia
                    $stmtSet = $pdo->prepare('UPDATE mobil SET status = ? WHERE id = ?');
                    $stmtSet->execute(['tersedia', $r['id_mobil']]);
                }
            } catch (PDOException $e) {
                // ignore
            }
                $stmt = $pdo->prepare('DELETE FROM pemesanan WHERE id = ?');
                $stmt->execute([$id]);
                if (function_exists('set_flash')) set_flash('success', 'Pemesanan berhasil dihapus.');
                header('Location: pemesanan.php');
            exit;
        }
    }

    // Fetch bookings with joins
    $bookings = [];
    try {
        $stmt = $pdo->query("SELECT p.*, pl.nama AS pelanggan_nama, m.nama AS mobil_nama FROM pemesanan p LEFT JOIN pelanggan pl ON p.id_pelanggan = pl.id LEFT JOIN mobil m ON p.id_mobil = m.id ORDER BY p.created_at DESC");
        $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $bookings = [];
    }
    // include shared header (must be after POST handling to allow header() redirects)
    require_once __DIR__ . '/_header.php';
    ?>
                <header class="content-header"><h1>Pemesanan</h1></header>
                <div class="content-section">

                    <div class="card form-section">
                        <div class="card-header">
                            <h3>Tambah Pemesanan Baru</h3>
                        </div>
                        <form method="POST" class="form" id="createBookingForm">
                            <input type="hidden" name="action" value="create">
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            <div class="form-grid">
                                <div class="form-group">
                                    <label>Pelanggan</label>
                                    <select name="id_pelanggan" required>
                                        <option value="">-- Pilih Pelanggan --</option>
                                        <?php
                                        $stmt = $pdo->query('SELECT id, nama FROM pelanggan ORDER BY nama');
                                        $pls = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                        foreach ($pls as $pl) {
                                            echo '<option value="' . $pl['id'] . '">' . htmlspecialchars($pl['nama']) . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Mobil</label>
                                    <select name="id_mobil" id="selectMobil" required>
                                        <option value="">-- Pilih Mobil --</option>
                                        <?php
                                        $stmt = $pdo->query('SELECT id, nama, harga_per_hari, stok FROM mobil WHERE stok > 0');
                                        $ms = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                        foreach ($ms as $m) {
                                            echo '<option value="' . $m['id'] . '" data-harga="' . $m['harga_per_hari'] . '">' . htmlspecialchars($m['nama']) . ' (Rp ' . number_format($m['harga_per_hari'],0,',','.') . ' /hari)</option>';
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Tanggal Mulai</label>
                                    <input type="date" name="tanggal_mulai" required>
                                </div>
                                <div class="form-group">
                                    <label>Tanggal Selesai</label>
                                    <input type="date" name="tanggal_selesai" required>
                                </div>

                                <div class="form-group">
                                    <label>Durasi (hari)</label>
                                    <input type="number" name="durasi_hari" id="durasiHari" min="1" value="1" required>
                                </div>
                                <div class="form-group">
                                    <label>Total Harga</label>
                                    <input type="number" name="total_harga" id="totalHarga" min="0" value="0" required readonly>
                                </div>
                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="status">
                                        <option value="incomplete">Incomplete</option>
                                        <option value="done">Done</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-actions">
                                <button class="btn btn-primary" type="submit">Simpan Pemesanan</button>
                            </div>
                        </form>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h3>Daftar Pemesanan</h3>
                        </div>
                        <div class="table-responsive">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Pelanggan</th>
                                        <th>Mobil</th>
                                        <th>Tanggal Mulai</th>
                                        <th>Tanggal Selesai</th>
                                        <th>Durasi (hari)</th>
                                        <th>Total Harga</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($bookings)): ?>
                                        <tr><td colspan="9" class="text-center">Tidak ada pemesanan</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($bookings as $b): ?>
                                        <tr>
                                            <td><?php echo $b['id']; ?></td>
                                            <td><?php echo htmlspecialchars($b['pelanggan_nama'] ?? ''); ?></td>
                                            <td><?php echo htmlspecialchars($b['mobil_nama'] ?? ''); ?></td>
                                            <td><?php echo htmlspecialchars($b['tanggal_mulai']); ?></td>
                                            <td><?php echo htmlspecialchars($b['tanggal_selesai']); ?></td>
                                            <td><?php echo htmlspecialchars($b['durasi_hari']); ?></td>
                                            <td>Rp <?php echo number_format($b['total_harga'],0,',','.'); ?></td>
                                            <td>
                                                <span class="status-badge status-<?php echo $b['status']; ?>"><?php echo ucfirst($b['status']); ?></span>
                                            </td>
                                            <td>
                                                <form method="POST" style="display:inline-block;">
                                                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                                    <input type="hidden" name="id" value="<?php echo $b['id']; ?>">
                                                    <input type="hidden" name="action" value="update_status">
                                                    <?php if ($b['status'] === 'incomplete'): ?>
                                                        <input type="hidden" name="status" value="done">
                                                        <button class="btn-icon btn-done" type="submit" aria-label="Tandai Done" title="Tandai Done">
                                                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                                <path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                            </svg>
                                                        </button>
                                                    <?php else: ?>
                                                        <input type="hidden" name="status" value="incomplete">
                                                        <button class="btn-icon btn-secondary" type="submit" aria-label="Set Incomplete" title="Set Incomplete">
                                                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                                <path d="M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                                <path d="M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                            </svg>
                                                        </button>
                                                    <?php endif; ?>
                                                </form>
                                                <form method="POST" style="display:inline-block;margin-left:6px;">
                                                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                                    <input type="hidden" name="id" value="<?php echo $b['id']; ?>">
                                                    <input type="hidden" name="action" value="delete">
                                                    <button class="btn-icon danger" type="submit" onclick="return confirm('Hapus pemesanan ini?')" aria-label="Hapus">
                                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                            <path d="M3 6h18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                            <path d="M8 6v12a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2V6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                            <path d="M10 11v6M14 11v6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </main>
        </div>
        <script>
            (function(){
                const mobilSelect = document.getElementById('selectMobil');
                const durasiInput = document.getElementById('durasiHari');
                const totalInput = document.getElementById('totalHarga');

                function calcTotal(){
                    const option = mobilSelect.options[mobilSelect.selectedIndex];
                    const harga = option ? parseFloat(option.getAttribute('data-harga') || 0) : 0;
                    const durasi = parseInt(durasiInput.value || 0);
                    if (!isNaN(harga) && !isNaN(durasi)) {
                        totalInput.value = Math.max(0, Math.round(harga * durasi));
                    }
                }

                if (mobilSelect && durasiInput && totalInput) {
                    mobilSelect.addEventListener('change', calcTotal);
                    durasiInput.addEventListener('input', calcTotal);
                    // initial calc
                    calcTotal();
                }
            })();
        </script>
    </body>
    </html>
