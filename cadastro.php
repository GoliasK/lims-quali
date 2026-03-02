<?php require_once 'actions/auth_user.php'; ?>
<!-- Bem para aquele que vir a ler esse codigo futuramente, eu gostaria de dizer que enquanto eu codava ele,apenas duas pessoas entendia como ele funcionava 
apenas eu e o Murrei( minha esquisofrenia), agora apenas o Murrei! -->
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário de Cadastro</title>
    <link rel="stylesheet" href="./css/stylec.css">
 <style>
  .analise-container {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    max-width: 1200px; /* Aumentado para acomodar 3 colunas */
    margin: 20px auto;
  }

  .analise-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr); /* Força 3 colunas */
    gap: 15px;
  }

  .analise-item {
    display: flex;
    align-items: center;
    justify-content: space-between; /* Rótulo à esquerda, input à direita */
    padding: 5px;
    border: 1px solid #f0f0f0;
    border-radius: 6px;
  }

  .analise-item label {
    font-size: 0.85rem; /* Fonte menor para nomes longos */
    color: #333;
    margin-right: 8px;
    flex-grow: 1; /* Rótulo ocupa o espaço disponível */
  }

  .analise-item input {
    width: 65px;
    padding: 6px;
    font-size: 1rem;
    border-radius: 6px;
    border: 1px solid #ccc;
    text-align: center;
    flex-shrink: 0; /* Impede que o input encolha */
  }

  @media (max-width: 600px) {
    .analise-item {
      flex-direction: column;
      align-items: flex-start;
    }

    .analise-item input {
      width: 100%;
    }
  }
  .form-grid {
  display: flex;
  flex-direction: column;
  gap: 12px;
  padding: 10px;
}

.form-group {
  display: flex;
  flex-direction: column;
}

.form-group label {
  font-weight: bold;
  margin-bottom: 4px;
  color: #000000; /* ou #000 dependendo do seu fundo */
}

.form-group input[type="text"],
.form-group input[type="date"],
.form-group textarea,
.form-group select {
  padding: 8px;
  font-size: 1rem;
  border-radius: 6px;
  border: 1px solid  #d0d1d4;
  background-color: #fff; /* se estiver em tema escuro, pode mudar */
  color: #000;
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
#clientDropdown,
#materialDropdown {
  margin-top: 5px;
  padding: 5px;
  width: 100%;
}
.analise-container {
  background: #fff;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 4px 10px rgba(255, 255, 255, 0.05);
  max-width: 1000px;
  margin: 20px auto;
}

.analise-container h2 {
  margin-bottom: 15px;
  font-size: 1.5rem;
  color:  #000000;
}

.analise-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 15px;
}

.analise-item {
  display: flex;
  flex-direction: column;
}

.analise-item label {
  font-size: 1rem;
  margin-bottom: 6px;
  color:  #000000;
}

.analise-item input {
  width: 80px;
  padding: 6px;
  font-size: 1rem;
  border-radius: 6px;
  border: 1px solid #ccc;
  text-align: center;
}

.analise-item select {
  width: 100%;
  padding: 6px;
  font-size: 1rem;
  border-radius: 6px;
  border: 1px solid  #d0d1d4;
  background-color: #fff;
}

.bts {
  background-color: #2f3092; 
  color: white;
  padding: 10px 25px;
  font-size: 1rem;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  transition: background-color: 0.3s ease;
}

.bts:hover {
  background-color: #2f3092;
}

.apresentacao {
color: rgb(0, 0, 0);
    background-color: #d0d1d4;

}
/* Define uma base limpa para a página */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #e5e7eb; /* cinza claro */
    margin: 0;
    padding: 0;
    color: #333;
}

/* Cabeçalho fixo já existente, apenas ajuste */
header {
    background-color: #fff;
    box-shadow: 0px 2px 6px rgba(0,0,0,0.1);
}

/* Seção de upload */
.upload-section {
    max-width: 800px;
    margin: 20px auto;
    padding: 20px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0px 2px 6px rgba(0,0,0,0.1);
}

.upload-section h2 {
    font-size: 18px;
    margin-bottom: 10px;
}

/* Botão de enviar arquivo */
button, input[type="submit"] {
    background-color: #2563eb; /* azul suave */
    color: white;
    padding: 8px 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    transition: background 0.3s ease;
}

button:hover, input[type="submit"]:hover {
    background-color: #1e40af; /* azul mais escuro ao passar o mouse */
}

/* Formulário de cadastro */
.form-container {
    position: relative; /* For annotation positioning */
    max-width: 800px;
    margin: 20px auto;
    padding: 30px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0px 2px 6px rgba(0,0,0,0.1);
}

.form-container h3 {
    font-size: 20px;
    margin-bottom: 20px;
    color: #111827;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    font-weight: 600;
    display: block;
    margin-bottom: 6px;
}

.form-group input, .form-group select {
    width: 100%;
    padding: 10px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 14px;
    transition: border 0.3s ease;
}

.form-group input:focus, .form-group select:focus {
    border-color: #2563eb;
    outline: none;
    box-shadow: 0 0 0 2px rgba(37,99,235,0.3);
}

/* Annotation box for IDs */
.id-annotations {
    position: absolute;
    top: 30px;
    right: 30px;
    background: #f8f9fa;
    padding: 10px;
    border-radius: 6px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    font-size: 0.8rem;
    width: 150px;
}
.id-annotations div {
    margin-bottom: 5px;
}
.id-annotations label {
    font-weight: bold;
    color: #555;
}
.id-annotations span {
    color: #111;
    display: block;
}

/* Form row for horizontal fields */
.form-row {
    display: flex;
    gap: 20px;
    align-items: center; /* Vertically align items */
    margin-bottom: 15px;
}
.form-row .form-group {
    flex: 1; /* Allow fields to grow */
    margin-bottom: 0;
}
.form-row label{
    white-space: nowrap;
}

hr {
    border: none;
    height: 1px;
    background-color: #d1d5db;
    margin: 25px 0;
}

</style>
</head>
    <body class="apresentacao">
        <header class="cabecalho">
            <nav class="cabecalho__menu">
                <a class="cabecalho__menu__link" href="index.html">Home</a>
                <a class="cabecalho__menu__link" href="cadastro.php">Cadastro</a>
    
                <a class="cabecalho__menu__link" href="banco-de-dados.php">Banco de dados</a>
    
                <a class="cabecalho__menu__link" href="editar.php">Editar Amostras</a>
                <a class="cabecalho__menu__link" href="selecionaros.php" class ="btn">Relatórios</a>
            </nav>
</header>
<main>
    <div class="upload-section">
        <h2>Upload de Arquivo Excel - Clientes</h2>
        <form action="actions/inserir_bancos.php" method="post" enctype="multipart/form-data">
            Selecione o arquivo Excel:
            <input type="file" name="arquivo_excel" id="arquivo_excel">
            <input class="bts" type="submit" value="Enviar Arquivo" name="submit">
        </form>
    </div>

    <div class="form-container">
        <div class="id-annotations">
            <div>
                <label>Cód. Cliente:</label>
                <span id="clientIdAnnotation">&nbsp;</span>
            </div>
            <div>
                <label>ID Material:</label>
                <span id="materialIdAnnotation">&nbsp;</span>
            </div>
        </div>

        <h2>Formulário de Cadastro</h2>
        
        <form action="actions/ponte.php" method="post">
            <div class="form-grid">
                <div class="form-group">
                    <label for="client">Cliente:</label>
                    <input type="text" id="client" placeholder="Digite o nome do cliente..." name="cliente" required>
                    <select id="clientDropdown"></select>
                </div>

                <div class="form-group">
                    <label for="amostraInput">Amostra:</label>
                    <textarea id="amostraInput" name="amostra" rows="4" required></textarea>
                </div>

                <div class="form-group">
                    <label for="fornecedorInput">Fornecedor:</label>
                    <input type="text" id="fornecedorInput" name="fornecedor" required>
                </div>

                <div class="form-group">
                    <label for="material">Material:</label>
                    <input type="text" id="material" placeholder="Selecione o material..." name="material">
                    <select id="materialDropdown" name="materialDropdown"></select>
                </div>
            </div>

            <hr>

            <div class="form-row">
                <div class="form-group">
                    <label for="tecnico_responsavel">Responsável</label>
                    <input type="text" name="tecnico_responsavel" value="<?php echo htmlspecialchars($_SESSION['username']); ?>" readonly style="background-color: #e9ecef;">
                </div>
                <div class="form-group">
                    <label for="dataInput">Data</label>
                    <input type="date" id="dataInput" name="data" required>
                </div>
                <div class="form-group">
                    <label for="prioridadeInput">Prioridade</label>
                    <select id="prioridadeInput" name="prioridade" required>
                        <option value="">Selecione</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                    </select>
                </div>
            </div>
            
            <input type="hidden" id="numOsInput" name="cliente_id" value="">
            <input type="hidden" id="Idmaterial_" name="Idmaterial_">
            <input type="hidden" id="secreto" name="secreto">

            <div class="analise-container">
                <h2>Análise ou Ensaios</h2>
                <div class="analise-grid">
                    <div class="analise-item"><label for="analise_metalografica_input">1. Análise Metalográfica</label><input type="number" id="analise_metalografica_input" name="analise_metalografica" ></div>
                    <div class="analise-item"><label for="analise_quimica_input">2. Análise Química</label><input type="number" id="analise_quimica_input" name="analise_quimica" ></div>
                    <div class="analise-item"><label for="dureza_superficie_input">3. Dureza de Superfície (HB ou HRC)</label><input type="number" id="dureza_superficie_input" name="dureza_superficie" ></div>
                    <div class="analise-item"><label for="dureza_nucleo_input">4. Dureza de Núcleo (HB ou HRC)</label><input type="number" id="dureza_nucleo_input" name="dureza_nucleo" ></div>
                    <div class="analise-item"><label for="microdureza_hv_input">5. Microdureza (HV)</label><input type="number" id="microdureza_hv_input" name="microdureza_hv" ></div>
                    <div class="analise-item"><label for="profundidade_camada_input">6. Profundidade de Camada Endurecida</label><input type="number" id="profundidade_camada_input" name="profundidade_camada" ></div>
                    <div class="analise-item"><label for="ensaio_tracao_cilindrico_input">7. Ensaio de Tração Cilíndrico</label><input type="number" id="ensaio_tracao_cilindrico_input" name="ensaio_tracao_cilindrico" ></div>
                    <div class="analise-item"><label for="ensaio_tracao_seccao_input">8. Ensaio de Tração Secção</label><input type="number" id="ensaio_tracao_seccao_input" name="ensaio_tracao_seccao" ></div>
                    <div class="analise-item"><label for="ensaio_tracao_especial_input">9. Ensaio de Tração (Usinagem Especial)</label><input type="number" id="ensaio_tracao_especial_input" name="ensaio_tracao_especial" ></div>
                    <div class="analise-item"><label for="ensaio_impacto_charpy_normal_input">10. Ensaio de Impacto Charpy (=20°C)</label><input type="number" id="ensaio_impacto_charpy_normal_input" name="ensaio_impacto_charpy_normal" ></div>
                    <div class="analise-item"><label for="ensaio_impacto_charpy_subzero_input">11. Ensaio de Impacto Charpy (< 20°C)</label><input type="number" id="ensaio_impacto_charpy_subzero_input" name="ensaio_impacto_charpy_subzero" ></div>
                    <div class="analise-item"><label for="analise_macrografica_input">12. Análise Macrografica</label><input type="number" id="analise_macrografica_input" name="analise_macrografica" ></div>
                    <div class="analise-item"><label for="ensaio_achatamento_input">13. Ensaio de Achatamento</label><input type="number" id="ensaio_achatamento_input" name="ensaio_achatamento" ></div>
                    <div class="analise-item"><label for="ensaio_achatamento_reverso_input">14. Ensaio de Achatamento Reverso</label><input type="number" id="ensaio_achatamento_reverso_input" name="ensaio_achatamento_reverso" ></div>
                    <div class="analise-item"><label for="ensaio_expansao_input">15. Ensaio de Expansão</label><input type="number" id="ensaio_expansao_input" name="ensaio_expansao" ></div>
                    <div class="analise-item"><label for="ensaio_flangeamento_input">16. Ensaio de Flangeamento</label><input type="number" id="ensaio_flangeamento_input" name="ensaio_flangeamento" ></div>
                    <div class="analise-item"><label for="ensaio_dobramento_input">17. Ensaio de Dobramento</label><input type="number" id="ensaio_dobramento_input" name="ensaio_dobramento" ></div>
                    <div class="analise-item"><label for="qualificacao_soldador_rqs_input">18. Qualificação de Soldador (R.Q.S)</label><input type="number" id="qualificacao_soldador_rqs_input" name="qualificacao_soldador_rqs" ></div>
                    <div class="analise-item"><label for="especificacao_procedimento_eps_input">19. Especificação de Procedimento de Soldagem (E.P.S)</label><input type="number" id="especificacao_procedimento_eps_input" name="especificacao_procedimento_eps" ></div>
                    <div class="analise-item"><label for="tratamento_termico_alivio_tensoes_input">20. Tratamento Térmico de Alívio de Tensões</label><input type="number" id="tratamento_termico_alivio_tensoes_input" name="tratamento_termico_alivio_tensoes" ></div>
                    <div class="analise-item"><label for="ensaio_dimensional_solda_input">21. Ensaio Dimensional (Solda)</label><input type="number" id="ensaio_dimensional_solda_input" name="ensaio_dimensional_solda" ></div>
                    <div class="analise-item"><label for="ensaio_corrosao_astm_a923a_input">22. Ensaio de Corrosão - ASTM A 923 PRÁTICA A</label><input type="number" id="ensaio_corrosao_astm_a923a_input" name="ensaio_corrosao_astm_a923a" ></div>
                    <div class="analise-item"><label for="ensaio_corrosao_astm_a262a_input">23. Ensaio de Corrosão - ASTM A 262 PRÁTICA A</label><input type="number" id="ensaio_corrosao_astm_a262a_input" name="ensaio_corrosao_astm_a262a" ></div>
                    <div class="analise-item"><label for="ensaio_corrosao_salt_spray_b117_input">24. Ensaio de Corrosão – Salt Spray ASTM B117</label><input type="number" id="ensaio_corrosao_salt_spray_b117_input" name="ensaio_corrosao_salt_spray_b117" ></div>
                    <div class="analise-item"><label for="ensaio_desgaste_abrasivo_astm_g65_input">25. Ensaio de Desgaste Abrasivo – ASTM G65</label><input type="number" id="ensaio_desgaste_abrasivo_astm_g65_input" name="ensaio_desgaste_abrasivo_astm_g65" ></div>
                    <div class="analise-item"><label for="analise_metalurgica_input">26. Análise Metalúrgica</label><input type="number" id="analise_metalurgica_input" name="analise_metalurgica" ></div>
                    <div class="analise-item"><label for="analise_metalurgica_falhas_input">27. Análise Metalúrgica de Falhas</label><input type="number" id="analise_metalurgica_falhas_input" name="analise_metalurgica_falhas" ></div>
                </div>
            </div>
            
            <div style="margin-top: 20px; text-align: center;">
                <button class="bts" type="submit" name="submit">Cadastrar</button>
            </div>
        </form>
    </div>
</main>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Set date to today
    document.getElementById('dataInput').valueAsDate = new Date();

    var selectedClientId;
    $('#clientDropdown').change(function(){
        selectedClientId = $(this).find(':selected').data('client-id');
        $('#clientIdAnnotation').text(selectedClientId || ''); 
        $('#numOsInput').val(selectedClientId);
    });
    $('#client').on('input', function() {
        const searchTerm = $(this).val();
        if (searchTerm.length >= 1) {
            $.ajax({
                url: 'actions/select_clients.php',
                type: 'GET',
                data: { search: searchTerm },  
                success: function(response) {
                    $('#clientDropdown').html(response);
                    $('#clientDropdown').trigger('change');
                },                                                                                                                                                 
                error: function(jqXHR, textStatus, errorThrown) {
                    console.log(textStatus, errorThrown);
                }
            });
        } else {
            $('#clientDropdown').empty();
            $('#clientIdAnnotation').html('&nbsp;');
            $('#numOsInput').val('');
        }
    });
});
</script>
<script>
$(document).ready(function() {
    var selectedMaterialId;
    $('#materialDropdown').change(function() {
        selectedMaterialId = $(this).find(':selected').data('material-id');
        $('#materialIdAnnotation').text(selectedMaterialId || '');
        $('#Idmaterial_').val(selectedMaterialId);
        $('#secreto').val(selectedMaterialId);
    });
    $('#material').on('input', function() {
        const searchTerm = $(this).val();
        if (searchTerm.length >= 1) {
            $.ajax({
                url: 'actions/select_metais.php',
                type: 'GET',
                data: { search: searchTerm },
                success: function(response) {
                    $('#materialDropdown').html(response);
                    $('#materialDropdown').trigger('change');
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.log(textStatus, errorThrown);
                }
            });
        } else {
            $('#materialDropdown').empty();
            $('#materialIdAnnotation').html('&nbsp;');
            $('#Idmaterial_').val('');
            $('#secreto').val('');
        }
    });
});
</script>
</body>
</html>