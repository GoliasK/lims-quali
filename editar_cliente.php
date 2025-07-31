<!-- Bem para aquele que vir a ler esse codigo futuramente, eu gostaria de dizer que enquanto eu codava ele,apenas duas pessoas entendia como ele funcionava 
apenas eu e o Murrei( minha esquisofrenia), agora apenas o Murrei! -->
<?php
require_once "conectorC.php";

echo <<<HTML
  <link rel="stylesheet" href="././css/stylec.css"> 
   <link rel='stylesheet' href='style.css'> 
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td, th {
            font-size: 16px;
            padding: 6px;
            border: 1px solid #ccc;
            text-align: center;
        }
        th {
            background-color: #f0f0f0;
            color: #333;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #e2e2e2;
        }
        h1 {
            position: sticky;
            top: 45px;
            background-color: white;
            z-index: 900;
        }
        .cabecalho {
    position: sticky;
    top: 0;
    background-color: white; /* Fundo branco para não ficar transparente */
    z-index: 1000; /* Para manter-se acima dos outros elementos */
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Opcional: um sombreamento suave */
}
h1 {
    position: sticky;
    top: 60px;
    background-color: white;
    z-index: 900;
    padding: 10px 0;
}

/* Barra de pesquisa fixa */
.barra-pesquisa-minimalista {
    position: fixed;
    top: 60px;
    right: 20px;
    z-index: 1000;
    display: flex;
    align-items: center;
    background-color: #1e1e1e;
    border: 1px solid #444;
    border-radius: 8px;
    padding: 6px 10px;
    width: 340px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.4);
}
.barra-pesquisa-minimalista input {
    flex: 1;
    border: none;
    background: transparent;
    color: #fff;
    font-size: 16px;
    outline: none;
     width: auto;
}

thead th {
    position: sticky;
    top: 106px; /* valor ajustado conforme seu layout fixo acima */
    background-color: #222; /* Fundo visível */
    color: #fff;
    z-index: 500;
    width: 200%;    
}
thead h1 {
    position: fixed;
    top: 75px; /* valor ajustado conforme seu layout fixo acima */
    background-color: #222; /* Fundo visível */
    color: #fff;
    z-index: 500;
    width: 200%;      
}
.titulo {
    width: 130%;
    margin: 0;
    padding: 15px 30px;
    background-color: #1e1e1e; /* ou a cor que você quiser */
    color: white;
    font-size: 24px;
    text-align: left; /* Alinha o texto à esquerda */
    position: sticky;
    top: 49px; /* Ajuste conforme o tamanho do menu fixo */
    z-index: 900;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}
.stunt {
    position: sticky;
    top: 100px; /* Ajuste conforme o tamanho do menu fixo */
    background-color: #1e1e1e; /* ou a cor que você quiser */
    color: white;
    font-size: 24px;
    text-align: left; /* Alinha o texto à esquerda */
    z-index: 900;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);

}

    </style>
  
<header class="cabecalho">
    <nav class="cabecalho__menu">
        <a class="cabecalho__menu__link" href="index.html">Home</a>
        <a class="cabecalho__menu__link" href="cadastro_cliente.html">Cadastro Cliente</a>
        <a class="cabecalho__menu__link" href="banco_de_clientes.html">Banco dos Clientes</a>
        <a class="cabecalho__menu__link" href="editar_cliente.html">Editar Cliente</a>
        <a class="cabecalho__menu__link" href="selecionaros.html">Relatórios</a>
    </nav>
</header>
HTML;

// Processamento
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["cliente_id"]) && !empty($_POST["cliente_id"])) {
    $cod_cliente = trim($_POST["cliente_id"]);

    $stmt = $conn->prepare("
        SELECT * FROM clientes 
        WHERE COD_CLIENTE = ? 
          AND versao = (
              SELECT MAX(versao) FROM clientes WHERE COD_CLIENTE = ?
          )
    ");
    $stmt->bind_param("ss", $cod_cliente, $cod_cliente);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $cliente = $result->fetch_assoc();

        echo "<form method='post' action='process_edits_clientes.php'>";
        echo "<h2 class'stunt'>Dados Atuais</h2><table>";

        foreach ([
            'COD', 'COD_CLIENTE', 'versao', 'TELEFONE_1', 'TELEFONE_2', 'TELEFONE_3',
            'TELEFONE_4', 'CNPJ', 'IE', 'EMAIL', 'END_EMPRESA', 'END_CORRESPONDENCIA'
        ] as $field) {
            echo "<tr><td><strong>$field:</strong></td><td>" . htmlspecialchars($cliente[$field]) . "</td></tr>";
        }
$versaoParaEnviar = ($cliente['versao'] == 0) ? 1 : $cliente['versao'];
echo "<input type='hidden' name='versao' value='" . htmlspecialchars($versaoParaEnviar) . "'>";


        // Campos ocultos
        echo "<input type='hidden' name='COD_CLIENTE' value='" . htmlspecialchars($cliente['COD_CLIENTE']) . "'>";
        echo "<input type='hidden' name='Endereco' value='" . htmlspecialchars($cliente['Endereco']) . "'>";
        // Campos para edição
        echo "<h2>Editar Dados</h2><table><tbody>";
        foreach ([
            'COD', 'TELEFONE_1', 'TELEFONE_2', 'TELEFONE_3', 'TELEFONE_4',
            'CNPJ', 'IE', 'EMAIL', 'END_EMPRESA', 'END_CORRESPONDENCIA'
        ] as $field) {
            echo "<tr><td>$field:</td><td><input type='text' name='$field' value='" . htmlspecialchars($cliente[$field]) . "'></td></tr>";
        }
        echo "</tbody></table>";

        echo "<input type='submit' value='Salvar Alterações'>";
        echo "</form>";
    } else {
        echo "<p style='color: red;'>Cliente não encontrado.</p>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "<p style='color: red;'>Código do cliente não enviado ou método inválido.</p>";
}
?>
