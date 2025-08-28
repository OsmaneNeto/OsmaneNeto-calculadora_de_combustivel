<?php

function parseFloatBR($str) {
  $str = trim($str);
  $str = str_replace(',', '.', $str);
  return floatval($str);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo 'Método não permitido.';
  exit;
}

$alcoolRaw = $_POST['alcool'] ?? '';
$gasolinaRaw = $_POST['gasolina'] ?? '';

$alcool = parseFloatBR($alcoolRaw);
$gasolina = parseFloatBR($gasolinaRaw);

$erros = [];

if ($alcool <= 0 || !is_numeric(str_replace(',', '.', $alcoolRaw))) {
  $erros[] = 'Preço do álcool inválido.';
}
if ($gasolina <= 0 || !is_numeric(str_replace(',', '.', $gasolinaRaw))) {
  $erros[] = 'Preço da gasolina inválido.';
}

if (!empty($erros)) {
  http_response_code(400);
  echo '<h2>Erro de validação</h2>';
  echo '<ul>';
  foreach ($erros as $e) {
    echo '<li>' . htmlspecialchars($e) . '</li>';
  }
  echo '</ul>';
  echo '<a href="index.html">Voltar</a>';
  exit;
}

$razao = $alcool / $gasolina;
$mensagem = $razao < 0.7 ? 'Compensa usar Álcool.' : 'Compensa usar Gasolina.';

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Resultado - Calculadora de Combustível</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="container">
    <h1>Resultado</h1>
    <p><strong>Álcool:</strong> R$ <?php echo number_format($alcool, 2, ',', '.'); ?></p>
    <p><strong>Gasolina:</strong> R$ <?php echo number_format($gasolina, 2, ',', '.'); ?></p>
    <p><strong>Razão (álcool/gasolina):</strong> <?php echo number_format($razao, 3, ',', '.'); ?></p>
    <h2><?php echo htmlspecialchars($mensagem); ?></h2>
    <a href="index.html">Voltar</a>
  </main>
</body>
</html>