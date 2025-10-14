<!-- Bem para aquele que vir a ler esse codigo futuramente, eu gostaria de dizer que enquanto eu codava ele,apenas duas pessoas entendia como ele funcionava 
apenas eu e o Murrei( minha esquisofrenia), agora apenas o Murrei! -->


<?php
require_once '../config.php';

// Função para obter a quantidade de cada tipo de processo para uma determinada OS
function obterQuantidadesProcessos($ordenservico, $connCadastro, $connRelatorios) {
    // Consulta SQL para buscar a última versão registrada para a OS fornecida
    $sql = "SELECT MAX(versao) AS ultima_versao FROM amostra WHERE id = ?";
    
    // Preparação da consulta
    $stmt = $connCadastro->prepare($sql);
    $stmt->bind_param("i", $ordenservico); // Use $ordenservico directly
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Verifica se a consulta retornou resultados
    if ($result->num_rows > 0) {
        // Obtém o resultado da consulta
        $row = $result->fetch_assoc();
        // Fecha a declaração
        $stmt->close();
    } else {
        $stmt->close();
        return array(); // No version found, return empty
    }

    // Consulta SQL para obter as quantidades de cada tipo de processo para a OS especificada
    // Usando prepared statement para evitar SQL injection
    $sql = "SELECT analise_macrografica, analise_metalografica, analise_quimica, 
            analise_falhas, camada_endurecida, ensaio_achatamento, ensaio_achatamento_reverso, 
            ensaio_corrosao_g36, ensaio_corrosao_g48, ensaio_desgaste, ensaio_dobramento_face_raiz_asme, 
            ensaio_dobramento_face_raiz_awsd1, ensaio_dobramento_lateral_asme, ensaio_dobramento_lateral_awsd1, 
            ensaio_durezahb, ensaio_durezahrc, ensaio_durezahv, ensaio_dureza_n133_hv, ensaio_expansao, 
            ensaio_flangamento, ensaio_nick_breack, ensaio_tracao, ensaio_tracao_solda_asme_ix, 
            ensaio_tracao_solda_awsd1, impacto_charpy, macrografia_asmed1, macrografica_asme_ix, 
            medicao_camada_endurecimento, teste_de_fratura_asme_ix, teste_fratura_aws1, tratamento_termico_cps 
            FROM id WHERE nome = ?";

    $stmt = $connRelatorios->prepare($sql);
    $stmt->bind_param("s", $ordenservico);
    $stmt->execute();
    $result = $stmt->get_result();

    // Verifica se a consulta retornou resultados
    if ($result->num_rows > 0) {
        // Retorna os resultados como um array associativo
        $data = $result->fetch_assoc();
        $stmt->close();
        return $data;
    } else {
        // Se a OS não foi encontrada, retorna um array vazio
        $stmt->close();
        return array();
    }
}
?>
