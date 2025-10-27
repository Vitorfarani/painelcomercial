<?php
// seed_inicial.php (coloque na raiz do projeto)
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/config/database.php'; // usa o $pdo do seu projeto

try {
    // 1) Perfis padrão
    $pdo->exec(<<<'SQL'
INSERT INTO tb_perfis (Nome_perfil, Ativo)
SELECT 'Administrador', 'S'
WHERE NOT EXISTS (SELECT 1 FROM tb_perfis WHERE Nome_perfil = 'Administrador');
SQL);

    $pdo->exec(<<<'SQL'
INSERT INTO tb_perfis (Nome_perfil, Ativo)
SELECT 'Consultor', 'S'
WHERE NOT EXISTS (SELECT 1 FROM tb_perfis WHERE Nome_perfil = 'Consultor');
SQL);

    // 2) Usuário admin inicial, se não existir
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM tb_usuarios WHERE Email = :email");
    $stmt->execute([':email' => 'admin@teste.com']);

    if ((int)$stmt->fetchColumn() === 0) {
        // Atenção: NOWDOC para não interpolar o hash ($2y$10$...)
        $pdo->exec(<<<'SQL'
INSERT INTO tb_usuarios (Nome_usuario, Email, Senha, Id_perfil, Ativo)
VALUES (
    'Admin Inicial',
    'admin@teste.com',
    '$2y$10$u6Jp8SrjycNVxxdXPX0IGutDp4HprOgOtfcyyGQ7KpWJj3PMj8f1q', -- senha: 123456
    (SELECT Id_perfil FROM tb_perfis WHERE Nome_perfil = 'Administrador' LIMIT 1),
    'S'
);
SQL);
        echo "Usuário admin criado com sucesso!\n";
    } else {
        echo "Usuário admin já existe.\n";
    }

    echo "Seed concluído.\n";
} catch (Throwable $e) {
    echo "Erro no seed: " . $e->getMessage() . "\n";
}
