<?php /* src/public/front-end/Orgao/index.php */ ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <link href="/css/style.css" rel="stylesheet">
  <script src="/js/script.js"></script>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Órgãos</title>
</head>
<body>

<header class="topbar">
  <div class="topbar-left">
    <a class="navbar-brand" href="#">☰</a>
    <div class="brand">GERRC - Painel Comercial</div>
  </div>
  <div class="topbar-center">
    <img src="/static/logo.png" alt="logo" class="logo">
  </div>
  <div class="topbar-right">
    <a class="logout" href="#">Sair</a>
  </div>
</header>

<h1 class="ms-5 mt-4 fs-5"><?= htmlspecialchars($titulo) ?></h1>

<div class="container mt-5">
  <div class="row align-items-center g-2">
    <div class="col-md-6">
      <input type="text" class="form-control" id="orgaoPesq" name="orgaoPesq" placeholder="Órgão (sigla ou descrição)">
    </div>
    <div class="col-auto">
      <form id="formPesquisar" method="post" action="index.php?rota=pesquisarOrgao">
        <input type="hidden" name="orgaoPesq" id="orgaoPesqHidden">
        <button class="btn btn-dark" type="submit" onclick="document.getElementById('orgaoPesqHidden').value=document.getElementById('orgaoPesq').value;">
          <i class="bi bi-search"></i> Pesquisar
        </button>
      </form>
    </div>
    <div class="col-auto">
      <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#modalCadastrar">
        Cadastrar Órgão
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
      <div>Sigla do órgão</div>
      <div class="flex-grow-1 ms-4">Descrição</div>
      <div class="text-end me-4">Ações</div>
    </div>

    <div>
      <table id="orgaosTable" class="table table-striped mb-0">
        <tbody>
        <?php foreach ($orgaos as $o): ?>
          <tr>
            <td style="width:160px"><?= htmlspecialchars($o['sigla']) ?></td>
            <td><?= htmlspecialchars($o['nome_orgao']) ?></td>
            <td class="text-end" style="width:90px">
              <div class="dropdown">
                <button class="btn btn-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Ações">
                  <span class="fs-5 lh-1">&#x2630;</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li>
                    <a href="#" class="dropdown-item btn-acao"
                       data-acao="alterar"
                       data-id="<?= $o['id'] ?>"
                       data-sigla="<?= htmlspecialchars($o['sigla']) ?>"
                       data-descricao="<?= htmlspecialchars($o['nome_orgao']) ?>">
                      Alterar
                    </a>
                  </li>
                  <li>
                    <a href="#" class="dropdown-item text-danger btn-acao"
                       data-acao="deletar"
                       data-id="<?= $o['id'] ?>">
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
        <?= count($orgaos) ?> registros localizados.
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

<!-- Modal Cadastrar -->
<div class="modal fade" id="modalCadastrar" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form action="index.php?rota=salvarOrgao" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Cadastrar Órgão</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Sigla do Órgão</label>
          <input type="text" class="form-control" name="sigla" maxlength="50" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Descrição</label>
          <input type="text" class="form-control" name="nome_orgao" maxlength="255" required>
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
    <form id="formAlterar" method="post" action="index.php?rota=alterarOrgao" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Editar Órgão</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id" id="alterarId">
        <div class="mb-3">
          <label class="form-label">Sigla do Órgão</label>
          <input type="text" class="form-control" id="alterarSigla" name="sigla" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Descrição</label>
          <input type="text" class="form-control" id="alterarDescricao" name="nome_orgao" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-dark">Salvar alterações</button>
      </div>
    </form>
  </div>
</div>

<!-- Modais de resultado -->
<div class="modal fade" id="modalSucesso" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content text-center">
      <div class="modal-body">
        <p class="mb-3">✅ <strong>Dados cadastrados com sucesso!</strong></p>
        <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalSucessoAlteracao" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content text-center">
      <div class="modal-body">
        <p class="mb-3">✅ <strong>Dados atualizados com sucesso!</strong></p>
        <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalSucessoDelecao" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content text-center">
      <div class="modal-body">
        <p class="mb-3">✅ <strong>Dados excluídos com sucesso!</strong></p>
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

<form id="formDeletar" method="POST" action="index.php?rota=deletarOrgao" style="display:none;">
  <input type="hidden" name="id" id="inputDeletarId" value="">
</form>

<main class="flex-fill"></main>

<footer class="footer custom-footer mt-auto">
  <div class="container-fluid d-flex justify-content-between align-items-center py-2">
    <img src="static/logo.png" alt="Logo Esquerda" class="footer-logo">
    <img src="static/logo-proderj.png" alt="Logo Direita" class="footer-logo">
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
<script>
  alert('Não é possível excluir este órgão: existem contratos vinculados.');
</script>
<?php endif; ?>

<script>
  // confirmação + preencher modal de edição
  document.addEventListener('DOMContentLoaded', function () {
    const modalConfirmacao = new bootstrap.Modal(document.getElementById('modalConfirmacao'));
    const modalAlterar = new bootstrap.Modal(document.getElementById('modalAlterar'));
    const mensagem = document.getElementById('confirmacaoMensagem');
    const btnConfirmar = document.getElementById('btnConfirmarAcao');

    let acaoAtual = null, idAtual = null, siglaAtual = null, descAtual = null;

    document.querySelectorAll('.btn-acao').forEach(btn => {
      btn.addEventListener('click', e => {
        e.preventDefault();
        acaoAtual  = btn.dataset.acao;
        idAtual    = btn.dataset.id;
        siglaAtual = btn.dataset.sigla || '';
        descAtual  = btn.dataset.descricao || '';

        if (acaoAtual === 'alterar') {
          mensagem.textContent = 'Deseja realmente alterar este órgão?';
        } else {
          mensagem.textContent = 'Tem certeza que deseja deletar este órgão? Esta ação não pode ser desfeita.';
        }
        modalConfirmacao.show();
      });
    });

    btnConfirmar.addEventListener('click', function () {
      if (acaoAtual === 'alterar') {
        document.getElementById('alterarId').value = idAtual;
        document.getElementById('alterarSigla').value = siglaAtual;
        document.getElementById('alterarDescricao').value = descAtual;
        modalConfirmacao.hide();
        modalAlterar.show();
      } else {
        document.getElementById('inputDeletarId').value = idAtual;
        document.getElementById('formDeletar').submit();
      }
    });
  });
</script>

<script>
  // filtro rápido client-side pela descrição/sigla
  document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('orgaoPesq');
    const tabela = document.getElementById('orgaosTable');
    const linhas = tabela.querySelectorAll('tbody tr');

    input.addEventListener('keyup', function () {
      const termo = this.value.toLowerCase();
      linhas.forEach(l => {
        const sigla = l.children[0].textContent.toLowerCase();
        const desc  = l.children[1].textContent.toLowerCase();
        l.style.display = (sigla.includes(termo) || desc.includes(termo)) ? '' : 'none';
      });
    });
  });
</script>

<script>
  // paginação client-side (mesmo padrão do seu)
  const orgaos = <?= json_encode($orgaos) ?>;
  let currentPage = 1;
  let itemsPerPage = parseInt(document.getElementById('items-per-page').value);
  const tbody = document.querySelector('#orgaosTable tbody');
  const currentPageSpan = document.getElementById('current-page');
  const totalPagesSpan = document.getElementById('total-pages');

  function renderList() {
    const start = (currentPage - 1) * itemsPerPage;
    const end   = start + itemsPerPage;
    const pageItems = orgaos.slice(start, end);

    tbody.innerHTML = pageItems.map(item => `
      <tr>
        <td style="width:160px">${item.sigla ?? ''}</td>
        <td>${item.nome_orgao}</td>
        <td class="text-end" style="width:90px">
          <div class="dropdown">
            <button class="btn btn-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
              <span class="fs-5 lh-1">&#x2630;</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a href="#" class="dropdown-item btn-acao" data-acao="alterar" data-id="${item.id}"
                     data-sigla="${item.sigla ?? ''}" data-descricao="${item.nome_orgao}">Alterar</a></li>
              <li><a href="#" class="dropdown-item text-danger btn-acao" data-acao="deletar" data-id="${item.id}">Deletar</a></li>
            </ul>
          </div>
        </td>
      </tr>
    `).join('');

    const totalPages = Math.ceil(orgaos.length / itemsPerPage);
    totalPagesSpan.textContent = totalPages;
    currentPageSpan.textContent = currentPage;

    document.getElementById('first-page').classList.toggle('disabled', currentPage === 1);
    document.getElementById('prev-page').classList.toggle('disabled', currentPage === 1);
    document.getElementById('next-page').classList.toggle('disabled', currentPage === totalPages);
    document.getElementById('last-page').classList.toggle('disabled', currentPage === totalPages);

    // rebind dos botões de ação após re-render
    document.querySelectorAll('.btn-acao').forEach(b => {
      b.addEventListener('click', e => {
        e.preventDefault();
        const event = new Event('click'); // placeholder, os handlers globais já estão configurados acima
      });
    });
  }

  document.getElementById('items-per-page').addEventListener('change', (e) => {
    itemsPerPage = parseInt(e.target.value);
    currentPage = 1;
    renderList();
  });

  document.getElementById('first-page').addEventListener('click', () => { if (currentPage > 1) { currentPage = 1; renderList(); }});
  document.getElementById('prev-page').addEventListener('click', () => { if (currentPage > 1) { currentPage--; renderList(); }});
  document.getElementById('next-page').addEventListener('click', () => { if (currentPage < Math.ceil(orgaos.length / itemsPerPage)) { currentPage++; renderList(); }});
  document.getElementById('last-page').addEventListener('click', () => { currentPage = Math.ceil(orgaos.length / itemsPerPage); renderList(); });

  renderList();
</script>

<!-- libs para exportar "print" -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
  document.getElementById('btnExportar').addEventListener('click', async () => {
    const area = document.body;
    const canvas = await html2canvas(area, { scale: 2 });
    const imgData = canvas.toDataURL('image/png');
    const { jsPDF } = window.jspdf;
    const pdf = new jsPDF('p', 'mm', 'a4');
    const pageWidth = pdf.internal.pageSize.getWidth();
    const imgHeight = (canvas.height * pageWidth) / canvas.width;
    pdf.addImage(imgData, 'PNG', 0, 0, pageWidth, imgHeight);
    pdf.save('orgaos.pdf');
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
