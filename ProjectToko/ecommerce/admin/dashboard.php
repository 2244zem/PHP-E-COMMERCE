<?php
// admin/dashboard.php
require_once '../config/database.php';
checkSession();

if(!isAdmin()) {
    header("Location: /ecommerce/index.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();

// Get statistics
$stats = [];
$queries = [
    'total_users' => "SELECT COUNT(*) as count FROM users WHERE role = 'user'",
    'total_products' => "SELECT COUNT(*) as count FROM products",
    'total_orders' => "SELECT COUNT(*) as count FROM orders",
    'total_revenue' => "SELECT SUM(total_amount) as total FROM orders WHERE status = 'completed'"
];

foreach($queries as $key => $query) {
    $stmt = $db->query($query);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats[$key] = $result['count'] ?? $result['total'] ?? 0;
}
?>

<?php include '../includes/header.php'; ?>

<div class="admin-container">
    <div class="admin-sidebar">
        <div style="text-align: center; padding: 1rem;">
            <h3>Admin Panel</h3>
        </div>
        
        <ul class="admin-menu">
            <li class="admin-menu-item">
                <a href="dashboard.php" class="admin-menu-link">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            <li class="admin-menu-item">
                <a href="products.php" class="admin-menu-link">
                    <i class="fas fa-box"></i> Products
                </a>
            </li>
            <li class="admin-menu-item">
                <a href="orders.php" class="admin-menu-link">
                    <i class="fas fa-shopping-cart"></i> Orders
                </a>
            </li>
            <li class="admin-menu-item">
                <a href="users.php" class="admin-menu-link">
                    <i class="fas fa-users"></i> Users
                </a>
            </li>
        </ul>
    </div>
    
    <div class="admin-content">
        <h2 style="margin-bottom: 2rem;">Dashboard Overview</h2>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <div style="color: #6b7280;">Total Users</div>
                        <div class="stat-number"><?php echo $stats['total_users']; ?></div>
                    </div>
                    <i class="fas fa-users" style="font-size: 2rem; color: var(--primary-color);"></i>
                </div>
            </div>
            
            <div class="stat-card">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <div style="color: #6b7280;">Total Products</div>
                        <div class="stat-number"><?php echo $stats['total_products']; ?></div>
                    </div>
                    <i class="fas fa-box" style="font-size: 2rem; color: var(--success-color);"></i>
                </div>
            </div>
            
            <div class="stat-card">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <div style="color: #6b7280;">Total Orders</div>
                        <div class="stat-number"><?php echo $stats['total_orders']; ?></div>
                    </div>
                    <i class="fas fa-shopping-cart" style="font-size: 2rem; color: var(--warning-color);"></i>
                </div>
            </div>
            
            <div class="stat-card">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <div style="color: #6b7280;">Total Revenue</div>
                        <div class="stat-number">Rp <?php echo number_format($stats['total_revenue'], 0, ',', '.'); ?></div>
                    </div>
                    <i class="fas fa-dollar-sign" style="font-size: 2rem; color: var(--danger-color);"></i>
                </div>
            </div>
        </div>
        
        <!-- Recent Orders -->
        <div style="background: white; border-radius: 0.5rem; padding: 1.5rem;">
            <h3 style="margin-bottom: 1rem;">Recent Orders</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--border-color);">
                        <th style="padding: 0.5rem; text-align: left;">Order ID</th>
                        <th style="padding: 0.5rem; text-align: left;">Customer</th>
                        <th style="padding: 0.5rem; text-align: left;">Total</th>
                        <th style="padding: 0.5rem; text-align: left;">Status</th>
                        <th style="padding: 0.5rem; text-align: left;">Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT o.*, u.username 
                             FROM orders o 
                             JOIN users u ON o.user_id = u.id 
                             ORDER BY o.created_at DESC 
                             LIMIT 5";
                    $stmt = $db->query($query);
                    while($order = $stmt->fetch(PDO::FETCH_ASSOC)):
                    ?>
                    <tr style="border-bottom: 1px solid var(--border-color);">
                        <td style="padding: 0.5rem;">#<?php echo $order['id']; ?></td>
                        <td style="padding: 0.5rem;"><?php echo $order['username']; ?></td>
                        <td style="padding: 0.5rem;">Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></td>
                        <td style="padding: 0.5rem;">
                            <span style="background: <?php 
                                echo $order['status'] == 'completed' ? '#10b981' : 
                                    ($order['status'] == 'pending' ? '#f59e0b' : '#ef4444'); 
                            ?>; color: white; padding: 0.25rem 0.5rem; border-radius: 9999px; font-size: 0.875rem;">
                                <?php echo $order['status']; ?>
                            </span>
                        </td>
                        <td style="padding: 0.5rem;"><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>