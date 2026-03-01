<?php
// chat/index.php
require_once '../config/database.php';
checkSession();

$database = new Database();
$db = $database->getConnection();

// Ambil daftar user untuk chat
$query = "SELECT id, username, full_name, profile_pic 
          FROM users 
          WHERE id != :current_user 
          ORDER BY username";
$stmt = $db->prepare($query);
$stmt->bindParam(':current_user', $_SESSION['user_id']);
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ambil pesan dengan user tertentu
$selected_user = isset($_GET['user']) ? $_GET['user'] : null;

if($selected_user) {
    $query = "SELECT m.*, u.username as sender_name 
              FROM messages m
              JOIN users u ON m.sender_id = u.id
              WHERE (sender_id = :current_user AND receiver_id = :selected_user)
                 OR (sender_id = :selected_user AND receiver_id = :current_user)
              ORDER BY created_at ASC";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':current_user', $_SESSION['user_id']);
    $stmt->bindParam(':selected_user', $selected_user);
    $stmt->execute();
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Mark messages as read
    $update = "UPDATE messages SET is_read = 1 
               WHERE sender_id = :selected_user AND receiver_id = :current_user";
    $stmt = $db->prepare($update);
    $stmt->bindParam(':selected_user', $selected_user);
    $stmt->bindParam(':current_user', $_SESSION['user_id']);
    $stmt->execute();
}
?>

<?php include '../includes/header.php'; ?>

<div class="chat-container">
    <div class="chat-sidebar">
        <div style="padding: 1rem; border-bottom: 1px solid var(--border-color);">
            <h3>Contacts</h3>
        </div>
        
        <?php foreach($users as $user): ?>
            <div class="chat-user <?php echo ($selected_user == $user['id']) ? 'active' : ''; ?>" 
                 onclick="window.location.href='?user=<?php echo $user['id']; ?>'">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <img src="/ecommerce/assets/images/<?php echo $user['profile_pic']; ?>" 
                         style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                    <div>
                        <div style="font-weight: 600;"><?php echo $user['full_name']; ?></div>
                        <small>@<?php echo $user['username']; ?></small>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <div class="chat-main">
        <?php if($selected_user): ?>
            <div class="chat-messages" id="chatMessages">
                <?php foreach($messages as $msg): ?>
                    <div class="message <?php echo ($msg['sender_id'] == $_SESSION['user_id']) ? 'message-sent' : 'message-received'; ?>">
                        <?php echo htmlspecialchars($msg['message']); ?>
                        <div style="font-size: 0.7rem; margin-top: 0.25rem; opacity: 0.7;">
                            <?php echo date('H:i', strtotime($msg['created_at'])); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="chat-input">
                <input type="text" id="messageInput" placeholder="Ketik pesan...">
                <button onclick="sendMessage()">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        <?php else: ?>
            <div style="display: flex; align-items: center; justify-content: center; height: 100%; color: #6b7280;">
                Pilih user untuk memulai chat
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function sendMessage() {
    const input = document.getElementById('messageInput');
    const message = input.value.trim();
    
    if(message) {
        fetch('send_message.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'receiver_id=<?php echo $selected_user; ?>&message=' + encodeURIComponent(message)
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                const messagesDiv = document.getElementById('chatMessages');
                const newMessage = document.createElement('div');
                newMessage.className = 'message message-sent';
                newMessage.innerHTML = message + '<div style="font-size: 0.7rem; margin-top: 0.25rem;">Just now</div>';
                messagesDiv.appendChild(newMessage);
                input.value = '';
                messagesDiv.scrollTop = messagesDiv.scrollHeight;
            }
        });
    }
}

// Auto refresh messages
<?php if($selected_user): ?>
setInterval(function() {
    location.reload();
}, 5000);
<?php endif; ?>
</script>

<?php include '../includes/footer.php'; ?>