<!-- Bem para aquele que vir a ler esse codigo futuramente, eu gostaria de dizer que enquanto eu codava ele,apenas duas pessoas entendia como ele funcionava 
apenas eu e o Murrei( minha esquisofrenia), agora apenas o Murrei! -->
<?php
require_once '../config.php';
$conn = connectToDatabase('cadastro');

$numeroversao = $_POST['numeroversao'] ?? null;
$row = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $numeroversao) {
    // evite SQL injection simples
    $numeroversao_safe = mysqli_real_escape_string($conn, $numeroversao);
    $sql = "
        SELECT *
        FROM amostra
        WHERE versao = (
            SELECT MAX(versao) FROM amostra WHERE id = '$numeroversao_safe'
        )
        LIMIT 1;
    ";
    if ($res = mysqli_query($conn, $sql)) {
        if (mysqli_num_rows($res) > 0) {
            $row = mysqli_fetch_assoc($res);
        }
        mysqli_free_result($res);
    }
}
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Amostras</title>
    <link rel="stylesheet" href="././css/stylec.css">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f3f4f6;
            color: #333;
            margin: 0;
        }
        .page-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .cabecalho {
            background: #fff;
            border-bottom: 1px solid #ddd;
            padding: 10px 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .cabecalho__menu__link {
            margin: 0 12px;
            text-decoration: none;
            font-weight: 500;
            color: #444;
            transition: color 0.3s;
        }
        .cabecalho__menu__link:hover { color: #4c53af; }

        form {
            max-width: 98%;
            margin: 20px auto;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .tabela-container {
            margin-bottom: 25px;
            padding: 15px;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            background-color: #fafafa;
        }
        .tabela-container h2 {
            font-size: 1.2rem;
            margin-bottom: 12px;
            color: #4c53af;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        table { width: 100%; border-spacing: 10px; }
        td { padding: 6px 4px; vertical-align: middle; font-size: 0.95rem; }
        input[type='text'], select {
            width: 80%;
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 0.9rem;
            background-color: #fff;
        }
        input[type='text']:focus, select:focus {
            border-color: #4c53af;
            outline: none;
            box-shadow: 0 0 4px rgba(76,83,175,0.3);
        }
        .bts {
            background-color: #4c53af;
            color: white;
            padding: 10px 25px;
            margin-top: 15px;
            font-size: 1rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.1s;
        }
        .bts:hover { background-color: #3a4194; transform: scale(1.02); }
        .bts:active { transform: scale(0.98); }
        .center { text-align: center; }
        .muted { color: #777; }
    </style>
</head>
<body>
<header class="cabecalho">
    <nav class="cabecalho__menu">
        <a class="cabecalho__menu__link" href="/index.html">Home</a>
        <a class="cabecalho__menu__link" href="/cadastro.php">Cadastro</a>
        <a class="cabecalho__menu__link" href="/banco-de-dados.html">Banco de dados</a>
        <a class="cabecalho__menu__link" href="/editar.html">Editar Amostras</a>
        <a class="cabecalho__menu__link" href="/selecionaros.html">Relatórios</a>
    </nav>
</header>

<div class="page-container">
<?php if ($_SERVER['REQUEST_METHOD'] !== 'POST'): ?>
    <p class="center muted">O formulário não foi enviado.</p>

<?php elseif (!$numeroversao): ?>
    <p class="center muted">O campo <strong>numeroversao</strong> não foi enviado.</p>

<?php elseif (!$row): ?>
    <p class="center muted">Nenhum registro encontrado para a OS <strong><?php echo htmlspecialchars($numeroversao); ?></strong>.</p>

<?php else: ?>
<form method="post" action="process_edits.php">
    <!-- Dados Gerais -->
    <div class="tabela-container">
        <h2>Dados Gerais</h2>
        <table>
            <tbody>
            <tr>
                <td>OS:</td>
                <td><input type="text" name="os" value="<?php echo htmlspecialchars($row['id'] ?? ''); ?>"></td>
                <td>Versão:</td>
                <td><input type="text" name="versao" value="<?php echo htmlspecialchars($row['versao'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>Cliente:</td>
                <td>
                    <input type="text" id="client" name="cliente" required
                           value="<?php echo htmlspecialchars($row['cliente'] ?? ''); ?>">
                    <select id="clientDropdown"></select>
                    <span id="clientCode" style="display:none;"></span>
                   <input type="hidden" id="numOsInput" name="cliente_id">

                </td>
                <td>Amostra:</td>
                <td><input type="text" name="amostra" value="<?php echo htmlspecialchars($row['amostra'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>Fornecedor:</td>
                <td><input type="text" name="fornecedor" value="<?php echo htmlspecialchars($row['fornecedor'] ?? ''); ?>"></td>
                <td>Material:</td>
                <td>
                    <input type="text" id="material" name="material" value="<?php echo htmlspecialchars($row['material'] ?? ''); ?>">
                    <select id="materialDropdown" name="materialDropdown"></select>

                    <!-- placeholders p/ scripts -->
                    <span id="IdmaterialInput" style="display:none;"></span>
                    <span id="idMaterial" style="display:none;"></span>
                    <span id="materialIdInput" style="display:none;"></span>
                    <input type="hidden" id="Idmaterial_">
                    <input type="hidden" id="Idmaterial">
                    <input type="hidden" id="secreto">
                    <input type="hidden" id="IdmaterialInput_">
                </td>
            </tr>
            
            </tbody>
        </table>
    </div>

    <!-- Bloco 1 - Análise ou Ensaios -->
    <div class="tabela-container">
        <h2>Análise ou Ensaios</h2>
        <table>
            <tbody>
            <tr>
                <td>Análise Macrográfica:</td>
                <td><input type="text" name="analise_falhas" value="<?php echo htmlspecialchars($row['analise_falhas'] ?? ''); ?>"></td>
                <td>Analise Macrografica:</td>
                <td><input type="text" name="analise_macrografica" value="<?php echo htmlspecialchars($row['analise_macrografica'] ?? ''); ?>"></td>
                <td>Macrografia ASMED1:</td>
                <td><input type="text" name="macrografia_ASMED1" value="<?php echo htmlspecialchars($row['macrografia_ASMED1'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>Macrografia ASME IX:</td>
                <td><input type="text" name="macrografica_ASME_IX" value="<?php echo htmlspecialchars($row['macrografica_ASME_IX'] ?? ''); ?>"></td>
                <td>Análise Metalográfica:</td>
                <td><input type="text" name="analise_metalografica" value="<?php echo htmlspecialchars($row['analise_metalografica'] ?? ''); ?>"></td>
                <td>Análise Química:</td>
                <td><input type="text" name="analise_quimica" value="<?php echo htmlspecialchars($row['analise_quimica'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>Camada Endurecida:</td>
                <td><input type="text" name="camada_endurecida" value="<?php echo htmlspecialchars($row['camada_endurecida'] ?? ''); ?>"></td>
                <td>Impacto Charpy:</td>
                <td><input type="text" name="impacto_charpy" value="<?php echo htmlspecialchars($row['impacto_charpy'] ?? ''); ?>"></td>
            </tr>
            </tbody>
        </table>
    </div>

    <!-- Bloco 2 - Análise ou Ensaios -->
    <div class="tabela-container">
        <h2>Análise ou Ensaios</h2>
        <table>
            <tbody>
            <tr>
                <td>Ensaio de Achatamento:</td>
                <td><input type="text" name="ensaio_achatamento" value="<?php echo htmlspecialchars($row['ensaio_achatamento'] ?? ''); ?>"></td>
                <td>Ensaio de Achatamento Reverso:</td>
                <td><input type="text" name="ensaio_achatamento_reverso" value="<?php echo htmlspecialchars($row['ensaio_achatamento_reverso'] ?? ''); ?>"></td>
                <td>Ensaio de Corrosão G36:</td>
                <td><input type="text" name="ensaio_corrosao_G36" value="<?php echo htmlspecialchars($row['ensaio_corrosao_G36'] ?? ''); ?>"></td>
                <td>Ensaio de Corrosão G48:</td>
                <td><input type="text" name="ensaio_corrosão_G48" value="<?php echo htmlspecialchars($row['ensaio_corrosão_G48'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>Ensaio de Dobramento Face Raiz AWSD1:</td>
                <td><input type="text" name="ensaio_dobramento_face_raiz_AWSD1" value="<?php echo htmlspecialchars($row['ensaio_dobramento_face_raiz_AWSD1'] ?? ''); ?>"></td>
                <td>Ensaio de Dobramento Face Raiz ASME:</td>
                <td><input type="text" name="ensaio_dobramento_face_raiz_ASME" value="<?php echo htmlspecialchars($row['ensaio_dobramento_face_raiz_ASME'] ?? ''); ?>"></td>
                <td>Ensaio de Dobramento Lateral ASME:</td>
                <td><input type="text" name="ensaio_dobramento_lateral_ASME" value="<?php echo htmlspecialchars($row['ensaio_dobramento_lateral_ASME'] ?? ''); ?>"></td>
                <td>Ensaio de Dobramento Lateral AWSD1:</td>
                <td><input type="text" name="ensaio_dobramento_lateral_AWSD1" value="<?php echo htmlspecialchars($row['ensaio_dobramento_lateral_AWSD1'] ?? ''); ?>"></td>
            </tr>
            </tbody>
        </table>
    </div>

    <!-- Bloco 3 - Análise ou Ensaios -->
    <div class="tabela-container">
        <h2>Análise ou Ensaios</h2>
        <table>
            <tbody>
            <tr>
                <td>Ensaio de Desgaste:</td>
                <td><input type="text" name="ensaio_desgaste" value="<?php echo htmlspecialchars($row['ensaio_desgaste'] ?? ''); ?>"></td>
                <td>Ensaio de Dureza HRC:</td>
                <td><input type="text" name="ensaio_durezaHRC" value="<?php echo htmlspecialchars($row['ensaio_durezaHRC'] ?? ''); ?>"></td>
                <td>Ensaio de Dureza HB:</td>
                <td><input type="text" name="ensaio_durezaHB" value="<?php echo htmlspecialchars($row['ensaio_durezaHB'] ?? ''); ?>"></td>
                <td>Ensaio de Dureza HV:</td>
                <td><input type="text" name="ensaio_durezaHV" value="<?php echo htmlspecialchars($row['ensaio_durezaHV'] ?? ''); ?>"></td>
                <td>Ensaio de Dureza N133 HV:</td>
                <td><input type="text" name="ensaio_dureza_N133_HV" value="<?php echo htmlspecialchars($row['ensaio_dureza_N133_HV'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>Ensaio de Expansão:</td>
                <td><input type="text" name="ensaio_expansao" value="<?php echo htmlspecialchars($row['ensaio_expansao'] ?? ''); ?>"></td>
                <td>Ensaio de Flangamento:</td>
                <td><input type="text" name="ensaio_flangamento" value="<?php echo htmlspecialchars($row['ensaio_flangamento'] ?? ''); ?>"></td>
                <td>Ensaio de Nick Breack:</td>
                <td><input type="text" name="ensaio_nick_breack" value="<?php echo htmlspecialchars($row['ensaio_nick_breack'] ?? ''); ?>"></td>
                <td>Ensaio de Tração:</td>
                <td><input type="text" name="ensaio_tracao" value="<?php echo htmlspecialchars($row['ensaio_tracao'] ?? ''); ?>"></td>
            </tr>
            </tbody>
        </table>
    </div>

    <!-- Bloco 4 - Análise ou Ensaios -->
    <div class="tabela-container">
        <h2>Análise ou Ensaios</h2>
        <table>
            <tbody>
            <tr>
                <td>Ensaio de Tração Solda AWSD1:</td>
                <td><input type="text" name="ensaio_tracao_solda_AWSD1" value="<?php echo htmlspecialchars($row['ensaio_tracao_solda_AWSD1'] ?? ''); ?>"></td>
                <td>Ensaio de Tração Solda ASME IX:</td>
                <td><input type="text" name="ensaio_tracao_solda_ASME_IX" value="<?php echo htmlspecialchars($row['ensaio_tracao_solda_ASME_IX'] ?? ''); ?>"></td>
                <td>Teste de Fratura ASME IX:</td>
                <td><input type="text" name="teste_de_fratura_ASME_IX" value="<?php echo htmlspecialchars($row['teste_de_fratura_ASME_IX'] ?? ''); ?>"></td>
                <td>Teste de Fratura AWS1:</td>
                <td><input type="text" name="teste_fratura_AWS1" value="<?php echo htmlspecialchars($row['teste_fratura_AWS1'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>Tratamento Térmico CPS:</td>
                <td><input type="text" name="tratamento_térmico_CPS" value="<?php echo htmlspecialchars($row['tratamento_térmico_CPS'] ?? ''); ?>"></td>
                <td>Medição de Camada de Endurecimento:</td>
                <td><input type="text" name="medicao_camada_endurecimento" value="<?php echo htmlspecialchars($row['medicao_camada_endurecimento'] ?? ''); ?>"></td>
                <td>Qualificação:</td>
                <td><input type="text" name="qualificação" value="<?php echo htmlspecialchars($row['qualificação'] ?? ''); ?>"></td>
                <td>Especificação:</td>
                <td><input type="text" name="especificacao" value="<?php echo htmlspecialchars($row['especificacao'] ?? ''); ?>"></td>
            </tr>
            </tbody>
        </table>
    </div>

    <!-- Detalhes -->
    <div class="tabela-container">
        <h2>Detalhes :</h2>
        <table>
            <tbody>
            <tr>
                <td>Prioridade:</td>
                <td><input type="text" name="prioridade" value="<?php echo htmlspecialchars($row['prioridade'] ?? ''); ?>"></td>
                <td>Técnico Responsável:</td>
                <td><input type="text" name="tecnico_responsavel" value="<?php echo htmlspecialchars($row['tecnico_responsavel'] ?? ''); ?>"></td>
                <td>Mês:</td>
                <td><input type="text" name="mes" value="<?php echo htmlspecialchars($row['mes'] ?? ''); ?>"></td>
                <td>Data de Entrada:</td>
                <td><input type="text" name="data_entrada" value="<?php echo htmlspecialchars($row['data_entrada'] ?? ''); ?>"></td>
                <td>Data Prevista:</td>
                <td><input type="text" name="data_prevista" value="<?php echo htmlspecialchars($row['data_prevista'] ?? ''); ?>"></td>
                <td>Data de Saída:</td>
                <td><input type="text" name="data_saida" value="<?php echo htmlspecialchars($row['data_saida'] ?? ''); ?>"></td>
            </tr>
            </tbody>
        </table>
    </div>

    <!-- Hidden + Submit -->
    <input type="hidden" name="numeroversao" value="<?php echo htmlspecialchars($numeroversao); ?>">
    <div class="center">
        <button class="bts" type="submit">Save Changes</button>
    </div>
</form>
<?php endif; ?>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Scripts: cliente -->
<script>
$(function () {
    var selectedClientId;
    $('#clientDropdown').on('change', function () {
        selectedClientId = $(this).find(':selected').data('client-id');
        $('#clientCode').text(selectedClientId);
        $('#numOsInput').val(selectedClientId);
    });
    $('#client').on('input', function () {
        const searchTerm = $(this).val();
        if (searchTerm.length >= 1) {
            $.ajax({
                url: 'select_clients.php',
                type: 'GET',
                data: { search: searchTerm, clientId: selectedClientId },
                success: function (response) {
                    $('#clientDropdown').html(response);
                    selectedClientId = $('#clientDropdown').find(':selected').data('client-id');
                    $('#clientCode').text(selectedClientId);
                    $('#numOsInput').val(selectedClientId);
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    console.log(textStatus, errorThrown);
                }
            });
        } else {
            $('#clientDropdown').empty();
            $('#clientCode').empty();
            $('#numOsInput').val('');
        }
    });
});
</script>

<!-- Scripts: material -->
<script>
$(function () {
    var selectedMaterialId;
    $('#materialDropdown').on('change', function () {
        selectedMaterialId = $(this).find(':selected').data('material-id');
        $('#IdmaterialInput').text(selectedMaterialId);
        $('#Idmaterial_').val(selectedMaterialId);
        $('#idMaterial').text(selectedMaterialId);
        $('#IdmaterialInput_').val(selectedMaterialId);
    });
    $('#material').on('input', function () {
        const searchTerm = $(this).val();
        if (searchTerm.length >= 1) {
            $.ajax({
                url: 'select_metais.php',
                type: 'GET',
                data: { search: searchTerm, materialId: selectedMaterialId },
                success: function (response) {
                    $('#materialDropdown').html(response);
                    selectedMaterialId = $('#materialDropdown').find(':selected').data('material-id');
                    $('#IdmaterialInput').text(selectedMaterialId);
                    $('#Idmaterial_').val(selectedMaterialId);
                    $('#idMaterial').text(selectedMaterialId);
                    $('#materialIdInput').text(selectedMaterialId);
                    $('#Idmaterial').val(selectedMaterialId);
                    $('#secreto').val(selectedMaterialId);
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    console.log(textStatus, errorThrown);
                }
            });
        } else {
            $('#IdmaterialInput').text('');
            $('#Idmaterial_').val('');
            $('#materialDropdown').empty();
            $('#idMaterial').text('');
        }
    });
    $('#material').on('keypress', function (event) {
        if (event.which === 13) {
            $(this).text(selectedMaterialId);
        }
    });
    $('#material').on('blur', function () {
        $(this).text(selectedMaterialId);
    });
});
</script>
</body>
</html>
