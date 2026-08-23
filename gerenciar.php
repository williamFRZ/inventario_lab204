<?php
require 'db.php';

$mensagem = '';

// Processa o formulário se algum dado for enviado via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // 1. Inserir Nova Categoria
        if (isset($_POST['add_categoria'])) {
            $stmt = $pdo->prepare("INSERT INTO categorias (nome) VALUES (:nome)");
            $stmt->execute([':nome' => $_POST['nome_categoria']]);
            $mensagem = "Categoria '{$_POST['nome_categoria']}' adicionada com sucesso!";
        } 
        
        // 2. Inserir Novo Armário
        elseif (isset($_POST['add_armario'])) {
            $stmt = $pdo->prepare("INSERT INTO armarios (nome, descricao) VALUES (:nome, :descricao)");
            $stmt->execute([
                ':nome' => $_POST['nome_armario'],
                ':descricao' => $_POST['descricao_armario']
            ]);
            $mensagem = "Armário '{$_POST['nome_armario']}' adicionado com sucesso!";
        } 
        
        // 3. Inserir Novo Item/Componente
        elseif (isset($_POST['add_item'])) {
            // Se o checkbox estiver marcado, retorna 1, senão 0
            $contagem_lote = isset($_POST['contagem_lote']) ? 1 : 0;
            
            $stmt = $pdo->prepare("INSERT INTO itens (nome, descricao, categoria_id, armario_id, quantidade, contagem_lote) 
                                   VALUES (:nome, :descricao, :categoria, :armario, :quantidade, :lote)");
            
            $stmt->execute([
                ':nome' => $_POST['nome_item'],
                ':descricao' => $_POST['descricao_item'],
                ':categoria' => $_POST['categoria_id'],
                ':armario' => $_POST['armario_id'],
                ':quantidade' => (int)$_POST['quantidade'],
                ':lote' => $contagem_lote
            ]);
            $mensagem = "Item '{$_POST['nome_item']}' cadastrado no inventário!";
        }
    } catch (PDOException $e) {
        $mensagem = "<span style='color:red;'>Erro ao salvar: " . $e->getMessage() . "</span>";
    }
}

// Busca Categorias e Armários para popular os "selects" do formulário de itens
$categorias = $pdo->query("SELECT * FROM categorias ORDER BY nome")->fetchAll(PDO::FETCH_ASSOC);
$armarios = $pdo->query("SELECT * FROM armarios ORDER BY nome")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar - Inventário Lab 204</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <header style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>Gerenciamento do Laboratório</h1>
            <p>Cadastre novos componentes, armários e categorias</p>
        </div>
        <a href="index.php"><button class="btn-voltar">Ver Inventário</button></a>
    </header>

    <?php if ($mensagem): ?>
        <div class="alerta"><?= $mensagem ?></div>
    <?php endif; ?>

    <div class="grid-forms">
        
        <!-- FORMULÁRIO DE ITENS (Ocupa a linha toda) -->
        <div class="card card-full">
            <h2>Adicionar Novo Componente ou Kit</h2>
            <form method="POST" action="gerenciar.php">
                <div class="grid-forms" style="gap: 15px;">
                    <div class="form-group">
                        <label>Nome do Item</label>
                        <input type="text" name="nome_item" placeholder="Ex: ESP32, Maleta EV3, Sensor Ultrassônico..." required>
                    </div>
                    
                    <div class="form-group">
                        <label>Quantidade Inicial</label>
                        <input type="number" name="quantidade" value="1" min="0" required>
                    </div>

                    <div class="form-group">
                        <label>Categoria</label>
                        <select name="categoria_id" required>
                            <option value="">Selecione uma categoria...</option>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nome']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Armário / Localização</label>
                        <select name="armario_id" required>
                            <option value="">Selecione um local...</option>
                            <?php foreach ($armarios as $arm): ?>
                                <option value="<?= $arm['id'] ?>"><?= htmlspecialchars($arm['nome']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Descrição (Opcional)</label>
                    <textarea name="descricao_item" placeholder="Detalhes técnicos, estado do equipamento..."></textarea>
                </div>

                <div class="form-group checkbox-group">
                    <input type="checkbox" name="contagem_lote" id="lote">
                    <label for="lote" style="margin:0; font-weight:normal;">Este item é contato em massa (Ex: resistores, jumpers, parafusos)</label>
                </div>

                <button type="submit" name="add_item" style="margin-top: 10px;">Cadastrar Item</button>
            </form>
        </div>

        <!-- FORMULÁRIO DE CATEGORIA -->
        <div class="card">
            <h2>Nova Categoria</h2>
            <form method="POST" action="gerenciar.php">
                <div class="form-group">
                    <label>Nome da Categoria</label>
                    <input type="text" name="nome_categoria" placeholder="Ex: Microcontroladores, Motores..." required>
                </div>
                <button type="submit" name="add_categoria">Salvar Categoria</button>
            </form>
        </div>

        <!-- FORMULÁRIO DE ARMÁRIO -->
        <div class="card">
            <h2>Novo Armário / Local</h2>
            <form method="POST" action="gerenciar.php">
                <div class="form-group">
                    <label>Nome do Armário</label>
                    <input type="text" name="nome_armario" placeholder="Ex: Armário A, Bancada Professor..." required>
                </div>
                <div class="form-group">
                    <label>Descrição (Opcional)</label>
                    <input type="text" name="descricao_armario" placeholder="Ex: Fica ao lado da porta">
                </div>
                <button type="submit" name="add_armario">Salvar Local</button>
            </form>
        </div>

    </div>
</div>

</body>
</html>