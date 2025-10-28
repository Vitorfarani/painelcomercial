<?php /* src/public/front-end/MotivoCancelamento/index.php
   Página principal do módulo Motivo de Cancelamento.
   - Segue o mesmo padrão de layout e estilo de Órgão.
   - Renderiza a lista usando $motivos (array vindo do controller).
   - Inclui o arquivo de MODAIS e importa CSS/JS do módulo.
*/ ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <!-- CSS global -->
  <link href="<?= BASE_URL ?>/css/style.css" rel="stylesheet">

  <!-- CSS específico do módulo Motivo de Cancelamento -->
  <link href="<?= BASE_URL ?>/front-end/MotivoCancelamento/motivo.css" rel="stylesheet">

  <!-- JS global -->
  <script src="<?= BASE_URL ?>/js/script.js"></script>

  <!-- JS específico do módulo Motivo de Cancelamento -->
  <script defer src="<?= BASE_URL ?>/front-end/MotivoCancelamento/motivo.js"></script>

  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Motivo de Cancelamento</title>
</head>
<body>

<!-- Topbar -->
<header class="topbar">
  <div class="topbar-left">
    <a class="navbar-brand" href="#">☰</a>
    <div class="brand">GERRC - Painel Comercial</div>
  </div>
  <div class="topbar-center">
    <img src="<?= BASE_URL ?>/static/logo.png" alt="logo" class="logo">
  </div>
  <div class="topbar-right">
    <a class="logout" href="<?= BASE_URL ?>/index.php?rota=menu">Sair</a>
  </div>
</header>

<!-- Título -->
<h1 class="ms-5 mt-4 fs-5"><?= htmlspecialchars($titulo) ?></h1>

<!-- Barra de ações -->
<div class="container mt-5">
  <div class="row align-items-center g-2">
    <div class="col-md-6">
      <!-- Pesquisa ajustada -->
      <form id="formPesquisar" method="POST" action="<?= BASE_URL ?>/index.php?rota=pesquisarMotivoCancelamento" class="d-flex">
        <input type="text" class="form-control me-2" name="motivoPesq" placeholder="Motivo de cancelamento" required>
        <button class="btn btn-dark" type="submit">
          <i class="bi bi-search"></i> Pesquisar
        </button>
      </form>
    </div>
    <div class="col-auto">
      <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#modalCadastrar">
        Cadastrar Motivo
      </button>
    </div>
    <div class="col-auto">
      <button class="btn btn-dark" onclick="window.print()">
        <i class="bi bi-printer"></i> Imprimir
      </button>
    </div>
  </div>
</div>

<!-- Tabela -->
<div class="container mt-5">
  <div class="shadow-sm bg-white rounded overflow-hidden">

    <div>
      <table id="motivoTable" class="table table-striped mb-0">
        <thead>
          <tr>
            <th>ID</th>
            <th>Motivo</th>
            <th class="text-end">Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($motivos as $m): ?>
            <tr>
              <td><?= (int)$m['id'] ?></td>
              <td><?= htmlspecialchars($m['motivo']) ?></td>
              <td class="text-end">
                <div class="dropdown">
                  <button class="btn btn-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Ações">
                    <span class="fs-5 lh-1">&#x2630;</span>
                  </button>
                  <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                      <a href="#" class="dropdown-item btn-acao"
                         data-acao="alterar"
                         data-id="<?= (int)$m['id'] ?>"
                         data-motivo="<?= htmlspecialchars($m['motivo']) ?>">
                        Alterar
                      </a>
                    </li>
                    <li>
                      <a href="#" class="dropdown-item text-danger btn-acao"
                         data-acao="deletar"
                         data-id="<?= (int)$m['id'] ?>">
                        Deletar
                      </a>
                    </li>
                  </ul>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Rodapé da lista -->
    <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap">
      <div class="d-flex align-items-center small text-muted mb-2 mb-md-0">
        <?= count($motivos) ?> registros localizados.
        <span class="ms-3 me-2">Nº de itens por página</span>
        <select id="items-per-page" class="form-select form-select-sm w-auto">
          <option selected>10</option><option>25</option><option>50</option>
        </select>
      </div>

      <div class="d-flex align-items-center">
        <div class="d-flex align-items-center me-3">
          <span id="current-page" class="me-2">1</span> de <span id="total-pages" class="ms-2">1</span>
        </div>

        <nav aria-label="Paginação da Lista">
          <ul class="pagination pagination-sm mb-0">
            <li class="page-item disabled" id="first-page"><a class="page-link" href="#">&lt;</a></li>
            <li class="page-item disabled" id="prev-page"><a class="page-link" href="#">&lt;&lt;</a></li>
            <li class="page-item active"><a class="page-link" href="#">1</a></li>
            <li class="page-item" id="next-page"><a class="page-link" href="#">&gt;</a></li>
            <li class="page-item" id="last-page"><a class="page-link" href="#">&gt;&gt;</a></li>
          </ul>
        </nav>

        <button id="btnExportar" class="btn btn-sm btn-link text-decoration-none ms-3 p-0" type="button">
          <i class="bi bi-box-arrow-up-right me-1"></i> Exportar pesquisa
        </button>
      </div>
    </div>

  </div>
</div>

<!-- Inclui os modais -->
<?php require __DIR__ . '/motivoModals.php'; ?>

<!-- Form “invisível” para exclusão lógica -->
<form id="formDeletar" method="POST" action="<?= BASE_URL ?>/index.php?rota=deletarMotivoCancelamento" style="display:none;">
  <input type="hidden" name="id" id="inputDeletarId" value="">
</form>

<main class="flex-fill"></main>

<!-- Rodapé -->
<footer class="footer custom-footer mt-auto">
  <div class="container-fluid d-flex justify-content-between align-items-center py-2">
    <img src="<?= BASE_URL ?>/static/logo.png" alt="Logo Esquerda" class="footer-logo">
    <img src="<?= BASE_URL ?>/static/logo-proderj.png" alt="Logo Direita" class="footer-logo">
  </div>
</footer>

</body>
</html>
