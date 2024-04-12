<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ensaio de Tração</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        /* Add your CSS styles here */
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 20px;
        }
        h1, h2, h3 {
            margin-top: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <form action="processar_dados.php" method="post">
        <?php
        session_start(); // Inicie a sessão
        
        // Verifica se o formulário foi enviado
       
            // Evite injeção de SQL usando prepared statements
            $ordem_servico = $_POST['ordem_servico'] ;
            $_SESSION['ordem_servico'] = $ordem_servico;
            $servername = "localhost";
            $username = "root";
            $password = "";
            $database = "cadastro";

            // Conexão com o banco de dados 'cadastro'
            $conn = new mysqli($servername, $username, $password, $database);

            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            $sql = "SELECT versao from cadastro ";
            
            // Evite a redefinição da variável $database
            $database_relatorios = "relatorios";
            $ronn = new mysqli($servername, $username, $password, $database_relatorios);

            if ($ronn->connect_error) {
                die("Falha na conexão com o banco de dados 'relatorios': " . $ronn->connect_error);
            }

            // Evite a redefinição da variável $database
            $database_material = "material";
            $port = 3306;
            $monn = new mysqli($servername, $username, $password, $database_material, $port);

            if ($monn->connect_error) {
                die("Falha na conexão com o banco de dados 'material': " . $monn->connect_error);
            }

            // Evite injeção de SQL usando prepared statements
            $stmtc = $conn->prepare("SELECT id, cliente, amostra, material, COD_CLIENTE, versao FROM amostra WHERE id=?  ORDER BY versao DESC LIMIT 1");
            $stmtc->bind_param("i", $ordem_servico);
            $stmtc->execute();
            $stmtc->bind_result($id, $cliente, $amostra, $material, $COD_CLIENTE, $versao);

            if ($stmtc->fetch()) {
                $_SESSION['versao'] = $versao;
                $_SESSION['id'] = $id;
                $_SESSION['cliente'] = $cliente;
                $_SESSION['amostra'] = $amostra;
                $_SESSION['material'] = $material;
                $_SESSION['COD_CLIENTE'] = $COD_CLIENTE;
                
            } else {
                echo "Error: Não foi possível encontrar os dados da amostra.";
            }
            echo $versao;
            // Evite injeção de SQL usando prepared statements
            $stmtm = $monn->prepare("SELECT Limite_Resistencia_min, Limite_Escoamento_min, Alongamento_min, Reducao_Area_min, Limite_Resistencia_max, Limite_Escoamento_max, Alongamento_max, Reducao_Area_max FROM especificacao WHERE amostra = ?");
            $stmtm->bind_param("s", $material);
            $stmtm->execute();
            $stmtm->bind_result($Limite_Resistencia_min, $Limite_Escoamento_min, $Alongamento_min, $Reducao_Area_min, $Limite_Resistencia_max, $Limite_Escoamento_max, $Alongamento_max, $Reducao_Area_max);
            
            
            if ($stmtm->fetch()) {
                echo $Limite_Resistencia_min;
                echo $Limite_Escoamento_min;
                echo $Alongamento_min;
                echo $Reducao_Area_min;
                echo $Limite_Resistencia_max;
                echo $Limite_Escoamento_max;
                echo $Alongamento_max;
                echo $Reducao_Area_max;
            } else {
                echo "Error: " . $stmtm->error;
            }
          

        
        $reception_date = "12/04/2024";
$conclusion_date = "14/04/2024";
$technical_personnel = "Nome do Técnico";
    
        ?>
        <h1>Ensaio de Tração</h1>
        <h2>Informações do Cliente</h2>    
        <p>Versão: <?php echo htmlspecialchars($_SESSION['versao'] ); ?></p>
        <p>Nome do Cliente: <?php echo htmlspecialchars($_SESSION['cliente'] ); ?></p>
        
        <h2>Teste Solicitado</h2>  
        <p>Teste(s)/Análise(s) Solicitado(a): Ensaio de Tração</p>

        <h2>Resultados</h2>
        <table>
            <tr>
                <td>Min.</td>
                <td><?php echo $Limite_Resistencia_min ?></td>
                <td><?php echo $Limite_Escoamento_min ; ?></td>
                <td><?php echo $Alongamento_min ; ?></td>
                <td><?php echo $Reducao_Area_min  ?></td>
            </tr>
            <tr>
                <td>Max.</td>
                <td><?php echo $Limite_Resistencia_max ; ?></td>
                <td><?php echo $Limite_Escoamento_max ; ?></td>
                <td><?php echo $Alongamento_max ; ?></td>
                <td><?php echo $Reducao_Area_max ; ?></td>
            </tr>
            
            
            <tr>
                <td>Obtido.</td>
                <td><input type="number" id="Limite_Resistencia" name="Limite_Resistencia" placeholder="-" step="0.001"></td>
                <td><input type="number" id="Limite_Escoamento" name="Limite_Escoamento" placeholder="-" step="0.001"></td>
                <td><input type="number" id="Alongamento" name="Alongamento" placeholder="-" step="0.001"></td>
                <td><input type="number" id="Reducao_Area" name="Reducao_Area" placeholder="-" step="0.001"></td>
            </tr>
        </table>

        
        <h2>Conclusão/Observação</h2>

        <label for="conclusao">Conclusão:</label><br>
        <input type="text" id="conclusao" name="conclusao" value="  "><br>
        <label for="comentarios">Comentários:</label><br>
        <input type="text" id="comentarios" name="comentarios" value="  "><br><br>
        


        <h2>Equipamentos Utilizados para Teste</h2>
        <ul>
            <li>Máquina de Teste Universal EQ-QS: 006 Modelo: UPB-20</li>
            <li>Paquímetro Universal: EQ-QS: 008</li>
            <li>Termo-higrômetro EQ-QS: 012</li>
        </ul>
    
        <h2>Procedimentos/Métodos</h2>
        <p>As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.</p>

        <h2>Padrões de Referência</h2>
        <p>ASTM E751</p>

        <h2>Data de Recebimento & Responsabilidade Técnica</h2>
        <p>Data de Recebimento: <?= $reception_date ; ?></p>
        <p>Data de Conclusão: <?= $conclusion_date ; ?></p>
        <p>Pessoal Técnico: <?= $technical_personnel; ?></p>
        <input type="submit" value="Salvar">
    </form>
</body>
</html>
