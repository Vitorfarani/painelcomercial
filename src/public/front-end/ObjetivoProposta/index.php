<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <link href="css/style.css" rel="stylesheet">
    <script src="js/script.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Descrição de Contratos</title>
</head>

<body>

    <header class="topbar">
        <div class="topbar-left">

            <a class="navbar-brand" href="#">☰</a>

            <!-- <button class="navbar-toggler" type="button" 
                    data-toggle="collapse" data-target="#navbarSupportedContent" 
                    aria-controls="navbarSupportedContent" aria-expanded="false" 
                    aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button> -->


            <div class="brand">GERRC - Painel Comercial</div>
        </div>
        <div class="topbar-center">
            <img src="static/logo.png" alt="logo" class="logo">
        </div>
        <div class="topbar-right">
            <a class="logout" href="<?=BASE_URL?>/index.php?rota=menu">Sair</a>
        </div>
    </header>


    <h1 class="ms-5 mt-4 fs-5"><?= htmlspecialchars($titulo) ?></h1>
    <!---- Filtragem e botões------>

    <div class="container mt-5">
        <div class="row align-items-center g-2">

            <!-- <form id="formPesquisar" method="post" action="index.php?rota=pesquisarObjetivo"> -->
            <!--- type="submit" -->

            <div class="col-md-6">
                <input type="text"
                    class="form-control"
                    id="objetivo"
                    name="descricaoPesq"
                    placeholder="Objetivo da Proposta">
            </div>

            <div class="col-auto">

                <button class="btn btn-dark">
                    <i class="bi bi-search"></i> Pesquisar
                </button>
            </div>

            <!-- </form> -->

            <div class="col-auto">
                <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#modalObjetivo">
                    Objetivo da Proposta
                </button>
            </div>

            <div class="col-auto">
                <button class="btn btn-dark" onclick="window.print()">
                    <i class="bi bi-printer"></i> Imprimir
                </button>
            </div>
        </div>
    </div>


    <!--- Data Tabel (A Grid que vai representar os objetivos) ----->

    <div class="container mt-5">
        <div class="shadow-sm bg-white rounded overflow-hidden">

            <div class="list-group-item list-group-item-light d-flex justify-content-between align-items-center fw-bold py-3">
                <div>
                    Objetivo da Proposta
                </div>
                <div class="text-end me-4">
                    Ações
                </div>
            </div>

            <div>
                <table id="objetivosTable" class="table table-striped mb-0">
                    <tbody>
                        <?php foreach ($objetivos as $objetivo): ?>
                            <tr>
                                <td><?= htmlspecialchars($objetivo['descricao']) ?></td>
                                <td class="text-end">
                                    <div class="dropdown">
                                        <button
                                            class="btn btn-sm"
                                            type="button"
                                            id="rowActionsButton<?= $objetivo['id'] ?>"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false"
                                            title="Ações">
                                            <span class="fs-5 lh-1">&#x2630;</span>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="rowActionsButton<?= $objetivo['id'] ?>">
                                            <li><a href="#" class="dropdown-item btn-acao" data-acao="alterar" data-id="<?= $objetivo['id'] ?>">Alterar</a></li>
                                            <li><a href="#" class="dropdown-item text-danger btn-acao" data-acao="deletar" data-id="<?= $objetivo['id'] ?>">Deletar</a></li>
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
                    <?= count($objetivos) ?> registros localizados.
                    <span id="total-registros" class="ms-3 me-2">Nº de itens por página</span>
                    <select id="items-per-page" class="form-select form-select-sm w-auto">
                        <option selected>10</option>
                        <option>25</option>
                        <option>50</option>
                    </select>
                </div>

                <div class="d-flex align-items-center">
                    <div class="d-flex align-items-center me-3">
                        <span id="current-page" class="me-2">1</span> de <span id="total-pages"
                            class="ms-2">1</span>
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

                    <!--- Botão Exportar pesquisa ---->

                    <button id="btnExportar" class="btn btn-sm btn-link text-decoration-none ms-3 p-0" type="button">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Exportar pesquisa
                    </button>
                </div>
            </div>

        </div>
    </div>


    <!--- Modal de Cadastro ---->

    <div class="modal fade" id="modalObjetivo" tabindex="-1" aria-labelledby="modalObjetivoLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form action="index.php?rota=salvarObjetivo" method="POST" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalObjetivoLabel">Cadastrar Objetivo da Proposta</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="objetivoTextarea" class="form-label">Descreva o objetivo</label>
                        <textarea
                            class="form-control"
                            id="objetivoTextarea"
                            name="descricao"
                            rows="5"
                            placeholder="Digite aqui..."
                            required></textarea>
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
            <form id="formAlterar" method="post" action="index.php?rota=alterarObjetivo">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalAlterarLabel">Alterar Objetivo</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="alterarId">
                        <div class="mb-3">
                            <label for="alterarDescricao" class="form-label">Descrição</label>
                            <input type="text" class="form-control" id="alterarDescricao" name="descricao" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-dark">Salvar alterações</button>
                    </div>
                </div>
            </form>
        </div>
    </div>



    <!-- Modal de sucesso -->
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


    <!--- Modal de Sucesso alteração -->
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

    <!---- Modal de Sucesso deleção -->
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

    <!-- Modal de confirmação -->
    <div class="modal fade" id="modalConfirmacao" tabindex="-1" aria-labelledby="modalConfirmacaoLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalConfirmacaoLabel">Confirmação</h5>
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

    <form id="formDeletar" method="POST" action="index.php?rota=deletarObjetivo" style="display:none;">
        <input type="hidden" name="id" id="inputDeletarId" value="">
    </form>


    <main class="flex-fill">
    </main>

    <!-- html footer -->

    <footer class="footer custom-footer mt-auto">
        <div class="container-fluid d-flex justify-content-between align-items-center py-2">
            <img src="static/logo.png" alt="Logo Esquerda" class="footer-logo">
            <img src="static/logo-proderj.png" alt="Logo Direita" class="footer-logo">
        </div>
    </footer>


    <!-- Scripts JS -->

    <?php if (isset($_GET['sucesso']) && $_GET['sucesso'] == 1): ?>
        <script>
            const modal = new bootstrap.Modal(document.getElementById('modalSucesso'));
            modal.show();
        </script>
    <?php endif; ?>

    <?php if (isset($_GET['sucesso']) && $_GET['sucesso'] == 2): ?>
        <script>
            const modalAlterar = new bootstrap.Modal(document.getElementById('modalSucessoAlteracao'));
            modalAlterar.show();
        </script>
    <?php endif; ?>

    <?php if (isset($_GET['sucesso']) && $_GET['sucesso'] == 3): ?>
        <script>
            const modalDelecao = new bootstrap.Modal(document.getElementById('modalSucessoDelecao'));
            modalDelecao.show();
        </script>
    <?php endif; ?>

    <!-- Limpa o conteúdo do textArea da modal de cadastro -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modalObjetivo = document.getElementById('modalObjetivo');

            modalObjetivo.addEventListener('hidden.bs.modal', function() {
                const textarea = modalObjetivo.querySelector('#objetivoTextarea');
                if (textarea) {
                    textarea.value = '';
                }
            });
        });
    </script>

    <!---- Check de confirmação nas modais e redirecionamento -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modalConfirmacao = new bootstrap.Modal(document.getElementById('modalConfirmacao'));
            const modalAlterar = new bootstrap.Modal(document.getElementById('modalAlterar'));
            const mensagem = document.getElementById('confirmacaoMensagem');
            const btnConfirmar = document.getElementById('btnConfirmarAcao');

            let acaoAtual = null;
            let idAtual = null;
            let descricaoAtual = null;

            document.querySelectorAll('.btn-acao').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    acaoAtual = this.getAttribute('data-acao');
                    idAtual = this.getAttribute('data-id');
                    descricaoAtual = this.getAttribute('data-descricao');

                    if (acaoAtual === 'alterar') {
                        mensagem.textContent = 'Deseja realmente alterar este objetivo?';
                        btnConfirmar.classList.remove('btn-danger');
                        btnConfirmar.classList.add('btn-primary');
                    } else if (acaoAtual === 'deletar') {
                        mensagem.textContent = 'Tem certeza que deseja deletar este objetivo? Esta ação não pode ser desfeita.';
                        btnConfirmar.classList.remove('btn-primary');
                        btnConfirmar.classList.add('btn-danger');
                    }

                    modalConfirmacao.show();
                });
            });

            btnConfirmar.addEventListener('click', function() {
                if (acaoAtual === 'alterar') {
                    document.getElementById('alterarId').value = idAtual;
                    document.getElementById('alterarDescricao').value = descricaoAtual;
                    modalConfirmacao.hide();
                    modalAlterar.show();

                } else if (acaoAtual === 'deletar') {
                    document.getElementById('inputDeletarId').value = idAtual;
                    document.getElementById('formDeletar').submit();
                }
            });
        });
    </script>


    <!----  Filtragem rápida baseada na lista já carregada na tela. ---->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const inputFiltro = document.getElementById('objetivo');
            const tabela = document.getElementById('objetivosTable');
            const linhas = tabela.querySelectorAll('tbody tr');

            inputFiltro.addEventListener('keyup', function() {
                const termo = this.value.toLowerCase();

                linhas.forEach(linha => {
                    const texto = linha.querySelector('td').textContent.toLowerCase();
                    linha.style.display = texto.includes(termo) ? '' : 'none';
                });
            });
        });
    </script>

    <!---- paginação ----->
    <script>
        const objetivos = <?= json_encode($objetivos) ?>;

        let currentPage = 1;
        let itemsPerPage = parseInt(document.getElementById('items-per-page').value);

        const objetivosList = document.querySelector('#objetivosTable tbody');
        const currentPageSpan = document.getElementById('current-page');
        const totalPagesSpan = document.getElementById('total-pages');

        function renderList() {
            const start = (currentPage - 1) * itemsPerPage;
            const end = start + itemsPerPage;
            const pageItems = objetivos.slice(start, end);

            objetivosList.innerHTML = pageItems.map(item => `
        <tr>
                <td>${item.descricao}</td>
            <td class="text-end">
                <div class="dropdown">
                    <button class="btn btn-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="fs-5 lh-1">&#x2630;</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a href="#" class="dropdown-item btn-acao" data-acao="alterar" data-id="${item.id}">Alterar</a></li>
                        <li><a href="#" class="dropdown-item text-danger btn-acao" data-acao="deletar" data-id="${item.id}">Deletar</a></li>
                    </ul>
                </div>
            </td>
        </tr>
    `).join('');


            const totalPages = Math.ceil(objetivos.length / itemsPerPage);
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

        document.getElementById('first-page').addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage = 1;
                renderList();
            }
        });
        document.getElementById('prev-page').addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                renderList();
            }
        });
        document.getElementById('next-page').addEventListener('click', () => {
            if (currentPage < Math.ceil(objetivos.length / itemsPerPage)) {
                currentPage++;
                renderList();
            }
        });
        document.getElementById('last-page').addEventListener('click', () => {
            currentPage = Math.ceil(objetivos.length / itemsPerPage);
            renderList();
        });


        renderList();
    </script>

    <!-- html2canvas: captura visual da página -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    <!-- jsPDF: gera o PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <script>
        document.getElementById('btnExportar').addEventListener('click', async () => {
            // Define o que será capturado (toda a página ou só parte dela)
            // Troque document.body por um ID específico se quiser apenas uma seção
            const area = document.body;

            // Gera o “print” da área
            const canvas = await html2canvas(area, {
                scale: 2
            });
            const imgData = canvas.toDataURL('image/png');

            // Cria o PDF
            const {
                jsPDF
            } = window.jspdf;
            const pdf = new jsPDF('p', 'mm', 'a4');
            const pageWidth = pdf.internal.pageSize.getWidth();
            const imgHeight = (canvas.height * pageWidth) / canvas.width;

            pdf.addImage(imgData, 'PNG', 0, 0, pageWidth, imgHeight);
            pdf.save('pesquisa.pdf'); // nome do arquivo
        });
    </script>


    <style>
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 24px;
            background: linear-gradient(90deg, #1b2b4a, #5a2b7e);
            color: #fff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
        }

        .topbar-left {
            display: flex;
            align-items: center;
        }

        .topbar .brand {
            margin-left: 6px;
            font-weight: 600;
        }

        .topbar .logo {
            height: 60px;
        }
    </style>

    <!---- Style do footer(rodapé) ----->


    <body class="d-flex flex-column min-vh-100">

        <style>
            /* CSS dentro do body */
            .custom-footer {
                background: linear-gradient(90deg, #1b2b4a, #5a2b7e);
                color: white;
                padding: 14px 24px;
            }

            .footer-logo {
                height: 25px;
                width: auto;
            }

            @media (max-width: 576px) {
                .custom-footer .container-fluid {
                    flex-direction: column !important;
                    gap: 10px;
                    text-align: center;
                }

                .footer-logo {
                    height: 15px;
                }
            }

            main.flex-fill {
                flex: 1 0 auto;
            }
        </style>


    </body>

</html>