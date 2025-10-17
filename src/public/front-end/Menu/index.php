<?php
// src/public/front-end/Menu/index.php

// Gera URL base dinamicamente (funciona em qualquer ambiente)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
$baseURL = $protocol . "://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']);
$baseURL = rtrim($baseURL, '/');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menu Principal</title>
  <link href="/css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    body { background-color: #f7f7f7; margin: 0; }
    .topbar { display: flex; align-items: center; justify-content: space-between;
              padding: 14px 24px;
              background: linear-gradient(90deg, #1b2b4a, #5a2b7e);
              color: white; box-shadow: 0 2px 4px rgba(0,0,0,.15); }
    .topbar .brand { font-weight: 600; margin-left: 6px; }
    .menu-container { display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; margin: 60px auto; max-width: 900px; }
    .menu-card { flex: 1 1 250px; background: white; border-radius: 8px; text-align: center; padding: 30px 20px;
                 box-shadow: 0 2px 6px rgba(0,0,0,0.1); cursor: pointer; transition: transform .2s, box-shadow .2s; }
    .menu-card:hover { transform: translateY(-4px); box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
    .menu-card h3 { color: #1b2b4a; margin-top: 10px; font-size: 18px; }
    .custom-footer { background: linear-gradient(90deg, #1b2b4a, #5a2b7e); color: white; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; }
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
    <img src="/static/logo.png" alt="logo" class="logo" style="height:60px;">
  </div>
  <div class="topbar-right">
    <a class="logout" href="#" style="color:white; text-decoration:none;">Sair</a>
  </div>
</header>

<h1 class="text-center mt-5 text-primary fw-bold">Menu Principal</h1>

<div class="menu-container">
  <div class="menu-card" onclick="location.href='<?= $baseURL ?>/index.php?rota=orgao'">
    <!-- <img src="/static/icons/orgao.png" alt="Órgão" height="64"> -->
    <h3>Administrar Órgãos</h3>
  </div>

  <div class="menu-card" onclick="location.href='<?= $baseURL ?>/index.php?rota=diretoria'">
    <!-- <img src="/static/icons/diretoria.png" alt="Diretoria" height="64"> -->
    <h3>Diretoria</h3>
  </div>

  <div class="menu-card" onclick="location.href='<?= $baseURL ?>/index.php?rota=etapaNegocio'">
    <!-- <img src="/static/icons/etapaNegocio.png" alt="Etapa Negócio" height="64"> -->
    <h3>Etapa de Negócio</h3>
  </div>

  <div class="menu-card" onclick="location.href='<?= $baseURL ?>/index.php?rota=etapaSimplificada'">
    <!-- <img src="/static/icons/etapaSimplificada.png" alt="Etapa Simplificada" height="64"> -->
    <h3>Etapa Simplificada</h3>
  </div>

  <div class="menu-card" onclick="location.href='<?= $baseURL ?>/index.php?rota=contrato'">
    <!-- <img src="/static/icons/contrato.png" alt="Contrato" height="64"> -->
    <h3>Contratos</h3>
  </div>

  <div class="menu-card" onclick="location.href='<?= $baseURL ?>/index.php?rota=objetivo'">
    <!-- <img src="/static/icons/objetivo.png" alt="Objetivo" height="64"> -->
    <h3>Objetivos da Proposta</h3>
  </div>
</div>

<footer class="custom-footer mt-auto">
  <div class="container-fluid d-flex justify-content-between align-items-center py-2">
    <img src="/static/logo.png" alt="Logo Esquerda" class="footer-logo">
    <img src="/static/logo-proderj.png" alt="Logo Direita" class="footer-logo">
  </div>
</footer>

</body>
</html>
