<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <link href="css/style.css" rel="stylesheet">
    <script src="js/script.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Contrato</title>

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

        .min-vh-100 main {
            flex: 1 0 auto;
        }


        .fixed-buttons {
            position: fixed;
            bottom: 80px;
            /* distância do rodapé */
            right: 20px;
            /* distância da lateral direita */
            display: flex;
            gap: 10px;
            /* espaço entre os botões */
            z-index: 1000;
            /* garante que fique sobre outros elementos */
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');

            form.addEventListener('submit', function(event) {

            });
        });

        // Função alternativa para limpar, se chamada pelo backend via URL
        function limparFormulario() {
            document.querySelector('form').reset();

        }
    </script>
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

            <form action="index.php?rota=alterarContrato" method="POST">

                <input type="hidden" name="idContrato" value="<?= htmlspecialchars($dadosContrato['id_contrato'] ?? '') ?>">


                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="diretoriaCombo" class="form-label">Diretoria *</label>
                        <select id="diretoriaCombo" name="diretoria" class="form-select" required>
                            <option value="">Selecionar</option>
                            <?php foreach ($diretorias as $dir): ?>
                                <option value="<?= htmlspecialchars($dir['id']) ?>" <?= (isset($dadosContrato['diretoria']) && $dir['id'] == $dadosContrato['diretoria']) ? 'selected' : '' ?>>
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
                                <option value="<?= htmlspecialchars($org['id']) ?>" <?= (isset($dadosContrato['orgao']) && $org['id'] == $dadosContrato['orgao']) ? 'selected' : '' ?>>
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
                                <option value="<?= htmlspecialchars($obj['id']) ?>" <?= (isset($dadosContrato['objetivo']) && $obj['id'] == $dadosContrato['objetivo']) ? 'selected' : '' ?>>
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
                                <option value="<?= htmlspecialchars($servico['id']) ?>" <?= (isset($dadosContrato['idServico']) && $servico['id'] == $dadosContrato['idServico']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($servico['nome_servico']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="numeroContrato" class="form-label">Número de Contrato</label>
                        <input type="text" id="numeroContrato" name="numeroContrato" class="form-control" value="<?= htmlspecialchars($dadosContrato['numeroContrato'] ?? '') ?>">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="descricaoContrato" class="form-label">Descrição do Contrato *</label>
                        <select id="descricaoContrato" name="descricaoContrato" class="form-select" required>
                            <option value="">Selecionar</option>
                            <?php foreach ($descricoesContrato as $desc): ?>
                                <option value="<?= htmlspecialchars($desc['id']) ?>" <?= (isset($dadosContrato['descricaoContrato']) && $desc['id'] == $dadosContrato['descricaoContrato']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($desc['titulo']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="valorAnual" class="form-label">Valor Anual</label>
                        <input type="text" id="valorAnual" name="valorAnual" class="form-control" value="<?= htmlspecialchars($dadosContrato['valorAnual'] ?? '') ?>">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="valorMensal" class="form-label">Valor Mensal</label>
                        <input type="text" id="valorMensal" name="valorMensal" class="form-control" value="<?= htmlspecialchars($dadosContrato['valorMensal'] ?? '') ?>">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="prazoContrato" class="form-label">Prazo do Contrato *</label>
                        <select id="prazoContrato" name="prazoContrato" class="form-select">
                            <option value="">Selecionar</option>
                            <?php
                            $prazos = ['12 meses', '24 meses', '36 meses'];
                            $prazoSelecionado = $dadosContrato['prazoContrato'] ?? '';
                            foreach ($prazos as $prazo):
                            ?>
                                <option value="<?= htmlspecialchars($prazo) ?>" <?= ($prazo == $prazoSelecionado ? 'selected' : '') ?>>
                                    <?= htmlspecialchars($prazo) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="dataInicio" class="form-label">Data de Início de Vigência</label>
                        <input type="date" id="dataInicio" name="dataInicio" class="form-control" value="<?= htmlspecialchars($dadosContrato['dataInicio'] ?? '') ?>">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="dataFim" class="form-label">Data Vigência Final</label>
                        <input type="date" id="dataFim" name="dataFim" class="form-control" value="<?= htmlspecialchars($dadosContrato['dataFim'] ?? '') ?>">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="ano" class="form-label">Ano</label>
                        <input type="text" id="ano" name="ano" class="form-control" value="<?= htmlspecialchars($dadosContrato['ano'] ?? '') ?>">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="etapaNegocio" class="form-label">Etapa do Negócio</label>
                        <select id="etapaNegocio" name="etapaNegocio" class="form-select">
                            <option value="">Selecionar</option>
                            <?php foreach ($etapasNegocio as $et): ?>
                                <option value="<?= htmlspecialchars($et['id']) ?>" <?= (isset($dadosContrato['etapaNegocio']) && $et['id'] == $dadosContrato['etapaNegocio']) ? 'selected' : '' ?>>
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
                                <option value="<?= htmlspecialchars($es['id']) ?>" <?= (isset($dadosContrato['etapaSimplificada']) && $es['id'] == $dadosContrato['etapaSimplificada']) ? 'selected' : '' ?>>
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
                                <option value="<?= htmlspecialchars($mot['id']) ?>" <?= (isset($dadosContrato['motivoCancelamento']) && $mot['id'] == $dadosContrato['motivoCancelamento']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($mot['motivo']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="sei" class="form-label">SEI</label>
                        <input type="text" id="sei" name="sei" class="form-control" value="<?= htmlspecialchars($dadosContrato['sei'] ?? '') ?>">
                    </div>
                </div>
                <div class="fixed-buttons">
                    <button type="button" class="btn btn-dark" onclick="window.location.href='index.php?rota=contrato'">Voltar</button>
                    <button type="submit" class="btn btn-dark">Salvar Alterações</button>
                </div>

            </form>
        </div>
    </main>


    <footer class="footer custom-footer mt-auto">
        <div class="container-fluid d-flex justify-content-between align-items-center py-2">
            <img src="static/logo.png" alt="Logo Esquerda" class="footer-logo">
            <img src="static/logo-proderj.png" alt="Logo Direita" class="footer-logo">
        </div>
    </footer>

</body>

</html>