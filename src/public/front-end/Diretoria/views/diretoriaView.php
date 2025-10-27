<?php /* src/public/front-end/Diretoria/views/diretoriaView.php */ ?>

<header class="topbar">
  <div class="topbar-left d-flex align-items-center">
    <a class="navbar-brand me-2" href="#" style="color:#fff; font-size:24px;">☰</a>
    <div class="brand">GERRC - Painel Comercial</div>
  </div>
  <div class="topbar-center">
    <img src="<?=BASE_URL?>/static/logo.png" alt="logo" class="logo">
  </div>
  <div class="topbar-right">
    <a class="logout" href="<?=BASE_URL?>/index.php?rota=menu">Sair</a>
  </div>
</header>

<main class="flex-fill">

  <h1 class="ms-5 mt-4 fs-5"><?= htmlspecialchars($titulo) ?></h1>

  <!-- Barra de filtros / ações -->
  <div class="container mt-5">
    <div class="row align-items-center g-2">
      <div class="col-md-6">
        <input type="text" class="form-control" id="diretoriaPesq" name="diretoriaPesq" placeholder="Diretoria (sigla ou descrição)">
      </div>
      <div class="col-auto">
        <form id="formPesquisar" method="post" action="<?=BASE_URL?>/index.php?rota=pesquisarDiretoria">
          <input type="hidden" name="diretoriaPesq" id="diretoriaPesqHidden">
          <button class="btn btn-dark" type="submit"
                  onclick="document.getElementById('diretoriaPesqHidden').value=document.getElementById('diretoriaPesq').value;">
            <i class="bi bi-search"></i> Pesquisar
          </button>
        </form>
      </div>
      <div class="col-auto">
        <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#modalCadastrar">
          Cadastrar Diretoria
        </button>
      </div>
      <div class="col-auto">
        <button class="btn btn-dark" onclick="window.print()">
          <i class="bi bi-printer"></i> Imprimir
        </button>
      </div>
    </div>
  </div>

  <!-- Lista -->
  <div class="container mt-5">
    <div class="shadow-sm bg-white rounded overflow-hidden">
      <div>
        <table id="diretoriasTable" class="table table-striped mb-0">
          <colgroup>
            <col style="width:160px">  <!-- Sigla -->
            <col>                      <!-- Descrição -->
            <col style="width:90px">   <!-- Ações -->
          </colgroup>

          <thead class="table-light">
            <tr>
              <th>Sigla</th>
              <th>Descrição</th>
              <th class="text-end">Ações</th>
            </tr>
          </thead>

          <tbody>
          <?php foreach ($diretorias as $d): ?>
            <tr>
              <td><?= htmlspecialchars($d['sigla'] ?? '') ?></td>
              <td><?= htmlspecialchars($d['nome_diretoria']) ?></td>
              <td class="text-end">
                <div class="dropdown">
                  <button class="btn btn-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Ações">
                    <span class="fs-5 lh-1">&#x2630;</span>
                  </button>
                  <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                      <a href="#" class="dropdown-item btn-acao"
                         data-acao="alterar"
                         data-id="<?= $d['id'] ?>"
                         data-sigla="<?= htmlspecialchars($d['sigla'] ?? '') ?>"
                         data-descricao="<?= htmlspecialchars($d['nome_diretoria']) ?>">
                        Alterar
                      </a>
                    </li>
                    <li>
                      <a href="#" class="dropdown-item text-danger btn-acao"
                         data-acao="deletar"
                         data-id="<?= $d['id'] ?>">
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

      <!-- Rodapé da tabela -->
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

  <!-- Modal Cadastrar -->
  <div class="modal fade" id="modalCadastrar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <form action="<?=BASE_URL?>/index.php?rota=salvarDiretoria" method="POST" class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Cadastrar Diretoria</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Sigla</label>
            <input type="text" class="form-control" name="sigla" maxlength="50" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Descrição</label>
            <input type="text" class="form-control" name="nome_diretoria" maxlength="255" required>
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
      <form id="formAlterar" method="post" action="<?=BASE_URL?>/index.php?rota=alterarDiretoria" class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Editar Diretoria</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="alterarId">
          <div class="mb-3">
            <label class="form-label">Sigla</label>
            <input type="text" class="form-control" id="alterarSigla" name="sigla" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Descrição</label>
            <input type="text" class="form-control" id="alterarDescricao" name="nome_diretoria" required>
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

  <form id="formDeletar" method="POST" action="<?=BASE_URL?>/index.php?rota=deletarDiretoria" style="display:none;">
    <input type="hidden" name="id" id="inputDeletarId" value="">
  </form>

</main>

<footer class="footer custom-footer mt-auto">
  <div class="container-fluid d-flex justify-content-between align-items-center py-2">
    <img src="<?=BASE_URL?>/static/logo.png"         alt="Logo Governo RJ" class="footer-logo footer-logo-rj">
    <img src="<?=BASE_URL?>/static/logo-proderj.png" alt="Logo PRODERJ"    class="footer-logo footer-logo-proderj">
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
<script>alert('Não é possível excluir esta diretoria: existem contratos vinculados.');</script>
<?php endif; ?>
<?php if (isset($_GET['erro']) && $_GET['erro'] === 'sigla_duplicada'): ?>
<script>alert('Já existe uma Diretoria com essa SIGLA.');</script>
<?php endif; ?>

<style>
  .topbar { display:flex; align-items:center; justify-content:space-between; padding:14px 24px;
            background: linear-gradient(90deg, #1b2b4a, #5a2b7e); color:#fff; box-shadow:0 2px 4px rgba(0,0,0,.15); }
  .topbar-left { display:flex; align-items:center; }
  .topbar .brand { margin-left:6px; font-weight:600; }
  .topbar .logo { height:60px; }
  .logout { color:white; text-decoration:none; }
  .logout:hover { text-decoration: underline; }

  .custom-footer { background: linear-gradient(90deg, #1b2b4a, #5a2b7e); color:white; padding:14px 24px; }
  .footer-logo { height:25px; width:auto; }
  @media (max-width: 576px) {
    .custom-footer .container-fluid { flex-direction: column !important; gap: 10px; text-align: center; }
    .footer-logo { height: 15px; }
  }
</style>
