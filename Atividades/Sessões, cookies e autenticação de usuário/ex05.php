
<?php
declare(strict_types=1);

session_start();

// Conexao com o banco
$pdo = new PDO(
    "pgsql:host=localhost;port=5432;dbname=sistema_usuarios",
    "postgres",
    "SUA_SENHA"
);

// Registra uma tentativa
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    $sql = "SELECT senha FROM usuarios WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    $sucesso = $usuario && password_verify($senha, $usuario['senha']);

    $sql = "INSERT INTO auditoria_logins
    (email, ip, user_agent, sucesso) VALUES (?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $email,
        $_SERVER['REMOTE_ADDR'],
        $_SERVER['HTTP_USER_AGENT'] ?? '',
        $sucesso
    ]);

    if ($sucesso) {
        session_regenerate_id(true);
        $_SESSION['email'] = $email;
        $_SESSION['perfil'] = 'OPERADOR';
        echo "Login realizado!";
    } else {
        echo "Email ou senha incorretos!";
    }
}

// Painel do administrador
if (($_SESSION['perfil'] ?? '') === 'ADMIN') {
    $sql = "SELECT * FROM auditoria_logins
    ORDER BY data_hora DESC LIMIT 20";

    $registros = $pdo->query($sql);

    foreach ($registros as $registro) {
        echo "Email: " . htmlspecialchars($registro['email']);
        echo " | IP: " . htmlspecialchars($registro['ip']);
        echo " | Sucesso: " . ($registro['sucesso'] ? 'Sim' : 'Nao');
        echo "<br>";
    }
}
?>

<form method="POST">
    <input type="email" name="email" placeholder="Email">
    <input type="password" name="senha" placeholder="Senha">
    <button type="submit">Entrar</button>
</form>