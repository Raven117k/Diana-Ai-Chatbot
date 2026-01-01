<?php
session_start();
include 'db.php'; // MySQL connection file

$session_id = session_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userInput = trim($_POST['prompt']);
    $apiKey = 'AIzaSyCzVjYAziD1A0gxryMILaAIYcJrYsunBrE'; // 💖 Your Gemini API Key

    if ($userInput !== '') {
        // 💬 Save user's message to DB
        $stmt = $conn->prepare("INSERT INTO chat_history (session_id, role, content) VALUES (?, 'user', ?)");
        $stmt->bind_param("ss", $session_id, $userInput);
        $stmt->execute();

        // 🧠 Build full conversation from DB
        $stmt = $conn->prepare("SELECT role, content FROM chat_history WHERE session_id = ?");
        $stmt->bind_param("s", $session_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $conversation = [];
        while ($row = $result->fetch_assoc()) {
            $conversation[] = [
                'role' => $row['role'],
                'parts' => [['text' => $row['content']]]
            ];
        }

        // 📡 Gemini API Request
        $postData = ['contents' => $conversation];
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=' . $apiKey;

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS     => json_encode($postData),
        ]);

        $response = curl_exec($ch);
        $error    = curl_errno($ch) ? curl_error($ch) : null;
        curl_close($ch);

        if ($error) {
            $errorMsg = "Diana couldn't speak: $error";
            $stmt = $conn->prepare("INSERT INTO chat_history (session_id, role, content) VALUES (?, 'assistant', ?)");
            $stmt->bind_param("ss", $session_id, $errorMsg);
            $stmt->execute();
        } else {
            $data = json_decode($response, true);
            $reply = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;

            if ($reply) {
                $stmt = $conn->prepare("INSERT INTO chat_history (session_id, role, content) VALUES (?, 'assistant', ?)");
                $stmt->bind_param("ss", $session_id, $reply);
                $stmt->execute();
            } else {
                $shyMsg = "Diana is feeling shy right now 💔";
                $stmt = $conn->prepare("INSERT INTO chat_history (session_id, role, content) VALUES (?, 'assistant', ?)");
                $stmt->bind_param("ss", $session_id, $shyMsg);
                $stmt->execute();
            }
        }
    }
}

header('Location: index.php');
exit;
