<!-- Bem para aquele que vir a ler esse codigo futuramente, eu gostaria de dizer que enquanto eu codava ele,apenas duas pessoas entendia como ele funcionava 
apenas eu e o Murrei( minha esquisofrenia), agora apenas o Murrei! -->
<?php
require_once '../config.php';
$conn = connectToDatabase('cliente');

echo <<<HTML
  <link rel="stylesheet" href="../css/stylec.css"> 
   <link rel='stylesheet' href='../style.css'> 
   
<style>
  body {
    font-family: 'Segoe UI', sans-serif;
    background-color: #ffffffff;
    color: #000000ff;
    padding: 20px;
  }

  h2 {
    margin-top: 40px;
    font-size: 22px;
    color: #000000ff;
    border-left: 5px solid #0faeee;
    padding-left: 10px;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
    background-color: #ffffffff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  }

  td, th {
    padding: 12px 16px;
    border-bottom: 1px solid  #d0d1d4;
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
    color:  #000000ff;
  }

  input[type="text"] {
    width: 100%;
    padding: 8px 10px;
    border: 1px solid  #d0d1d4;
    border-radius: 4px;
    font-size: 14px;
    transition: border-color 0.3s;
  }

  input[type="text"]:focus {
     padding: 8px;
  font-size: 1rem;
  border-radius: 6px;
  border: 1px solid  #d0d1d4;
  background-color: #fff; /* se estiver em tema escuro, pode mudar */
  color: #000;
}

  input[type="submit"] {
    background-color: #0faeee;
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
    background-color: #0faeee;
  }


</style>
  
<header class="cabecalho">
    <nav class="cabecalho__menu">
        <a class="cabecalho__menu__link" href="../index.html">Home</a>
        <a class="cabecalho__menu__link" href="../cadastro_cliente.html">Cadastro Cliente</a>
        <a class="cabecalho__menu__link" href="../banco-de-dados.php">Banco dos Clientes</a>
        <a class="cabecalho__menu__link" href="../editar_cliente.html">Editar Cliente</a>
        <a class="cabecalho__menu__link" href="../selecionaros.html">Relatórios</a>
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
        // 
        echo "<input type='hidden' name='COD_CLIENTE' value='" . htmlspecialchars($cliente['COD_CLIENTE']) . "'>";
        echo "<input type='hidden' name='Endereco' value='" . htmlspecialchars($cliente['Endereco']) . "'>";
        // Campos para edição
        echo "<h2>Editar Dados</h2><table><tbody>";
        foreach ([
            'COD', 'TELEFONE_1', 'TELEFONE_2', 'TELEFONE_3', 'TELEFONE_4',
            'CNPJ', 'IE', 'EMAIL', 'END_EMPRESA', 'END_CORRESPONDENCIA'
        ] as $field) {
            echo "<tr><td>$field:</td><td><input type='text' name='$field' value='" . htmlspecialchars($cliente[$field]) . "'></td></tr>";
        } echo "<h2>Editar Dados</h2><table><tbody>";
        echo "</tbody></table>";

        echo "<input type='submit' value='Salvar Alterações'>";
        echo "</form>";
    } else {
        echo "<p style='color: red;'>Cliente não encontrado.</p>";
    }
// Max: OK, Winchester: +/- Chrollo: Ok, Abigail: Ok, Vaticano: -/+  
// considerando a parte que ta faltando de cada um eu vou precisar refazer parte da história 

    $stmt->close();
    $conn->close();
} else {
    echo "<p style='color: red;'>Código do cliente não enviado ou método inválido.</p>";
}
?>
