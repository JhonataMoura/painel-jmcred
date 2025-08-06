<?php
include 'config.php';
if ($_FILES['csv_file']['error'] === UPLOAD_ERR_OK) {
    $csvData = array_map('str_getcsv', file($_FILES['csv_file']['tmp_name']));
    array_shift($csvData); // remove cabeçalho
    file_put_contents('contatos_temp.json', json_encode($csvData));
    header("Location: send.php");
} else {
    echo "Erro ao enviar o arquivo CSV.";
}
?>
