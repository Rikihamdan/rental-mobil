<?php
// Installer untuk Website Rental Mobil
session_start();

$step = $_GET['step'] ?? 1;
$error = '';
$success = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($step == 2) {
        // Database setup
        $host = $_POST['db_host'] ?? 'localhost';
        $name = $_POST['db_name'] ?? 'rental_mobil';
        $user = $_POST['db_user'] ?? 'root';
        $pass = $_POST['db_pass'] ?? '';
        
        try {
            $pdo = new PDO("mysql:host=$host;charset=utf8", $user, $pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Create database
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$name`");
            $pdo->exec("USE `$name`");
            
            // Read and execute SQL file
            $sql = file_get_contents('database/rental_mobil.sql');
            $pdo->exec($sql);
            
            // Save config
            $config = "<?php\n";
            $config .= "define('DB_HOST', '$host');\n";
            $config .= "define('DB_NAME', '$name');\n";
            $config .= "define('DB_USER', '$user');\n";
            $config .= "define('DB_PASS', '$pass');\n";
            $config .= "?>";
            
            file_put_contents('config/database.php', $config);
            
            $success = 'Database berhasil dibuat!';
            $step = 3;
        } catch (PDOException $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    } elseif ($step == 3) {
        // Admin setup
        $username = $_POST['admin_username'] ?? 'admin';
        $password = $_POST['admin_password'] ?? 'admin123';
        $email = $_POST['admin_email'] ?? 'admin@rentalmobil.com';
        
        try {
            $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Insert admin user
            $stmt = $pdo->prepare("INSERT INTO users (username, password, email, role, created_at) VALUES (?, ?, ?, 'admin', NOW())");
            $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT), $email]);
            
            $success = 'Admin user berhasil dibuat!';
            $step = 4;
        } catch (PDOException $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installer - Rental Mobil</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        
        .installer-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 100%;
            overflow: hidden;
        }
        
        .installer-header {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        .installer-header h1 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
        
        .installer-header p {
            opacity: 0.9;
        }
        
        .installer-content {
            padding: 2rem;
        }
        
        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 2rem;
        }
        
        .step {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 0.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .step.active {
            background: #2563eb;
            color: white;
        }
        
        .step.completed {
            background: #10b981;
            color: white;
        }
        
        .step.pending {
            background: #e5e7eb;
            color: #6b7280;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #374151;
        }
        
        .form-group input {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #2563eb;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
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
        
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }
        
        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
        }
        
        .requirements {
            background: #f8fafc;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }
        
        .requirements h3 {
            margin-bottom: 1rem;
            color: #1e293b;
        }
        
        .requirements ul {
            list-style: none;
        }
        
        .requirements li {
            padding: 0.5rem 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .requirements li i {
            color: #10b981;
        }
        
        .requirements li.unavailable i {
            color: #ef4444;
        }
        
        .success-message {
            text-align: center;
            padding: 2rem;
        }
        
        .success-message i {
            font-size: 4rem;
            color: #10b981;
            margin-bottom: 1rem;
        }
        
        .success-message h2 {
            margin-bottom: 1rem;
            color: #1e293b;
        }
        
        .success-message p {
            color: #6b7280;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <div class="installer-container">
        <div class="installer-header">
            <h1><i class="fas fa-car"></i> Rental Mobil</h1>
            <p>Installer Website</p>
        </div>
        
        <div class="installer-content">
            <!-- Step Indicator -->
            <div class="step-indicator">
                <div class="step <?php echo $step >= 1 ? ($step > 1 ? 'completed' : 'active') : 'pending'; ?>">1</div>
                <div class="step <?php echo $step >= 2 ? ($step > 2 ? 'completed' : 'active') : 'pending'; ?>">2</div>
                <div class="step <?php echo $step >= 3 ? ($step > 3 ? 'completed' : 'active') : 'pending'; ?>">3</div>
                <div class="step <?php echo $step >= 4 ? 'completed' : 'pending'; ?>">4</div>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($step == 1): ?>
                <!-- Step 1: Requirements Check -->
                <h2>Persyaratan Sistem</h2>
                <div class="requirements">
                    <h3>Server Requirements:</h3>
                    <ul>
                        <li class="<?php echo version_compare(PHP_VERSION, '7.4.0', '>=') ? '' : 'unavailable'; ?>">
                            <i class="fas fa-<?php echo version_compare(PHP_VERSION, '7.4.0', '>=') ? 'check' : 'times'; ?>"></i>
                            PHP 7.4+ (Current: <?php echo PHP_VERSION; ?>)
                        </li>
                        <li class="<?php echo extension_loaded('pdo_mysql') ? '' : 'unavailable'; ?>">
                            <i class="fas fa-<?php echo extension_loaded('pdo_mysql') ? 'check' : 'times'; ?>"></i>
                            PDO MySQL Extension
                        </li>
                        <li class="<?php echo extension_loaded('json') ? '' : 'unavailable'; ?>">
                            <i class="fas fa-<?php echo extension_loaded('json') ? 'check' : 'times'; ?>"></i>
                            JSON Extension
                        </li>
                        <li class="<?php echo is_writable('.') ? '' : 'unavailable'; ?>">
                            <i class="fas fa-<?php echo is_writable('.') ? 'check' : 'times'; ?>"></i>
                            Write Permissions
                        </li>
                    </ul>
                </div>
                
                <div class="form-actions">
                    <a href="?step=2" class="btn btn-primary">
                        <i class="fas fa-arrow-right"></i>
                        Lanjutkan
                    </a>
                </div>
                
            <?php elseif ($step == 2): ?>
                <!-- Step 2: Database Setup -->
                <h2>Konfigurasi Database</h2>
                <form method="POST">
                    <div class="form-group">
                        <label for="db_host">Database Host</label>
                        <input type="text" id="db_host" name="db_host" value="localhost" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="db_name">Database Name</label>
                        <input type="text" id="db_name" name="db_name" value="rental_mobil" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="db_user">Database Username</label>
                        <input type="text" id="db_user" name="db_user" value="root" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="db_pass">Database Password</label>
                        <input type="password" id="db_pass" name="db_pass">
                    </div>
                    
                    <div class="form-actions">
                        <a href="?step=1" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i>
                            Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-database"></i>
                            Buat Database
                        </button>
                    </div>
                </form>
                
            <?php elseif ($step == 3): ?>
                <!-- Step 3: Admin Setup -->
                <h2>Setup Admin User</h2>
                <form method="POST">
                    <div class="form-group">
                        <label for="admin_username">Username</label>
                        <input type="text" id="admin_username" name="admin_username" value="admin" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="admin_password">Password</label>
                        <input type="password" id="admin_password" name="admin_password" value="admin123" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="admin_email">Email</label>
                        <input type="email" id="admin_email" name="admin_email" value="admin@rentalmobil.com" required>
                    </div>
                    
                    <div class="form-actions">
                        <a href="?step=2" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i>
                            Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-user-plus"></i>
                            Buat Admin
                        </button>
                    </div>
                </form>
                
            <?php elseif ($step == 4): ?>
                <!-- Step 4: Success -->
                <div class="success-message">
                    <i class="fas fa-check-circle"></i>
                    <h2>Instalasi Berhasil!</h2>
                    <p>Website rental mobil telah berhasil diinstal dan siap digunakan.</p>
                    
                    <div class="form-actions">
                        <a href="index.html" class="btn btn-primary">
                            <i class="fas fa-home"></i>
                            Lihat Website
                        </a>
                        <a href="admin/" class="btn btn-secondary">
                            <i class="fas fa-cog"></i>
                            Admin Panel
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>


