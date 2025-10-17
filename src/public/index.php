<?php
// src/public/index.php

require_once __DIR__ . '/../../config/database.php';

// Controllers (ajuste os nomes conforme seus arquivos reais)
require_once __DIR__ . '/../app/controllers/Contrato/ContratoController.php';
require_once __DIR__ . '/../app/controllers/ObjetivoProposta/ObjetivoPropostaController.php';
require_once __DIR__ . '/../app/controllers/EtapaNegocio/EtapaNegocioController.php';
require_once __DIR__ . '/../app/controllers/Orgao/OrgaoController.php';
require_once __DIR__ . '/../app/controllers/Diretoria/DiretoriaController.php';
require_once __DIR__ . '/../app/controllers/EtapaSimplificada/EtapaSimplificadaController.php';
require_once __DIR__ . '/../app/controllers/DescricaoContrato/DescricaoContratoController.php';
// + outros controllers que você tiver...

$rota = $_GET['rota'] ?? 'menu'; // Agora, por padrão, abre o menu principal

switch ($rota) {

    // -------- MENU PRINCIPAL --------
    case 'menu':
        require __DIR__ . '/front-end/Menu/index.php';
        break;

    // -------- Etapa do Negócio --------
    case 'etapaNegocio':
        (new EtapaNegocioController())->exibirPaginaPrincipal();
        break;

    case 'salvarEtapaNegocio':
        (new EtapaNegocioController())->salvar();
        break;

    case 'alterarEtapaNegocio':
        (new EtapaNegocioController())->atualizar();
        break;

    case 'deletarEtapaNegocio':
        (new EtapaNegocioController())->deletar();
        break;

    case 'pesquisarEtapaNegocio':
        (new EtapaNegocioController())->pesquisar();
        break;

    // -------- Objetivo --------
    case 'objetivo':
        (new ObjetivoPropostaController())->exibirPaginaPrincipal();
        break;

    case 'salvarObjetivo':
        (new ObjetivoPropostaController())->salvar();
        break;

    case 'alterarObjetivo':
        (new ObjetivoPropostaController())->atualizar();
        break;

    case 'pesquisarObjetivo':
        (new ObjetivoPropostaController())->pesquisar();
        break;

    case 'deletarObjetivo':
        (new ObjetivoPropostaController())->deletar();
        break;

    // -------- Contrato --------
    case 'contrato':
        (new ContratoController())->exibirPaginaPrincipal();
        break;

    case 'salvarContrato':
        (new ContratoController())->salvar();
        break;

    case 'atualizarContrato':
        (new ContratoController())->atualizar();
        break;

    case 'redirecionaSalvarContrato':
        (new ContratoController())->exibirPaginaCadastro();
        break;

    case 'redirecionaAtualizarContrato':
        (new ContratoController())->exibirPaginaAtualizar();
        break;

    // -------- Órgão --------
    case 'orgao':
        (new OrgaoController())->exibirPaginaPrincipal();
        break;

    case 'salvarOrgao':
        (new OrgaoController())->salvar();
        break;

    case 'alterarOrgao':
        (new OrgaoController())->atualizar();
        break;

    case 'deletarOrgao':
        (new OrgaoController())->deletar();
        break;

    case 'pesquisarOrgao':
        (new OrgaoController())->pesquisar();
        break;

    // -------- Diretoria ---------
    case 'diretoria':
        (new DiretoriaController())->exibirPaginaPrincipal();
        break;

    case 'salvarDiretoria':
        (new DiretoriaController())->salvar();
        break;

    case 'alterarDiretoria':
        (new DiretoriaController())->atualizar();
        break;

    case 'deletarDiretoria':
        (new DiretoriaController())->deletar();
        break;

    case 'pesquisarDiretoria':
        (new DiretoriaController())->pesquisar();
        break;

    // -------- Etapa Simplificada --------
    case 'etapaSimplificada':
        (new EtapaSimplificadaController())->exibirPaginaPrincipal();
        break;

    case 'salvarEtapaSimplificada':
        (new EtapaSimplificadaController())->salvar();
        break;

    case 'alterarEtapaSimplificada':
        (new EtapaSimplificadaController())->atualizar();
        break;

    case 'deletarEtapaSimplificada':
        (new EtapaSimplificadaController())->deletar();
        break;

    case 'pesquisarEtapaSimplificada':
<<<<<<< Updated upstream
        (new EtapaSimplificadaController())->pesquisar();
        break;

    // -------- Default --------
    default:
        echo "Rota não encontrada.";
        break;
=======
        (new EtapaSimplificadaController())->pesquisar(); 
        break;   

    // -------- Descrição do Contrato --------
    case 'descricaoContrato':
        (new DescricaoContratoController())->exibirPaginaPrincipal();
        break;

    case 'salvarDescricaoContrato':
        (new DescricaoContratoController())->salvar();
        break;

    case 'alterarDescricaoContrato':
        (new DescricaoContratoController())->atualizar();
        break;

    case 'deletarDescricaoContrato':
        (new DescricaoContratoController())->deletar();
        break;

    case 'pesquisarDescricaoContrato':
        (new DescricaoContratoController())->pesquisar();
        break;
        
    
>>>>>>> Stashed changes
}
