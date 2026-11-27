
<?php
declare(strict_types=1);

session_start();

// Verifica a permissao do usuario
function verificarPermissao(string $perfilMinimo): void {
    $niveis = ['OPERADOR' => 1, 'ADMIN' => 2];

    $perfil = $_SESSION['perfil'] ?? '';

    if (!isset($niveis[$perfil]) || $niveis[$perfil] < $niveis[$perfilMinimo]) {
        http_response_code(403);
        echo "<h2>Permissao negada!</h2>";
        echo "<p>Voce nao pode acessar esta pagina.</p>";
        exit;
    }
}

// Exemplo de acesso restrito
verificarPermissao('ADMIN');

echo "Acesso permitido! Bem-vindo ao painel administrativo.";
