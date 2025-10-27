<?php

// Inclui o app.php para usar a constante BASE_URL em qualquer parte da página
require_once __DIR__ . '/../../../../config/app.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menu Principal</title>
  <link href="<?= BASE_URL ?>/css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    body { background-color: #f7f7f7; margin: 0; }
    .topbar {
      display: flex; align-items: center; justify-content: space-between;
      padding: 14px 24px;
      background: linear-gradient(90deg, #1b2b4a, #5a2b7e);
      color: white;
      box-shadow: 0 2px 4px rgba(0,0,0,.15);
    }
    .topbar .brand { font-weight: 600; margin-left: 6px; }
    .menu-container {
      display: flex; flex-wrap: wrap; justify-content: center; gap: 20px;
      margin: 60px auto; max-width: 900px;
    }
    .menu-card {
      flex: 1 1 250px;
      background: white; border-radius: 8px; text-align: center;
      padding: 30px 20px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      cursor: pointer;
      transition: transform .2s, box-shadow .2s;
    }
    .menu-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .menu-card h3 { color: #1b2b4a; margin-top: 10px; font-size: 18px; }
    .custom-footer {
      background: linear-gradient(90deg, #1b2b4a, #5a2b7e);
      color: white;
      padding: 14px 24px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .footer-logo { height: 25px; width: auto; }
  </style>
</head>
<body>

<header class="topbar">
  <div class="topbar-left" style="display:flex; align-items:center;">
    <span class="navbar-brand" style="font-size:24px;">☰</span>
    <div class="brand">GERRC - Painel Comercial</div>
  </div>
  <div class="topbar-center">
    <img src="<?= BASE_URL ?>/static/logo.png" alt="logo" class="logo" style="height:60px;">
  </div>
  <div class="topbar-right">
    <a class="logout" href="#" style="color:white; text-decoration:none;">Sair</a>
  </div>
</header>

<h1 class="text-center mt-5 text-primary fw-bold">Menu Principal</h1>

<div class="menu-container">
  <div class="menu-card" onclick="location.href='<?= BASE_URL ?>/index.php?rota=orgao'">
    <h3>Administrar Órgãos</h3>
  </div>

  <div class="menu-card" onclick="location.href='<?= BASE_URL ?>/index.php?rota=diretoria'">
    <h3>Diretoria</h3>
  </div>

  <div class="menu-card" onclick="location.href='<?= BASE_URL ?>/index.php?rota=etapaNegocio'">
    <h3>Etapa de Negócio</h3>
  </div>

  <div class="menu-card" onclick="location.href='<?= BASE_URL ?>/index.php?rota=etapaSimplificada'">
    <h3>Etapa Simplificada</h3>
  </div>

  <div class="menu-card" onclick="location.href='<?= BASE_URL ?>/index.php?rota=objetivo'">
    <h3>Objetivos da Proposta</h3>
  </div>

  <div class="menu-card" onclick="location.href='<?= BASE_URL ?>/index.php?rota=descricaoContrato'">
    <h3>Descrição de Contrato</h3>
  </div>

  <div class="menu-card" onclick="location.href='<?= BASE_URL ?>/index.php?rota=contrato'">
    <h3>Contratos</h3>
  </div>

  <div class="menu-card" onclick="location.href='<?= BASE_URL ?>/index.php?rota=motivoCancelamento'">
    <h3>Motivo de Cancelamento</h3>
  </div>

  <div class="menu-card" onclick="location.href='<?= BASE_URL ?>/index.php?rota=servico'">
    <h3>Administrar Serviço</h3>
  </div>

  <div class="menu-card" onclick="location.href='<?= BASE_URL ?>/index.php?rota=usuario'">
    <h3>Usuários</h3>
  </div>
</div>
</div>

<footer class="custom-footer mt-auto">
  <div class="container-fluid d-flex justify-content-between align-items-center py-2">
    <img src="<?= BASE_URL ?>/static/logo.png" alt="Logo Esquerda" class="footer-logo">
    <img src="<?= BASE_URL ?>/static/logo-proderj.png" alt="Logo Direita" class="footer-logo">
  </div>
</footer>

</body>
</html>
