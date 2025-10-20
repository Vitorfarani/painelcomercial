<?php

class ContratoController
{
    public function exibirPaginaPrincipal($contratos = null)
    {

        global $pdo;

        $titulo = "Administrar Contrato";

        $sql = "SELECT 
                con.id_contrato,
                dir.nome_diretoria,
                org.nome_orgao,
                obj.descricao,
                serv.id,
                con.Numero_contrato,
                des.titulo,
                con.valor_mensal,
                con.valor_anual,
                con.prazo_contrato,
                con.sei,
                DATE_FORMAT(con.DATA_INICIAL_VIGENCIA, '%d/%m/%Y') AS data_inicial_vigencia
                FROM desenvolvimento.contrato AS con
                LEFT JOIN desenvolvimento.diretorias AS dir ON dir.id = con.Id_diretoria
                LEFT JOIN desenvolvimento.orgaos AS org ON org.id = con.Id_orgao
                LEFT JOIN desenvolvimento.objetivos_proposta AS obj ON obj.id = con.Id_objetivo_proposta 
                LEFT JOIN desenvolvimento.servicos AS serv ON serv.id = con.Id_servico 
                LEFT JOIN desenvolvimento.descricoes_contrato AS des ON des.id = con.id_descricao_contato
                WHERE con.ativo = 1
                ORDER BY nome_diretoria, nome_orgao, titulo DESC ";

        $stmt = $pdo->query($sql);
        $contratos = $stmt->fetchAll();

        require __DIR__ . '/../../../public/front-end/Contrato/index.php';
    }


    public function realizarPesquisaContratos()
    {
        global $pdo;

        $palavraChave = $_POST['palavraChave'] ?? '';
        $ano = $_POST['ano'] ?? '';

        $sql = "
        SELECT 
            con.id_contrato,
            dir.nome_diretoria,
            org.nome_orgao,
            obj.descricao,
            serv.id AS id_servico,
            con.Numero_contrato,
            des.titulo,
            con.valor_mensal,
            con.valor_anual,
            con.prazo_contrato,
            con.sei,
            DATE_FORMAT(con.DATA_INICIAL_VIGENCIA, '%d/%m/%Y') AS data_inicial_vigencia
        FROM desenvolvimento.contrato AS con
        LEFT JOIN desenvolvimento.diretorias AS dir ON dir.id = con.Id_diretoria
        LEFT JOIN desenvolvimento.orgaos AS org ON org.id = con.Id_orgao
        LEFT JOIN desenvolvimento.objetivos_proposta AS obj ON obj.id = con.Id_objetivo_proposta 
        LEFT JOIN desenvolvimento.servicos AS serv ON serv.id = con.Id_servico 
        LEFT JOIN desenvolvimento.descricoes_contrato AS des ON des.id = con.id_descricao_contato
        WHERE con.ativo = 1
    ";

        $params = [];

        if (!empty($palavraChave)) {
            $sql .= "
            AND (
                dir.nome_diretoria LIKE :p1
                OR org.nome_orgao LIKE :p2
                OR obj.descricao LIKE :p3
                OR serv.id LIKE :p4
                OR con.numero_contrato LIKE :p5
                OR des.titulo LIKE :p6
                OR con.prazo_contrato LIKE :p7
                OR con.sei LIKE :p8
            )
        ";
            for ($i = 1; $i <= 8; $i++) {
                $params[":p{$i}"] = '%' . $palavraChave . '%';
            }
        }

        if (!empty($ano)) {
            $sql .= " AND DATE(con.data_inicial_vigencia) = :ano ";
            $params[':ano'] = $ano;
        }

        $sql .= " ORDER BY nome_diretoria, nome_orgao, titulo DESC ";

        $stmt = $pdo->prepare($sql);

        foreach ($params as $chave => $valor) {
            $stmt->bindValue($chave, $valor, PDO::PARAM_STR);
        }

        $stmt->execute();
        $contratos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../../../public/front-end/Contrato/index.php';
    }


    public function redirecionaSalvarContrato()
    {
        $this->exibirPaginaCadastro();
    }


    public function redirecionaAlterarContrato()
    {
        $this->exibirPaginaAlterar();
    }


   public function exibirPaginaAlterar()
{
    global $pdo;

    $titulo = "Alterar Contrato";

    // 🔹 Pega o ID do contrato pela URL
    $idContrato = $_GET['id'] ?? null;

    if (!$idContrato) {
        echo "❌ ID do contrato não informado.";
        return;
    }

    // 🔹 Busca o contrato específico com todos os relacionamentos
    $sql = "SELECT 
                con.id_contrato,
                con.Numero_contrato AS numeroContrato,
                con.valor_anual AS valorAnual,
                con.valor_mensal AS valorMensal,
                con.DATA_INICIAL_VIGENCIA AS dataInicio,
                con.DATA_FINAL_VIGENCIA AS dataFim,
                con.ANO AS ano,
                con.SEI AS sei,
                con.prazo_contrato AS prazoContrato,
                con.Id_diretoria AS diretoria,
                con.Id_orgao AS orgao,
                con.Id_objetivo_proposta AS objetivo,
                con.Id_servico AS idServico,
                con.Id_descricao_contato AS descricaoContrato,
                con.Id_etapa_negocio AS etapaNegocio,
                con.Id_motivo_cancelamento AS motivoCancelamento,
                con.Id_etapa_simplificada AS etapaSimplificada
            FROM desenvolvimento.contrato AS con
            WHERE con.id_contrato = :id AND con.ativo = 1
            LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $idContrato, PDO::PARAM_INT);
    $stmt->execute();
    $dadosContrato = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$dadosContrato) {
        echo "❌ Contrato não encontrado.";
        return;
    }

    // 🔹 Carrega todas as listas (diretorias, órgãos, objetivos, etc.)
    extract($this->_carregarListas());

    // 🔹 Inclui a view, passando também o contrato encontrado
    require __DIR__ . '/../../../public/front-end/Contrato/alterar.php';
}


    /* 
    =====================================================
    🚀 INÍCIO DA NOVA IMPLEMENTAÇÃO DO MÉTODO alterarContrato()
    =====================================================
    */
    public function alterarContrato()
    {
        global $pdo;

        $idContrato = $_POST['idContrato'] ?? null;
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

        if (!$idContrato) {
            echo "✅ Contrato alterado com sucesso:";
            return;
        }

        $sql = "UPDATE contrato SET
            Numero_contrato = :numero_contrato,
            valor_anual = :valor_anual,
            valor_mensal = :valor_mensal,
            DATA_INICIAL_VIGENCIA = :data_inicial_vigencia,
            DATA_FINAL_VIGENCIA = :data_final_vigencia,
            ANO = :ano,
            SEI = :sei,
            prazo_contrato = :prazo_contrato,
            Id_diretoria = :id_diretoria,
            Id_orgao = :id_orgao,
            Id_objetivo_proposta = :id_objetivo_proposta,
            Id_servico = :id_servico,
            Id_descricao_contato = :id_descricao_contato,
            Id_etapa_negocio = :id_etapa_negocio,
            Id_motivo_cancelamento = :id_motivo_cancelamento,
            Id_etapa_simplificada = :id_etapa_simplificada
        WHERE id_contrato = :id_contrato";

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
        $stmt->bindParam(':id_contrato', $idContrato, PDO::PARAM_INT);

        try {
            $stmt->execute();
            header('Location: index.php?rota=alterarContrato&sucesso=1');
            exit;
        } catch (PDOException $e) {
            echo "❌ Erro ao alterar contrato: " . $e->getMessage();
        }
    }
    /* 
    =====================================================
    🚀 FIM DA NOVA IMPLEMENTAÇÃO DO MÉTODO alterarContrato()
    =====================================================
    */


    public function exibirPaginaCadastro()
    {
        global $pdo;

         $titulo = "Tela de Cadastro";
         extract($this->_carregarListas());

        require __DIR__ . '/../../../public/front-end/Contrato/cadastro.php';
    }

    public function salvar()
    {
        global $pdo;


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


        if (!$diretoria || !$orgao || !$objetivo || !$descricaoContrato || !$prazoContrato || !$etapaNegocio) {
            $erro = "Preencha os campos obrigatórios.";
            $this->exibirPaginaCadastro($erro);
            return;
        }


        if ($idServico === null) {
            $erro = "Selecione um serviço válido antes de salvar o contrato.";
            $this->exibirPaginaCadastro($erro);
            return;
        }


        $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM servicos WHERE id = ?");
        $stmtCheck->execute([$idServico]);
        if (!$stmtCheck->fetchColumn()) {
            $erro = "O serviço selecionado não existe. Por favor, escolha um válido.";
            $this->exibirPaginaCadastro($erro);
            return;
        }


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
            header('Location: index.php?rota=salvarContrato&sucesso=1');
            exit;
        } catch (PDOException $e) {
            echo "❌ Erro ao salvar contrato: " . $e->getMessage();
        }
    }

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
