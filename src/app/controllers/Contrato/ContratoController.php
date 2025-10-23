<?php

class ContratoController
{
   public function exibirPaginaPrincipal(): void
{
    global $pdo;

    $titulo = "Administrar Contrato";

    $sql = "
        SELECT 
            con.Id_contrato,
            dir.descricao AS diretoria,
            org.descricao AS orgao,
            obj.titulo AS objetivo,
            serv.Servico AS servico,
            des.titulo AS descricao_contrato,
            con.Numero_contrato,
            con.valor_mensal,
            con.valor_anual,
            con.prazo_contrato,
            con.SEI,
            DATE_FORMAT(con.DATA_INICIAL_VIGENCIA, '%d/%m/%Y') AS data_inicial_vigencia
            FROM tb_contrato AS con
            LEFT JOIN tb_diretoria AS dir ON dir.id_diretoria = con.id_diretoria
            LEFT JOIN tb_orgao AS org ON org.id_orgao = con.Id_orgao
            LEFT JOIN tb_objetivo_proposta AS obj ON obj.id_objetivo_proposta = con.Id_objetivo_proposta
            LEFT JOIN tb_servico AS serv ON serv.Id_servico = con.Id_servico
            LEFT JOIN tb_descricao_contrato AS des ON des.id_descricao_contrato = con.Id_descricao_contato
            WHERE con.Ativo = 'S'
            ORDER BY dir.descricao, org.descricao, des.titulo DESC
        ";

    $stmt = $pdo->query($sql);
    $contratos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    require __DIR__ . '/../../../public/front-end/Contrato/index.php';
}

public function realizarPesquisaContratos(): void
{
    global $pdo;

    $palavraChave = trim($_POST['palavraChave'] ?? '');
    $ano = trim($_POST['ano'] ?? '');

    $sql = "
        SELECT 
            con.Id_contrato,
            dir.descricao AS diretoria,
            org.descricao AS orgao,
            obj.titulo AS objetivo,
            serv.Servico AS servico,
            des.titulo AS descricao_contrato,
            con.Numero_contrato,
            con.valor_mensal,
            con.valor_anual,
            con.prazo_contrato,
            con.SEI,
            DATE_FORMAT(con.DATA_INICIAL_VIGENCIA, '%d/%m/%Y') AS data_inicial_vigencia
            FROM tb_contrato AS con
            LEFT JOIN tb_diretoria AS dir ON dir.id_diretoria = con.id_diretoria
            LEFT JOIN tb_orgao AS org ON org.id_orgao = con.Id_orgao
            LEFT JOIN tb_objetivo_proposta AS obj ON obj.id_objetivo_proposta = con.Id_objetivo_proposta
            LEFT JOIN tb_servico AS serv ON serv.Id_servico = con.Id_servico
            LEFT JOIN tb_descricao_contrato AS des ON des.id_descricao_contrato = con.Id_descricao_contato
            WHERE con.Ativo = 'S'
        ";

    $params = [];

    if (!empty($palavraChave)) {
        $sql .= "
            AND (
                dir.descricao LIKE :p1
                OR org.descricao LIKE :p2
                OR obj.titulo LIKE :p3
                OR serv.Servico LIKE :p4
                OR con.Numero_contrato LIKE :p5
                OR des.titulo LIKE :p6
                OR con.prazo_contrato LIKE :p7
                OR con.SEI LIKE :p8
            )
        ";

        for ($i = 1; $i <= 8; $i++) {
            $params[":p{$i}"] = '%' . $palavraChave . '%';
        }
    }

    if (!empty($ano)) {
        $sql .= " AND con.ANO = :ano ";
        $params[':ano'] = $ano;
    }

    $sql .= " ORDER BY dir.descricao, org.descricao, des.titulo DESC ";

    $stmt = $pdo->prepare($sql);

    foreach ($params as $chave => $valor) {
        $stmt->bindValue($chave, $valor);
    }

    $stmt->execute();
    $contratos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    require __DIR__ . '/../../../public/front-end/Contrato/index.php';
}

public function redirecionaAlterarContrato(): void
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
    $sql = "
        SELECT 
            con.Id_contrato,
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
        FROM tb_contrato AS con
        WHERE con.Id_contrato = :id AND con.Ativo = 'S'
        LIMIT 1
    ";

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
public function alterarContrato(): void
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
        echo "❌ ID do contrato não informado.";
        return;
    }

    $sql = "
        UPDATE tb_contrato SET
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
        WHERE Id_contrato = :id_contrato
    ";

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

        // 🔹 Log de auditoria
        $usuario = 'sistema'; // futuramente: $_SESSION['usuario']
        $ipUsuario = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $tbObjeto = 'tb_contrato';
        $acao = 'Alteração de contrato';

        $sqlAuditoria = "
            INSERT INTO tb_auditoria (usuario, TB_Objeto, idObjeto, acao, DT_Acao, HR_Acao, IP_Usuario)
            VALUES (:usuario, :tb_objeto, :id_objeto, :acao, CURDATE(), CURTIME(), :ip_usuario)
        ";
        $stmtAud = $pdo->prepare($sqlAuditoria);
        $stmtAud->execute([
            ':usuario' => $usuario,
            ':tb_objeto' => $tbObjeto,
            ':id_objeto' => $idContrato,
            ':acao' => $acao,
            ':ip_usuario' => $ipUsuario
        ]);

        header('Location: index.php?rota=contrato&sucesso=1');
        exit;
    } catch (PDOException $e) {
        echo "❌ Erro ao alterar contrato: " . $e->getMessage();
    }
}

public function exibirPaginaCadastro(): void
{
    global $pdo;

    $titulo = "Tela de Cadastro";

    // 🔹 Carrega listas para selects (diretorias, órgãos, serviços etc)
    extract($this->_carregarListas());

    require __DIR__ . '/../../../public/front-end/Contrato/cadastro.php';
}

public function salvar(): void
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

    // 🔹 Validação de campos obrigatórios
    if (
        !$diretoria || !$orgao || !$objetivo || !$descricaoContrato ||
        !$prazoContrato || !$etapaNegocio
    ) {
        $erro = "Preencha todos os campos obrigatórios.";
        $this->exibirPaginaCadastro($erro);
        return;
    }

    // 🔹 Verifica se o serviço existe
    $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM tb_servico WHERE Id_servico = ?");
    $stmtCheck->execute([$idServico]);
    if (!$stmtCheck->fetchColumn()) {
        $erro = "O serviço selecionado não existe. Escolha um válido.";
        $this->exibirPaginaCadastro($erro);
        return;
    }

    // 🔹 Inserção do novo contrato
    $sql = "
        INSERT INTO tb_contrato (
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
            'S'
        )
    ";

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

    try {
        $stmt->execute();

        // 🔹 Log de auditoria
        $idNovo = $pdo->lastInsertId();
        $usuario = 'sistema'; // futuramente: $_SESSION['usuario']
        $ipUsuario = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

        $sqlAuditoria = "
            INSERT INTO tb_auditoria (usuario, TB_Objeto, idObjeto, acao, DT_Acao, HR_Acao, IP_Usuario)
            VALUES (:usuario, 'tb_contrato', :id_objeto, 'Criação de contrato', CURDATE(), CURTIME(), :ip_usuario)
        ";
        $stmtAud = $pdo->prepare($sqlAuditoria);
        $stmtAud->execute([
            ':usuario' => $usuario,
            ':id_objeto' => $idNovo,
            ':ip_usuario' => $ipUsuario
        ]);

        header('Location: index.php?rota=contrato&sucesso=1');
        exit;
    } catch (PDOException $e) {
        echo "❌ Erro ao salvar contrato: " . $e->getMessage();
    }
}

private function _carregarListas()
{
    global $pdo;

    // Diretoria
    $diretorias = $pdo->query("
        SELECT id_diretoria AS id, descricao AS nome_diretoria
        FROM tb_diretoria
        WHERE ativo = 'S'
    ")->fetchAll();

    // Órgão
    $orgaos = $pdo->query("
        SELECT id_orgao AS id, descricao AS nome_orgao
        FROM tb_orgao
        WHERE ativo = 1
    ")->fetchAll();

    // Objetivo da Proposta
    $objetivosProposta = $pdo->query("
        SELECT id_objetivo_proposta AS id, descricao
        FROM tb_objetivo_proposta
        WHERE ativo = 1
    ")->fetchAll();

    // Serviço
    $servicos = $pdo->query("
        SELECT Id_servico AS id, Servico AS nome_servico
        FROM tb_servico
        WHERE Ativo = 'S'
    ")->fetchAll();

    // Descrição do Contrato
    $descricoesContrato = $pdo->query("
        SELECT id_descricao_contrato AS id, titulo
        FROM tb_descricao_contrato
        WHERE ativo = 1
    ")->fetchAll();

    // Etapa do Negócio
    $etapasNegocio = $pdo->query("
        SELECT id_etapa_negocio AS id, nome_etapa
        FROM tb_etapa_negocio
        WHERE ativo = 1
    ")->fetchAll();

    // Motivo do Cancelamento
    $motivosCancelamento = $pdo->query("
        SELECT Id_motivo_cancelamento AS id, Motive_cancelamento AS motivo
        FROM tb_motivo_cancelamento
        WHERE Ativo = 'S'
    ")->fetchAll();

    // Etapa Simplificada
    $etapasSimplificadas = $pdo->query("
        SELECT Id_etapa_simplificada AS id, Etapa_simplificada AS nome_etapa
        FROM tb_etapa_simplificada
        WHERE Ativo = 'S'
    ")->fetchAll();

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