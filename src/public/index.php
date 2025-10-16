<?php

require_once __DIR__ . '/../src/controllers/ContratoController.php';
require_once __DIR__ . '/../src/controllers/ObjetivoPropostaController.php';
require_once __DIR__ . '/../config/database.php';

$rota = $_GET['rota'] ?? 'contrato';

#objetivo
#contrato

switch ($rota) {
    
    case 'objetivo':

        $controller = new ObjetivoPropostaController();
        $controller->exibirPaginaPrincipal();
        break;

    case 'salvarObjetivo':
        $controller = new ObjetivoPropostaController();
        $controller->salvar();
        break;

    case 'alterarObjetivo':
        $controller = new ObjetivoPropostaController();
        $controller->atualizar();
        break;
        
    case 'pesquisarObjetivo':
        $controller = new ObjetivoPropostaController();
        $controller->pesquisar();
        break;
        

    case 'deletarObjetivo':    
        $controller = new ObjetivoPropostaController();
        $controller->deletar();
        break;   
    
    case 'contrato':
        $controller = new ContratoController();
        $controller->exibirPaginaPrincipal();
        break;

    case 'salvarContrato':
        $controller = new ContratoController();    
        $controller->salvar();
        break;

    case 'atualizarContrato':
        $controller = new ContratoController();
        $controller->atualizar();
        break;
    
    case 'redirecionaSalvarContrato':
        $controller = new ContratoController();
        $controller->exibirPaginaCadastro();
        break;    

    case 'redirecionaAtualizarContrato':
        $controller = new ContratoController();
        $controller->exibirPaginaAtualizar();
        break;     

    default:
        echo "Rota não encontrada.";
        break;
}

?>