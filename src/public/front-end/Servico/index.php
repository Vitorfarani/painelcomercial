<?php /* src/public/front-end/Servico/index.php */ ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <link href="<?=BASE_URL?>/css/style.css" rel="stylesheet">
  <script src="<?=BASE_URL?>/js/script.js"></script>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Serviços</title>
</head>
<body>

<header class="topbar">
  <div class="topbar-left">
    <a class="navbar-brand" href="#">☰</a>
    <div class="brand">GERRC - Painel Comercial</div>
  </div>
  <div class="topbar-center">
    <img src="<?=BASE_URL?>/static/logo.png" alt="logo" class="logo">
  </div>
  <div class="topbar-right">
    <a class="logout" href="#">Sair</a>
  </div>
</header>

<h1 class="ms-5 mt-4 fs-5"><?= htmlspecialchars($titulo) ?></h1>
<div class="container mt-5">
  <div class="row align-items-center g-2">
    <div class="col-md-6">
      <form id="formPesquisar" method="POST" action="<?=BASE_URL?>/front-end/Servico/index.php?rota=pesquisarServico" class="d-flex">
        <input type="text" class="form-control me-2" name="servicoPesq" placeholder="Serviço" required>
        <button class="btn btn-dark" type="submit">
          <i class="bi bi-search"></i> Pesquisar
        </button>
      </form>
    </div>
    <div class="col-auto">
      <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#modalCadastrar">
        Cadastrar Serviço
      </button>
    </div>
    <div class="col-auto">
      <button class="btn btn-dark" onclick="window.print()">
        <i class="bi bi-printer"></i> Imprimir
      </button>
    </div>
  </div>
</div>
<div class="container mt-5">
  <div class="shadow-sm bg-white rounded overflow-hidden">
    <div class="list-group-item list-group-item-light d-flex justify-content-between align-items-center fw-bold py-3">
      <div class="flex-grow-1 ms-4">Serviço</div>
      <div class="text-end me-4">Ações</div>
    </div>

    <div>
      <table id="servicosTable" class="table table-striped mb-0">
        <tbody>
        <?php foreach ($servicos as $s): ?>
          <tr>
            <td><?= htmlspecialchars($s['Servico']) ?></td>
            <td class="text-end" style="width:90px">
              <div class="dropdown">
                <button class="btn btn-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Ações">
                  <span class="fs-5 lh-1">&#x2630;</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li>
                    <a href="#" class="dropdown-item btn-acao"
                       data-acao="alterar"
                       data-id="<?= $s['Id_servico'] ?>"
                       data-servico="<?= htmlspecialchars($s['Servico']) ?>">
                      Alterar
                    </a>
                  </li>
                  <li>
                    <a href="#" class="dropdown-item text-danger btn-acao"
                       data-acao="deletar"
                       data-id="<?= $s['Id_servico'] ?>">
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

    <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap">
      <div class="d-flex align-items-center small text-muted mb-2 mb-md-0">
        <?= count($servicos) ?> registros localizados.
        <span class="ms-3 me-2">Nº de itens por página</span>
        <select id="items-per-page" class="form-select form-select-sm w-auto">
          <option selected>10</option>
          <option>25</option>
          <option>50</option>
        </select>
      </div>
    </div>
  </div>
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

<!-- Modal Cadastrar -->
<div class="modal fade" id="modalCadastrar" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form action="<?=BASE_URL?>/front-end/Servico/index.php?rota=salvarServico" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Cadastrar Serviço</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Serviço</label>
          <input type="text" class="form-control" name="servico" maxlength="255" required>
        </div>
      </div>
      <div class="modal-footer d-flex justify-content-between">
        <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Voltar</button>
        <button type="submit" class="btn btn-dark">Salvar</button>
      </div>
    </form>
  </div>
</div>
<!-- Modal Alterar -->
<div class="modal fade" id="modalAlterar" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formAlterar" method="post" action="<?=BASE_URL?>/front-end/Servico/index.php?rota=alterarServico" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Editar Serviço</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id" id="alterarId">
        <div class="mb-3">
          <label class="form-label">Serviço</label>
          <input type="text" class="form-control" id="alterarServico" name="servico" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-dark">Salvar alterações</button>
      </div>
    </form>
  </div>
</div>

<!-- Modais de sucesso -->
<div class="modal fade" id="modalSucesso" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content text-center">
      <div class="modal-body">
        <p class="mb-3">✅ <strong>Serviço cadastrado com sucesso!</strong></p>
        <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalSucessoAlteracao" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content text-center">
      <div class="modal-body">
        <p class="mb-3">✅ <strong>Serviço atualizado com sucesso!</strong></p>
        <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalSucessoDelecao" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content text-center">
      <div class="modal-body">
        <p class="mb-3">✅ <strong>Serviço excluído com sucesso!</strong></p>
        <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>
<!-- Confirmação -->
<div class="modal fade" id="modalConfirmacao" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirmação</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p id="confirmacaoMensagem">Tem certeza que deseja executar esta ação?</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Não</button>
        <button type="button" id="btnConfirmarAcao" class="btn btn-success">Sim</button>
      </div>
    </div>
  </div>
</div>

<form id="formDeletar" method="POST" action="<?=BASE_URL?>/front-end/Servico/index.php?rota=deletarServico" style="display:none;">
  <input type="hidden" name="id" id="inputDeletarId" value="">
</form>

<main class="flex-fill"></main>

<footer class="footer custom-footer mt-auto">
  <div class="container-fluid d-flex justify-content-between align-items-center py-2">
    <img src="<?=BASE_URL?>/static/logo.png" alt="Logo Esquerda" class="footer-logo">
    <img src="<?=BASE_URL?>/static/logo-proderj.png" alt="Logo Direita" class="footer-logo">
  </div>
</footer>

<?php if (isset($_GET['sucesso']) && $_GET['sucesso'] == 1): ?>
<script>new bootstrap.Modal(document.getElementById('modalSucesso')).show();</script>
<?php endif; ?>

<?php if (isset($_GET['sucesso']) && $_GET['sucesso'] == 2): ?>
<script>new bootstrap.Modal(document.getElementById('modalSucessoAlteracao')).show();</script>
<?php endif; ?>

<?php if (isset($_GET['sucesso']) && $_GET['sucesso'] == 3): ?>
<script>new bootstrap.Modal(document.getElementById('modalSucessoDelecao')).show();</script>
<?php endif; ?>

<?php if (isset($_GET['erro']) && $_GET['erro'] === 'vinculo'): ?>
<script>alert('Não é possível excluir este serviço: existem contratos vinculados.');</script>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const modalConfirmacao = new bootstrap.Modal(document.getElementById('modalConfirmacao'));
  const modalAlterar = new bootstrap.Modal(document.getElementById('modalAlterar'));
  const mensagem = document.getElementById('confirmacaoMensagem');
  const btnConfirmar = document.getElementById('btnConfirmarAcao');

  let acaoAtual = null, idAtual = null, servicoAtual = null;

  document.querySelectorAll('.btn-acao').forEach(btn => {
    btn.addEventListener('click', e => {
      e.preventDefault();
      acaoAtual  = btn.dataset.acao;
      idAtual    = btn.dataset.id;
      servicoAtual = btn.dataset.servico || '';

      if (acaoAtual === 'alterar') {
        mensagem.textContent = 'Deseja realmente alterar este serviço?';
      } else {
        mensagem.textContent = 'Tem certeza que deseja deletar este serviço? Esta ação não pode ser desfeita.';
      }
      modalConfirmacao.show();
    });
  });

  btnConfirmar.addEventListener('click', function () {
    if (acaoAtual === 'alterar') {
      document.getElementById('alterarId').value = idAtual;
      document.getElementById('alterarServico').value = servicoAtual;
      modalConfirmacao.hide();
      modalAlterar.show();
    } else {
      document.getElementById('inputDeletarId').value = idAtual;
      document.getElementById('formDeletar').submit();
    }
  });
});
</script>

<style>
  .topbar { display:flex; align-items:center; justify-content:space-between; padding:14px 24px;
            background: linear-gradient(90deg, #1b2b4a, #5a2b7e); color:#fff; box-shadow:0 2px 4px rgba(0,0,0,.15); }
  .topbar-left { display:flex; align-items:center; }
  .topbar .brand { margin-left:6px; font-weight:600; }
  .topbar .logo { height:60px; }
  .custom-footer { background: linear-gradient(90deg, #1b2b4a, #5a2b7e); color:white; padding:14px 24px; }
  .footer-logo { height:25px; width:auto; }
  @media (max-width: 576px) {
    .custom-footer .container-fluid { flex-direction: column !important; gap: 10px; text-align: center; }
    .footer-logo { height: 15px; }
  }
  main.flex-fill { flex: 1 0 auto; }
</style>

</body>
</html>
