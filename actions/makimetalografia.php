<?php
session_start();
ini_set('default_charset', 'UTF-8');

require_once '../config.php';

// Use a prepared statement to prevent SQL injection
try {
    $conn = connectToDatabase('maquinas');

    // Get the max CODM and increment it
    $sql_max_codm = "SELECT MAX(CODM) as max_codm FROM analise_metalografica";
    $result = $conn->query($sql_max_codm);
    $row = $result->fetch_assoc();
    $codm = ($row['max_codm'] ?? 0) + 1;

    // --- Get Data from POST ---
    // Sanitize and collect all other form data
    $versao_maquinaN = $_POST['versao_maquinaN'] ?? '';
    $maquina_de_ensaio_universalN = $_POST['maquina_de_ensaio_universalN'] ?? '';
    $modelo_maquina_de_ensaioN = $_POST['modelo_maquina_de_ensaioN'] ?? '';
    $certificado_de_calibracao_maquina_de_ensaioN = $_POST['certificado_de_calibracao_maquina_de_ensaioN'] ?? '';
    $paquimetro_universalN = $_POST['paquimetro_universalN'] ?? '';
    $certificado_de_calibracao_paquimetro_universalN = $_POST['certificado_de_calibracao_paquimetro_universalN'] ?? '';
    $maquina_auxiliarN = $_POST['maquina_auxiliarN'] ?? '';
    $termohigrometroN = $_POST['termohigrometroN'] ?? '';
    $certificado_de_calibracao_termohigrometroN = $_POST['certificado_de_calibracao_termohigrometroN'] ?? '';

    
    // --- Prepare SQL INSERT Statement ---
    // A new row is inserted for each update to create a version history.
    // `data_modificacao` is set to the current time.
    $sql_insert = "INSERT INTO analise_metalografica (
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
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";

    $stmt = $conn->prepare($sql_insert);
    
    // Bind parameters
    $stmt->bind_param("isssssssss",
        $codm,
        $versao_maquinaN,
        $maquina_de_ensaio_universalN,
        $modelo_maquina_de_ensaioN,
        $certificado_de_calibracao_maquina_de_ensaioN,
        $paquimetro_universalN,
        $certificado_de_calibracao_paquimetro_universalN,
        $maquina_auxiliarN,
        $termohigrometroN,
        $certificado_de_calibracao_termohigrometroN
    );

    // Execute the statement
    if ($stmt->execute()) {
        // Redirect back to a relevant page, e.g., the machine list
        header("Location: /selecionarmaki.html");
        exit();
    } else {
        throw new Exception("Erro ao inserir nova versão da máquina: " . $stmt->error);
    }

} catch (Exception $e) {
    // Handle errors
    http_response_code(500);
    // Provide a more user-friendly error message
    echo "Ocorreu um erro ao processar sua solicitação. Por favor, tente novamente. Detalhes: " . $e->getMessage();
} finally {
    // Ensure the connection is closed
    if (isset($stmt)) {
        $stmt->close();
    }
    if (isset($conn)) {
        $conn->close();
    }
}
?>