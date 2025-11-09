<?php

require_once 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "curriculos";

$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("❌ Erro ao conectar ao banco: " . $conn->connect_error);
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = htmlspecialchars($_POST['nome']);
    $email = htmlspecialchars($_POST['email']);
    $telefone = htmlspecialchars($_POST['telefone']);
    $endereco = htmlspecialchars($_POST['endereco']);

    $sql = "INSERT INTO candidatos (nome, email, telefone, endereco) 
            VALUES ('$nome', '$email', '$telefone', '$endereco')";
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color:green;'>✅ Dados salvos no banco com sucesso!</p>";
    } else {
        echo "<p style='color:red;'>❌ Erro ao salvar no banco: " . $conn->error . "</p>";
    }
 
    $empresas = $_POST['empresa'] ?? [];
    $cargos = $_POST['cargo'] ?? [];
    $periodos = $_POST['periodo'] ?? [];

    $experienciasHTML = '';
    for ($i = 0; $i < count($empresas); $i++) {
        if (!empty($empresas[$i]) || !empty($cargos[$i]) || !empty($periodos[$i])) {
            $experienciasHTML .= "<p><strong>{$empresas[$i]}</strong> – {$cargos[$i]} ({$periodos[$i]})</p>";
        }
    }


    $instituicoes = $_POST['instituicao'] ?? [];
    $cursos = $_POST['curso'] ?? [];
    $anos = $_POST['ano'] ?? [];

    $educacaoHTML = '';
    for ($i = 0; $i < count($instituicoes); $i++) {
        if (!empty($instituicoes[$i]) || !empty($cursos[$i]) || !empty($anos[$i])) {
            $educacaoHTML .= "<p><strong>{$instituicoes[$i]}</strong> – {$cursos[$i]} ({$anos[$i]})</p>";
        }
    }

 
    $habilidades = $_POST['habilidade'] ?? [];
    $habilidadesHTML = '';
    foreach ($habilidades as $h) {
        if (!empty($h)) {
            $habilidadesHTML .= "<li>" . htmlspecialchars($h) . "</li>";
        }
    }

    $html = "
    <html>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: Arial, sans-serif; margin: 30px; color: #333; }
            h1 { color: #b30000; border-bottom: 2px solid #b30000; padding-bottom: 5px; }
            h2 { color: #444; border-bottom: 1px solid #ddd; margin-top: 25px; }
            p { margin: 4px 0; }
            ul { margin: 0; padding-left: 20px; }
        </style>
    </head>
    <body>
        <h1>$nome</h1>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Telefone:</strong> $telefone</p>
        <p><strong>Endereço:</strong> $endereco</p>

        <h2>Experiências Profissionais</h2>
        $experienciasHTML

        <h2>Educação</h2>
        $educacaoHTML

        <h2>Habilidades</h2>
        <ul>$habilidadesHTML</ul>
    </body>
    </html>";

    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true);

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    $downloadPath = getenv("HOMEDRIVE") . getenv("HOMEPATH") . "\\Downloads\\";
    $filePath = $downloadPath . "Curriculo_" . preg_replace('/\s+/', '_', $nome) . ".pdf";

    file_put_contents($filePath, $dompdf->output());

    echo "<h3 style='color:green;'>✅ Currículo gerado com sucesso!</h3>";
    echo "<p>O arquivo foi salvo em: <strong>$filePath</strong></p>";

}

$conn->close();
?>
