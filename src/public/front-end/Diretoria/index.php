<?php /* src/public/front-end/Diretoria/index.php */ ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Diretorias</title>

  <!-- CSS/JS do projeto (globais) -->
  <link href="<?=BASE_URL?>/css/style.css" rel="stylesheet">
  <script src="<?=BASE_URL?>/js/script.js"></script>
</head>
<body>

<?php
// Conteúdo da página (HTML completo), separado em uma view
include __DIR__ . '/views/diretoriaView.php';
?>

<!-- Dados para o JS (mantém igual ao original) -->
<script>
  const diretorias = <?= json_encode($diretorias) ?>;
</script>

<!-- libs usadas na exportação (iguais ao original) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<!-- JS específico da tela (código original movido) -->
<script src="<?=BASE_URL?>/front-end/Diretoria/js/diretoria.js"></script>

</body>
</html>
