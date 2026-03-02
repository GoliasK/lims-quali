<?php
require_once '../config.php';

$conn = connectToDatabase('cadastro');

$data = json_decode(file_get_contents('php://input'), true);

$id = $data['id'];
$ensaios = $data['ensaios'];

$ensaios_validos = [
    'ensaio_achatamento',
    'ensaio_achatamento_reverso',
    'ensaio_corrosao_G36',
    'ensaio_corrosão_G48',
    'ensaio_dobramento_face_raiz_AWSD1',
    'ensaio_dobramento_face_raiz_ASME',
    'ensaio_dobramento_lateral_ASME',
    'ensaio_dobramento_lateral_AWSD1',
    'ensaio_desgaste',
    'ensaio_durezaHRC',
    'ensaio_durezaHB',
    'ensaio_durezaHV',
    'ensaio_dureza_N133_HV',
    'ensaio_expansao',
    'ensaio_flangamento',
    'ensaio_nick_breack',
    'ensaio_tracao',
    'ensaio_tracao_solda_AWSD1',
    'ensaio_tracao_solda_ASME_IX',
];

$set_clauses = [];
$bind_params = [];
$bind_types = '';

foreach ($ensaios_validos as $ensaio_col) {
    $set_clauses[] = "$ensaio_col = ?";
    $bind_types .= 'i'; // Assuming the values are integers (1 or 0)
    $bind_params[] = isset($ensaios[$ensaio_col]) && $ensaios[$ensaio_col] ? 1 : 0;
}

$bind_types .= 'i';
$bind_params[] = $id;

$sql = "UPDATE amostra SET " . implode(', ', $set_clauses) . " WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param($bind_types, ...$bind_params);

$response = [];
if ($stmt->execute()) {
    $response['success'] = true;
} else {
    $response['success'] = false;
    $response['message'] = $stmt->error;
}

$stmt->close();
$conn->close();

header('Content-Type: application/json');
echo json_encode($response);
?>