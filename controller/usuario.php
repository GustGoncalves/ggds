<?php
require_once __DIR__ . '/../banco/conexao.php';

class UsuarioController
{
    public static function cadastrar(string $nome, string $email, string $senha): bool
    {
        $pdo  = Conexao::getSistema();
        $hash = hash('sha512', $senha);

        $stmt = $pdo->prepare(
            'INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)'
        );
        return $stmt->execute([
            ':nome'  => $nome,
            ':email' => $email,
            ':senha' => $hash,
        ]);
    }

    public static function autenticar(string $email, string $senha): ?array
    {
        $pdo  = Conexao::getSistema();
        $hash = hash('sha512', $senha);

        $stmt = $pdo->prepare(
            'SELECT id, nome, email FROM usuarios WHERE email = :email AND senha = :senha LIMIT 1'
        );
        $stmt->execute([':email' => $email, ':senha' => $hash]);
        $u = $stmt->fetch();
        return $u ?: null;
    }

    public static function listar(): array
    {
        return Conexao::getSistema()
            ->query('SELECT id, nome, email FROM usuarios ORDER BY id')
            ->fetchAll();
    }
}