<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login</title>
  <link rel="stylesheet" href="./css/style.css" />
  <style>
    :root {
      --bg: #f3f4f6;
      --surface: #ffffff;
      --text: #111827;
      --muted: #6b7280;
      --primary: #2563eb;
      --primary-dark: #1e40af;
      --danger: #dc2626;
      --danger-light: #fef2f2;
      --shadow: 0 8px 28px rgba(0,0,0,.08);
      --radius: 14px;
    }
    * { box-sizing: border-box; }
    html, body { height: 100%; }
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      color: var(--text);
      background: var(--bg);
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-panel {
      width: 100%;
      max-width: 400px;
      padding: 36px;
      background: var(--surface);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
    }
    .login-panel h1 {
      margin: 0 0 12px;
      text-align: center;
      font-size: 28px;
      color: #1e3a8a;
    }
    .login-panel p {
      text-align: center;
      color: var(--muted);
      margin: 0 0 28px;
      font-size: 15px;
    }
    .form-group {
      margin-bottom: 18px;
    }
    .form-group label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      font-size: 14px;
    }
    .form-group input {
      width: 100%;
      padding: 12px 14px;
      border: 1px solid #d1d5db;
      border-radius: 8px;
      font-size: 16px;
      transition: border-color .2s, box-shadow .2s;
    }
    .form-group input:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(37,99,235,.2);
    }
    .btn {
      width: 100%;
      padding: 14px;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      font-size: 16px;
      color: #fff;
      background: var(--primary);
      cursor: pointer;
      transition: background .2s;
    }
    .btn:hover {
      background: var(--primary-dark);
    }
    .message {
      padding: 14px;
      border-radius: 8px;
      margin-bottom: 20px;
      text-align: center;
      font-weight: 500;
      border: 1px solid transparent;
    }
    .message--danger {
      background: var(--danger-light);
      color: var(--danger);
      border-color: var(--danger);
    }
  </style>
</head>
<body>
  <main class="login-panel">
    <h1>Login</h1>
    <p>Acesse sua conta de administrador</p>

    <div id="message-container"></div>

    <form action="actions/login.php" method="POST">
      <div class="form-group">
        <label for="username">Usuário</label>
        <input type="text" id="username" name="username" required>
      </div>
      <div class="form-group">
        <label for="password">Senha</label>
        <input type="password" id="password" name="password" required>
      </div>
      <button type="submit" class="btn">Entrar</button>
    </form>
  </main>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const urlParams = new URLSearchParams(window.location.search);
      const message = urlParams.get('message');
      const container = document.getElementById('message-container');

      if (message) {
        let text = '';
        if (message === 'unauthorized') {
          text = 'Você precisa estar logado para acessar esta página.';
        } else if (message === 'invalid_credentials') {
          text = 'Usuário ou senha incorretos.';
        } else if (message === 'logged_out') {
            text = 'Você saiu da sua conta.';
        }

        if (text) {
          container.innerHTML = `<div class="message message--danger">${text}</div>`;
        }
      }
    });
  </script>
</body>
</html>
