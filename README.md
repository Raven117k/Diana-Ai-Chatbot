# Diana AI Chatbot
![Diana AI Logo](assets/logo.svg)

Diana AI is a lightweight, beautiful web chatbot built with PHP and MySQL that connects to Google's Generative Language (Gemini) API to deliver conversational AI inside a compact, responsive UI.

--

**Highlights**
- **Elegant UI:** Dark, modern chat interface with responsive layout and sidebar history.
- **Session-based history:** Conversations are stored per session in MySQL and shown in the sidebar.
- **Gemini integration:** Queries are sent to Google's Generative Language API for assistant responses.
- **Single-file simplicity:** Minimal PHP files to run and customize quickly.

**Tech Stack**
- PHP (server-side logic)
- MySQL (chat history persistence)
- HTML, CSS (responsive UI in `assets/style.css`)
- Google Generative Language (Gemini) API for assistant responses

--

**Repository Structure**

- `index.php` — Main chat UI and frontend logic.
- `api.php` — Handles posting user prompts, builds a conversation payload and calls Gemini, then stores assistant reply.
- `db.php` — Simple MySQL connection wrapper.
- `new.php` — Resets the current session's chat history (new chat).
- `assets/` — Styles and images (includes `style.css`, `old.css`, and `img` folder).

--

Features

- Stylish, responsive chat UI with auto-scrolling and keyboard shortcuts (Enter to send, Ctrl+Enter for newline).
- Conversation history preview in the sidebar (last user messages).
- Server-side storage of conversation (`chat_history` table per session).
- Simple new-chat flow to start fresh sessions.

--

Security & Configuration

- IMPORTANT: `api.php` currently contains a hard-coded API key. Move this to an environment variable or a secure server-side configuration before deploying. Example (PHP):

```php
$GEMINI_API_KEY = getenv('GEMINI_API_KEY');
```

- Update database credentials in `db.php` (`$host`, `$user`, `$pass`, `$dbname`).

--

Database

Create a minimal table for chat history. Example SQL:

```sql
CREATE TABLE chat_history (
  id INT AUTO_INCREMENT PRIMARY KEY,
  session_id VARCHAR(128) NOT NULL,
  role ENUM('user','assistant') NOT NULL,
  content TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

--

Installation & Run (local)

1. Ensure PHP (7.4+) and MySQL are installed.
2. Place project in your web server root (e.g., XAMPP `htdocs` or built-in PHP server).
3. Create the MySQL database and `chat_history` table (see SQL above).
4. Edit `db.php` with your DB credentials.
5. Store your Gemini API key securely (do NOT keep it in source).
6. Open `index.php` in the browser.

Quick start (PHP built-in server):

```bash
php -S localhost:8000
# Visit http://localhost:8000/index.php
```

--

Customization Ideas

- Add user accounts and persistent histories across devices.
- Replace hard-coded API key with a server-side env var and rate-limiting.
- Enhance message rendering and support multimedia responses.
- Add streaming responses for low-latency partial output.

--

Contributing

1. Fork the repo
2. Make changes on a feature branch
3. Submit a PR with a clear description

--

Credits

Created for a compact, beautiful chatbot demo. Logo and assets included in `/assets`.

--

License

Specify your license here (e.g., MIT) or add a `LICENSE` file.
