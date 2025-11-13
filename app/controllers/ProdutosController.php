<?php
require_once "app/models/Produtos.php";

class ProdutoController {
    
    public function index() {
        $produtos = Produto::listar();
        require "./app/views/produtos/listar.php";
    }

    public function criar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Produto::criar($_POST['nome'], $_POST['preco'], $_POST['categoria']);
            header("Location: index.php");
            exit;
        }
        require "./app/views/produtos/criar.php";
    }

    public function editar() {
        $id = $_GET['id'];
        $produto = Produto::buscar($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Produto::atualizar($id, $_POST['nome'], $_POST['preco'], $_POST['categoria']);
            header("Location: index.php");
            exit;
        }

        require "./app/views/produtos/editar.php";
    }

    public function excluir() {
        $id = $_GET['id'];
        Produto::excluir($id);
        header("Location: index.php");
    }
}
