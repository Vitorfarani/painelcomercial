<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <link href="css/style.css" rel="stylesheet">
    <script src="js/script.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>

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

        /* CSS do Footer (Consolidado e Ajustado) */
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

        /* Esta regra de CSS deve estar fora do main */
        .min-vh-100 main {
            flex: 1 0 auto;
        }


        .botao-fixo {
            position: fixed;
            bottom: 80px;
            /* distância do rodapé */
            right: 20px;
            /* distância da borda direita */
            display: flex;
            gap: 10px;
            /* espaço entre os botões */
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

    <main class="flex-fill">
        <h1 class="ms-5 mt-4 fs-5"><?= htmlspecialchars($titulo) ?></h1>

        <div class="container mt-5">

            <form id="cadastroForm" action="index.php?rota=salvarContrato" method="POST">

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="diretoriaCombo" class="form-label">Diretoria *</label>
                        <select id="diretoriaCombo" name="diretoria" class="form-select" required>
                            <option value="">Selecionar</option>
                            <?php foreach ($diretorias as $dir): ?>
                                <option value="<?= htmlspecialchars($dir['id']) ?>">
                                    <?= htmlspecialchars($dir['nome_diretoria']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="orgaoCombo" class="form-label">Órgão *</label>
                        <select id="orgaoCombo" name="orgao" class="form-select" required>
                            <option value="">Selecionar</option>
                            <?php foreach ($orgaos as $org): ?>
                                <option value="<?= htmlspecialchars($org['id']) ?>">
                                    <?= htmlspecialchars($org['nome_orgao']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="objetivoCombo" class="form-label">Objetivo da Proposta *</label>
                        <select id="objetivoCombo" name="objetivo" class="form-select" required>
                            <option value="">Selecionar</option>
                            <?php foreach ($objetivosProposta as $obj): ?>
                                <option value="<?= htmlspecialchars($obj['id']) ?>">
                                    <?= htmlspecialchars($obj['descricao']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="idServico" class="form-label">Serviço *</label>
                        <select id="idServico" name="idServico" class="form-select" required>
                            <option value="">Selecionar</option>
                            <?php foreach ($servicos as $servico): ?>
                                <option value="<?= htmlspecialchars($servico['id']) ?>">
                                    <?= htmlspecialchars($servico['nome_servico']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="numeroContrato" class="form-label">Número de Contrato</label>
                        <input type="text" id="numeroContrato" name="numeroContrato" class="form-control">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="descricaoContrato" class="form-label">Descrição do Contrato *</label>
                        <select id="descricaoContrato" name="descricaoContrato" class="form-select" required>
                            <option value="">Selecionar</option>
                            <?php foreach ($descricoesContrato as $desc): ?>
                                <option value="<?= htmlspecialchars($desc['id']) ?>">
                                    <?= htmlspecialchars($desc['titulo']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="valorAnual" class="form-label">Valor Anual</label>
                        <input type="text" id="valorAnual" name="valorAnual" class="form-control">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="valorMensal" class="form-label">Valor Mensal</label>
                        <input type="text" id="valorMensal" name="valorMensal" class="form-control">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="prazoContrato" class="form-label">Prazo do Contrato *</label>
                        <select id="prazoContrato" name="prazoContrato" class="form-select">
                            <option selected>Selecionar</option>
                            <option value="12 meses">12 meses</option>
                            <option value="24 meses">24 meses</option>
                            <option value="36 meses">36 meses</option>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="dataInicio" class="form-label">Data de Início de Vigência</label>
                        <input type="date" id="dataInicio" name="dataInicio" class="form-control">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="dataFim" class="form-label">Data Vigência Final</label>
                        <input type="date" id="dataFim" name="dataFim" class="form-control">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="ano" class="form-label">Ano</label>
                        <input type="text" id="ano" name="ano" class="form-control">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="etapaNegocio" class="form-label">Etapa do Negócio</label>
                        <select id="etapaNegocio" name="etapaNegocio" class="form-select">
                            <option value="">Selecionar</option>
                            <?php foreach ($etapasNegocio as $et): ?>
                                <option value="<?= htmlspecialchars($et['id']) ?>">
                                    <?= htmlspecialchars($et['nome_etapa']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="etapaSimplificada" class="form-label">Etapa Simplificada</label>
                        <select id="etapaSimplificada" name="etapaSimplificada" class="form-select">
                            <option value="">Selecionar</option>
                            <?php foreach ($etapasSimplificadas as $es): ?>
                                <option value="<?= htmlspecialchars($es['id']) ?>">
                                    <?= htmlspecialchars($es['nome_etapa']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="motivoCancelamento" class="form-label">Motivo do Cancelamento</label>
                        <select id="motivoCancelamento" name="motivoCancelamento" class="form-select">
                            <option value="">Selecionar</option>
                            <?php foreach ($motivosCancelamento as $mot): ?>
                                <option value="<?= htmlspecialchars($mot['id']) ?>">
                                    <?= htmlspecialchars($mot['motivo']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="sei" class="form-label">SEI</label>
                        <input type="text" id="sei" name="sei" class="form-control">
                    </div>
                </div>
                <div class="botao-fixo">
                    <button type="button" class="btn btn-dark" onclick="window.location.href='index.php?rota=contrato'">Voltar</button>
                    <button type="submit" class="btn btn-dark">Salvar</button>
                </div>

            </form>
        </div>


        <div class="modal fade" id="modalSucesso" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-sm modal-dialog-centered">
                <div class="modal-content text-center">
                    <div class="modal-body">
                        <p class="mb-3">✅ <strong>Dados cadastrados com sucesso!</strong></p>
                        <button type="button" class="btn btn-success" onclick="window.location.href='index.php?rota=contrato'" data-bs-dismiss="modal">OK</button>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <?php if (isset($_GET['sucesso']) && $_GET['sucesso'] == 1): ?>
        <script>
            const modal = new bootstrap.Modal(document.getElementById('modalSucesso'));
            modal.show();
        </script>
    <?php endif; ?>

    <footer class="footer custom-footer mt-auto">
        <div class="container-fluid d-flex justify-content-between align-items-center py-2">
            <img src="static/logo.png" alt="Logo Esquerda" class="footer-logo">
            <img src="static/logo-proderj.png" alt="Logo Direita" class="footer-logo">
        </div>
    </footer>

</body>

</html>