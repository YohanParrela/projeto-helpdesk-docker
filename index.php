<?php

declare(strict_types=1);

function escapar(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

session_name('helpdesk_session');
ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$novoId = $_SESSION['novo_id'] ?? null;
unset($_SESSION['novo_id']);

$host = 'db';
try {
    $pdo = new PDO(
        sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $host, getenv('DB_NAME')),
        (string) getenv('DB_USER'),
        (string) getenv('DB_PASSWORD'),
        [PDO::ATTR_EMULATE_PREPARES => false],
    );
} catch (PDOException $excecao) {
    error_log('HelpDesk TI: falha na conexão com o MySQL (' . $excecao->getCode() . ')');
    http_response_code(503);
    exit('O banco de dados está indisponível. Tente novamente em instantes.');
}

$prioridades = ['Baixa' => 'baixa', 'Média' => 'media', 'Alta' => 'alta'];
$titulo = '';
$setor = '';
$prioridade = 'Média';
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], (string) filter_input(INPUT_POST, 'csrf'))) {
        http_response_code(403);
        exit('Recarregue a página e tente novamente.');
    }

    $titulo = trim((string) filter_input(INPUT_POST, 'titulo'));
    $setor = trim((string) filter_input(INPUT_POST, 'setor'));
    $prioridade = (string) filter_input(INPUT_POST, 'prioridade');

    if (!preg_match('/\A[^\r\n]{1,100}\z/u', $titulo)
        || !preg_match('/\A[^\r\n]{1,50}\z/u', $setor)
        || !isset($prioridades[$prioridade])) {
        http_response_code(422);
        $erro = 'Informe o problema, o setor e uma prioridade válida.';
    } else {
        $inserir = $pdo->prepare('INSERT INTO chamados (titulo, setor, prioridade) VALUES (?, ?, ?)');
        $inserir->execute([$titulo, $setor, $prioridade]);
        $_SESSION['novo_id'] = (int) $pdo->lastInsertId();
        header('Location: /', true, 303);
        exit;
    }
}

$chamados = $pdo->query("SELECT id, titulo, setor, prioridade,
    DATE_FORMAT(data_abertura, '%d/%m/%Y %H:%i') AS abertura
    FROM chamados ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HelpDesk TI</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <header class="topo">
        <div class="largura">
            <h1>HelpDesk TI</h1>
            <p>Abertura e acompanhamento de chamados técnicos</p>
        </div>
    </header>

    <main class="largura">
        <?php if ($novoId !== null): ?>
            <p class="aviso sucesso" role="status">Chamado #<?= $novoId ?> registrado com sucesso.</p>
        <?php endif; ?>

        <section class="cartao" aria-labelledby="titulo-novo">
            <h2 id="titulo-novo">Novo chamado</h2>
            <?php if ($erro !== ''): ?>
                <p class="aviso erro" role="alert"><?= escapar($erro) ?></p>
            <?php endif; ?>
            <form method="post" action="/">
                <input type="hidden" name="csrf" value="<?= escapar($_SESSION['csrf']) ?>">
                <label>Problema relatado
                    <input name="titulo" required maxlength="100" placeholder="Ex.: Monitor não liga" value="<?= escapar($titulo) ?>">
                </label>
                <label>Setor ou local
                    <input name="setor" required maxlength="50" placeholder="Ex.: Laboratório 01" value="<?= escapar($setor) ?>">
                </label>
                <label>Prioridade
                    <select name="prioridade" required>
                        <?php foreach (array_keys($prioridades) as $opcao): ?>
                            <option <?= $prioridade === $opcao ? 'selected' : '' ?>><?= escapar($opcao) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <button type="submit">Registrar chamado</button>
            </form>
        </section>

        <section class="cartao painel" aria-labelledby="titulo-lista">
            <h2 id="titulo-lista">Chamados registrados</h2>
            <?php if ($chamados === []): ?>
                <p class="vazio">Os novos chamados aparecem aqui.</p>
            <?php else: ?>
                <div class="tabela" role="region" aria-label="Tabela de chamados" tabindex="0">
                    <table>
                        <thead>
                            <tr><th scope="col">ID</th><th scope="col">Problema relatado</th><th scope="col">Setor</th><th scope="col">Prioridade</th><th scope="col">Abertura</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($chamados as $chamado): ?>
                                <tr class="<?= (int) $chamado['id'] === $novoId ? 'novo' : '' ?>">
                                    <td class="id">#<?= (int) $chamado['id'] ?></td>
                                    <td><?= escapar($chamado['titulo']) ?></td>
                                    <td><?= escapar($chamado['setor']) ?></td>
                                    <td><span class="prioridade <?= $prioridades[$chamado['prioridade']] ?>"><?= escapar($chamado['prioridade']) ?></span></td>
                                    <td class="data"><?= escapar($chamado['abertura']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
