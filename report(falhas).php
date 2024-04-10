<?php
require_once 'config.php';
require_once 'database.php';

class Report {
    private $database;
    private $client_name;
    private $minimum;
    private $maximum;
    private $reception_date;
    private $conclusion_date;
    private $technical_personnel;

    public function __construct() {
        $this->database = new Database();
        $this->client_name = $this->getClientName();
        // Recupere os dados do material da outra base de dados
        $this->getMaterialData(); // Implemente este método para recuperar os dados do material
        $this->reception_date = "Insira a data de recebimento";
        $this->conclusion_date = date("d/m/Y");
        $this->technical_personnel = "Usuário atual";
    }

    public function generate() {
        require 'template(falha).html';
    }

    private function getClientName() {
        $sql = "SELECT COD_CLIENT FROM analise_falhas WHERE id = $ordem_servico ORDER BY version DESC LIMIT 1";
        $result = $this->database->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                return $row["COD_CLIENT"];
            }
        } else {
            return "Cliente não encontrado";
        }
    }

    private function getMaterialData() {
        // Conecte-se à base de dados do material e recupere os dados necessários
        // Preencha as propriedades $minimum e $maximum com os dados recuperados
    }
}

// Verifica se a ordem de serviço foi enviada
if (isset($_POST['ordem_servico'])) {
    $ordem_servico = $_POST['ordem_servico'];
    $report = new Report();
    $report->generate();
} else {
    echo "Ordem de serviço não especificada.";
}
?>
