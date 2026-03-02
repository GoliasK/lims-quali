<?php require_once 'actions/auth_check.php'; ?>
<!-- Bem para aquele que vir a ler esse codigo futuramente, eu gostaria de dizer que enquanto eu codava ele,
apenas duas pessoas entendiam como ele funcionava: eu e o Murrei. Agora, só o Murrei! :) -->
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Página Inicial</title>

  <!-- Seu CSS global (se existir). Este arquivo pode ficar, mas o estilo abaixo sobrescreve o necessário -->
  <link rel="stylesheet" href="./css/style.css" />

  <style>
    :root{
      --bg: #f3f4f6;
      --surface: #ffffff;
      --text: #111827;
      --muted: #6b7280;
      --primary: #2563eb;
      --primary-dark: #1e40af;
      --primary-ghost: #eef2ff;
      --shadow: 0 8px 28px rgba(0,0,0,.08);
      --radius: 14px;
    }

    * { box-sizing: border-box; }
    html, body { height: 100%; }

    /* Base */
    body{
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      color: var(--text);
      background: var(--bg);
    }

    /* Cabeçalho fixo */
    .cabecalho{
      position: sticky;
      top: 0;
      background: #fff;
      z-index: 1000;
      box-shadow: 0 2px 8px rgba(0,0,0,.06);
    }
    .cabecalho__menu{
      max-width: 1100px;
      margin: 0 auto;
      display: flex;
      gap: 24px;
      align-items: center;
      justify-content: center;
      height: 60px;
      padding: 0 16px;
    }
    .cabecalho__menu__link{
      color: var(--text);
      text-decoration: none;
      padding: 8px 12px;
      border-radius: 10px;
      font-weight: 600;
      transition: background .2s, color .2s, transform .15s;
    }
    .cabecalho__menu__link:hover{
      background: var(--primary-ghost);
      color: var(--primary-dark);
      transform: translateY(-1px);
    }

    main{ padding: 32px 16px; }

    /* Cartão central (painel) */
    .main-panel{
      max-width: 1000px;
      margin: 48px auto;
      padding: 28px;
      background: var(--surface);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
    }
    .main-panel h1{
      margin: 0 0 18px;
      text-align: center;
      font-size: clamp(22px, 3vw, 32px);
      color: #1e3a8a;
      letter-spacing: .2px;
    }
    .main-panel p{
      text-align: center;
      color: var(--muted);
      margin: 0 0 26px;
      font-size: 14px;
    }

    /* Grid de ações */
    .button-grid{
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 16px;
    }
    .button-grid a{
      display: flex;
      align-items: center;
      justify-content: center;
      text-decoration: none; 
      padding: 13px 16px;
      border-radius: 12px;
      font-weight: 600;
      background: var(--primary);
      color: #fff;
      transition: transform .15s ease, background .2s ease, box-shadow .2s ease;
      box-shadow: 0 2px 0 rgba(0,0,0,.06) inset;
    }
    .button-grid a:hover{
      background: var(--primary-dark);
      transform: translateY(-2px);
    }
    .button-grid a:active{
      transform: translateY(0);
    }
    .button-grid a:focus-visible{
      outline: 3px solid rgba(37,99,235,.35);
      outline-offset: 2px;
    }

    /* Pequenos ajustes em telas grandes/pequenas */
    @media (min-width: 1300px){
      .main-panel{ padding: 36px; }
    }
    @media (max-width: 420px){
      .cabecalho__menu{ gap: 12px; }
    }
  </style>
</head>

<body>
  <header class="cabecalho">
    <nav class="cabecalho__menu">
      <a class="cabecalho__menu__link" href="index.php">Home</a>
      <a class="cabecalho__menu__link" href="cadastro.php">Cadastro</a>
      <a class="cabecalho__menu__link" href="editar.php">Editar Amostras</a>
      <a class="cabecalho__menu__link" href="selecionaros.html">Relatórios</a>
      <a class="cabecalho__menu__link" href="actions/logout.php">Logout</a>
    </nav>
  </header>

  <main>
    <section class="main-panel" aria-labelledby="titulo-home">
      <h1 id="titulo-home">Bem-vindo ao Laboratório de Caracterização de Materiais QualyService</h1>
      <p>Selecione uma ação para começar</p>

      <div class="button-grid">
        <a href="cadastro.php">Cadastro Amostras</a>
        <a href="cadastro_material.html">Cadastro Material</a>
        <a href="cadastro_cliente.html">Cadastro Cliente</a>

        <a href="banco_de_metais.html">Banco dos Metais</a>
        <a href="editar.php">Editar Amostras</a>
        <a href="selecionaros.html">Relatórios</a>
        <a href="seleccionatracao.php">Editar Relatórios</a>
        <a href="selecionarmaki.html">Máquinas</a>
        <a href="editar_cliente.html">Cliente</a>
        <a href="tabelasimples.html">Tabela</a>
      </div>
    </section>
  </main>
</body>
</html>
