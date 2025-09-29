<?php
include("conexão.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $tipo = $_POST['tipo'];
    $nova_senha = $_POST['nova_senha'];

    if (empty($id) || empty($tipo) || empty($nova_senha)) {
        die("❌ Dados inválidos.");
    }

    $nova_senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);

    try {
        if ($tipo == 'cliente') {
            $stmt = $pdo->prepare("UPDATE clientes SET senha = ? WHERE id = ?");
        } elseif ($tipo == 'medico') {
            $stmt = $pdo->prepare("UPDATE medicos SET senha = ? WHERE id = ?");
        } else {
            die("❌ Tipo de usuário inválido.");
        }
        
        $stmt->execute([$nova_senha_hash, $id]);
        
        // Redireciona para a página de login com uma mensagem de sucesso
        header("Location: login.php?status=pass_changed");
        exit();

    } catch (PDOException $e) {
        die("❌ Erro ao atualizar a senha: " . $e->getMessage());
    }
} else {
    // Se não for POST, redireciona para a página inicial
    header("Location: index.html");
    exit();
}
?>