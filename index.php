<?php
require 'db.php';

// Função para formatar a quantidade com as classes CSS
function formatarQuantidade($quantidade, $isLote) {
    if (!$isLote) {
        return "<span class='badge badge-exato'>" . $quantidade . " un</span>"; 
    }
    
    if ($quantidade <= 10) {
        return "<span class='badge badge-pouco'>Pouco (≤ 10)</span>";
    } elseif ($quantidade <= 50) {
        return "<span class='badge badge-medio'>Médio (Aprox. $quantidade)</span>";
    } else {
        return "<span class='badge badge-muito'>Muito (+50)</span>";
    }
}

// Filtros vindos da URL
$busca = $_GET['busca'] ?? '';
$armario_id = $_GET['armario_id'] ?? '';

// Busca os armários para popular o select de filtro
$sqlArmarios = "SELECT id, nome FROM armarios";
$stmtArmarios = $pdo->query($sqlArmarios);
$listaArmarios = $stmtArmarios->fetchAll(PDO::FETCH_ASSOC);

// Monta a query principal da tabela
$sql = "SELECT i.id, i.nome, i.quantidade, i.contagem_lote, a.nome as armario, c.nome as categoria 
        FROM itens i
        LEFT JOIN armarios a ON i.armario_id = a.id
        LEFT JOIN categorias c ON i.categoria_id = c.id
        WHERE 1=1";

$parametros = [];

if (!empty($busca)) {
    $sql .= " AND i.nome LIKE :busca";
    $parametros[':busca'] = "%$busca%";
}

if (!empty($armario_id)) {
    $sql .= " AND i.armario_id = :armario";
    $parametros[':armario'] = $armario_id;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($parametros);
$resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php 
// ==========================================
// AQUI ENTRA O HEADER COM A NAVBAR E O CSS
// ==========================================
include 'includes/header.php'; 
?>

<header>
    <h1>Inventário Lab 204</h1>
    <p>Controle de Componentes, Kits EV3 e Ferramentas</p>
</header>

<form method="GET" action="index.php" class="filtros">
    <input type="text" name="busca" placeholder="Ex: ESP32, Sensor Ultrassônico, Maleta EV3..." value="<?= htmlspecialchars($busca) ?>">
    
    <select name="armario_id">
        <option value="">Todos os Armários</option>
        <?php foreach($listaArmarios as $arm): ?>
            <option value="<?= $arm['id'] ?>" <?= $armario_id == $arm['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($arm['nome']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    
    <button type="submit">Buscar</button>
</form>

<div class="tabela-container">
    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Categoria</th>
                <th>Localização</th>
                <th>Quantidade</th>
                <th style="width: 180px; text-align: center;">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($resultados) > 0): ?>
                <?php foreach ($resultados as $item): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($item['nome']) ?></strong></td>
                        <td><?= htmlspecialchars($item['categoria'] ?? 'Sem categoria') ?></td>
                        <td><?= htmlspecialchars($item['armario'] ?? 'Não definido') ?></td>
                        <td><?= formatarQuantidade($item['quantidade'], $item['contagem_lote']) ?></td>
                        
                        <!-- Coluna de Ações centralizada -->
                        <td style="text-align: center;">
                            <a href="editar_item.php?id=<?= $item['id'] ?>" class="btn-acao btn-editar">✏️ Editar</a>
                            <a href="deletar_item.php?id=<?= $item['id'] ?>" class="btn-acao btn-deletar" onclick="return confirm('Tem certeza que deseja apagar o item <?= htmlspecialchars($item['nome']) ?>?');">🗑️ Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center; padding: 30px; color: #6c757d;">
                        Nenhum componente encontrado no laboratório.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php 
// ==========================================
// AQUI ENTRA O FOOTER FECHANDO O HTML
// ==========================================
include 'includes/footer.php'; 
?>