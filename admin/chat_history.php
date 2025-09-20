<?php
require_once __DIR__ . '/_init.php';
require_once __DIR__ . '/_header.php';

// Get chat history
$chats = [];
?>
foreach ($chats as $chat) {
    $sessionId = $chat['session_id'];
    if (!isset($groupedChats[$sessionId])) {
        $groupedChats[$sessionId] = [
            'session_id' => $sessionId,
            'chats' => [],
            'first_chat' => $chat['created_at']
        ];
    }
    $groupedChats[$sessionId]['chats'][] = $chat;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Chat - Admin Rental</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar rendered by _header.php -->
        <main class="main-content">
            <!-- Header -->
            <header class="content-header">
                <h1>Riwayat Chat</h1>
                <div class="header-actions">
                    <button class="btn btn-primary" onclick="exportChatHistory()">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12 3v12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><path d="M8 11l4 4 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><path d="M21 21H3" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Export CSV
                    </button>
                </div>
            </header>

            <!-- Error Message -->
            <?php if (isset($error)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <!-- Chat History -->
            <div class="content-section">
                <div class="section-header">
                    <h2>Percakapan Chatbot</h2>
                    <div class="section-actions">
                        <input type="text" id="searchInput" placeholder="Cari percakapan..." class="search-input">
                        <select id="dateFilter" class="filter-select">
                            <option value="">Semua Tanggal</option>
                            <option value="today">Hari Ini</option>
                            <option value="week">Minggu Ini</option>
                            <option value="month">Bulan Ini</option>
                        </select>
                    </div>
                </div>
                
                <div class="chat-history">
                    <?php if (empty($groupedChats)): ?>
                        <div class="empty-state">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" stroke="currentColor" stroke-width="1.2" fill="none"/></svg>
                            <h3>Tidak ada riwayat chat</h3>
                            <p>Belum ada percakapan dengan chatbot</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($groupedChats as $session): ?>
                            <div class="chat-session">
                                <div class="session-header">
                                    <div class="session-info">
                                        <h3>Session: <?php echo substr($session['session_id'], 0, 8); ?>...</h3>
                                        <span class="session-date">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5" fill="none"/><path d="M12 7v6l4 2" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            <?php echo date('d/m/Y H:i', strtotime($session['first_chat'])); ?>
                                        </span>
                                    </div>
                                    <div class="session-actions">
                                        <button class="btn-icon" onclick="toggleSession('<?php echo $session['session_id']; ?>')" title="Toggle" aria-label="Toggle">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="session-chats" id="session-<?php echo $session['session_id']; ?>" style="display: none;">
                                    <?php foreach ($session['chats'] as $chat): ?>
                                        <div class="chat-message">
                                            <div class="message-user">
                                                <div class="message-avatar">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><circle cx="12" cy="8" r="3" stroke="currentColor" stroke-width="1.4" fill="none"/><path d="M5.5 20a6.5 6.5 0 0 1 13 0" stroke="currentColor" stroke-width="1.4" fill="none"/></svg>
                                                </div>
                                                <div class="message-content">
                                                    <div class="message-header">
                                                        <span class="message-sender">User</span>
                                                        <span class="message-time">
                                                            <?php echo date('H:i', strtotime($chat['created_at'])); ?>
                                                        </span>
                                                    </div>
                                                    <div class="message-text">
                                                        <?php echo htmlspecialchars($chat['user_message']); ?>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="message-bot">
                                                <div class="message-avatar">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect x="3" y="7" width="18" height="11" rx="2" stroke="currentColor" stroke-width="1.2" fill="none"/><path d="M7 7V5h10v2" stroke="currentColor" stroke-width="1.2"/><circle cx="8.5" cy="11.5" r="1" fill="currentColor"/><circle cx="15.5" cy="11.5" r="1" fill="currentColor"/></svg>
                                                </div>
                                                <div class="message-content">
                                                    <div class="message-header">
                                                        <span class="message-sender">Bot</span>
                                                        <span class="message-time">
                                                            <?php echo date('H:i', strtotime($chat['created_at'])); ?>
                                                        </span>
                                                    </div>
                                                    <div class="message-text">
                                                        <?php echo htmlspecialchars($chat['bot_response']); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script src="../assets/js/admin.js"></script>
    <script>
        // Toggle session visibility
        function toggleSession(sessionId) {
            const sessionChats = document.getElementById('session-' + sessionId);
            const button = event.target.closest('button');
            const svg = button.querySelector('svg');

            if (sessionChats.style.display === 'none') {
                sessionChats.style.display = 'block';
                svg.classList.add('rotated');
            } else {
                sessionChats.style.display = 'none';
                svg.classList.remove('rotated');
            }
        }
        
        // Export chat history
        function exportChatHistory() {
            const chats = <?php echo json_encode($chats); ?>;
            let csv = 'Session ID,User Message,Bot Response,Created At\n';
            
            chats.forEach(chat => {
                csv += `"${chat.session_id}","${chat.user_message.replace(/"/g, '""')}","${chat.bot_response.replace(/"/g, '""')}","${chat.created_at}"\n`;
            });
            
            const blob = new Blob([csv], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            
            const a = document.createElement('a');
            a.href = url;
            a.download = 'chat_history_' + new Date().toISOString().split('T')[0] + '.csv';
            a.click();
            
            window.URL.revokeObjectURL(url);
        }
        
        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const sessions = document.querySelectorAll('.chat-session');
            
            sessions.forEach(session => {
                const text = session.textContent.toLowerCase();
                session.style.display = text.includes(searchTerm) ? 'block' : 'none';
            });
        });
        
        // Date filter
        document.getElementById('dateFilter').addEventListener('change', function() {
            const filter = this.value;
            const sessions = document.querySelectorAll('.chat-session');
            const now = new Date();
            
            sessions.forEach(session => {
                const sessionDate = new Date(session.querySelector('.session-date').textContent.split(' ')[0].split('/').reverse().join('-'));
                let show = true;
                
                switch (filter) {
                    case 'today':
                        show = sessionDate.toDateString() === now.toDateString();
                        break;
                    case 'week':
                        const weekAgo = new Date(now.getTime() - 7 * 24 * 60 * 60 * 1000);
                        show = sessionDate >= weekAgo;
                        break;
                    case 'month':
                        const monthAgo = new Date(now.getTime() - 30 * 24 * 60 * 60 * 1000);
                        show = sessionDate >= monthAgo;
                        break;
                }
                
                session.style.display = show ? 'block' : 'none';
            });
        });
    </script>
    </body>
    </html>
    </script>
    
    <style>
        .chat-history {
            max-height: 600px;
            overflow-y: auto;
        }
        
        .chat-session {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            margin-bottom: 1rem;
            background: white;
        }
        
        .session-header {
            padding: 1rem;
            background: #f8fafc;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
        }
        
        .session-info h3 {
            margin: 0;
            font-size: 1rem;
            color: #1e293b;
        }
        
        .session-date {
            font-size: 0.875rem;
            color: #6b7280;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }
        
        .session-chats {
            padding: 1rem;
        }
        
        .chat-message {
            margin-bottom: 1rem;
        }
        
        .message-user,
        .message-bot {
            display: flex;
            gap: 0.75rem;
            margin-bottom: 0.5rem;
        }
        
        .message-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.875rem;
            flex-shrink: 0;
        }
        
        .message-user .message-avatar {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .message-bot .message-avatar {
            background: #d1fae5;
            color: #065f46;
        }
        
        .message-content {
            flex: 1;
        }
        
        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.25rem;
        }
        
        .message-sender {
            font-weight: 600;
            font-size: 0.875rem;
            color: #374151;
        }
        
        .message-time {
            font-size: 0.75rem;
            color: #6b7280;
        }
        
        .message-text {
            background: #f8fafc;
            padding: 0.75rem;
            border-radius: 8px;
            font-size: 0.875rem;
            line-height: 1.5;
            color: #374151;
        }
        
        .message-bot .message-text {
            background: #f0f9ff;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #6b7280;
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #d1d5db;
        }
        
        .empty-state h3 {
            margin-bottom: 0.5rem;
            color: #374151;
        }
    </style>
</body>
</html>