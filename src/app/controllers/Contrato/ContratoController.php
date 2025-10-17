<?php

class ContratoController
{
    public function exibirPaginaPrincipal()
    {
        $titulo = "Administrar Contrato";
        require __DIR__ . '/../../../public/front-end/Contrato/index.php';
    }

    public function exibirPaginaCadastro($erro = null)
    {
        global $pdo;

        $titulo = "Tela de Cadastro";

        // Carrega todas as listas do banco
        extract($this->_carregarListas());

        require __DIR__ . '/../../../public/front-end/Contrato/cadastro.php';
    }

    public function salvar()
    {
        global $pdo;

        // Captura dos dados do formulário
        $diretoria = $_POST['diretoria'] ?? null;
        $orgao = $_POST['orgao'] ?? null;
        $objetivo = $_POST['objetivo'] ?? null;
        $idServico = !empty($_POST['idServico']) ? (int)$_POST['idServico'] : null;
        $numeroContrato = $_POST['numeroContrato'] ?? null;
        $descricaoContrato = $_POST['descricaoContrato'] ?? null;
        $valorAnual = $_POST['valorAnual'] ?? null;
        $valorMensal = $_POST['valorMensal'] ?? null;
        $prazoContrato = $_POST['prazoContrato'] ?? null;
        $dataInicio = $_POST['dataInicio'] ?? null;
        $dataFim = $_POST['dataFim'] ?? null;
        $ano = $_POST['ano'] ?? null;
        $etapaNegocio = $_POST['etapaNegocio'] ?? null;
        $motivoCancelamento = $_POST['motivoCancelamento'] ?? null;
        $etapaSimplificada = $_POST['etapaSimplificada'] ?? null;
        $sei = $_POST['sei'] ?? null;

        // Validação de campos obrigatórios
        if (!$diretoria || !$orgao || !$objetivo || !$descricaoContrato || !$prazoContrato || !$etapaNegocio) {
            $erro = "Preencha os campos obrigatórios.";
            $this->exibirPaginaCadastro($erro);
            return;
        }

        // Verificação de serviço selecionado
        if ($idServico === null) {
            $erro = "Selecione um serviço válido antes de salvar o contrato.";
            $this->exibirPaginaCadastro($erro);
            return;
        }

        // Validação real no banco
        $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM servicos WHERE id = ?");
        $stmtCheck->execute([$idServico]);
        if (!$stmtCheck->fetchColumn()) {
            $erro = "O serviço selecionado não existe. Por favor, escolha um válido.";
            $this->exibirPaginaCadastro($erro);
            return;
        }

        // Inserção no banco
        $sql = "INSERT INTO contrato (
            Numero_contrato,
            valor_anual,
            valor_mensal,
            DATA_INICIAL_VIGENCIA,
            DATA_FINAL_VIGENCIA,
            ANO,
            SEI,
            prazo_contrato,
            Id_diretoria,
            Id_orgao,
            Id_objetivo_proposta,
            Id_servico,
            Id_descricao_contato,
            Id_etapa_negocio,
            Id_motivo_cancelamento,
            Id_etapa_simplificada,
            Ativo
        ) VALUES (
            :numero_contrato,
            :valor_anual,
            :valor_mensal,
            :data_inicial_vigencia,
            :data_final_vigencia,
            :ano,
            :sei,
            :prazo_contrato,
            :id_diretoria,
            :id_orgao,
            :id_objetivo_proposta,
            :id_servico,
            :id_descricao_contato,
            :id_etapa_negocio,
            :id_motivo_cancelamento,
            :id_etapa_simplificada,
            :ativo
        )";

        $stmt = $pdo->prepare($sql);

        $stmt->bindParam(':numero_contrato', $numeroContrato);
        $stmt->bindParam(':valor_anual', $valorAnual);
        $stmt->bindParam(':valor_mensal', $valorMensal);
        $stmt->bindParam(':data_inicial_vigencia', $dataInicio);
        $stmt->bindParam(':data_final_vigencia', $dataFim);
        $stmt->bindParam(':ano', $ano);
        $stmt->bindParam(':sei', $sei);
        $stmt->bindParam(':prazo_contrato', $prazoContrato);
        $stmt->bindParam(':id_diretoria', $diretoria, PDO::PARAM_INT);
        $stmt->bindParam(':id_orgao', $orgao, PDO::PARAM_INT);
        $stmt->bindParam(':id_objetivo_proposta', $objetivo, PDO::PARAM_INT);
        $stmt->bindParam(':id_servico', $idServico, PDO::PARAM_INT);
        $stmt->bindParam(':id_descricao_contato', $descricaoContrato, PDO::PARAM_INT);
        $stmt->bindParam(':id_etapa_negocio', $etapaNegocio, PDO::PARAM_INT);
        $stmt->bindParam(':id_motivo_cancelamento', $motivoCancelamento, PDO::PARAM_INT);
        $stmt->bindParam(':id_etapa_simplificada', $etapaSimplificada, PDO::PARAM_INT);

        $ativo = 1;
        $stmt->bindParam(':ativo', $ativo, PDO::PARAM_INT);

        try {
            $stmt->execute();
            echo "✅ Contrato cadastrado com sucesso!";
        } catch (PDOException $e) {
            echo "❌ Erro ao salvar contrato: " . $e->getMessage();
        }
    }

    public function atualizar() {}

    // ===== Função privada para recarregar listas =====
    private function _carregarListas()
    {
        global $pdo;

        $diretorias = $pdo->query("SELECT * FROM diretorias WHERE ativo = 1")->fetchAll();
        $orgaos = $pdo->query("SELECT * FROM orgaos WHERE ativo = 1")->fetchAll();
        $objetivosProposta = $pdo->query("SELECT * FROM objetivos_proposta WHERE ativo = 1")->fetchAll();
        $servicos = $pdo->query("SELECT * FROM servicos WHERE ativo = 1")->fetchAll();
        $descricoesContrato = $pdo->query("SELECT * FROM descricoes_contrato WHERE ativo = 1")->fetchAll();
        $etapasNegocio = $pdo->query("SELECT * FROM etapas_negocio WHERE ativo = 1")->fetchAll();
        $motivosCancelamento = $pdo->query("SELECT * FROM motivos_cancelamento WHERE ativo = 1")->fetchAll();
        $etapasSimplificadas = $pdo->query("SELECT * FROM etapas_simplificadas WHERE ativo = 1")->fetchAll();

        return compact(
            'diretorias',
            'orgaos',
            'objetivosProposta',
            'servicos',
            'descricoesContrato',
            'etapasNegocio',
            'motivosCancelamento',
            'etapasSimplificadas'
        );
    }
}
