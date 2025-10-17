<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <link href="css/style.css" rel="stylesheet">
    <script src="js/script.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contratos</title>
</head>

<body>

    <header class="topbar">
        <div class="topbar-left">

            <a class="navbar-brand" href="#">☰</a>

            <div class="brand">GERRC - Painel Comercial</div>
        </div>
        <div class="topbar-center">
            <img src="static/logo.png" alt="logo" class="logo">
        </div>
        <div class="topbar-right">
            <a class="logout" href="#">Sair</a>
        </div>
    </header>

    <h1 class="ms-5 mt-4 fs-5"><?= htmlspecialchars($titulo) ?></h1>


    <div class="container mt-5">

        <form action="index.php?rota=redirecionaSalvarContrato" method="POST" class="form-group">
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
                    <button type="submit" class="btn btn-dark" data-bs-toggle="redirect" data-bs-target="#redirecionaSalvar">
                        Criar
                    </button>
                </div>

            </div>

        </form>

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
        </div>
    </div>

     <footer class="footer custom-footer mt-auto">
        <div class="container-fluid d-flex justify-content-between align-items-center py-2">
            <img src="static/logo.png" alt="Logo Esquerda" class="footer-logo">
            <img src="static/logo-proderj.png" alt="Logo Direita" class="footer-logo">
        </div>
    </footer>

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

</body>

</html>