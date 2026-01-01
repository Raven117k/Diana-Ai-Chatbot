<?php
session_start();
include 'db.php';

$session_id = session_id();

// Fetch chat from DB
$stmt = $conn->prepare("SELECT role, content FROM chat_history WHERE session_id = ?");
$stmt->bind_param("s", $session_id);
$stmt->execute();
$result = $stmt->get_result();
$chat_history = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Diana AI | Chat</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="/assets/style.css">
</head>

<body>
  <div class="app-wrapper">
    <!-- 🌙 Sidebar -->
    <div class="sidebar" id="sidebar">
      <div class="sidebar-inner">
        <button class="close-btn" onclick="toggleSidebar()">✕</button>
        <div class="sidebar-header">
          <h2>Menu</h2>
          <a href="/new.php" class="new-chat" onclick="return confirm('Start a new chat with Diana? 💭')">+ New Chat</a>
          <a href="#" class="new-chat" style="background-color:#343541;">Settings</a>
          <h2>Chat History</h2>
        </div>
        <div class="chat-history">
          <div class="chat-history">
            <?php
            // Get last 10 user messages for sidebar preview
            $historyQuery = $conn->prepare("SELECT content FROM chat_history WHERE session_id = ? AND role = 'user' ORDER BY id DESC LIMIT 10");
            $historyQuery->bind_param("s", $session_id);
            $historyQuery->execute();
            $historyResult = $historyQuery->get_result();
            ?>

            <?php if ($historyResult->num_rows > 0): ?>
              <ul style="list-style: none; padding: 0; margin: 0;">
                <?php while ($row = $historyResult->fetch_assoc()): ?>
                  <li
                    style="margin-bottom: 10px; color: #ccc; font-size: 14px; border-bottom: 1px solid #333; padding-bottom: 6px;">
                    <?= htmlspecialchars(mb_strimwidth($row['content'], 0, 32, '...')) ?>
                  </li>
                <?php endwhile; ?>
              </ul>
            <?php else: ?>
              <p style="color: #888; font-size: 14px;">No chats yet 💬</p>
            <?php endif; ?>
          </div>

        </div>
      </div>
    </div>

    <!-- 💬 Main -->
    <div class="main-area">
      <!-- Navbar -->
      <div class="navbar">
        <div class="navbar-inner">
          <div class="left-mobile">
            <button class="menu-toggle" onclick="toggleSidebar()">☰</button>
          </div>
          <span class="logo">Diana AI</span>
        </div>
      </div>

      <!-- Chat -->
      <div class="chat-area">
        <?php if (!empty($chat_history)): ?>
          <?php foreach ($chat_history as $msg): ?>
            <?php if ($msg['role'] === 'user'): ?>
              <div class="message user">
                <div class="bubble"><?= htmlspecialchars($msg['content']) ?></div>
              </div>
            <?php elseif ($msg['role'] === 'assistant'): ?>
              <div class="message ai">
                <div class="bubble"><?= nl2br($msg['content']) ?></div>
              </div>
            <?php endif; ?>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="message ai">
            <div class="bubble">Hey there, I'm Diana. 💖 Ready to chat when you are.</div>
          </div>
        <?php endif; ?>
      </div>

      <!-- Input -->
      <div class="input-wrapper">
        <form class="input-box" method="POST" action="api.php">
          <textarea name="prompt" placeholder="Message Diana..." required></textarea>
          <button type="submit">Send</button>
        </form>
      </div>
    </div>
  </div>

  <!-- 💡 Scripts -->
  <script>
    function toggleSidebar() {
      const sidebar = document.getElementById('sidebar');
      sidebar.classList.toggle('active');
    }

    const textarea = document.querySelector('textarea');
    const form = document.querySelector('.input-box');

    textarea.addEventListener('keydown', function (e) {
      if (e.key === 'Enter') {
        if (e.ctrlKey) {
          const cursor = textarea.selectionStart;
          textarea.value = textarea.value.slice(0, cursor) + '\n' + textarea.value.slice(cursor);
          textarea.selectionStart = textarea.selectionEnd = cursor + 1;
          e.preventDefault();
        } else {
          e.preventDefault();
          form.submit();
        }
      }
    });

    // Auto-scroll to bottom after new content is added
    function scrollToBottom() {
      const chatArea = document.querySelector('.chat-area');
      chatArea.scrollTop = chatArea.scrollHeight;
    }

    document.addEventListener("DOMContentLoaded", scrollToBottom);

    const chatArea = document.querySelector('.chat-area');
    const observer = new MutationObserver(scrollToBottom);
    observer.observe(chatArea, { childList: true, subtree: true });
  </script>
</body>

</html>