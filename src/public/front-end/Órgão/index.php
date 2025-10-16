<?php
session_start();
include 'conexao.php'; // Esta linha deve criar a variável $conn corretamente

// Verificação de segurança: checar se a conexão funcionou
if ($conn->connect_error) {
    die("Falha na conexão com o banco de dados: " . $conn->connect_error);
}

// ===================================================================
// LÓGICA DE PAGINAÇÃO
// ===================================================================

$registros_por_pagina = 10; // PADRÃO FIXADO EM 10 ITENS

$pagina_atual = (int)($_GET['pagina'] ?? 1);
if ($pagina_atual < 1) {
    $pagina_atual = 1;
}

$parametros_url = '';
if (!empty($_GET['sigla'])) {
    $parametros_url .= '&sigla=' . urlencode($_GET['sigla']);
}

$sql_total = "SELECT COUNT(*) as total FROM orgaos WHERE ativo = 1";
$params_total = [];
$types_total = '';
if (!empty($_GET['sigla'])) {
    $sql_total .= " AND sigla LIKE ?";
    $params_total[] = '%' . $_GET['sigla'] . '%';
    $types_total .= 's';
}

$stmt_total = $conn->prepare($sql_total);
if (!empty($params_total)) {
    $stmt_total->bind_param($types_total, ...$params_total);
}
$stmt_total->execute();
$resultado_total = $stmt_total->get_result()->fetch_assoc();
$total_registros = $resultado_total['total'] ?? 0;
$stmt_total->close();

$total_paginas = ceil($total_registros / $registros_por_pagina);
if ($total_paginas < 1) {
    $total_paginas = 1;
}
$offset = ($pagina_atual - 1) * $registros_por_pagina;

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>GERRC - Painel Comercial | Administrar Órgão</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="topbar">
        <div class="topbar-left">
            <button class="menu-btn" aria-label="menu">☰</button>
            <div class="brand">GERRC - Painel Comercial</div>
        </div>
        <div class="topbar-center">
            <img src="assets/img/logo-rj.png" alt="logo" class="logo">
        </div>
        <div class="topbar-right">
            <a class="logout" href="#">Sair</a>
        </div>
    </header>

    <main class="container">
        <h1 class="page-title">Administrar Órgão</h1>

        <?php
        if (isset($_SESSION['mensagem'])) {
            $tipo = $_SESSION['mensagem']['tipo'];
            $texto = $_SESSION['mensagem']['texto'];
            $cor = ($tipo === 'sucesso') ? '#d4edda' : '#f8d7da';
            $corTexto = ($tipo === 'sucesso') ? '#155724' : '#721c24';
            echo "<div style='padding: 15px; background-color: $cor; color: $corTexto; margin-bottom: 20px; border-radius: 5px;'>";
            echo htmlspecialchars($texto);
            echo "</div>";
            unset($_SESSION['mensagem']);
        }
        ?>

        <section class="controls">
            <form id="searchForm" method="GET" action="index.php" class="form-search">
                <label for="siglaFilter">Sigla</label>
                <input id="siglaFilter" name="sigla" type="text" value="<?= htmlspecialchars($_GET['sigla'] ?? '') ?>">
                <button class="btn primary" type="submit" title="Pesquisar">🔍 Pesquisar</button>
                <button type="button" class="btn" onclick="openCadastroModal()">Cadastrar Órgão</button>
                <button type="button" class="btn" onclick="window.print()">Imprimir</button>
            </form>
        </section>

        <section class="table-wrap">
            <table class="dir-table" role="table">
                <thead>
                    <tr>
                        <th>Sigla</th>
                        <th>Descrição</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $sql = "SELECT * FROM orgaos WHERE ativo = 1" . (!empty($_GET['sigla']) ? " AND sigla LIKE ?" : "") . " ORDER BY sigla ASC LIMIT ? OFFSET ?";
                $params = [];
                $types = '';
                if(!empty($_GET['sigla'])) { $params[] = '%' . $_GET['sigla'] . '%'; $types .= 's'; }
                $params[] = $registros_por_pagina; $params[] = $offset; $types .= 'ii';
                
                $stmt = $conn->prepare($sql);
                $stmt->bind_param($types, ...$params);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result && $result->num_rows > 0):
                    while ($row = $result->fetch_assoc()):
                ?>
                    <tr>
                        <td><?= htmlspecialchars($row['sigla']) ?></td>
                        <td><?= htmlspecialchars($row['nome_orgao']) ?></td>
                        <td class="actions">
                            <button class="icon-btn" onclick="openEditarModal(<?= (int)$row['id'] ?>, '<?= htmlspecialchars($row['sigla'], ENT_QUOTES) ?>', '<?= htmlspecialchars($row['nome_orgao'], ENT_QUOTES) ?>')">✎</button>
                            <form action="excluir.php" method="POST" style="display: inline;" onsubmit="event.preventDefault(); showConfirmModal(this);">
                                <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                                <button type="submit" class="icon-btn">🗑️</button>
                            </form>
                        </td>
                    </tr>
                <?php
                    endwhile;
                else:
                ?>
                    <tr><td colspan="3">Nenhum registro encontrado.</td></tr>
                <?php endif; $stmt->close(); ?>
                </tbody>
            </table>
        </section>

        <footer class="table-footer">
            <div class="status">
                <span>Status: <?= $total_registros ?> registros localizados.</span>
            </div>
            <div class="pagination-controls">
                <?php if($total_paginas > 1): ?>
                    <a href="?pagina=1<?= $parametros_url ?>" class="page-btn page-btn-ends <?= $pagina_atual <= 1 ? 'disabled' : '' ?>"><i class="fa-solid fa-angles-left"></i></a>
                    <a href="?pagina=<?= $pagina_atual - 1 ?><?= $parametros_url ?>" class="page-btn page-btn-nav <?= $pagina_atual <= 1 ? 'disabled' : '' ?>"><i class="fa-solid fa-angle-left"></i></a>
                    
                    <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                        <a href="?pagina=<?= $i ?><?= $parametros_url ?>" class="page-number <?= ($i == $pagina_atual) ? 'active' : '' ?>"><?= $i ?></a>
                    <?php endfor; ?>
                    
                    <a href="?pagina=<?= $pagina_atual + 1 ?><?= $parametros_url ?>" class="page-btn page-btn-nav <?= $pagina_atual >= $total_paginas ? 'disabled' : '' ?>"><i class="fa-solid fa-angle-right"></i></a>
                    <a href="?pagina=<?= $total_paginas ?><?= $parametros_url ?>" class="page-btn page-btn-ends <?= $pagina_atual >= $total_paginas ? 'disabled' : '' ?>"><i class="fa-solid fa-angles-right"></i></a>
                <?php endif; ?>
            </div>
            <div class="export">
                <a href="exportar.php<?= !empty($_GET['sigla']) ? '?sigla='.urlencode($_GET['sigla']) : '' ?>"><i class="fa-solid fa-download"></i> Exportar pesquisa</a>
            </div>
        </footer>
    </main>

    <div id="modal" class="modal hidden" role="dialog" aria-modal="true">
        <div class="modal-content">
            <h3 id="modalTitle">Cadastrar Órgão</h3>
            <form id="modalForm" method="POST" action="inserir.php">
                <input type="hidden" name="id" id="modalId" value="">
                <label>Sigla</label>
                <input type="text" name="sigla" id="modalSigla" required>
                <label>Descrição</label>
                <textarea name="descricao" id="modalDescricao" rows="4" required></textarea>
                <div class="modal-actions">
                    <button type="button" class="btn secondary" onclick="closeModal()">Voltar</button>
                    <button type="submit" class="btn primary"><i class="fa-solid fa-floppy-disk"></i> Salvar</button>
                </div>
            </form>
        </div>
    </div>

    <div id="confirm-modal" class="modal hidden">
        <div class="modal-content">
            <h3 id="confirm-modal-title">Excluir</h3>
            <p id="confirm-modal-text">Confirmar exclusão?</p>
            <div class="modal-actions">
                <button type="button" id="confirm-btn-no" class="btn btn-danger">Não</button>
                <button type="button" id="confirm-btn-yes" class="btn btn-success">Sim</button>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="footer-inner">
            <img src="assets/img/footer-left.png" alt="gov" class="footer-logo">
            <div class="footer-right">PRODERJ</div>
        </div>
    </footer>
    <script src="assets/js/script.js" defer></script>
</body>
</html>