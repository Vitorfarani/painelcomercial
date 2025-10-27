<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <link href="css/style.css" rel="stylesheet">
    <script src="js/script.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar Contrato</title>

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

        /* CSS do Rodapé (Consolidado) */
        .custom-footer {
            background: linear-gradient(90deg, #1b2b4a, #5a2b7e);
            color: white;
            padding: 14px 24px;
            margin-top: auto;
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

        /* CSS da Tabela (Consolidado) */
        .sort-icon {
            font-size: 0.7em;
            margin-left: 3px;
            color: #333;
        }

        th {
            cursor: pointer;
            white-space: nowrap;
        }

        #pagination .page-item.disabled .page-link {
            background-color: #f8f9fa;
            color: #6c757d;
        }

        #pagination .page-item .page-link {
            min-width: 40px;
            text-align: center;
            padding: 0.25rem 0.5rem;
        }

        /* INÍCIO: NOVO CSS para a paginação inspirada */
        .custom-pagination-controls {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .custom-pagination-controls .page-info {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.85rem;
            color: #6c757d;
            white-space: nowrap;
        }

        .custom-pagination-controls .separator {
            color: #ccc;
            font-weight: 300;
            margin: 0 4px;
        }

        .pagination-btn {
            background: #ccc;
            color: #333;
            border: none;
            padding: 4px 8px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.2s;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
            min-width: 30px;
            text-align: center;
            line-height: 1;
            font-size: 0.8rem;
        }

        .pagination-btn.dark {
            background: #6c757d;
            color: #fff;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.4);
        }

        .pagination-btn:hover:not(:disabled) {
            opacity: 0.9;
        }

        .pagination-btn:disabled {
            cursor: not-allowed;
            opacity: 0.5;
        }

        #items-per-page-bottom {
            border-radius: 4px;
            padding: 4px 40px 4px 6px;
            font-size: 0.8rem;
            height: auto;
            border: 1px solid #ccc;
            margin-right: 4px;
       
        }

        #page-counter-info {
            font-weight: 600;
            color: #6c757d;
            font-size: 0.85rem;
        }

        .mb-2,
        #pagination {
            display: none;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

    <header class="topbar">
        <div class="topbar-left">
            <a class="navbar-brand" href="#">☰</a>
            <div class="brand">GERRC - Painel Comercial</div>
        </div>
        <div class="topbar-center">
            <img src="static/logo.png" alt="logo" class="logo">
        </div>
        <div class="topbar-right">
            <a class="logout" href="<?=BASE_URL?>/index.php?rota=menu">Sair</a>
        </div>
    </header>

    <main class="flex-fill" id="conteudoParaExportar">
        <div class="container mt-4">

            <h1 class="fs-5 mb-4">Tela de Pesquisa</h1>

            <form action="index.php?rota=realizarPesquisaContrato" method="POST" class="mb-4">

                <div class="row g-2 align-items-end">
                    <div class="col-md-5 col-lg-5">
                        <input type="text"
                            class="form-control"
                            id="palavraChave"
                            name="palavraChave"
                            placeholder="Pesquisar por palavra chave">

                    </div>

                    <div class="col-md-3 col-lg-2">
                        <input type="date" class="form-control" id="ano" name="ano" placeholder="Selecionar">
                    </div>

                    <div class="col-md-4 col-lg-5 d-flex gap-2 justify-content-start">
                        <button action="realizarPesquisaContrato" type="submit" class="btn btn-dark">Pesquisar</button>
                        <a href="index.php?rota=redirecionaSalvarContrato" class="btn btn-dark">Criar</a>
                    </div>
                </div>
            </form>

            <div class="mb-2">
                <label for="items-per-page" class="form-label me-2">Itens por página:</label>
                <select id="items-per-page" class="form-select form-select-sm d-inline-block w-auto">
                    <option value="5" selected>5</option>
                    <option value="10">10</option>
                    <option value="20">20</option>
                </select>
            </div>
            <div class="table-responsive">
                <table id="contratosTable" class="table table-striped table-hover align-middle">
                    <thead>
                        <tr>
                            <th scope="col">Diretoria</th>
                            <th scope="col">Órgão</th>
                            <th scope="col">Objetivo da Proposta</th>
                            <th scope="col">Id do Serviço</th>
                            <th scope="col">Número do Contrato</th>
                            <th scope="col">Descrição do Contrato</th>
                            <th scope="col">Valor Anual</th>
                            <th scope="col">Valor Mensal</th>
                            <th scope="col">Prazo Contrato</th>
                            <th scope="col">SEI</th>
                            <th scope="col">Data de Início de Vigência</th>
                            <th scope="col" class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($contratos)): ?>
                            <tr>
                                <td colspan="14" class="text-center">Nenhum contrato encontrado.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($contratos as $contrato): ?>
                                <tr>
                                    <td><?= htmlspecialchars($contrato['nome_diretoria'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($contrato['nome_orgao'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($contrato['descricao'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($contrato['id_servico'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($contrato['Numero_contrato'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($contrato['titulo'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($contrato['valor_anual'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($contrato['valor_mensal'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($contrato['prazo_contrato'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($contrato['sei'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($contrato['data_inicial_vigencia'] ?? '') ?></td>
                                    <td class="text-center">
                                        <a href="index.php?rota=redirecionaAlterarContrato&id=<?= htmlspecialchars($contrato['id_contrato'] ?? '') ?>"
                                            class="btn btn-sm btn-link text-muted text-decoration-none" title="Menu de Ações">
                                            ☰
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <nav aria-label="Paginação de Contratos" class="mt-2">
                <ul class="pagination pagination-sm mb-0" id="pagination">
                    <li class="page-item disabled" id="first-page"><a class="page-link" href="#">&lt;&lt;</a></li>
                    <li class="page-item disabled" id="prev-page"><a class="page-link" href="#">&lt;</a></li>
                    <span id="page-numbers"></span>
                    <li class="page-item" id="next-page"><a class="page-link" href="#">&gt;</a></li>
                    <li class="page-item" id="last-page"><a class="page-link" href="#">&gt;&gt;</a></li>
                </ul>
            </nav>
        </div>
    </main>

    <div class="container mt-3 mb-5">
        <div class="d-flex justify-content-between align-items-center">

            <div class="custom-pagination-controls">

                <div class="page-info" id="status-info-bottom">
                    Status: 10 de 1000 registros localizados. Nº de itens por página
                </div>

                <select id="items-per-page-bottom" class="form-select form-select-sm d-inline-block w-auto">
                    <option value="5">5</option>
                    <option value="10" selected>10</option>
                    <option value="20">20</option>
                </select>

                <span class="separator">|</span>

                <span id="page-counter-info">1 / 1</span>

                <button class="pagination-btn" id="first-page-btn-bottom" disabled>&lt;&lt;</button>
                <button class="pagination-btn dark" id="prev-page-btn-bottom" disabled>&lt;</button>
                <button class="pagination-btn" id="next-page-btn-bottom" disabled>&gt;</button>
                <button class="pagination-btn dark" id="last-page-btn-bottom" disabled>&gt;&gt;</button>
            </div>
            <button type="button" class="btn btn-outline-secondary" id="btnExportar">
                Exportar Pesquisa
            </button>
        </div>
    </div>
    <footer class="footer custom-footer">
        <div class="container-fluid d-flex justify-content-between align-items-center py-2">
            <img src="static/logo.png" alt="Logo Esquerda" class="footer-logo">
            <img src="static/logo-proderj.png" alt="Logo Direita" class="footer-logo">
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <script>
        document.getElementById('btnExportar').addEventListener('click', async () => {
            const area = document.getElementById('conteudoParaExportar');
            const thAcoes = area.querySelector('th:last-child');
            const tdAcoes = area.querySelectorAll('td:last-child');
            if (thAcoes) thAcoes.style.display = 'none';
            tdAcoes.forEach(td => td.style.display = 'none');

            const canvas = await html2canvas(area, {
                scale: 2
            });
            const imgData = canvas.toDataURL('image/jpeg', 1.0);
            const {
                jsPDF
            } = window.jspdf;
            const pdf = new jsPDF('p', 'mm', 'a4');
            const pageWidth = 210;
            const pageHeight = 297;
            const imgHeight = (canvas.height * pageWidth) / canvas.width;
            let heightLeft = imgHeight;
            let position = 0;

            pdf.addImage(imgData, 'JPEG', 0, position, pageWidth, imgHeight);
            heightLeft -= pageHeight;

            while (heightLeft >= -1) {
                position = position - pageHeight;
                pdf.addPage();
                pdf.addImage(imgData, 'JPEG', 0, position, pageWidth, imgHeight);
                heightLeft -= pageHeight;
            }

            if (thAcoes) thAcoes.style.display = '';
            tdAcoes.forEach(td => td.style.display = '');
            pdf.save('Relatorio_Pesquisa_Contrato_' + new Date().toISOString().slice(0, 10) + '.pdf');
        });
    </script>

    <script>
        // O PHP precisa serializar a variável $contratos para que o JS possa usá-la.
        const contratos = <?= json_encode($contratos) ?>;

        let currentPage = 1;
        // Referenciando o novo dropdown no rodapé
        const itemsPerPageSelect = document.getElementById('items-per-page-bottom');
        let itemsPerPage = parseInt(itemsPerPageSelect.value);
        const contratosList = document.querySelector('#contratosTable tbody');

        // Novos elementos da paginação no rodapé
        const statusInfo = document.getElementById('status-info-bottom');
        const pageCounterInfo = document.getElementById('page-counter-info');
        const firstPageBtn = document.getElementById('first-page-btn-bottom');
        const prevPageBtn = document.getElementById('prev-page-btn-bottom');
        const nextPageBtn = document.getElementById('next-page-btn-bottom');
        const lastPageBtn = document.getElementById('last-page-btn-bottom');

        function renderPaginationControls() {
            const totalItems = contratos.length;
            const totalPages = Math.ceil(totalItems / itemsPerPage);
            const startItem = (currentPage - 1) * itemsPerPage + 1;
            const endItem = Math.min(startItem + itemsPerPage - 1, totalItems);

            // 1. Atualiza o Status/Contagem (Ex: Status: 10 de 1000 registros localizados. Nº de itens por página)
            statusInfo.innerHTML = `Status: ${endItem} de ${totalItems} registros localizados. N&ordm; de itens por p&aacute;gina`;

            // 2. Atualiza o Contador de Páginas (Ex: 1 / 1)
            pageCounterInfo.textContent = `${currentPage} | ${totalPages || 1}`;

            // 3. Gerencia o estado e as cores dos botões
            const isFirstPage = currentPage === 1 || totalPages <= 1;
            const isLastPage = currentPage === totalPages || totalPages <= 1;

            firstPageBtn.disabled = isFirstPage;
            prevPageBtn.disabled = isFirstPage;
            nextPageBtn.disabled = isLastPage;
            lastPageBtn.disabled = isLastPage;

            // As cores dos botões foram ajustadas para corresponder ao padrão da inspiração:
            // << (Primeira) e > (Próxima) são CLARAS.
            // < (Anterior) e >> (Última) são ESCURAS.
            firstPageBtn.classList.toggle('dark', isFirstPage); // Claro quando ativado
            prevPageBtn.classList.toggle('dark', !isFirstPage); // Escuro quando ativado
            nextPageBtn.classList.toggle('dark', isLastPage); // Claro quando ativado
            lastPageBtn.classList.toggle('dark', !isLastPage); // Escuro quando ativado
        }


        function renderList() {
            const start = (currentPage - 1) * itemsPerPage;
            const end = start + itemsPerPage;
            const pageItems = contratos.slice(start, end);

            // Se for para uma página que não existe, volta para a última página válida
            if (pageItems.length === 0 && contratos.length > 0 && currentPage > 1) {
                currentPage = Math.ceil(contratos.length / itemsPerPage);
                renderList();
                return;
            } else if (contratos.length === 0) {
                // Caso não haja dados
                contratosList.innerHTML = `<tr><td colspan="14" class="text-center">Nenhum contrato encontrado.</td></tr>`;
            } else {
                // Preenche a tabela
                contratosList.innerHTML = pageItems.map(item => `
                    <tr>
                        <td>${item.nome_diretoria ?? ''}</td>
                        <td>${item.nome_orgao ?? ''}</td>
                        <td>${item.descricao ?? ''}</td>
                        <td>${item.id_servico ?? ''}</td>
                        <td>${item.Numero_contrato ?? ''}</td>
                        <td>${item.titulo ?? ''}</td>
                        <td>${item.valor_anual ?? ''}</td>
                        <td>${item.valor_mensal ?? ''}</td>
                        <td>${item.prazo_contrato ?? ''}</td>
                        <td>${item.sei ?? ''}</td>
                        <td>${item.data_inicial_vigencia ?? ''}</td>
                        <td class="text-center">
                            <a href="index.php?rota=redirecionaAlterarContrato&id=${item.id_contrato ?? ''}" class="btn btn-sm btn-link text-muted text-decoration-none" title="Menu de Ações">
                                ☰
                            </a>
                        </td>
                    </tr>
                `).join('');
            }

            renderPaginationControls();
        }

        // Event Listeners
        itemsPerPageSelect.addEventListener('change', e => {
            itemsPerPage = parseInt(e.target.value);
            currentPage = 1;
            renderList();
        });

        firstPageBtn.addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage = 1;
                renderList();
            }
        });

        prevPageBtn.addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                renderList();
            }
        });

        nextPageBtn.addEventListener('click', () => {
            const totalPages = Math.ceil(contratos.length / itemsPerPage);
            if (currentPage < totalPages) {
                currentPage++;
                renderList();
            }
        });

        lastPageBtn.addEventListener('click', () => {
            currentPage = Math.ceil(contratos.length / itemsPerPage);
            renderList();
        });

        // Inicializa a lista
        renderList();
    </script>
</body>

</html>