<?php
require 'db.php';

// Pega o ID do item que veio pela URL
$id = $_GET['id'] ?? null;

if ($id) {
    try {
        // Prepara e executa o comando para deletar o item do banco de dados
        $stmt = $pdo->prepare("DELETE FROM itens WHERE id = :id");
        $stmt->execute([':id' => $id]);
        
    } catch (PDOException $e) {
        // Se der algum erro (por exemplo, banco fora do ar), a tela para e avisa
        die("Erro ao tentar excluir o componente: " . $e->getMessage());
    }
}

// Depois de apagar (ou se alguém tentar acessar a página sem passar um ID), 
// redireciona automaticamente de volta para a tabela principal
header("Location: index.php");
exit;
?>