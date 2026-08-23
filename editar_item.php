<?php
require 'db.php';
$id = $_GET['id'] ?? null;
$mensagem = '';

// Se não houver ID na URL, volta para a página inicial
if (!$id) {
    header("Location: index.php");
    exit;
}

// Processa o formulário quando o usuário clica em "Salvar Alterações"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $contagem_lote = isset($_POST['contagem_lote']) ? 1 : 0;
        
        $sql = "UPDATE itens SET 
                nome = :nome, descricao = :descricao, categoria_id = :categoria, 
                armario_id = :armario, quantidade = :quantidade, contagem_lote = :lote 
                WHERE id = :id";
                
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nome' => $_POST['nome_item'],
            ':descricao' => $_POST['descricao_item'],
            ':categoria' => $_POST['categoria_id'],
            ':armario' => $_POST['armario_id'],
            ':quantidade' => (int)$_POST['quantidade'],
            ':lote' => $contagem_lote,
            ':id' => $id
        ]);
        
        $mensagem = "Item atualizado com sucesso!";
    } catch (PDOException $e) {
        $mensagem = "<span style='color:red;'>Erro ao atualizar: " . $e->getMessage() . "</span>";
    }
}

// Busca os dados atuais do item no banco de dados para preencher o formulário
$stmt = $pdo->prepare("SELECT * FROM itens WHERE id = :id");
$stmt->execute([':id' => $id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    die("Item não encontrado no banco de dados.");
}

// Busca as listas de categorias e armários para os menus de seleção
$categorias = $pdo->query("SELECT * FROM categorias ORDER BY nome")->fetchAll(PDO::FETCH_ASSOC);
$armarios = $pdo->query("SELECT * FROM armarios ORDER BY nome")->fetchAll(PDO::FETCH_ASSOC);
?>

<?php 
// ==========================================
// CABEÇALHO (NAVBAR E CSS)
// ==========================================
include 'includes/header.php'; 
?>

<header style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1>Editar Componente</h1>
        <p>Atualizando: <?= htmlspecialchars($item['nome']) ?></p>
    </div>
    <a href="index.php"><button class="btn-voltar">Voltar ao Inventário</button></a>
</header>

<?php if ($mensagem): ?>
    <div class="alerta"><?= $mensagem ?></div>
<?php endif; ?>

<div class="card">
    <form method="POST">
        <div class="grid-forms" style="gap: 15px;">
            <div class="form-group">
                <label>Nome do Item</label>
                <input type="text" name="nome_item" value="<?= htmlspecialchars($item['nome']) ?>" required>
            </div>
            
            <div class="form-group">
                <label>Quantidade</label>
                <input type="number" name="quantidade" value="<?= $item['quantidade'] ?>" min="0" required>
            </div>
            
            <div class="form-group">
                <label>Categoria</label>
                <select name="categoria_id" required>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $item['categoria_id'] == $cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Armário / Localização</label>
                <select name="armario_id" required>
                    <?php foreach ($armarios as $arm): ?>
                        <option value="<?= $arm['id'] ?>" <?= $item['armario_id'] == $arm['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($arm['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        
        <div class="form-group">
            <label>Descrição (Opcional)</label>
            <textarea name="descricao_item"><?= htmlspecialchars($item['descricao']) ?></textarea>
        </div>
        
        <div class="form-group checkbox-group">
            <input type="checkbox" name="contagem_lote" id="lote" <?= $item['contagem_lote'] ? 'checked' : '' ?>>
            <label for="lote" style="margin:0; font-weight:normal;">Este item é contado em massa (Ex: resistores)</label>
        </div>
        
        <button type="submit" style="margin-top: 10px; background-color: #ffc107; color: black;">Salvar Alterações</button>
    </form>
</div>

<?php 
// ==========================================
// RODAPÉ FECHANDO O HTML
// ==========================================
include 'includes/footer.php'; 
?>