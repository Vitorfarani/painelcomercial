<?php /* src/public/front-end/Diretoria/index.php
   Página principal do módulo Diretoria.
   - Mantém a rota/require do controller (nenhuma mudança nas rotas).
   - Renderiza a lista usando $diretorias (array vindo do controller/service).
   - Inclui o arquivo de MODAIS e importa CSS/JS do módulo.
*/ ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <!-- CSS global do projeto -->
  <link href="<?= BASE_URL ?>/css/style.css" rel="stylesheet">

  <!-- CSS específico do módulo Diretoria -->
  <link href="<?= BASE_URL ?>/front-end/Diretoria/diretoria.css" rel="stylesheet">

  <!-- JS global (caso use bootstrap, etc.) -->
  <script src="<?= BASE_URL ?>/js/script.js"></script>

  <!-- JS específico do módulo Diretoria (defer para carregar após HTML) -->
  <script defer src="<?= BASE_URL ?>/front-end/Diretoria/diretoria.js"></script>

  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Diretorias</title>
</head>
<body>

<!-- Topbar (layout compartilhado) -->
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

<!-- Título da página (passado pelo controller) -->
<h1 class="ms-5 mt-4 fs-5"><?= htmlspecialchars($titulo) ?></h1>

<!-- Barra de ações: pesquisa + botões -->
<div class="container mt-5">
  <div class="row align-items-center g-2">
    <div class="col-md-6">
      <!-- Form de pesquisa: mantém a rota existente (não altera roteador) -->
      <form id="formPesquisar" method="POST" action="<?= BASE_URL ?>/index.php?rota=pesquisarDiretoria" class="d-flex">
        <input type="text" class="form-control me-2" name="diretoriaPesq" placeholder="Diretoria (sigla ou descrição)" required>
        <button class="btn btn-dark" type="submit">
          <i class="bi bi-search"></i> Pesquisar
        </button>
      </form>
    </div>
    <div class="col-auto">
      <!-- Abre modal de cadastro -->
      <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#modalCadastrar">
        Cadastrar Diretoria
      </button>
    </div>
    <div class="col-auto">
      <!-- Ação de imprimir nativa do navegador -->
      <button class="btn btn-dark" onclick="window.print()">
        <i class="bi bi-printer"></i> Imprimir
      </button>
    </div>
  </div>
</div>

<!-- Tabela de registros -->
<div class="container mt-5">
  <div class="shadow-sm bg-white rounded overflow-hidden">

    <div>
      <table id="diretoriasTable" class="table table-striped mb-0">
        <thead>
          <tr>
            <th>Sigla</th>
            <th>Descrição</th>
            <th class="text-end">Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($diretorias as $d): ?>
            <tr>
              <td><?= htmlspecialchars($d['sigla']) ?></td>
              <td><?= htmlspecialchars($d['descricao']) ?></td>
              <td class="text-end">
                <div class="dropdown">
                  <button class="btn btn-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Ações">
                    <span class="fs-5 lh-1">&#x2630;</span>
                  </button>
                  <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                      <a href="#" class="dropdown-item btn-acao"
                         data-acao="alterar"
                         data-id="<?= (int)$d['id_diretoria'] ?>"
                         data-sigla="<?= htmlspecialchars($d['sigla']) ?>"
                         data-descricao="<?= htmlspecialchars($d['descricao']) ?>">
                        Alterar
                      </a>
                    </li>
                    <li>
                      <a href="#" class="dropdown-item text-danger btn-acao"
                         data-acao="deletar"
                         data-id="<?= (int)$d['id_diretoria'] ?>">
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

    <!-- Rodapé da lista: contagem + paginação -->
    <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap">
      <div class="d-flex align-items-center small text-muted mb-2 mb-md-0">
        <?= count($diretorias) ?> registros localizados.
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

<!-- Inclui todos os modais do módulo (cadastro, alteração, confirmação, sucesso) -->
<?php require __DIR__ . '/diretoriaModals.php'; ?>

<!-- Form “invisível” usado para exclusão lógica -->
<form id="formDeletar" method="POST" action="<?= BASE_URL ?>/index.php?rota=deletarDiretoria" style="display:none;">
  <input type="hidden" name="id" id="inputDeletarId" value="">
</form>

<main class="flex-fill"></main>

<!-- Rodapé simples compartilhado -->
<footer class="footer custom-footer mt-auto">
  <div class="container-fluid d-flex justify-content-between align-items-center py-2">
    <img src="<?= BASE_URL ?>/static/logo.png" alt="Logo Esquerda" class="footer-logo">
    <img src="<?= BASE_URL ?>/static/logo-proderj.png" alt="Logo Direita" class="footer-logo">
  </div>
</footer>

</body>
</html>
