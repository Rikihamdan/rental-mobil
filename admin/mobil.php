<?php
require_once __DIR__ . '/_init.php';
require_once __DIR__ . '/_header.php';

// Handle form submissions
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add' || $action === 'edit') {
        $nama = $_POST['nama'] ?? '';
        $jenis = $_POST['jenis'] ?? '';
        $harga_per_hari = $_POST['harga_per_hari'] ?? 0;
        $stok = $_POST['stok'] ?? 0;
        $deskripsi = $_POST['deskripsi'] ?? '';
        $fitur = $_POST['fitur'] ?? '';
        $status = $_POST['status'] ?? 'tersedia';
        
        if (empty($nama) || empty($jenis) || $harga_per_hari <= 0) {
            $message = 'Mohon lengkapi semua field yang wajib diisi!';
            $messageType = 'error';
        } else {
            try {
                // Handle file upload (gambar)
                $imagePath = '';
                if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
                    $uploadDir = __DIR__ . '/../assets/images/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }
                    $origName = $_FILES['gambar']['name'];
                    $ext = pathinfo($origName, PATHINFO_EXTENSION);
                    $safeName = preg_replace('/[^a-zA-Z0-9-_]/', '_', pathinfo($origName, PATHINFO_FILENAME));
                    $newName = time() . '_' . substr(md5($safeName), 0, 6) . '.' . $ext;
                    $dest = $uploadDir . $newName;
                    if (move_uploaded_file($_FILES['gambar']['tmp_name'], $dest)) {
                        $imagePath = 'assets/images/' . $newName;
                    }
                }

                if ($action === 'add') {
                    $stmt = $pdo->prepare("INSERT INTO mobil (nama, jenis, harga_per_hari, stok, deskripsi, fitur, status, gambar) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$nama, $jenis, $harga_per_hari, $stok, $deskripsi, $fitur, $status, $imagePath]);
                    $message = 'Mobil berhasil ditambahkan!';
                } else {
                    $id = $_POST['id'] ?? 0;
                    // if new image uploaded, delete old image file
                    if ($imagePath && $id) {
                        try {
                            $stmtOld = $pdo->prepare("SELECT gambar FROM mobil WHERE id = ?");
                            $stmtOld->execute([$id]);
                            $old = $stmtOld->fetch(PDO::FETCH_ASSOC);
                            if (!empty($old['gambar']) && strpos($old['gambar'], 'assets/images/') === 0) {
                                $oldPath = __DIR__ . '/../' . $old['gambar'];
                                if (file_exists($oldPath)) unlink($oldPath);
                            }
                        } catch (PDOException $e) {
                            // ignore
                        }
                        $stmt = $pdo->prepare("UPDATE mobil SET nama = ?, jenis = ?, harga_per_hari = ?, stok = ?, deskripsi = ?, fitur = ?, status = ?, gambar = ? WHERE id = ?");
                        $stmt->execute([$nama, $jenis, $harga_per_hari, $stok, $deskripsi, $fitur, $status, $imagePath, $id]);
                    } else {
                        $stmt = $pdo->prepare("UPDATE mobil SET nama = ?, jenis = ?, harga_per_hari = ?, stok = ?, deskripsi = ?, fitur = ?, status = ? WHERE id = ?");
                        $stmt->execute([$nama, $jenis, $harga_per_hari, $stok, $deskripsi, $fitur, $status, $id]);
                    }
                    $message = 'Mobil berhasil diperbarui!';
                }
                $messageType = 'success';
            } catch (PDOException $e) {
                $message = 'Terjadi kesalahan: ' . $e->getMessage();
                $messageType = 'error';
            }
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? 0;
        try {
            $stmt = $pdo->prepare("DELETE FROM mobil WHERE id = ?");
            $stmt->execute([$id]);
            $message = 'Mobil berhasil dihapus!';
            $messageType = 'success';
        } catch (PDOException $e) {
            $message = 'Terjadi kesalahan: ' . $e->getMessage();
            $messageType = 'error';
        }
    }
}

// Get cars data
$cars = [];
try {
    $stmt = $pdo->query("SELECT * FROM mobil ORDER BY created_at DESC");
    $cars = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $message = 'Gagal memuat data mobil: ' . $e->getMessage();
    $messageType = 'error';
}

// Get car for editing
$editCar = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    try {
        $stmt = $pdo->prepare("SELECT * FROM mobil WHERE id = ?");
        $stmt->execute([$id]);
        $editCar = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $message = 'Gagal memuat data mobil: ' . $e->getMessage();
        $messageType = 'error';
    }
}
?>
            <!-- Header -->
            <header class="content-header">
                <h1>Kelola Mobil</h1>
                <div class="header-actions">
                    <button class="btn btn-primary" onclick="showAddForm()">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Tambah Mobil
                    </button>
                </div>
            </header>

            <!-- Messages -->
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>">
                    <?php if ($messageType === 'success'): ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <?php else: ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12 9v4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><path d="M12 17h.01" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <?php endif; ?>
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <!-- Add/Edit Form -->
            <div class="form-section" id="carForm" style="display: none;">
                <div class="form-header">
                    <h2><?php echo $editCar ? 'Edit Mobil' : 'Tambah Mobil Baru'; ?></h2>
                    <button class="btn btn-secondary" onclick="hideForm()">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Tutup
                    </button>
                </div>
                
                <form method="POST" class="form" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="<?php echo $editCar ? 'edit' : 'add'; ?>">
                    <?php if ($editCar): ?>
                        <input type="hidden" name="id" value="<?php echo $editCar['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nama">Nama Mobil *</label>
                            <input type="text" id="nama" name="nama" required 
                                   value="<?php echo htmlspecialchars($editCar['nama'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="jenis">Jenis Mobil *</label>
                            <select id="jenis" name="jenis" required>
                                <option value="">Pilih Jenis</option>
                                <option value="mpv" <?php echo ($editCar['jenis'] ?? '') === 'mpv' ? 'selected' : ''; ?>>MPV</option>
                                <option value="sedan" <?php echo ($editCar['jenis'] ?? '') === 'sedan' ? 'selected' : ''; ?>>Sedan</option>
                                <option value="suv" <?php echo ($editCar['jenis'] ?? '') === 'suv' ? 'selected' : ''; ?>>SUV</option>
                                <option value="hatchback" <?php echo ($editCar['jenis'] ?? '') === 'hatchback' ? 'selected' : ''; ?>>Hatchback</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="harga_per_hari">Harga per Hari (Rp) *</label>
                            <input type="number" id="harga_per_hari" name="harga_per_hari" required 
                                   value="<?php echo $editCar['harga_per_hari'] ?? ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="stok">Stok</label>
                            <input type="number" id="stok" name="stok" min="0" 
                                   value="<?php echo $editCar['stok'] ?? '0'; ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="3"><?php echo htmlspecialchars($editCar['deskripsi'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="fitur">Fitur (pisahkan dengan koma)</label>
                        <input type="text" id="fitur" name="fitur" 
                               placeholder="AC, Power Steering, Audio System, 7 Kursi"
                               value="<?php echo htmlspecialchars($editCar['fitur'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="tersedia" <?php echo ($editCar['status'] ?? '') === 'tersedia' ? 'selected' : ''; ?>>Tersedia</option>
                            <option value="tidak_tersedia" <?php echo ($editCar['status'] ?? '') === 'tidak_tersedia' ? 'selected' : ''; ?>>Tidak Tersedia</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="gambar">Gambar Mobil</label>
                        <?php if (!empty($editCar['gambar'])): ?>
                            <div style="margin-bottom:8px;"><img src="../<?php echo htmlspecialchars($editCar['gambar']); ?>" alt="gambar" style="max-width:160px;border-radius:8px;border:1px solid #e5e7eb;"></div>
                        <?php endif; ?>
                        <input type="file" id="gambar" name="gambar" accept="image/*">
                        <small class="form-help">Kosongkan jika tidak ingin mengganti gambar.</small>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M19 21H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h3l2-2h4l2 2h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <?php echo $editCar ? 'Update' : 'Simpan'; ?>
                        </button>
                        <button type="button" class="btn btn-secondary" onclick="hideForm()">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Batal
                        </button>
                    </div>
                </form>
            </div>

            <!-- Cars List -->
            <div class="content-section">
                <div class="section-header">
                    <h2>Daftar Mobil</h2>
                    <div class="section-actions">
                        <input type="text" id="searchInput" placeholder="Cari mobil..." class="search-input">
                        <select id="filterSelect" class="filter-select">
                            <option value="">Semua Jenis</option>
                            <option value="mpv">MPV</option>
                            <option value="sedan">Sedan</option>
                            <option value="suv">SUV</option>
                            <option value="hatchback">Hatchback</option>
                        </select>
                    </div>
                </div>
                
                <div class="table-container">
                    <table class="data-table" id="carsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Jenis</th>
                                <th>Harga/Hari</th>
                                <th>Stok</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($cars)): ?>
                                <tr>
                                    <td colspan="7" class="text-center">Tidak ada data mobil</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($cars as $car): ?>
                                    <tr>
                                        <td><?php echo $car['id']; ?></td>
                                        <td><?php echo htmlspecialchars($car['nama']); ?></td>
                                        <td>
                                            <span class="type-badge type-<?php echo $car['jenis']; ?>">
                                                <?php echo strtoupper($car['jenis']); ?>
                                            </span>
                                        </td>
                                        <td>Rp <?php echo number_format($car['harga_per_hari'], 0, ',', '.'); ?></td>
                                        <td>
                                            <span class="stock-count <?php echo $car['stok'] > 0 ? 'available' : 'unavailable'; ?>">
                                                <?php echo $car['stok']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="status-badge status-<?php echo $car['status']; ?>">
                                                <?php echo ucfirst(str_replace('_', ' ', $car['status'])); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-icon" onclick="editCar(<?php echo $car['id']; ?>)" title="Edit" aria-label="Edit">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25z" stroke="currentColor" stroke-width="0" fill="currentColor"/><path d="M20.71 7.04a1 1 0 0 0 0-1.41l-2.34-2.34a1 1 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z" stroke="currentColor" stroke-width="0" fill="currentColor"/></svg>
                                                </button>
                                                <button class="btn-icon danger" onclick="deleteCar(<?php echo $car['id']; ?>, '<?php echo htmlspecialchars($car['nama']); ?>')" title="Hapus" aria-label="Hapus" style="margin-left:6px;">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M3 6h18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M8 6v12a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2V6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M10 11v6M14 11v6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal" id="deleteModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Konfirmasi Hapus</h3>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus mobil <strong id="deleteCarName"></strong>?</p>
                <p class="text-danger">Tindakan ini tidak dapat dibatalkan!</p>
            </div>
            <div class="modal-footer">
                <form method="POST" id="deleteForm">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" id="deleteCarId">
                    <button type="submit" class="btn btn-danger">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M3 6h18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M8 6v12a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2V6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M10 11v6M14 11v6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Hapus
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Batal
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="../assets/js/admin.js"></script>
    <script>
        // Show/hide form
        function showAddForm() {
            document.getElementById('carForm').style.display = 'block';
            document.getElementById('carForm').scrollIntoView({ behavior: 'smooth' });
        }
        
        function hideForm() {
            document.getElementById('carForm').style.display = 'none';
            // Reset form
            document.querySelector('.form').reset();
        }
        
        // Edit car
        function editCar(id) {
            window.location.href = 'mobil.php?edit=' + id;
        }
        
        // Delete car
        function deleteCar(id, name) {
            document.getElementById('deleteCarId').value = id;
            document.getElementById('deleteCarName').textContent = name;
            document.getElementById('deleteModal').style.display = 'flex';
        }
        
        // Close modal
        function closeModal() {
            document.getElementById('deleteModal').style.display = 'none';
        }
        
        // Search and filter
        document.getElementById('searchInput').addEventListener('input', filterTable);
        document.getElementById('filterSelect').addEventListener('change', filterTable);
        
        function filterTable() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const filterValue = document.getElementById('filterSelect').value.toLowerCase();
            const table = document.getElementById('carsTable');
            const rows = table.getElementsByTagName('tr');
            
            for (let i = 1; i < rows.length; i++) {
                const row = rows[i];
                const name = row.cells[1].textContent.toLowerCase();
                const type = row.cells[2].textContent.toLowerCase();
                
                const matchesSearch = name.includes(searchTerm);
                const matchesFilter = !filterValue || type.includes(filterValue);
                
                row.style.display = (matchesSearch && matchesFilter) ? '' : 'none';
            }
        }
        
        // Show form if editing
        <?php if ($editCar): ?>
            document.getElementById('carForm').style.display = 'block';
        <?php endif; ?>
    </script>
</body>
</html>