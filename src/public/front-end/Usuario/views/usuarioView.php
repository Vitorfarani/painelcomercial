<?php /* src/public/front-end/Usuario/views/usuarioView.php */ ?>

<?php
// monta um map [id_perfil => nome_perfil] pra mostrar o texto do perfil na tabela
$mapPerfis = [];
if (!empty($perfis)) {
    foreach ($perfis as $p) {
        $mapPerfis[$p['id']] = $p['nome'];
    }
}
?>

<header class="topbar">
    <div class="topbar-left d-flex align-items-center">
        <span class="navbar-brand me-2" style="font-size:24px; color:#fff;">☰</span>
        <div class="brand">GERRC - Painel Comercial</div>
    </div>
    <div class="topbar-center">
        <img src="<?= BASE_URL ?>/static/logo.png" alt="logo governo do estado" class="logoRJ">
    </div>
    <div class="topbar-right">
        <a class="logout-link" href="<?= BASE_URL ?>/index.php?rota=menu">Sair</a>
    </div>
</header>

<main class="flex-fill container-fluid mt-4">

    <h1 class="ms-3 ms-sm-5 mt-2 fs-5">Administrar Usuário</h1>

    <!-- Barra de filtros / ações -->
    <div class="container-fluid mt-3 px-3 px-sm-5">
        <div class="row align-items-center g-2 flex-wrap">

            <!-- Nome ou e-mail -->
            <div class="col-12 col-sm-3">
                <input
                    type="text"
                    class="form-control"
                    id="filtroNomeEmail"
                    placeholder="Nome ou e-mail do usuário">
            </div>

            <!-- Perfil -->
            <div class="col-6 col-sm-2">
                <select id="filtroPerfil" class="form-select">
                    <option value="">Perfil</option>
                    <?php foreach ($perfis as $perfil): ?>
                        <option value="<?= htmlspecialchars($perfil['id']) ?>">
                            <?= htmlspecialchars($perfil['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Status -->
            <div class="col-6 col-sm-2">
                <select id="filtroStatus" class="form-select">
                    <option value="">Status</option>
                    <option value="S">Ativo</option>
                    <option value="N">Inativo</option>
                </select>
            </div>

            <!-- Botões de ação -->
            <div class="col-auto">
                <form id="formPesquisar" method="post" action="<?= BASE_URL ?>/index.php?rota=pesquisarUsuario">
                    <!-- hidden fields que o JS vai preencher antes de enviar -->
                    <input type="hidden" name="nomePesq"    id="nomePesqHidden">
                    <input type="hidden" name="emailPesq"   id="emailPesqHidden">
                    <input type="hidden" name="perfilPesq"  id="perfilPesqHidden">
                    <input type="hidden" name="statusPesq"  id="statusPesqHidden">

                    <button type="submit" class="btn btn-dark" id="btnPesquisar">
                        Pesquisar
                    </button>
                </form>
            </div>

            <div class="col-auto">
                <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#modalCadastro">
                    Cadastrar Usuário
                </button>
            </div>

            <div class="col-auto">
                <button class="btn btn-dark" id="btnImprimir">
                    Imprimir
                </button>
            </div>
        </div>
    </div>

    <!-- Tabela / lista -->
    <div class="container-fluid mt-4 px-3 px-sm-5">
        <div class="shadow-sm bg-white rounded overflow-hidden border">

            <!-- Cabeçalho da lista -->
            <div class="list-group-item list-group-item-light d-flex fw-bold py-2 border-bottom small text-muted bg-light">
                <div class="flex-grow-1 ps-3 col-nome">Nome do usuário</div>
                <div class="flex-grow-1 col-email">E-mail</div>
                <div class="col-perfil text-nowrap">Perfil</div>
                <div class="col-status text-nowrap">Status</div>
                <div class="col-acoes text-end pe-3">Ações</div>
            </div>

            <!-- Corpo da lista -->
            <div class="table-responsive">
                <table id="usuariosTable" class="table table-striped mb-0 align-middle">
                    <tbody>
                    <?php foreach ($usuarios as $u): ?>
                        <tr>
                            <td class="ps-3">
                                <?= htmlspecialchars($u['nome_usuario']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($u['email']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($mapPerfis[$u['id_perfil']] ?? ('Perfil #' . $u['id_perfil'])) ?>
                            </td>
                            <td>
                                <?= ($u['ativo'] === 'S' ? 'Ativo' : 'Inativo') ?>
                            </td>
                            <td class="text-end pe-3" style="width:60px;">
                                <div class="dropdown">
                                    <button class="btn btn-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Ações">
                                        <span class="fs-5 lh-1">&#x2630;</span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a href="#"
                                               class="dropdown-item btn-acao"
                                               data-acao="alterar"
                                               data-id="<?= $u['id'] ?>"
                                               data-nome="<?= htmlspecialchars($u['nome_usuario'], ENT_QUOTES) ?>"
                                               data-email="<?= htmlspecialchars($u['email'], ENT_QUOTES) ?>"
                                               data-perfil="<?= htmlspecialchars($u['id_perfil'], ENT_QUOTES) ?>"
                                               data-ativo="<?= htmlspecialchars($u['ativo'], ENT_QUOTES) ?>">
                                                Alterar
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#"
                                               class="dropdown-item text-danger btn-acao"
                                               data-acao="deletar"
                                               data-id="<?= $u['id'] ?>"
                                               data-nome="<?= htmlspecialchars($u['nome_usuario'], ENT_QUOTES) ?>">
                                                Desativar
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

            <!-- Rodapé da lista: paginação -->
            <div class="p-3 border-top d-flex flex-wrap justify-content-between align-items-center small">
                <!-- lado esquerdo -->
                <div class="d-flex align-items-center mb-2 mb-md-0 flex-wrap">
                    <div class="me-3">
                        <?= count($usuarios) ?> registros localizados.
                    </div>

                    <div class="d-flex align-items-center">
                        <label for="items-per-page" class="me-2 mb-0">Nº de itens por página</label>
                        <select id="items-per-page" class="form-select form-select-sm w-auto">
                            <option value="10" selected>10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                        </select>
                    </div>
                </div>

                <!-- lado direito -->
                <div class="d-flex align-items-center flex-wrap">
                    <div class="d-flex align-items-center me-3">
                        <span id="current-page" class="me-1">1</span>
                        <span>de</span>
                        <span id="total-pages" class="ms-1">1</span>
                    </div>

                    <nav aria-label="Paginação">
                        <ul class="pagination pagination-sm mb-0">
                            <li class="page-item disabled" id="first-page">
                                <a class="page-link" href="#">&lt;&lt;</a>
                            </li>
                            <li class="page-item disabled" id="prev-page">
                                <a class="page-link" href="#">&lt;</a>
                            </li>
                            <li class="page-item active">
                                <a class="page-link" href="#">1</a>
                            </li>
                            <li class="page-item" id="next-page">
                                <a class="page-link" href="#">&gt;</a>
                            </li>
                            <li class="page-item" id="last-page">
                                <a class="page-link" href="#">&gt;&gt;</a>
                            </li>
                        </ul>
                    </nav>

                    <button id="btnExportar" class="btn btn-sm btn-link text-decoration-none ms-3 p-0" type="button">
                        Exportar pesquisa
                    </button>
                </div>
            </div>

        </div>
    </div>

    <!-- MODAL: CADASTRAR USUÁRIO -->
    <div class="modal fade" id="modalCadastro" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="<?= BASE_URL ?>/index.php?rota=salvarUsuario" method="POST" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Cadastrar Usuário</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nome do usuário</label>
                        <input type="text" class="form-control" name="nome_usuario" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">E-mail</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Senha</label>
                        <input type="password" class="form-control" name="senha" required>
                        <div class="form-text">A senha será salva protegida (hash).</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Perfil</label>
                        <select class="form-select" name="id_perfil" required>
                            <option value="">Selecione...</option>
                            <?php foreach ($perfis as $perfil): ?>
                                <option value="<?= htmlspecialchars($perfil['id']) ?>">
                                    <?= htmlspecialchars($perfil['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-2 small text-muted">
                        O usuário novo entra automaticamente como Ativo.
                    </div>
                </div>

                <div class="modal-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Voltar</button>
                    <button type="submit" class="btn btn-dark">Salvar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: EDITAR USUÁRIO -->
    <div class="modal fade" id="modalAlterar" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="formAlterar" method="post" action="<?= BASE_URL ?>/index.php?rota=alterarUsuario" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Alterar Usuário</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="id" id="alterarId">

                    <div class="mb-3">
                        <label class="form-label">Nome do usuário</label>
                        <input type="text" class="form-control" id="alterarNome" name="nome_usuario" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">E-mail</label>
                        <input type="email" class="form-control" id="alterarEmail" name="email" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Perfil</label>
                        <select class="form-select" id="alterarPerfil" name="id_perfil" required>
                            <option value="">Selecione...</option>
                            <?php foreach ($perfis as $perfil): ?>
                                <option value="<?= htmlspecialchars($perfil['id']) ?>">
                                    <?= htmlspecialchars($perfil['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" id="alterarAtivo" name="ativo">
                            <option value="S">Ativo</option>
                            <option value="N">Inativo</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nova senha (opcional)</label>
                        <input type="password" class="form-control" id="alterarSenha" name="senha">
                        <div class="form-text">Deixe em branco para manter a senha atual.</div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-dark">Salvar alterações</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAIS DE FEEDBACK -->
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
                    <p class="mb-3">✅ <strong>Usuário desativado com sucesso!</strong></p>
                    <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CONFIRMAÇÃO (alterar / desativar) -->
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

    <!-- form escondido para "excluir" (desativar) -->
    <form id="formDeletar" method="POST" action="<?= BASE_URL ?>/index.php?rota=deletarUsuario" style="display:none;">
        <input type="hidden" name="id" id="inputDeletarId" value="">
    </form>

</main>

<!-- Rodapé -->
<footer class="footer custom-footer mt-auto">
    <div class="container-fluid d-flex justify-content-between align-items-center py-2 flex-wrap">
        <div class="d-flex align-items-center">
            <img src="<?= BASE_URL ?>/static/logo.png" alt="Logo Governo RJ" class="footer-logo footer-logo-rj me-2">
        </div>
        <div class="text-end small text-white">tecnologia<br>PRODERJ</div>
    </div>
</footer>

<!-- dispara os modais de sucesso conforme ?sucesso=... -->
<?php if (isset($_GET['sucesso']) && $_GET['sucesso'] == 1): ?>
<script>
    new bootstrap.Modal(document.getElementById('modalSucesso')).show();
</script>
<?php endif; ?>

<?php if (isset($_GET['sucesso']) && $_GET['sucesso'] == 2): ?>
<script>
    new bootstrap.Modal(document.getElementById('modalSucessoAlteracao')).show();
</script>
<?php endif; ?>

<?php if (isset($_GET['sucesso']) && $_GET['sucesso'] == 3): ?>
<script>
    new bootstrap.Modal(document.getElementById('modalSucessoDelecao')).show();
</script>
<?php endif; ?>

<?php if (isset($_GET['erro']) && $_GET['erro'] === 'obrigatorios'): ?>
<script>alert('Preencha todos os campos obrigatórios.');</script>
<?php endif; ?>

<?php if (isset($_GET['erro']) && $_GET['erro'] === 'cadastro'): ?>
<script>alert('Erro ao cadastrar usuário.');</script>
<?php endif; ?>

<?php if (isset($_GET['erro']) && $_GET['erro'] === 'alteracao'): ?>
<script>alert('Erro ao alterar usuário.');</script>
<?php endif; ?>

<?php if (isset($_GET['erro']) && $_GET['erro'] === 'exclusao'): ?>
<script>alert('Erro ao desativar usuário.');</script>
<?php endif; ?>

<style>
    /* topo roxo estilo gov RJ */
    .topbar {
        background: linear-gradient(90deg,#1b2b4a,#5a2b7e);
        color: #fff;
        padding: 14px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
    }
    .topbar .brand {
        font-weight: 600;
        color:#fff;
    }
    .topbar .logoRJ {
        height: 40px;
        max-width: 180px;
        object-fit: contain;
    }
    .topbar .logout-link {
        color:#fff;
        text-decoration:none;
        font-size:0.9rem;
    }
    .topbar .logout-link:hover {
        text-decoration: underline;
    }

    /* rodapé roxo degradê */
    .custom-footer {
        background: linear-gradient(90deg,#1b2b4a,#5a2b7e);
        color: #fff;
        padding: 14px 24px;
        font-size: .8rem;
    }
    .footer-logo {
        height:25px;
        width:auto;
    }
    @media (max-width:576px) {
        .custom-footer .container-fluid {
            flex-direction: column !important;
            gap: 10px;
            text-align: center;
        }
        .footer-logo {
            height:18px;
        }
    }

    /* layout da tabela */
    #usuariosTable tbody tr:nth-child(even){
        background-color: #f9f9f9;
    }
    #usuariosTable tbody tr:nth-child(odd){
        background-color: #ffffff;
    }

    .col-nome    { min-width:180px; }
    .col-email   { min-width:200px; }
    .col-perfil  { min-width:120px; }
    .col-status  { min-width:90px;  text-align:left; }
    .col-acoes   { min-width:60px;  }

    main.flex-fill {
        flex: 1 0 auto;
    }
</style>
