<?php
// Arquivo: atualizar_maquinas.php

require_once __DIR__ . '/../config.php';

$dbMaquinas = connectToDatabase('maquinas');

// Recebe o parâmetro que identifica o registro (neste exemplo, 'versao_maquina')
$versao_maquina_param = isset($_GET['versao_maquina']) ? $_GET['versao_maquina'] : '';
$versao_maquina_param = $dbMaquinas->real_escape_string($versao_maquina_param);

// Query para buscar o registro atual na tabela 'analise_metalografica'
$sql = "SELECT 
            CODM,
            versao_maquina,
            maquina_de_ensaio_universal_analise_metalografica,
            modelo_maquina_de_ensaio,
            certificado_de_calibracao_maquina_de_ensaio,
            paquimetro_universal,
            certificado_de_calibracao_paquimetro_universal,
            maquina_auxiliar,
            termohigrometro,
            certificado_de_calibracao_termohigrometro,
            data_modificacao
        FROM analise_metalografica
        
        ORDER BY data_modificacao DESC
        LIMIT 1";

$result = $dbMaquinas->query($sql);

if ($result && $result->num_rows > 0) {
    // Se encontrou, armazena os dados do registro
    $row = $result->fetch_assoc();

    $codm = $row['CODM'];
    $versao_maquina = $row['versao_maquina'];
    $maquina_de_ensaio_universal = $row['maquina_de_ensaio_universal_analise_metalografica'];
    $modelo_maquina_de_ensaio    = $row['modelo_maquina_de_ensaio'];
    $certificado_de_calibracao_maquina_de_ensaio = $row['certificado_de_calibracao_maquina_de_ensaio'];
    $paquimetro_universal = $row['paquimetro_universal'];
    $certificado_de_calibracao_paquimetro_universal = $row['certificado_de_calibracao_paquimetro_universal'];
    $maquina_auxiliar     = $row['maquina_auxiliar'];
    $termohigrometro      = $row['termohigrometro'];
    $certificado_de_calibracao_termohigrometro   = $row['certificado_de_calibracao_termohigrometro'];
    $data_modificacao = $row['data_modificacao'];
} else {
    // Caso não encontre o registro, define variáveis vazias ou exibe uma mensagem
    $codm = $versao_maquina = $maquina_de_ensaio_universal = $modelo_maquina_de_ensaio =
    $certificado_de_calibracao_maquina_de_ensaio = $paquimetro_universal =
    $certificado_de_calibracao_paquimetro_universal = $termohigrometro =
    $certificado_calibracao_termohigrometro = $maquina_auxiliar =
    $certificado_de_calibracao_termohigrometro = $data_modificacao = "";
    echo "<p>Registro não encontrado.</p>";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atualizar Máquinas Analise Macrografica</title>
    
  <link rel="stylesheet" href="./css/style.css">
    <style>
  body {
    font-family: 'Segoe UI', sans-serif;
    background-color: #f4f4f4;
    color: #222;
    padding: 20px;
  }

  h2 {
    margin-top: 40px;
    font-size: 22px;
    color: #333;
    border-left: 5px solid #0077cc;
    padding-left: 10px;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
    background-color: #fff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  }

  td, th {
    padding: 12px 16px;
    border-bottom: 1px solid #eee;
    text-align: left;
    font-size: 14px;
  }

  tr:nth-child(even) {
    background-color: #fafafa;
  }

  tr:hover {
    background-color: #f0f0f0;
  }

  strong {
    font-weight: 600;
    color: #333;
  }

  input[type="text"] {
    width: 100%;
    padding: 8px 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 14px;
    transition: border-color 0.3s;
  }

  input[type="text"]:focus {
    border-color: #0077cc;
    outline: none;
    background-color: #fff;
  }

  input[type="submit"] {
    background-color: #0077cc;
    color: white;
    border: none;
    padding: 12px 20px;
    font-size: 16px;
    border-radius: 6px;
    margin-top: 20px;
    cursor: pointer;
    transition: background-color 0.3s;
  }

  input[type="submit"]:hover {
    background-color: #005fa3;
  }
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f4f4f4;
    }

    .cabecalho {
    position: sticky;
    top: 0;
    background-color: white; /* Fundo branco para não ficar transparente */
    z-index: 1000; /* Para manter-se acima dos outros elementos */
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Opcional: um sombreamento suave */
}

       .bts{
  background-color: #424243;
  border: 1px solid #ccc;
  color: #000000;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 16px;
  cursor: pointer;
  border-radius: 4px;
  transition: background-color 0.3s, color 0.3s, border-color 0.3s;
}

    .container {
      width: 80%;
      margin: 50px auto 0 auto;
      text-align: center;
    }

    h1 {
      position: sticky;
      top: 90px;
      background-color: white;
      z-index: 900;
      padding: 10px 0;
    }

    .btn {
      display: inline-block;
      padding: 10px 20px;
      margin: 10px;
      font-size: 18px;
      background-color: #1e16b5;
      color: #fff;
      text-decoration: none;
      border-radius: 5px;
      transition: background-color 0.3s ease;
    }

    .btn:hover {
      background-color: #9c9ca4;
    }
    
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
      --border: #d1d5db;
    }

    * { box-sizing: border-box; }
    html, body { height: 100%; }

    /* Base */
    body.apresentacao{
      margin: 0;
      background: var(--bg);
      color: var(--text);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Cabeçalho fixo (mesmo padrão da home) */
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

  </style>
</head>

<body>

  <header class="cabecalho">
    <nav class="cabecalho__menu">
    <a class="cabecalho__menu__link" href="/index.html">Home</a>
    <a class="cabecalho__menu__link" href="/cadastro.php">Cadastro</a>
    <a class="cabecalho__menu__link" href="/banco-de-dados.php">Banco de dados</a>
    <a class="cabecalho__menu__link" href="/editar.html">Editar Amostras</a>
    <a class="cabecalho__menu__link" href="/selecionaros.html">Relatórios</a>
    </nav>
  </header>
<body>
    <h1>Atualizar Máquinas da Analise Metalografica</h1>

    <!-- Exibe os dados atuais do registro -->
    <h2>Dados Atuais</h2>
    <table>
        <tr>
            <td><strong>CODM:</strong></td>
            <td><?php echo htmlspecialchars($codm); ?></td>
        </tr>
        <tr>
            <td><strong>Versão da Máquina:</strong></td>
            <td><?php echo htmlspecialchars($versao_maquina); ?></td>
        </tr>
        <tr>
            <td><strong>Máquina de Ensaio Universal:</strong></td>
            <td><?php echo htmlspecialchars($maquina_de_ensaio_universal); ?></td>
        </tr>
        <tr>
            <td><strong>Modelo da Máquina de Ensaio:</strong></td>
            <td><?php echo htmlspecialchars($modelo_maquina_de_ensaio); ?></td>
        </tr>
        <tr>
            <td><strong>Certificado de Calibração da Máquina:</strong></td>
            <td><?php echo htmlspecialchars($certificado_de_calibracao_maquina_de_ensaio); ?></td>
        </tr>
        <tr>
            <td><strong>Maquina Auxiliar:</strong></td>
            <td><?php echo htmlspecialchars($paquimetro_universal); ?></td>
        </tr>
        <tr>
            <td><strong>Certificado de Calibração do Maquina Auxiliar:</strong></td>
            <td><?php echo htmlspecialchars($certificado_de_calibracao_paquimetro_universal); ?></td>
        </tr>
        <tr>
            <td><strong>Equipamento Auxiliar:</strong></td>
            <td><?php echo htmlspecialchars($maquina_auxiliar); ?></td>
        </tr>
        <tr>
            <td><strong>Termohigrômetro:</strong></td>
            <td><?php echo htmlspecialchars($termohigrometro); ?></td>
        </tr>
        <tr>
            <td><strong>Certificado de Calibração do Termohigrômetro:</strong></td>
            <td><?php echo htmlspecialchars($certificado_de_calibracao_termohigrometro); ?></td>
        </tr>
        <tr>
            <td><strong>Data da última modificação:</strong></td>
            <td><?php echo htmlspecialchars($data_modificacao); ?></td>
        </tr>
    </table>

    <form id="pdfForm" method="POST" action="../actions/makimetalografia.php" enctype="multipart/form-data">



        <h2>Dados que serão Atualizados</h2>
        <table>
        <tr>
            <td><strong><label for="versao_maquinaN">Versão da Maquina:</label><br></strong></td>
            <td><input type="text" id="versao_maquinaN" name="versao_maquinaN" maxlength="188"          value="<?php echo htmlspecialchars($versao_maquina); ?>" ><br><br></td>
        </tr>
        <tr>
            <td><strong> <label for="maquina_de_ensaio_universalN">Maquina do Ensaio:</label><br></strong></td>
            <td><input type="text" id="maquina_de_ensaio_universalN"   name="maquina_de_ensaio_universalN"   maxlength="194"          value="<?php echo htmlspecialchars($maquina_de_ensaio_universal); ?>" ><br></td>
        </tr>
        
        <tr>
            <td><strong><label for="modelo_maquina_de_ensaioN">Modelo da Maquina do Ensaio:</label><br></strong></td>
            <td>    <input type="text" id="modelo_maquina_de_ensaioN"   name="modelo_maquina_de_ensaioN"   maxlength="194"          value="<?php echo htmlspecialchars($modelo_maquina_de_ensaio); ?>" ><br></td>
        </tr>
        <tr>
            <td><strong>    <label for="certificado_de_calibracao_maquina_de_ensaioN">Certificado da Maquina:</label><br></strong></td>
            <td>    <input type="text" id="certificado_de_calibracao_maquina_de_ensaioN" name="certificado_de_calibracao_maquina_de_ensaioN" maxlength="188"          value="<?php echo htmlspecialchars($certificado_de_calibracao_maquina_de_ensaio); ?>" ><br><br></td>
        </tr>
        <tr>
            <td><strong><label for="paquimetro_universalN">Maquina Auxiliar:</label><br></strong></td>
            <td>    <input type="text" id="paquimetro_universalN"   name="paquimetro_universalN"   maxlength="194"          value="<?php echo htmlspecialchars($paquimetro_universal); ?>" ><br></td>
        </tr>
        <tr>
            <td><strong><label for="certificado_de_calibracao_paquimetro_universalN">Certificado do Paquimetro:</label><br></strong></td>
            <td>    <input type="text" id="certificado_de_calibracao_paquimetro_universalN" name="certificado_de_calibracao_paquimetro_universalN" maxlength="188"          value="<?php echo htmlspecialchars($certificado_de_calibracao_paquimetro_universal); ?>" ><br><br></td>
        </tr>
        <tr>
            <td><strong><label for="maquina_auxiliarN">Equipamento Auxiliar:</label><br></strong></td>
            <td>    <input type="text" id="maquina_auxiliarN"   name="maquina_auxiliarN"   maxlength="194"          value="<?php echo htmlspecialchars($maquina_auxiliar); ?>" ><br></td>
        </tr>
        <tr>
            <td><strong> <label for="termohigrometroN">Termohigrometro:</label><br></strong></td>
            <td>    <input type="text" id="termohigrometroN"   name="termohigrometroN"   maxlength="194"          value="<?php echo htmlspecialchars($termohigrometro); ?>" ><br></td>
        </tr>
        <tr>
            <td><strong>   <label for="certificado_de_calibracao_termohigrometroN">Certificado do Termohigrometro:</label><br></strong></td>
            <td><input type="text" id="certificado_de_calibracao_termohigrometroN" name="certificado_de_calibracao_termohigrometroN" maxlength="188"          value="<?php echo htmlspecialchars($certificado_de_calibracao_termohigrometro); ?>" ><br><br>            </td>
        </tr>
        </table>


        <!-- Campos ocultos para enviar os dados atuais (caso precise usá-los na atualização) -->
        <input type="hidden" name="CODM" value="<?php echo htmlspecialchars($codm); ?>">
        <input type="hidden" name="versao_maquina" value="<?php echo htmlspecialchars($versao_maquina); ?>">
        <input type="hidden" name="maquina_de_ensaio_universal" value="<?php echo htmlspecialchars($maquina_de_ensaio_universal); ?>">
        <input type="hidden" name="modelo_maquina_de_ensaio" value="<?php echo htmlspecialchars($modelo_maquina_de_ensaio); ?>">
        <input type="hidden" name="certificado_de_calibracao_maquina_de_ensaio" value="<?php echo htmlspecialchars($certificado_de_calibracao_maquina_de_ensaio); ?>">
        <input type="hidden" name="paquimetro_universal" value="<?php echo htmlspecialchars($paquimetro_universal); ?>">
        <input type="hidden" name="certificado_de_calibracao_paquimetro_universal" value="<?php echo htmlspecialchars($certificado_de_calibracao_paquimetro_universal); ?>">
        <input type="hidden" name="termohigrometro" value="<?php echo htmlspecialchars($termohigrometro); ?>">
        <input type="hidden" name="certificado_de_calibracao_termohigrometro" value="<?php echo htmlspecialchars($certificado_de_calibracao_termohigrometro); ?>">

        <br>
        <button class="bts" type="submit">Salvar Atualizações</button>
    </form>

    <?php
    // Fecha a conexão
    $dbMaquinas->close();
    ?>
</body>
</html>
