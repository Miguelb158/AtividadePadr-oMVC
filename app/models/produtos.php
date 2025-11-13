<?php
require_once "config/database.php";

class Produto {
    public static function listar() {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("SELECT * FROM produtos");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function criar($nome, $preco, $categoria) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO produtos (nome, preco, categoria) VALUES (?, ?, ?)");
        $stmt->execute([$nome, $preco, $categoria]);
    }

    public static function excluir($id) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("DELETE FROM produtos WHERE id = ?");
        $stmt->execute([$id]);
    }

    public static function buscar($id) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function atualizar($id, $nome, $preco, $categoria) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("UPDATE produtos SET nome=?, preco=?, categoria=? WHERE id=?");
        $stmt->execute([$nome, $preco, $categoria, $id]);
    }
}
