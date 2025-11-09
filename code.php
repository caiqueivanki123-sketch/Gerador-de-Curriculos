<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = htmlspecialchars($_POST['nome']);
    $email = htmlspecialchars($_POST['email']);
    $telefone = htmlspecialchars($_POST['telefone']);
    $endereco = htmlspecialchars($_POST['endereco']);

    $experiencias = [];
    if (isset($_POST['empresa'])) {
        for ($i = 0; $i < count($_POST['empresa']); $i++) {
            $experiencias[] = [
                'empresa' => htmlspecialchars($_POST['empresa'][$i]),
                'cargo' => htmlspecialchars($_POST['cargo'][$i]),
                'periodo' => htmlspecialchars($_POST['periodo'][$i])
            ];
        }
    }

    $educacao = [];
    if (isset($_POST['instituicao'])) {
        for ($i = 0; $i < count($_POST['instituicao']); $i++) {
            $educacao[] = [
                'instituicao' => htmlspecialchars($_POST['instituicao'][$i]),
                'curso' => htmlspecialchars($_POST['curso'][$i]),
                'ano' => htmlspecialchars($_POST['ano'][$i])
            ];
        }
    }

    $habilidades = [];
    if (isset($_POST['habilidade'])) {
        foreach ($_POST['habilidade'] as $hab) {
            $habilidades[] = htmlspecialchars($hab);
        }
    }

  
    echo "<!DOCTYPE html><html><head><title>Currículo de $nome</title><style>body{font-family:Arial;} h1{color:#333;}</style></head><body>";
    echo "<h1>Currículo de $nome</h1>";
    echo "<p><strong>Email:</strong> $email</p>";
    echo "<p><strong>Telefone:</strong> $telefone</p>";
    echo "<p><strong>Endereço:</strong> $endereco</p>";

    echo "<h2>Experiências Profissionais</h2>";
    foreach ($experiencias as $exp) {
        echo "<p><strong>Empresa:</strong> {$exp['empresa']}<br><strong>Cargo:</strong> {$exp['cargo']}<br><strong>Período:</strong> {$exp['periodo']}</p>";
    }

    echo "<h2>Educação</h2>";
    foreach ($educacao as $edu) {
        echo "<p><strong>Instituição:</strong> {$edu['instituicao']}<br><strong>Curso:</strong> {$edu['curso']}<br><strong>Ano:</strong> {$edu['ano']}</p>";
    }

    echo "<h2>Habilidades</h2><ul>";
    foreach ($habilidades as $hab) {
        echo "<li>$hab</li>";
    }
    echo "</ul></body></html>";
} else {
    echo "Acesso inválido.";
}
?>
