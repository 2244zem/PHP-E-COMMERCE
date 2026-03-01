<?php
// includes/header.php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce Modern</title>
    <link rel="stylesheet" href="/ecommerce/assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-container">
            <a href="/ecommerce/index.php" class="logo">
                <i class="fas fa-store"></i> ModernShop
            </a>
            
            <div class="nav-menu">
                <a href="/ecommerce/index.php" class="nav-link">Home</a>
                <a href="/ecommerce/shop.php" class="nav-link">Shop</a>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="/ecommerce/chat/index.php" class="nav-link">
                        <i class="fas fa-comment"></i> Chat
                    </a>
                    
                    <?php if($_SESSION['role'] == 'admin'): ?>
                        <a href="/ecommerce/admin/dashboard.php" class="nav-link">
                            <i class="fas fa-tachometer-alt"></i> Admin
                        </a>
                    <?php endif; ?>
                    
                    <span class="nav-link">
                        <i class="fas fa-user"></i> <?php echo $_SESSION['username']; ?>
                    </span>
                    
                    <a href="/ecommerce/auth/logout.php" class="nav-link">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                <?php else: ?>
                    <a href="/ecommerce/auth/login.php" class="nav-link">Login</a>
                    <a href="/ecommerce/auth/register.php" class="btn btn-primary">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <main>