
<?php
declare(strict_types=1);

// Recebe a senha
$senha = readline("Digite uma senha: ");

// Gera o hash
$hash = password_hash($senha, PASSWORD_ARGON2ID);

// Separa as partes do hash
$partes = explode('$', $hash);

echo "\nAlgoritmo: " . $partes[1];
echo "\nVersao: " . $partes[2];

echo "\nCusto: " . $partes[3];

echo "\nSalt codificado: " . $partes[4];
echo "\nHash final: " . $partes[5];
echo "\nHash completo: " . $hash . "\n";
