<?php
// src/app/utils/AuditLogger.php
declare(strict_types=1);

/**
 * Classe responsável por centralizar o registro de ações de auditoria no sistema.
 *
 * Essa classe grava na tabela `tb_auditoria` toda ação importante feita por um usuário:
 * - Inclusão, alteração, exclusão, consultas, logins etc.
 *
 * Com isso:
 *  - O código de auditoria fica centralizado em um único lugar.
 *  - Não há repetição de INSERT nos controllers.
 *  - É mais fácil manter, testar e evoluir.
 */
class AuditLogger
{
    /**
     * Construtor da classe.
     * Recebe a conexão PDO que será usada para gravar no banco.
     */
    public function __construct(private PDO $pdo) {}

    /**
     * Método principal para registrar uma ação de auditoria.
     *
     * @param string $acao       Nome da ação (ex: "Inclusão", "Alteração", "Exclusão", "Consulta").
     * @param string $tabela     Nome da tabela impactada (ex: "tb_orgao", "tb_diretoria").
     * @param int    $idObjeto   ID do registro impactado (pode ser 0 se for só consulta).
     * @param string $detalhes   Texto opcional com informações adicionais (ex: sigla, nome, descrição).
     */
    public function log(string $acao, string $tabela, int $idObjeto = 0, string $detalhes = ''): void
    {
        try {
            // Pega o nome do usuário logado (se estiver em sessão)
            // ou usa 'sistema' como fallback (para rotinas automáticas).
            $usuario   = $_SESSION['usuario'] ?? 'sistema';

            // Pega o IP da máquina que fez a requisição.
            $ipUsuario = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

            // O campo "acao" na tabela tem tamanho máximo de 45 caracteres.
            // Aqui a gente monta a mensagem e corta se for maior que isso.
            $texto = $detalhes ? "{$acao} - {$detalhes}" : $acao;
            if (mb_strlen($texto) > 45) {
                $texto = mb_substr($texto, 0, 42) . '...';
            }

            // SQL para registrar no banco — CURDATE() e CURTIME() preenchem data e hora automaticamente.
            $sql = "INSERT INTO tb_auditoria
                        (usuario, TB_Objeto, idObjeto, acao, DT_Acao, HR_Acao, IP_Usuario)
                    VALUES
                        (:usuario, :tb, :id, :acao, CURDATE(), CURTIME(), :ip)";

            $stmt = $this->pdo->prepare($sql);

            // Executa a query com os valores reais
            $stmt->execute([
                ':usuario' => $usuario,
                ':tb'      => $tabela,
                ':id'      => $idObjeto,
                ':acao'    => $texto,
                ':ip'      => $ipUsuario,
            ]);
        } catch (Throwable $e) {
            /**
             * Se der erro (ex: conexão perdida, tabela bloqueada),
             * não derruba a aplicação — apenas registra no log do servidor.
             *
             * Isso é importante porque auditoria não deve impedir
             * a funcionalidade principal de continuar.
             */
            error_log('Falha ao auditar: '.$e->getMessage());
        }
    }
}
