document.addEventListener('DOMContentLoaded', function() {
    const cells = document.querySelectorAll('#tabela td[contenteditable="true"]');

    cells.forEach(cell => {
        cell.addEventListener('input', function() {
            const conteudoAnterior = this.textContent.trim();
            this.innerHTML = '<input type="text" value="' + conteudoAnterior + '">';

            // Adicionar um manipulador de eventos para quando a tecla "Enter" for pressionada
            this.querySelector('input').addEventListener('keypress', function(event) {
                // Verificar se a tecla pressionada foi "Enter"
                if (event.keyCode === 13) {
                    // Capturar o novo conteúdo
                    const novoConteudo = this.value.trim();
                    const campo = this.closest('td').cellIndex;
                    const linha = this.closest('tr').rowIndex;

                    // Enviar os dados para o servidor via AJAX
                    $.ajax({
                        url: 'salvar_dados.php',
                        type: 'POST',
                        data: { linha: linha, campo: campo, novoValor: novoConteudo },
                        success: function(response) {
                            console.log('Dados salvos com sucesso!');
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            console.error('Erro ao salvar dados:', textStatus, errorThrown);
                        }
                    });
                }
            });
        });
    });
});
