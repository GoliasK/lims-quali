<?php
require_once '../config.php'; // Ensure correct path to config file

// Connect to the 'cliente' database
$conn = connectToDatabase('cliente');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["arquivo_excel"])) {
    // Check for errors in file upload
    if ($_FILES["arquivo_excel"]["error"] !== UPLOAD_ERR_OK) {
        die("Erro no upload do arquivo. Código do erro: " . $_FILES["arquivo_excel"]["error"]);
    }

    $file_tmp_path = $_FILES["arquivo_excel"]["tmp_name"];
    $file_name = $_FILES["arquivo_excel"]["name"];
    $file_extension = pathinfo($file_name, PATHINFO_EXTENSION);

    // Ensure the file is a CSV
    if (strtolower($file_extension) !== 'csv') {
        die("Erro: Por favor, envie um arquivo no formato .csv");
    }

    try {
        // Prepare statement for insertion
        $sql = "INSERT INTO clientes (
            COD_CLIENTE,
            COD,
            CNPJ,
            TELEFONE_1,
            EMAIL,
            Endereco
        ) VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            throw new Exception("Falha ao preparar a declaração: " . $conn->error);
        }

        // Open the CSV file for reading
        if (($handle = fopen($file_tmp_path, "r")) !== FALSE) {
            
            // --- Delimiter auto-detection ---
            $firstLine = fgets($handle);
            rewind($handle); // Go back to the start of the file
        
            $commaCount = substr_count($firstLine, ',');
            $semicolonCount = substr_count($firstLine, ';');
        
            $delimiter = ($semicolonCount > $commaCount) ? ';' : ',';
            echo "Delimitador detectado: '<strong>" . $delimiter . "</strong>'<br><br>";
            // --- End of detection ---

            // Skip the header row (first line) using the detected delimiter
            fgetcsv($handle, 1000, $delimiter);

            $rowCount = 1; // Start from 1 as header is skipped
            echo "Iniciando importação...<br>";

            // Loop through the CSV rows
            while (($data = fgetcsv($handle, 1000, $delimiter)) !== FALSE) {
                $rowCount++;

                // Convert each piece of data from Windows-1252 (common for Excel) to UTF-8
                $utf8_data = array_map(function($str) {
                    return mb_convert_encoding($str, 'UTF-8', 'Windows-1252');
                }, $data);

                // Expected columns from the UTF-8 converted data
                $cod_cliente = !empty($utf8_data[0]) ? $utf8_data[0] : null;  // A - Nº
                $nome_cliente = !empty($utf8_data[1]) ? $utf8_data[1] : null; // B - Nome do Cliente
                $cnpj = !empty($utf8_data[2]) ? $utf8_data[2] : null;         // C - CNPJ
                // Col D and E are ignored
                $telefone = !empty($utf8_data[5]) ? $utf8_data[5] : null;     // F - Telefone
                $email = !empty($utf8_data[6]) ? $utf8_data[6] : null;        // G - Email
                $localidade = !empty($utf8_data[7]) ? $utf8_data[7] : null;   // H - Localidade

                // A simple validation to skip empty rows
                if (is_null($cod_cliente) && is_null($nome_cliente)) {
                    continue;
                }
                
                // Bind parameters to the prepared statement
                // Types: i=integer, s=string. Assuming COD_CLIENTE is integer.
                $stmt->bind_param("isssss",
                    $cod_cliente,
                    $nome_cliente,
                    $cnpj,
                    $telefone,
                    $email,
                    $localidade
                );

                // Use a non-null string for display to avoid warnings
                $nome_cliente_display = $nome_cliente ?? '';

                if ($stmt->execute()) {
                    echo "Linha $rowCount: Registro inserido com sucesso para o cliente: " . htmlspecialchars($nome_cliente_display) . "<br>";
                } else {
                    echo "<strong style='color:red;'>Erro na linha $rowCount:</strong> Não foi possível inserir o cliente " . htmlspecialchars($nome_cliente_display) . " - " . $stmt->error . "<br>";
                }
            }
            fclose($handle);
            echo "<br><strong>Importação concluída.</strong>";
        } else {
            throw new Exception("Não foi possível abrir o arquivo CSV.");
        }

        $stmt->close();

    } catch (Exception $e) {
        echo "Erro ao processar o arquivo: " . $e->getMessage();
    } finally {
        if ($conn) {
            $conn->close();
        }
    }
} else {
    echo "Nenhum arquivo foi enviado ou método de requisição inválido.";
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        echo "<br>Verifique se o nome do campo de upload no formulário HTML é 'arquivo_excel'.";
    }
}
?>