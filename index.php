<?php
// Atenção: O host deve ser o nome do serviço definido no docker-compose.yml ('db')
$host = 'db';
$db   = 'helpdesk_db';
$user = getenv('DB_USER');
$pass = getenv('DB_PASSWORD');

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro ao conectar no banco Docker: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['titulo'])) {
    $stmt = $pdo->prepare("INSERT INTO chamados (titulo, setor, prioridade) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['titulo'], $_POST['setor'], $_POST['prioridade']]);
    header("Location: index.php?sucesso=1");
    exit;
}

$chamados = $pdo->query("SELECT * FROM chamados ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>HelpDesk TI - Docker Environment</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; max-width: 820px; margin: 40px auto; padding: 20px; background: #f9fafb; }
        .card { background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); }
        input, select, button { padding: 10px; margin: 6px 0; width: 100%; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #0056b3; color: white; border: none; cursor: pointer; font-weight: bold; font-size: 15px; }
        button:hover { background: #004494; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: #fff; }
        th, td { border: 1px solid #e0e0e0; padding: 10px; text-align: left; }
        th { background: #0056b3; color: white; }
        .badge { background: #e3f2fd; color: #0d47a1; padding: 3px 8px; border-radius: 4px; font-size: 13px; }
    </style>
</head>
<body>
<div class="card">
    <h2>🖥️ HelpDesk TI <span class="badge">Rodando via Docker</span></h2>
    <p>Sistema de abertura de chamados técnicos utilizando PHP 8.2 + MySQL 8.0 em contêineres.</p>

    <?php if (isset($_GET['sucesso'])): ?>
        <p style="color: #155724; background: #d4edda; padding: 10px; border-radius: 4px;">
            ✅ Chamado técnico registrado com sucesso no banco MySQL do Docker!
        </p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="titulo" placeholder="Descreva o problema técnico (ex: Monitor não liga)" required>
        <input type="text" name="setor" placeholder="Local / Laboratório (ex: Lab 01 - ETEC)" required>
        <select name="prioridade">
            <option value="Baixa">Prioridade Baixa</option>
            <option value="Média">Prioridade Média</option>
            <option value="Alta">Prioridade Alta</option>
        </select>
        <button type="submit">Registrar Chamado</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Problema Relatado</th>
                <th>Setor</th>
                <th>Prioridade</th>
                <th>Data de Abertura</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($chamados as $c): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><?= htmlspecialchars($c['titulo']) ?></td>
                <td><?= htmlspecialchars($c['setor']) ?></td>
                <td><strong><?= htmlspecialchars($c['prioridade']) ?></strong></td>
                <td><?= $c['data_abertura'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
