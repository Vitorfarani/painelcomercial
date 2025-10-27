<?php /* src/public/front-end/Usuario/index.php */ ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar Usuário</title>

    <!-- CSS/JS globais do projeto -->
    <link href="<?= BASE_URL ?>/css/style.css" rel="stylesheet">
    <script src="<?= BASE_URL ?>/js/script.js"></script>

    <!-- Bootstrap / Icons (mesmo stack visual que você já usa) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<?php
// Aqui vai TODO o HTML estático/dos modais/dos forms/filtros/tabela/paginação/footer.
// Ele fica separado para leitura melhor, igual fizemos com Diretoria.
include __DIR__ . '/views/usuarioView.php';
?>

<!-- disponibiliza os dados vindos do controller pro JS -->
<script>
    // lista de usuários carregados pelo PHP
    const usuarios = <?= json_encode($usuarios ?? []) ?>;
    // lista de perfis (ex.: [{id:1, nome:"Administrador"}, ...])
    const perfis   = <?= json_encode($perfis ?? []) ?>;
</script>

<!-- libs usadas para exportar/imprimir (print em PDF da busca) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<!-- Bootstrap JS (dropdown, modal, etc.) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- JS específico dessa tela de Usuários -->
<script src="<?= BASE_URL ?>/front-end/Usuario/js/usuario.js"></script>

</body>
</html>
