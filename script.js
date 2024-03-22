document.addEventListener("DOMContentLoaded", function () {
    const materialInput = document.getElementById("material");
    const materialDropdown = document.getElementById("materialDropdown");
    const idMaterialInput = document.getElementById("Idmaterial");

    // Adiciona um ouvinte de eventos de entrada no campo de pesquisa de material
    materialInput.addEventListener("input", function () {
        // Faz uma solicitação AJAX para pesquisar no banco de dados
        const xhr = new XMLHttpRequest();
        xhr.open("POST", "select_metais.php", true);
        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function () {
            if (xhr.readyState == 4 && xhr.status == 200) {
                console.log(xhr.responseText); // Verifica o que está sendo retornado da consulta SQL
                const response = JSON.parse(xhr.responseText);
                console.log(response); // Verifica os resultados da consulta
                // Limpa o dropdown de materiais
                materialDropdown.innerHTML = "";
                // Popula o dropdown com os resultados da pesquisa
                response.forEach(function (item) {
                    const option = document.createElement("option");
                    option.value = item.amostra;
                    option.textContent = item.amostra;
                    materialDropdown.appendChild(option);
                });
            }
        };
        xhr.send("material=" + encodeURIComponent(materialInput.value));
    });

    // Adiciona um ouvinte de eventos de alteração no dropdown de materiais
    materialDropdown.addEventListener("change", function () {
        // Atualiza o campo de ID de material com o valor selecionado no dropdown
        idMaterialInput.value = this.value;
    });
});
