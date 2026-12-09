<?php
require_once __DIR__ . '/../banco/conexao.php';

class ProdutoController
{
    public static function cadastrar(string $nome, float $preco, int $quantidade, string $descricao): bool
    {
        $stmt = Conexao::getAplicacao()->prepare(
            'INSERT INTO produtos (nome, preco, quantidade, descricao)
             VALUES (:nome, :preco, :quantidade, :descricao)'
        );
        return $stmt->execute([
            ':nome'       => $nome,
            ':preco'      => $preco,
            ':quantidade' => $quantidade,
            ':descricao'  => $descricao,
        ]);
    }

    public static function listar(): array
    {
        return Conexao::getAplicacao()
            ->query('SELECT * FROM produtos ORDER BY id')
            ->fetchAll();
    }

    public static function deletar(int $id): bool
    {
        $stmt = Conexao::getAplicacao()->prepare('DELETE FROM produtos WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    public static function buscar(int $id): ?array
    {
        $stmt = Conexao::getAplicacao()->prepare('SELECT * FROM produtos WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $p = $stmt->fetch();
        return $p ?: null;
    }
}