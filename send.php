<?php
include 'config.php';
$contatos = json_decode(file_get_contents('contatos_temp.json'), true);

foreach ($contatos as $contato) {
    $numero = $contato[0];
    $nome = $contato[1];

    $payload = [
        "channel" => "whatsapp",
        "source" => $whatsapp_number,
        "destination" => $numero,
        "message" => [
            "type" => "template",
            "template" => [
                "id" => $template_id,
                "params" => [$nome]
            ]
        ]
    ];

    $ch = curl_init("https://api.gupshup.io/sm/api/v1/msg");
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json",
        "apikey: $api_key"
    ]);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    echo "<strong>$nome</strong> ($numero):<br>";
    if ($response) {
        echo "<pre>$response</pre><hr>";
    } else {
        echo "❌ Erro na requisição CURL: $error<hr>";
    }

    ob_flush();
    flush();
    sleep(5);
}

unlink('contatos_temp.json');
echo "<br><strong>Envio concluído.</strong>";
?>
