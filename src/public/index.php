<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/app.php';

// Controllers
require_once __DIR__ . '/../app/controllers/Contrato/ContratoController.php';
require_once __DIR__ . '/../app/controllers/ObjetivoProposta/ObjetivoPropostaController.php';
require_once __DIR__ . '/../app/controllers/EtapaNegocio/EtapaNegocioController.php';
require_once __DIR__ . '/../app/controllers/Orgao/OrgaoController.php';
require_once __DIR__ . '/../app/controllers/Diretoria/DiretoriaController.php';
require_once __DIR__ . '/../app/controllers/EtapaSimplificada/EtapaSimplificadaController.php';
require_once __DIR__ . '/../app/controllers/DescricaoContrato/DescricaoContratoController.php';
require_once __DIR__ . '/../app/controllers/MotivoCancelamento/MotivoCancelamentoController.php';
require_once __DIR__ . '/../app/controllers/Servico/ServicoController.php';
require_once __DIR__ . '/../app/controllers/Usuario/UsuarioController.php';

// C:\DEV\painelcomercial\src\app\controllers\Contrato\ContratoController.php
// C:\DEV\painelcomercial\src\public\index.php
// http://localhost/painelcomercial/src/public/static/logo.png
// http://localhost/comercialproderj/src/public/

$rota = $_GET['rota'] ?? 'menu'; // padrão: abre o menu principal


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

    case 'alterarContrato':
        (new ContratoController())->alterarContrato(); 
        break;

    case 'redirecionaSalvarContrato':
        (new ContratoController())->exibirPaginaCadastro();
        break;

    case 'realizarPesquisaContrato':
        (new ContratoController()) ->realizarPesquisaContratos();    
        break;

    case 'redirecionaAlterarContrato':
        (new ContratoController())->redirecionaAlterarContrato(); 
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

    // -------- Motivo de Cancelamento --------
    case 'motivoCancelamento':
        (new MotivoCancelamentoController())->exibirPaginaPrincipal();
        break;

    case 'salvarMotivoCancelamento':
        (new MotivoCancelamentoController())->salvar();
        break;

    case 'alterarMotivoCancelamento':
        (new MotivoCancelamentoController())->atualizar();
        break;

    case 'deletarMotivoCancelamento':
        (new MotivoCancelamentoController())->deletar();
        break;

    case 'pesquisarMotivoCancelamento':
        (new MotivoCancelamentoController())->pesquisar();
        break;

    // -------- Serviço --------
    case 'servico':
        (new ServicoController())->exibirPaginaPrincipal();
        break;

    case 'salvarServico':
        (new ServicoController())->salvar();
        break;

    case 'alterarServico':
        (new ServicoController())->atualizar();
        break;

    case 'deletarServico':
        (new ServicoController())->deletar();
        break;

    case 'pesquisarServico':
        (new ServicoController())->pesquisar();
        break;

        // -------- Usuário --------
    case 'usuario':
        (new UsuarioController())->exibirPaginaPrincipal();
        break;

    case 'salvarUsuario':
        (new UsuarioController())->salvar();
        break;

    case 'alterarUsuario':
        (new UsuarioController())->atualizar();
        break;

    case 'deletarUsuario':
        (new UsuarioController())->deletar();
        break;

    case 'pesquisarUsuario':
        (new UsuarioController())->pesquisar();
        break;

    case 'imprimirUsuario':
        (new UsuarioController())->imprimir();
        break;    


    // -------- Default --------
    default:
        echo "Rota não encontrada.";
        break;
}
?>