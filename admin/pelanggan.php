<?php
require_once __DIR__ . '/_init.php';
require_once __DIR__ . '/_header.php';
// Pelanggan management CRUD

// Handle form submissions
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add' || $action === 'edit') {
        $nama = $_POST['nama'] ?? '';
        $email = $_POST['email'] ?? '';
        $no_telepon = $_POST['no_telepon'] ?? '';
        $alamat = $_POST['alamat'] ?? '';
        if ($action === 'add') {
            $stmt = $pdo->prepare('INSERT INTO pelanggan (nama,email,no_telepon,alamat,created_at) VALUES (?, ?, ?, ?, NOW())');
            $stmt->execute([$nama, $email, $no_telepon, $alamat]);
            $message = 'Pelanggan berhasil ditambahkan.';
        } else {
            $id = $_POST['id'] ?? 0;
            $stmt = $pdo->prepare('UPDATE pelanggan SET nama = ?, email = ?, no_telepon = ?, alamat = ? WHERE id = ?');
            $stmt->execute([$nama, $email, $no_telepon, $alamat, $id]);
            $message = 'Pelanggan berhasil diperbarui.';
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? 0;
        $stmt = $pdo->prepare('DELETE FROM pelanggan WHERE id = ?');
        $stmt->execute([$id]);
        $message = 'Pelanggan berhasil dihapus.';
    }
}

// Fetch pelanggan list
$customers = [];
try {
    $stmt = $pdo->query('SELECT * FROM pelanggan ORDER BY created_at DESC');
    $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $customers = [];
}
?>
            <header class="content-header">
                <h1>Pelanggan</h1>
                <div class="header-actions">
                    <button class="btn btn-primary" onclick="document.getElementById('customerForm').style.display='block'">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Tambah Pelanggan
                    </button>
                </div>
            </header>

            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>

            <div id="customerForm" class="form-section" style="display:none;">
                <form method="POST" class="form">
                    <input type="hidden" name="action" value="add">
                    <div class="form-group"><label>Nama</label><input type="text" name="nama" required></div>
                    <div class="form-group"><label>Email</label><input type="email" name="email"></div>
                    <div class="form-group"><label>No Telepon</label><input type="text" name="no_telepon"></div>
                    <div class="form-group"><label>Alamat</label><textarea name="alamat"></textarea></div>
                    <div class="form-actions"><button class="btn btn-primary" type="submit">Simpan</button>
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('customerForm').style.display='none'">Batal</button></div>
                </form>
            </div>

            <div class="content-section">
                <div class="table-container">
                    <table class="data-table">
                        <thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>No Telepon</th><th>Alamat</th><th>Created At</th><th>Aksi</th></tr></thead>
                        <tbody>
                            <?php if (empty($customers)): ?>
                                <tr><td colspan="7" class="text-center">Tidak ada pelanggan</td></tr>
                            <?php else: ?>
                                <?php foreach ($customers as $c): ?>
                                    <tr>
                                        <td><?php echo $c['id']; ?></td>
                                        <td><?php echo htmlspecialchars($c['nama']); ?></td>
                                        <td><?php echo htmlspecialchars($c['email']); ?></td>
                                        <td><?php echo htmlspecialchars($c['no_telepon']); ?></td>
                                        <td><?php echo htmlspecialchars($c['alamat']); ?></td>
                                        <td><?php echo $c['created_at']; ?></td>
                                        <td>
                                            <button class="btn-icon" onclick="editCustomer(<?php echo $c['id']; ?>)" title="Edit" aria-label="Edit">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25z" stroke="currentColor" stroke-width="0" fill="currentColor"/><path d="M20.71 7.04a1 1 0 0 0 0-1.41l-2.34-2.34a1 1 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z" stroke="currentColor" stroke-width="0" fill="currentColor"/></svg>
                                            </button>
                                            <form method="POST" style="display:inline-block;margin-left:6px;" onsubmit="return confirm('Hapus pelanggan ini?')">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
                                                <button class="btn-icon danger" type="submit" title="Hapus" aria-label="Hapus">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M3 6h18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M8 6v12a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2V6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M10 11v6M14 11v6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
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

        </main>
    </div>

    <script>
        function editCustomer(id) {
            // Fetch customer data and fill form (simple approach: redirect to edit with GET param)
            window.location.href = 'pelanggan.php?edit=' + id;
        }

        // If edit param present, load edit form
        <?php if (isset($_GET['edit'])):
            $editId = (int)$_GET['edit'];
            $stmt = $pdo->prepare('SELECT * FROM pelanggan WHERE id = ?');
            $stmt->execute([$editId]);
            $e = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($e): ?>
                document.addEventListener('DOMContentLoaded', function(){
                    var form = document.getElementById('customerForm');
                    form.style.display = 'block';
                    form.querySelector('input[name=action]').value = 'edit';
                    var html = '';
                    // replace form content with populated fields
                    form.innerHTML = `
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="id" value="<?php echo $e['id']; ?>">
                        <div class="form-group"><label>Nama</label><input type="text" name="nama" value="<?php echo htmlspecialchars($e['nama']); ?>" required></div>
                        <div class="form-group"><label>Email</label><input type="email" name="email" value="<?php echo htmlspecialchars($e['email']); ?>"></div>
                        <div class="form-group"><label>No Telepon</label><input type="text" name="no_telepon" value="<?php echo htmlspecialchars($e['no_telepon']); ?>"></div>
                        <div class="form-group"><label>Alamat</label><textarea name="alamat"><?php echo htmlspecialchars($e['alamat']); ?></textarea></div>
                        <div class="form-actions"><button class="btn btn-primary" type="submit">Update</button>
                        <button type="button" class="btn btn-secondary" onclick="document.getElementById('customerForm').style.display='none'">Batal</button></div>
                    `;
                });
        <?php endif; endif; ?>
    </script>
</body>
</html>
