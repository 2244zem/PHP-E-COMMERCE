<?php
// auth/register.php
require_once '../config/database.php';

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $full_name = $_POST['full_name'];
    
    // Cek apakah email sudah ada
    $check = $db->prepare("SELECT id FROM users WHERE email = :email OR username = :username");
    $check->bindParam(':email', $email);
    $check->bindParam(':username', $username);
    $check->execute();
    
    if($check->rowCount() > 0) {
        $error = "Email atau username sudah terdaftar!";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $query = "INSERT INTO users (username, email, password, full_name) 
                  VALUES (:username, :email, :password, :full_name)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->bindParam(':full_name', $full_name);
        
        if($stmt->execute()) {
            $success = "Registrasi berhasil! Silakan login.";
        } else {
            $error = "Registrasi gagal!";
        }
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="auth-container">
    <h2 class="auth-title">Daftar Akun Baru</h2>
    
    <?php if($error): ?>
        <div style="background: #fee2e2; color: #dc2626; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>
    
    <?php if($success): ?>
        <div style="background: #dcfce7; color: #16a34a; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="form-group">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="full_name" class="form-input" required>
        </div>
        
        <div class="form-group">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-input" required>
        </div>
        
        <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-input" required>
        </div>
        
        <div class="form-group">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-input" required minlength="6">
        </div>
        
        <button type="submit" class="btn btn-primary" style="width: 100%;">Daftar</button>
        
        <p style="text-align: center; margin-top: 1rem;">
            Sudah punya akun? <a href="login.php" style="color: var(--primary-color);">Login</a>
        </p>
    </form>
</div>

<?php include '../includes/footer.php'; ?>