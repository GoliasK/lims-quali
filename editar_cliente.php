<!-- Bem para aquele que vir a ler esse codigo futuramente, eu gostaria de dizer que enquanto eu codava ele,apenas duas pessoas entendia como ele funcionava 
apenas eu e o Murrei( minha esquisofrenia), agora apenas o Murrei! -->
<?php
require_once "conectorC.php";

echo <<<HTML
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
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    background-color: #111;
    z-index: 1000;
    display: flex;
    justify-content: center;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    padding: 10px 0;
}

.cabecalho__menu {
    display: flex;
    gap: 20px;
}
.cabecalho__titulo {
    display: flex;
    gap: 20px;
}

.cabecalho__menu__link {
    color: #cceeff;
    font-weight: bold;
    text-decoration: none;
}

.cabecalho__menu__link:hover {
    color: #fff;
    text-decoration: underline;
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
require_once "conectorC.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cliente_id = $_POST['cliente_id'] ?? '';
    echo "esse é o cliente_id: " . $cliente_id . "<br><br>";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["cliente_id"]) && !empty($_POST["cliente_id"])) {
        
        // Atribuindo o valor corretamente
        $cod_cliente = $_POST["cliente_id"];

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
            echo "<div class='tabela-container'>";
            echo "<h2>Dados do Cliente</h2>";
            echo "<table><tbody>";

            // Gerando os campos com os dados do cliente
            echo "<tr><td>COD:</td><td><input type='text' name='COD' value='" . htmlspecialchars($cliente["COD"]) . "'></td></tr>";
            echo "<tr><td>COD_CLIENTE:</td><td><input type='text' name='COD_CLIENTE' value='" . htmlspecialchars($cliente["COD_CLIENTE"]) . "'></td></tr>";
            echo "<tr><td>Versão:</td><td><input type='text' name='versao' value='" . htmlspecialchars($cliente["versao"]) . "'></td></tr>";
            echo "<tr><td>Endereco:</td><td><input type='text' name='Endereco' value='" . htmlspecialchars($cliente["Endereco"]) . "'></td></tr>";
            echo "<tr><td>TELEFONE_1:</td><td><input type='text' name='TELEFONE_1' value='" . htmlspecialchars($cliente["TELEFONE_1"]) . "'></td></tr>";
            echo "<tr><td>TELEFONE_2:</td><td><input type='text' name='TELEFONE_2' value='" . htmlspecialchars($cliente["TELEFONE_2"]) . "'></td></tr>";
            echo "<tr><td>TELEFONE_3:</td><td><input type='text' name='TELEFONE_3' value='" . htmlspecialchars($cliente["TELEFONE_3"]) . "'></td></tr>";
            echo "<tr><td>TELEFONE_4:</td><td><input type='text' name='TELEFONE_4' value='" . htmlspecialchars($cliente["TELEFONE_4"]) . "'></td></tr>";
            echo "<tr><td>CNPJ:</td><td><input type='text' name='CNPJ' value='" . htmlspecialchars($cliente["CNPJ"]) . "'></td></tr>";
            echo "<tr><td>IE:</td><td><input type='text' name='IE' value='" . htmlspecialchars($cliente["IE"]) . "'></td></tr>";
            echo "<tr><td>EMAIL:</td><td><input type='text' name='EMAIL' value='" . htmlspecialchars($cliente["EMAIL"]) . "'></td></tr>";
            echo "<tr><td>END_EMPRESA:</td><td><input type='text' name='END_EMPRESA' value='" . htmlspecialchars($cliente["END_EMPRESA"]) . "'></td></tr>";
            echo "<tr><td>END_CORRESPONDENCIA:</td><td><input type='text' name='END_CORRESPONDENCIA' value='" . htmlspecialchars($cliente["END_CORRESPONDENCIA"]) . "'></td></tr>";

            echo "</tbody></table>";
            echo "<input type='submit' value='Salvar Alterações'>";
            echo "</div>";
            echo "</form>";
        } else {
            echo "<p style='color: red;'>Cliente não encontrado.</p>";
        }

        $stmt->close();
        $conn->close();
    } else {
        echo "<p style='color: red;'>Código do cliente não enviado!</p>";
    }
} else {
    echo "<p style='color: red;'>Método inválido de requisição.</p>";
}
?>
