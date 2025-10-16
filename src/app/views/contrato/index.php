<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <link href="/css/style.css" rel="stylesheet">
    <script src="/js/script.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contratos</title>
</head>

<body>

    <h1 class="ms-5 mt-4 fs-5"><?= htmlspecialchars($titulo) ?></h1>


<div class="container mt-5">
        <div class="ms-5 row align-items-center">

            <div class="col-6">
                
                <input type="text" 
                       class="form-control" 
                       id="pesquisarPalavraChave" 
                       placeholder="Pesquisar por palavra chave">
            
            </div>

            <div class="col-2">

                <input type="date"
                       class="form-control"
                       id="pesquisarPorAno"
                       placeholder="Ano">

            </div>

            <div class="col-auto mt-4 mt-sm-0">
                <button class="btn btn-dark">
                    <i class="bi bi-search"></i> Pesquisar
                </button>
            </div>

            <div class="col-auto mt-4 mt-sm-0">
                <button class="btn btn-dark" data-bs-toggle="redirect" data-bs-target="#redirecionaSalvar">
                    Criar
                </button>
            </div>




        </div>

    </div>

    <!--- Data Tabel (A Grid que vai representar os contratos) ----->

    <div class="container mt-5">
        <div class="shadow-sm bg-white rounded overflow-hidden">

            <div class="list-group-item list-group-item-light d-flex justify-content-between align-items-center fw-bold py-3">
                <div class="text-end me-4">
                    Diretoria
                </div>
                <div class="text-end me-4">
                    Órgão
                </div>
                <div class="text-end me-4">
                    Objetivo da Proposta
                </div>
                <div class="text-end me-4">
                    Id do Serviço
                </div>
                  <div class="text-end me-4">
                    Número do Contrato
                </div>
                  <div class="text-end me-4">
                    Descrição do Contrato
                </div>
                  <div class="text-end me-4">
                    Valor Anual
                </div>
                  <div class="text-end me-4">
                    Valor Mensal
                </div>
                  <div class="text-end me-4">
                    Prazo do Contrato
                </div>
                  <div class="text-end me-4">
                    Data de Ínicio de Vigência
                </div>


            </div>

            <!-- <div style="max-height: 400px; overflow-y: auto;">
                <table id="objetivosTable" class="table table-striped mb-0">
                    <tbody>
                        <?php foreach ($objetivos as $objetivo): ?>
                            <tr>
                                <td><?= htmlspecialchars($objetivo['descricao']) ?></td>
                                <td class="text-end">

                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div> -->

            <!-- <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap">
                <div class="d-flex align-items-center small text-muted mb-2 mb-md-0">
                    <?= count($objetivos) ?> registros localizados.
                    <span class="ms-3 me-2">Nº de itens por página</span>
                    <select class="form-select form-select-sm w-auto">
                        <option selected>10</option>
                        <option>25</option> -->
                        <!-- <option>50</option>
                    </select>
                </div>

                <div class="d-flex align-items-center">
                    <div class="d-flex align-items-center me-3">
                        <span class="me-2">1</span> de <span class="ms-2">1</span>
                    </div>

                    <nav aria-label="Paginação da Lista">
                        <ul class="pagination pagination-sm mb-0">
                            <li class="page-item disabled"><a class="page-link" href="#">&lt;</a></li>
                            <li class="page-item disabled"><a class="page-link" href="#">&lt;&lt;</a></li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">&gt;</a></li>
                            <li class="page-item"><a class="page-link" href="#">&gt;&gt;</a></li>
                        </ul>
                    </nav>

                    <button class="btn btn-sm btn-link text-decoration-none ms-3 p-0" type="button">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Exportar pesquisa
                    </button>
                </div>
            </div> -->

        </div>
    </div>

</body>

</html>