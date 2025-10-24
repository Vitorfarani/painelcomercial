<?php /* src/public/front-end/EtapaNegocio/index.php */ ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <link href="<?=BASE_URL?>/css/style.css" rel="stylesheet">
    <script src="<?=BASE_URL?>/js/script.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etapa do Negócio</title>

    <!-- Bootstrap (se já estiver no seu layout, pode remover estas cdns) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body class="d-flex flex-column min-vh-100">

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

<!-- Filtro e botões -->
<div class="container mt-4">
  <div class="row align-items-center g-2">
    <div class="col-md-6">
      <input type="text" class="form-control" id="etapa" name="nomePesq" placeholder="Etapa do Negócio">
    </div>
    <div class="col-auto">
      <form id="formPesquisar" method="post" action="<?=BASE_URL?>/front-end/EtapaNegocio/index.php?rota=pesquisarEtapaNegocio" class="d-inline">
        <input type="hidden" id="nomePesqHidden" name="nomePesq" value="">
        <button class="btn btn-dark" onclick="document.getElementById('nomePesqHidden').value=document.getElementById('etapa').value;">
          🔎 Pesquisar
        </button>
      </form>
    </div>
    <div class="col-auto">
      <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#modalEtapa">
        Cadastrar Etapa do Negócio
      </button>
    </div>
    <div class="col-auto">
      <button class="btn btn-dark" id="btnImprimir">🖨️ Imprimir</button>
    </div>
  </div>
</div>

<!-- Grid -->
<div class="container mt-4">
  <div class="shadow-sm bg-white rounded overflow-hidden">

    <div class="list-group-item list-group-item-light d-flex justify-content-between align-items-center fw-bold py-3">
      <div>Etapa do Negócio</div>
      <div class="text-end me-4">Ações</div>
    </div>

    <div>
      <table id="etapasTable" class="table table-striped mb-0">
        <tbody>
          <?php foreach ($etapas as $etapa): ?>
          <tr>
            <td><?= htmlspecialchars($etapa['nome_etapa']) ?></td>
            <td class="text-end">
              <div class="dropdown">
                <button class="btn btn-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Ações">
                  <span class="fs-5 lh-1">&#x2630;</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li>
                    <a href="#" 
                       class="dropdown-item btn-acao" 
                       data-acao="alterar"
                       data-id="<?= $etapa['id'] ?>"
                       data-nome="<?= htmlspecialchars($etapa['nome_etapa']) ?>"
                       data-ordem="<?= htmlspecialchars((string)$etapa['ordem']) ?>">
                       Alterar
                    </a>
                  </li>
                  <li>
                    <a href="#" class="dropdown-item text-danger btn-acao" data-acao="deletar" data-id="<?= $etapa['id'] ?>">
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
        <?= count($etapas) ?> registros localizados.
        <span class="ms-3 me-2">Nº de itens por página</span>
        <select id="items-per-page" class="form-select form-select-sm w-auto">
          <option selected>10</option>
          <option>25</option>
          <option>50</option>
        </select>
      </div>

      <div class="d-flex align-items-center">
        <div class="d-flex align-items-center me-3">
          <span id="current-page" class="me-2">1</span> de <span id="total-pages" class="ms-2">1</span>
        </div>
        <nav aria-label="Paginação">
          <ul class="pagination pagination-sm mb-0">
            <li class="page-item disabled" id="first-page"><a class="page-link" href="#">&lt;</a></li>
            <li class="page-item disabled" id="prev-page"><a class="page-link" href="#">&lt;&lt;</a></li>
            <li class="page-item active"><a class="page-link" href="#">1</a></li>
            <li class="page-item" id="next-page"><a class="page-link" href="#">&gt;</a></li>
            <li class="page-item" id="last-page"><a class="page-link" href="#">&gt;&gt;</a></li>
          </ul>
        </nav>

        <button id="btnExportar" class="btn btn-sm btn-link text-decoration-none ms-3 p-0" type="button">
          Exportar pesquisa
        </button>
      </div>
    </div>

  </div>
</div>

<!-- Modal Cadastrar -->
<div class="modal fade" id="modalEtapa" tabindex="-1" aria-labelledby="modalEtapaLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="<?=BASE_URL?>/front-end/EtapaNegocio/index.php?rota=salvarEtapaNegocio" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalEtapaLabel">Cadastrar Etapa do Negócio</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Etapa do Negócio</label>
          <input class="form-control" name="nome_etapa" placeholder="Ex.: Contratos Renovados" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Ordem (opcional)</label>
          <input type="number" class="form-control" name="ordem" min="0" step="1" placeholder="Ex.: 1">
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
<div class="modal fade" id="modalAlterar" tabindex="-1" aria-labelledby="modalAlterarLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formAlterar" method="post" action="<?=BASE_URL?>/front-end/EtapaNegocio/index.php?rota=alterarEtapaNegocio" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalAlterarLabel">Editar Etapa do Negócio</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id" id="alterarId">
        <div class="mb-3">
          <label class="form-label">Etapa do Negócio</label>
          <input type="text" class="form-control" id="alterarNome" name="nome_etapa" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Ordem (opcional)</label>
          <input type="number" class="form-control" id="alterarOrdem" name="ordem" min="0" step="1">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-dark">Salvar alterações</button>
      </div>
    </form>
  </div>
</div>

<!-- Modais de feedback -->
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

<!-- Modal confirmação -->
<div class="modal fade" id="modalConfirmacao" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirmação</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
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

<form id="formDeletar" method="POST" action="<?=BASE_URL?>/front-end/EtapaNegocio/index.php?rota=deletarEtapaNegocio" style="display:none;">
  <input type="hidden" name="id" id="inputDeletarId" value="">
</form>

<main class="flex-fill"></main>

<footer class="footer custom-footer mt-auto">
  <div class="container-fluid d-flex justify-content-between align-items-center py-2">
    <img src="<?=BASE_URL?>/static/logo.png" class="footer-logo" alt="">
    <img src="<?=BASE_URL?>/static/logo-proderj.png" class="footer-logo" alt="">
  </div>
</footer>

<?php if (isset($_GET['sucesso']) && $_GET['sucesso'] == 1): ?>
<script>new bootstrap.Modal('#modalSucesso').show();</script>
<?php endif; ?>

<?php if (isset($_GET['sucesso']) && $_GET['sucesso'] == 2): ?>
<script>new bootstrap.Modal('#modalSucessoAlteracao').show();</script>
<?php endif; ?>

<?php if (isset($_GET['sucesso']) && $_GET['sucesso'] == 3): ?>
<script>new bootstrap.Modal('#modalSucessoDelecao').show();</script>
<?php endif; ?>

<?php if (isset($_GET['erro']) && $_GET['erro'] === 'vinculo'): ?>
<script>
  alert('Não é possível excluir: esta Etapa do Negócio está vinculada a um Contrato.');
</script>
<?php endif; ?>

<!-- limpar modal cadastro -->
<script>
document.getElementById('modalEtapa').addEventListener('hidden.bs.modal', function(){
  this.querySelector('input[name="nome_etapa"]').value = '';
  this.querySelector('input[name="ordem"]').value = '';
});
</script>

<!-- confirmação + alterar/deletar -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  const modalConfirm = new bootstrap.Modal(document.getElementById('modalConfirmacao'));
  const modalAlterar = new bootstrap.Modal(document.getElementById('modalAlterar'));
  const mensagem = document.getElementById('confirmacaoMensagem');
  const btnConfirmar = document.getElementById('btnConfirmarAcao');

  let acaoAtual = null, idAtual = null, nomeAtual = null, ordemAtual = null;

  document.querySelectorAll('.btn-acao').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      acaoAtual = btn.getAttribute('data-acao');
      idAtual   = btn.getAttribute('data-id');
      nomeAtual = btn.getAttribute('data-nome') || '';
      ordemAtual= btn.getAttribute('data-ordem') || '';

      if (acaoAtual === 'alterar') {
        mensagem.textContent = 'Tem certeza que deseja editar esses dados?';
        btnConfirmar.className = 'btn btn-success';
      } else {
        mensagem.textContent = 'Confirmar exclusão?';
        btnConfirmar.className = 'btn btn-danger';
      }
      modalConfirm.show();
    });
  });

  btnConfirmar.addEventListener('click', function () {
    if (acaoAtual === 'alterar') {
      document.getElementById('alterarId').value = idAtual;
      document.getElementById('alterarNome').value = nomeAtual;
      document.getElementById('alterarOrdem').value = ordemAtual;
      modalConfirm.hide();
      modalAlterar.show();
    } else {
      document.getElementById('inputDeletarId').value = idAtual;
      document.getElementById('formDeletar').submit();
    }
  });
});
</script>

<!-- filtro instantâneo -->
<script>
document.getElementById('etapa').addEventListener('keyup', function(){
  const termo = this.value.toLowerCase();
  document.querySelectorAll('#etapasTable tbody tr').forEach(tr => {
    const txt = tr.querySelector('td').textContent.toLowerCase();
    tr.style.display = txt.includes(termo) ? '' : 'none';
  });
});
</script>

<!-- paginação simples no front -->
<script>
const etapas = <?= json_encode($etapas) ?>;
let currentPage = 1;
let itemsPerPage = parseInt(document.getElementById('items-per-page').value);
const tbody = document.querySelector('#etapasTable tbody');
const currentPageSpan = document.getElementById('current-page');
const totalPagesSpan = document.getElementById('total-pages');

function renderList() {
  const start = (currentPage - 1) * itemsPerPage;
  const end = start + itemsPerPage;
  const pageItems = etapas.slice(start, end);

  tbody.innerHTML = pageItems.map(item => `
    <tr>
      <td>${escapeHtml(item.nome_etapa)}</td>
      <td class="text-end">
        <div class="dropdown">
          <button class="btn btn-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="fs-5 lh-1">&#x2630;</span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a href="#" class="dropdown-item btn-acao" 
                   data-acao="alterar" 
                   data-id="${item.id}" 
                   data-nome="${escapeAttr(item.nome_etapa)}"
                   data-ordem="${item.ordem ?? ''}">Alterar</a></li>
            <li><a href="#" class="dropdown-item text-danger btn-acao" data-acao="deletar" data-id="${item.id}">Deletar</a></li>
          </ul>
        </div>
      </td>
    </tr>
  `).join('');

  // rebind actions
  document.querySelectorAll('.btn-acao').forEach(a => {
    a.addEventListener('click', (e)=>{
      e.preventDefault();
      a.dispatchEvent(new Event('click', {bubbles:false})); // placeholder (já temos binding acima no DOMContentLoaded)
    });
  });

  const totalPages = Math.ceil(etapas.length / itemsPerPage) || 1;
  totalPagesSpan.textContent = totalPages;
  currentPageSpan.textContent = currentPage;

  document.getElementById('first-page').classList.toggle('disabled', currentPage === 1);
  document.getElementById('prev-page').classList.toggle('disabled', currentPage === 1);
  document.getElementById('next-page').classList.toggle('disabled', currentPage === totalPages);
  document.getElementById('last-page').classList.toggle('disabled', currentPage === totalPages);
}

document.getElementById('items-per-page').addEventListener('change', (e) => {
  itemsPerPage = parseInt(e.target.value);
  currentPage = 1;
  renderList();
});
document.getElementById('first-page').addEventListener('click', ()=>{ if(currentPage>1){ currentPage=1; renderList(); }});
document.getElementById('prev-page').addEventListener('click', ()=>{ if(currentPage>1){ currentPage--; renderList(); }});
document.getElementById('next-page').addEventListener('click', ()=>{ const t=Math.ceil(etapas.length/itemsPerPage)||1; if(currentPage<t){ currentPage++; renderList(); }});
document.getElementById('last-page').addEventListener('click', ()=>{ currentPage=Math.ceil(etapas.length/itemsPerPage)||1; renderList(); });

function escapeHtml(s){ return (s??'').toString().replace(/[&<>"']/g, m=>({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;' }[m])); }
function escapeAttr(s){ return escapeHtml(s).replace(/"/g,'&quot;'); }

renderList();
</script>

<!-- imprimir / exportar igual ao exemplo -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
document.getElementById('btnImprimir').addEventListener('click',()=>window.print());
document.getElementById('btnExportar').addEventListener('click', async () => {
  const area = document.body;
  const canvas = await html2canvas(area,{scale:2});
  const imgData = canvas.toDataURL('image/png');
  const { jsPDF } = window.jspdf;
  const pdf = new jsPDF('p','mm','a4');
  const pageWidth = pdf.internal.pageSize.getWidth();
  const imgHeight = (canvas.height * pageWidth)/canvas.width;
  pdf.addImage(imgData,'PNG',0,0,pageWidth,imgHeight);
  pdf.save('etapas_negocio.pdf');
});
</script>

<style>
.topbar{display:flex;align-items:center;justify-content:space-between;padding:14px 24px;background:linear-gradient(90deg,#1b2b4a,#5a2b7e);color:#fff}
.topbar-left{display:flex;align-items:center}
.topbar .brand{margin-left:6px;font-weight:600}
.topbar .logo{height:60px}
.custom-footer{background:linear-gradient(90deg,#1b2b4a,#5a2b7e);color:#fff;padding:14px 24px}
.footer-logo{height:25px}
@media (max-width:576px){.custom-footer .container-fluid{flex-direction:column!important;gap:10px;text-align:center}.footer-logo{height:15px}}
main.flex-fill{flex:1 0 auto}
</style>

</body>
</html>
