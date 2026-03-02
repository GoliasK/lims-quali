<?php
require_once 'actions/auth_check.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Selecionar OS</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background: #f7f7f7;
      display: flex;
      flex-direction: column;
      align-items: center;
      min-height: 100vh;
    }

    header {
      background: #555fa8;
      width: 100%;
      padding: 10px 0;
      text-align: center;
      color: white;
      font-size: 1.2rem;
      font-weight: bold;
      box-shadow: 0 2px 6px rgba(0,0,0,0.15);
      position: sticky;
      top: 0;
      z-index: 10;
    }

    .container {
      background: white;
      margin-top: 80px;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 400px;
      text-align: center;
    }

    h1 {
      font-size: 1.5rem;
      margin-bottom: 20px;
      color: #333;
    }

    label {
      font-size: 1rem;
      font-weight: bold;
      display: block;
      margin-bottom: 10px;
      color: #555;
    }

    input[type="text"] {
      width: 100%;
      padding: 12px;
      font-size: 1rem;
      border: 1px solid #ccc;
      border-radius: 6px;
      outline: none;
      transition: border-color 0.3s;
    }

    input[type="text"]:focus {
      border-color: #555fa8;
    }

    .error {
      color: red;
      font-size: 0.9rem;
      margin-top: 5px;
      display: none;
    }

    button {
      background-color: #555fa8;
      color: white;
      padding: 12px;
      font-size: 1rem;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      margin-top: 20px;
      width: 100%;
      transition: background-color 0.3s ease;
    }

    button:hover {
      background-color: #454a8c;
    }

    button:disabled {
      background-color: #888;
      cursor: not-allowed;
    }

    .loading {
      display: none;
      margin-top: 15px;
      font-size: 0.95rem;
      color: #555fa8;
    }
  </style>
<link rel="stylesheet" href="style.css">
<style>
/* Mesma estética moderna usada anteriormente */
  :root{
    --bg:#d0d1d4;--card:#fff;--text:#0f172a;--muted:#64748b;--border:#e5e7eb;
    --primary:#2563eb;--primary-2:#1e40af;--radius:12px;
    --shadow:0 1px 2px rgba(16,24,40,.08),0 2px 10px rgba(16,24,40,.06);
  }
*{box-sizing:border-box} html{scroll-behavior:smooth}
body{font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;background:var(--bg);color:var(--text);margin:0;line-height:1.35}
.cabecalho{position:sticky;top:0;z-index:10;background:var(--card);border-bottom:1px solid var(--border)}
.cabecalho__menu{max-width:1100px;margin:0 auto;padding:10px 16px;display:flex;gap:10px;flex-wrap:wrap}
.cabecalho__menu__link{padding:8px 12px;border-radius:10px;text-decoration:none;color:var(--text);border:1px solid transparent}
.cabecalho__menu__link:hover{background:#f1f5f9;border-color:var(--border)}
.container{max-width:1100px;margin:24px auto;padding:0 16px}
.card{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);padding:18px;margin-bottom:16px}
.header-relatorio{display:flex;justify-content:space-between;align-items:center;gap:16px;border:none;padding:0;margin-bottom:8px}
.header-relatorio h1{margin:0;font-size:24px}
.responsavel label{font-size:.9rem;color:var(--muted)}
h1,h2,h3{margin:8px 0 12px} h2{font-size:18px} h3{font-size:16px;color:var(--muted)}
label{display:block;font-size:.9rem;color:var(--muted);margin-bottom:6px}
input[type=text],input[type=number],select,textarea,input[type=file]{width:100%;padding:10px 12px;border:1px solid var(--border);border-radius:10px;background:#fff;font-size:.95rem}
textarea{min-height:90px;resize:vertical}
input:focus,select:focus,textarea:focus{outline:none;border-color:var(--primary);box-shadow:0 0 0 3px rgba(37,99,235,.18)}
.grid{display:grid;gap:12px}.grid-2{grid-template-columns:1fr}@media(min-width:768px){.grid-2{grid-template-columns:1fr 1fr}}
.table{width:100%;border-collapse:separate;border-spacing:0;font-size:.95rem}
.table thead th{background:#f8fafc;font-weight:600;text-align:left;padding:12px;border-top:1px solid var(--border);border-left:1px solid var(--border);border-right:1px solid var(--border)}
.table tbody td{padding:12px;border-left:1px solid var(--border);border-right:1px solid var(--border);vertical-align:top}
.table tbody tr+tr td{border-top:1px solid var(--border)}
.table thead tr:first-child th:first-child{border-top-left-radius:10px}
.table thead tr:first-child th:last-child{border-top-right-radius:10px}
.table tbody tr:last-child td:first-child{border-bottom-left-radius:10px;border-bottom:1px solid var(--border)}
.table tbody tr:last-child td:last-child{border-bottom-right-radius:10px;border-bottom:1px solid var(--border)}
.tabela-titulo{text-align:center;font-weight:600;padding:8px 0}
.bts{background:var(--primary);color:#fff;border:none;padding:10px 16px;border-radius:10px;cursor:pointer;font-weight:600;transition:transform .05s ease,background .2s ease}
.bts:hover{background:var(--primary-2)} .muted{color:var(--muted)} .mb-0{margin-bottom:0}
</style>
</head>
<body>

<header class="cabecalho">
  <nav class="cabecalho__menu">
    <a class="cabecalho__menu__link" href="index.html">Home</a>
    <a class="cabecalho__menu__link" href="cadastro.php">Cadastro</a>
    <a class="cabecalho__menu__link" href="banco-de-dados.php">Banco de dados</a>
    <a class="cabecalho__menu__link" href="editar.html">Editar Amostras</a>
    <a class="cabecalho__menu__link" href="selecionaros.html">Relatórios</a>
  </nav>
</header>


<header>Selecionar Ordem de Serviço</header>

<div class="container">
  <h1>Digite a OS</h1>
  <form id="osForm" action="actions/lista_edits.php" method="POST">
    <label for="ordem_servicoinput">Número da OS:</label>
    <input type="text" id="ordem_servicoinput" name="ordem_servico" maxlength="10" required>
    <div class="error" id="error-msg">Digite apenas números</div>
    <button type="submit" id="submitBtn">Enviar</button>
    <div class="loading" id="loading-msg">Carregando, aguarde...</div>
  </form>
</div>

<script>
  const input = document.getElementById("ordem_servicoinput");
  const errorMsg = document.getElementById("error-msg");
  const form = document.getElementById("osForm");
  const btn = document.getElementById("submitBtn");
  const loadingMsg = document.getElementById("loading-msg");

  // Permitir apenas números
  input.addEventListener("input", function() {
    if (/[^0-9]/.test(this.value)) {
      errorMsg.style.display = "block";
      btn.disabled = true;
    } else {
      errorMsg.style.display = "none";
      btn.disabled = false;
    }
  });

  // Mostrar carregamento ao enviar
  form.addEventListener("submit", function() {
    btn.disabled = true;
    loadingMsg.style.display = "block";
  });
</script>

</body>
</html>
