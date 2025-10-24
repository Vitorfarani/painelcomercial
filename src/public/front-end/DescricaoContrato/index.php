<?php /* src/public/front-end/DescricaoContrato/index.php */ ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <link href="<?=BASE_URL?>/css/style.css" rel="stylesheet">
    <script src="<?=BASE_URL?>/js/script.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Descrição do Contrato</title>
    <!-- Bootstrap 5 (se já não estiver no layout base) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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

<div class="container mt-5">
  <div class="row align-items-center g-2">
    <div class="col-md-6">
      <input type="text" class="form-control" id="filtroTitulo" name="tituloPesq" placeholder="Descrição do contrato (título)">
    </div>
    <div class="col-auto">
      <form id="formPesquisar" method="post" action="<?=BASE_URL?>/front-end/DescricaoContrato/index.php?rota=pesquisarDescricaoContrato">
        <input type="hidden" name="tituloPesq" id="hiddenTituloPesq">
        <button type="submit" class="btn btn-dark">
          <i class="bi bi-search"></i> Pesquisar
        </button>
      </form>
    </div>
    <div class="col-auto">
      <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#modalCadastro">
        Cadastrar Descrição do Contrato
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
      <div>Descrição do contrato (título)</div>
      <div class="text-end me-4">Ações</div>
    </div>

    <div>
      <table id="descricoesTable" class="table table-striped mb-0">
        <tbody>
        <?php foreach ($descricoes as $d): ?>
          <tr>
            <td><?= htmlspecialchars($d['titulo']) ?></td>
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
                       data-id="<?= $d['id'] ?>"
                       data-titulo="<?= htmlspecialchars($d['titulo'], ENT_QUOTES) ?>"
                       data-desc="<?= htmlspecialchars($d['descricao_completa'] ?? '', ENT_QUOTES) ?>"
                    >Alterar</a>
                  </li>
                  <li>
                    <a href="#"
                       class="dropdown-item text-danger btn-acao"
                       data-acao="deletar"
                       data-id="<?= $d['id'] ?>"
                    >Deletar</a>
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
        <?= count($descricoes) ?> registros localizados.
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
          <i class="bi bi-box-arrow-up-right me-1"></i> Exportar pesquisa
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Modal CADASTRO -->
<div class="modal fade" id="modalCadastro" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form action="<?=BASE_URL?>/front-end/DescricaoContrato/index.php?rota=salvarDescricaoContrato" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Cadastrar Descrição do Contrato</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Título</label>
          <input type="text" class="form-control" name="titulo" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Descrição completa (opcional)</label>
          <textarea class="form-control" name="descricao_completa" rows="5" placeholder="Digite aqui..."></textarea>
        </div>
      </div>
      <div class="modal-footer d-flex justify-content-between">
        <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Voltar</button>
        <button type="submit" class="btn btn-dark">Salvar</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal ALTERAR -->
<div class="modal fade" id="modalAlterar" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formAlterar" method="post" action="<?=BASE_URL?>/front-end/DescricaoContrato/index.php?rota=alterarDescricaoContrato" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Alterar Descrição do Contrato</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id" id="alterarId">
        <div class="mb-3">
          <label class="form-label">Título</label>
          <input type="text" class="form-control" id="alterarTitulo" name="titulo" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Descrição completa (opcional)</label>
          <textarea class="form-control" id="alterarDescricao" name="descricao_completa" rows="5"></textarea>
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
    <div class="modal-content text-center"><div class="modal-body">
      <p class="mb-3">✅ <strong>Dados cadastrados com sucesso!</strong></p>
      <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
    </div></div>
  </div>
</div>

<div class="modal fade" id="modalSucessoAlteracao" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content text-center"><div class="modal-body">
      <p class="mb-3">✅ <strong>Dados atualizados com sucesso!</strong></p>
      <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
    </div></div>
  </div>
</div>

<div class="modal fade" id="modalSucessoDelecao" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content text-center"><div class="modal-body">
      <p class="mb-3">✅ <strong>Dados excluídos com sucesso!</strong></p>
      <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
    </div></div>
  </div>
</div>

<!-- Modal CONFIRMAÇÃO -->
<div class="modal fade" id="modalConfirmacao" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirmação</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body"><p id="confirmacaoMensagem">Tem certeza que deseja executar esta ação?</p></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Não</button>
        <button type="button" id="btnConfirmarAcao" class="btn btn-success">Sim</button>
      </div>
    </div>
  </div>
</div>

<form id="formDeletar" method="POST" action="<?=BASE_URL?>/front-end/DescricaoContrato/index.php?rota=deletarDescricaoContrato" style="display:none;">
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
<script>new bootstrap.Modal(document.getElementById('modalSucesso')).show();</script>
<?php endif; ?>
<?php if (isset($_GET['sucesso']) && $_GET['sucesso'] == 2): ?>
<script>new bootstrap.Modal(document.getElementById('modalSucessoAlteracao')).show();</script>
<?php endif; ?>
<?php if (isset($_GET['sucesso']) && $_GET['sucesso'] == 3): ?>
<script>new bootstrap.Modal(document.getElementById('modalSucessoDelecao')).show();</script>
<?php endif; ?>

<script>
// envia filtro pra rota de pesquisa
document.getElementById('formPesquisar').addEventListener('submit', e=>{
  document.getElementById('hiddenTituloPesq').value = document.getElementById('filtroTitulo').value;
});
</script>

<script>
// ações (alterar/deletar)
document.addEventListener('DOMContentLoaded', function () {
  const modalConfirmacao = new bootstrap.Modal(document.getElementById('modalConfirmacao'));
  const modalAlterar = new bootstrap.Modal(document.getElementById('modalAlterar'));
  const mensagem = document.getElementById('confirmacaoMensagem');
  const btnConfirmar = document.getElementById('btnConfirmarAcao');

  let acaoAtual = null, idAtual = null, tituloAtual = null, descAtual = null;

  document.querySelectorAll('.btn-acao').forEach(btn=>{
    btn.addEventListener('click', (e)=>{
      e.preventDefault();
      acaoAtual = btn.getAttribute('data-acao');
      idAtual = btn.getAttribute('data-id');
      tituloAtual = btn.getAttribute('data-titulo') || '';
      descAtual = btn.getAttribute('data-desc') || '';

      if (acaoAtual === 'alterar') {
        mensagem.textContent = 'Deseja realmente alterar esta descrição?';
        btnConfirmar.classList.remove('btn-danger'); btnConfirmar.classList.add('btn-primary');
      } else {
        mensagem.textContent = 'Tem certeza que deseja deletar esta descrição?';
        btnConfirmar.classList.remove('btn-primary'); btnConfirmar.classList.add('btn-danger');
      }
      modalConfirmacao.show();
    });
  });

  btnConfirmar.addEventListener('click', ()=>{
    if (acaoAtual === 'alterar') {
      document.getElementById('alterarId').value = idAtual;
      document.getElementById('alterarTitulo').value = tituloAtual;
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
// filtro rápido na tabela já carregada
document.addEventListener('DOMContentLoaded', function () {
  const input = document.getElementById('filtroTitulo');
  const linhas = document.querySelectorAll('#descricoesTable tbody tr');
  input.addEventListener('keyup', function(){
    const termo = this.value.toLowerCase();
    linhas.forEach(l => {
      const texto = l.querySelector('td').textContent.toLowerCase();
      l.style.display = texto.includes(termo) ? '' : 'none';
    });
  });
});
</script>

<script>
// paginação (client-side)
const descricoes = <?= json_encode($descricoes) ?>;
let currentPage = 1;
let itemsPerPage = parseInt(document.getElementById('items-per-page').value);

const tbody = document.querySelector('#descricoesTable tbody');
const currentPageSpan = document.getElementById('current-page');
const totalPagesSpan = document.getElementById('total-pages');

function renderList() {
  const start = (currentPage - 1) * itemsPerPage;
  const end = start + itemsPerPage;
  const pageItems = descricoes.slice(start, end);

  tbody.innerHTML = pageItems.map(item => `
    <tr>
      <td>${item.titulo}</td>
      <td class="text-end">
        <div class="dropdown">
          <button class="btn btn-sm" type="button" data-bs-toggle="dropdown">
            <span class="fs-5 lh-1">&#x2630;</span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a href="#" class="dropdown-item btn-acao"
                   data-acao="alterar"
                   data-id="${item.id}"
                   data-titulo="${String(item.titulo).replace(/"/g,'&quot;')}"
                   data-desc="${String(item.descricao_completa??'').replace(/"/g,'&quot;')}">Alterar</a></li>
            <li><a href="#" class="dropdown-item text-danger btn-acao" data-acao="deletar" data-id="${item.id}">Deletar</a></li>
          </ul>
        </div>
      </td>
    </tr>`).join('');

  const totalPages = Math.ceil(descricoes.length / itemsPerPage);
  totalPagesSpan.textContent = totalPages;
  currentPageSpan.textContent = currentPage;

  document.getElementById('first-page').classList.toggle('disabled', currentPage === 1);
  document.getElementById('prev-page').classList.toggle('disabled', currentPage === 1);
  document.getElementById('next-page').classList.toggle('disabled', currentPage === totalPages);
  document.getElementById('last-page').classList.toggle('disabled', currentPage === totalPages);

  // reanexa os handlers das ações
  document.querySelectorAll('.btn-acao').forEach(()=>{});
}
document.getElementById('items-per-page').addEventListener('change', e=>{ itemsPerPage = parseInt(e.target.value); currentPage = 1; renderList(); });
document.getElementById('first-page').addEventListener('click', ()=>{ if (currentPage>1){ currentPage=1; renderList(); }});
document.getElementById('prev-page').addEventListener('click', ()=>{ if (currentPage>1){ currentPage--; renderList(); }});
document.getElementById('next-page').addEventListener('click', ()=>{ const t=Math.ceil(descricoes.length/itemsPerPage); if (currentPage<t){ currentPage++; renderList(); }});
document.getElementById('last-page').addEventListener('click', ()=>{ currentPage=Math.ceil(descricoes.length/itemsPerPage); renderList(); });

renderList();
</script>

<!-- exportar pesquisa (screenshot em PDF) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
document.getElementById('btnExportar').addEventListener('click', async () => {
  const area = document.body;
  const canvas = await html2canvas(area,{scale:2});
  const imgData = canvas.toDataURL('image/png');
  const { jsPDF } = window.jspdf;
  const pdf = new jsPDF('p','mm','a4');
  const pageWidth = pdf.internal.pageSize.getWidth();
  const imgHeight = (canvas.height * pageWidth) / canvas.width;
  pdf.addImage(imgData,'PNG',0,0,pageWidth,imgHeight);
  pdf.save('pesquisa_descricoes_contrato.pdf');
});
</script>

<style>
.topbar{display:flex;align-items:center;justify-content:space-between;padding:14px 24px;background:linear-gradient(90deg,#1b2b4a,#5a2b7e);color:#fff;}
.topbar-left{display:flex;align-items:center;}
.topbar .brand{margin-left:6px;font-weight:600;}
.topbar .logo{height:60px;}
.custom-footer{background:linear-gradient(90deg,#1b2b4a,#5a2b7e);color:#fff;padding:14px 24px;}
.footer-logo{height:25px;width:auto;}
@media (max-width:576px){.custom-footer .container-fluid{flex-direction:column!important;gap:10px;text-align:center}.footer-logo{height:15px}}
main.flex-fill{flex:1 0 auto;}
</style>

</body>
</html>
