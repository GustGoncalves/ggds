<?php
session_start();
require_once __DIR__ . '/controller/usuario.php';
require_once __DIR__ . '/controller/produto.php';

function exigirLogin(): void
{
    if (empty($_SESSION['usuario'])) {
        header('Location: index.php?acao=login');
        exit;
    }
}

$acao = $_GET['acao'] ?? $_POST['acao'] ?? 'login';

switch ($acao) {

    case 'login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $senha = $_POST['senha'] ?? '';

            $usuario = UsuarioController::autenticar($email, $senha);
            if ($usuario) {
                $_SESSION['usuario'] = $usuario;
                header('Location: index.php?acao=home');
                exit;
            }
            $erro = 'Email ou senha inválidos.';
        }
        require __DIR__ . '/view/login.php';
        break;

    case 'logout':
        session_destroy();
        header('Location: index.php?acao=login');
        exit;

    case 'cadastro_usuario':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome  = trim($_POST['nome'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $senha = $_POST['senha'] ?? '';

            if ($nome === '' || $email === '' || $senha === '') {
                $erro = 'Preencha todos os campos.';
            } else {
                try {
                    UsuarioController::cadastrar($nome, $email, $senha);
                    header('Location: index.php?acao=login&cadastro=ok');
                    exit;
                } catch (PDOException $e) {
                    $erro = 'Não foi possível cadastrar (email já existe?).';
                }
            }
        }
        require __DIR__ . '/view/cadastro_usuario.php';
        break;

    case 'home':
        exigirLogin();
        require __DIR__ . '/view/home.php';
        break;

    case 'cadastro_produto':
        exigirLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            ProdutoController::cadastrar(
                trim($_POST['nome'] ?? ''),
                (float) str_replace(',', '.', $_POST['preco'] ?? '0'),
                (int) ($_POST['quantidade'] ?? 0),
                trim($_POST['descricao'] ?? '')
            );
            $sucesso = 'Produto cadastrado com sucesso!';
        }
        require __DIR__ . '/view/cadastro_produto.php';
        break;

    case 'listar_produto':
        exigirLogin();
        $produtos = ProdutoController::listar();
        require __DIR__ . '/view/listar_produto.php';
        break;

    case 'deletar_produto':
        exigirLogin();
        $id = (int) ($_GET['id'] ?? 0);
        if ($id > 0) {
            ProdutoController::deletar($id);
        }
        header('Location: index.php?acao=listar_produto');
        exit;

    case 'listar_usuario':
        exigirLogin();
        $usuarios = UsuarioController::listar();
        require __DIR__ . '/view/listar_usuario.php';
        break;

    default:
        header('Location: index.php?acao=login');
        exit;
}