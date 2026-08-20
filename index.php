<?php

require __DIR__ . '/db.php';

$pdo = get_db();
$errors = [];
$success = null;

$action = $_POST['action'] ?? null;

if ($action === 'create_agent') {
    $nome = trim($_POST['nome'] ?? '');
    $cpf = trim($_POST['cpf'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $endereco = trim($_POST['endereco'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $status = trim($_POST['status'] ?? 'Ativo');
    $dataCadastro = trim($_POST['data_cadastro'] ?? '');

    if ($nome === '' || $cpf === '' || $categoria === '' || $endereco === '' || $telefone === '' || $email === '' || $dataCadastro === '') {
        $errors[] = 'Preencha todos os campos obrigatórios do agente cultural.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO agentes (nome, cpf, categoria, endereco, telefone, email, status, data_cadastro)
             VALUES (:nome, :cpf, :categoria, :endereco, :telefone, :email, :status, :data_cadastro)'
        );
        $stmt->execute([
            'nome' => $nome,
            'cpf' => $cpf,
            'categoria' => $categoria,
            'endereco' => $endereco,
            'telefone' => $telefone,
            'email' => $email,
            'status' => $status === '' ? 'Ativo' : $status,
            'data_cadastro' => $dataCadastro,
        ]);
        $success = 'Agente cultural cadastrado com sucesso.';
    }
}

if ($action === 'create_movement') {
    $agenteId = (int)($_POST['agente_id'] ?? 0);
    $tipo = trim($_POST['tipo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $dataMovimentacao = trim($_POST['data_movimentacao'] ?? '');

    if ($agenteId === 0 || $tipo === '' || $descricao === '' || $dataMovimentacao === '') {
        $errors[] = 'Preencha todos os campos da movimentação.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO movimentacoes (agente_id, tipo, descricao, data_movimentacao)
             VALUES (:agente_id, :tipo, :descricao, :data_movimentacao)'
        );
        $stmt->execute([
            'agente_id' => $agenteId,
            'tipo' => $tipo,
            'descricao' => $descricao,
            'data_movimentacao' => $dataMovimentacao,
        ]);
        $success = 'Movimentação registrada com sucesso.';
    }
}

$agents = $pdo->query(
    'SELECT a.*, COUNT(m.id) AS total_movimentacoes, MAX(m.data_movimentacao) AS ultima_movimentacao
     FROM agentes a
     LEFT JOIN movimentacoes m ON m.agente_id = a.id
     GROUP BY a.id
     ORDER BY a.nome'
)->fetchAll();

$movements = $pdo->query(
    'SELECT m.*, a.nome AS agente_nome
     FROM movimentacoes m
     INNER JOIN agentes a ON a.id = m.agente_id
     ORDER BY m.data_movimentacao DESC
     LIMIT 20'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AECAPI - Sistema de Gestão Cultural de Pitanga</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>AECAPI - Sistema de Gestão Cultural de Pitanga</h1>
        <p>Cadastro e movimentação dos agentes culturais do município de Pitanga.</p>
    </header>
    <main>
        <section>
            <h2>Novo agente cultural</h2>
            <?php if ($success): ?>
                <div class="notice"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>
            <?php foreach ($errors as $error): ?>
                <div class="notice error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endforeach; ?>
            <form method="post">
                <input type="hidden" name="action" value="create_agent">
                <div class="grid-two">
                    <div>
                        <label for="nome">Nome completo</label>
                        <input id="nome" name="nome" required>
                    </div>
                    <div>
                        <label for="cpf">CPF</label>
                        <input id="cpf" name="cpf" placeholder="000.000.000-00" required>
                    </div>
                    <div>
                        <label for="categoria">Categoria artística</label>
                        <input id="categoria" name="categoria" required>
                    </div>
                    <div>
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="Ativo">Ativo</option>
                            <option value="Inativo">Inativo</option>
                            <option value="Em análise">Em análise</option>
                        </select>
                    </div>
                    <div>
                        <label for="telefone">Telefone</label>
                        <input id="telefone" name="telefone" required>
                    </div>
                    <div>
                        <label for="email">E-mail</label>
                        <input id="email" name="email" type="email" required>
                    </div>
                    <div>
                        <label for="data_cadastro">Data de cadastro</label>
                        <input id="data_cadastro" name="data_cadastro" type="date" required>
                    </div>
                    <div>
                        <label for="endereco">Endereço</label>
                        <input id="endereco" name="endereco" required>
                    </div>
                </div>
                <button type="submit">Cadastrar agente</button>
            </form>
        </section>

        <section>
            <h2>Registrar movimentação</h2>
            <form method="post">
                <input type="hidden" name="action" value="create_movement">
                <div class="grid-two">
                    <div>
                        <label for="agente_id">Agente cultural</label>
                        <select id="agente_id" name="agente_id" required>
                            <option value="">Selecione</option>
                            <?php foreach ($agents as $agent): ?>
                                <option value="<?php echo (int)$agent['id']; ?>">
                                    <?php echo htmlspecialchars($agent['nome'], ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="tipo">Tipo de movimentação</label>
                        <input id="tipo" name="tipo" placeholder="Ex: Edital, Monitoramento" required>
                    </div>
                    <div>
                        <label for="data_movimentacao">Data da movimentação</label>
                        <input id="data_movimentacao" name="data_movimentacao" type="date" required>
                    </div>
                </div>
                <div>
                    <label for="descricao">Descrição</label>
                    <textarea id="descricao" name="descricao" required></textarea>
                </div>
                <button type="submit">Registrar movimentação</button>
            </form>
        </section>

        <section>
            <h2>Agentes cadastrados</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Categoria</th>
                        <th>Status</th>
                        <th>Contato</th>
                        <th>Movimentações</th>
                        <th>Última movimentação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$agents): ?>
                        <tr>
                            <td colspan="6">Nenhum agente cadastrado.</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($agents as $agent): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($agent['nome'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($agent['categoria'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><span class="badge"><?php echo htmlspecialchars($agent['status'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                            <td>
                                <?php echo htmlspecialchars($agent['telefone'], ENT_QUOTES, 'UTF-8'); ?><br>
                                <?php echo htmlspecialchars($agent['email'], ENT_QUOTES, 'UTF-8'); ?>
                            </td>
                            <td><?php echo (int)$agent['total_movimentacoes']; ?></td>
                            <td><?php echo htmlspecialchars($agent['ultima_movimentacao'] ?? '---', ENT_QUOTES, 'UTF-8'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <section>
            <h2>Últimas movimentações</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Agente</th>
                        <th>Tipo</th>
                        <th>Descrição</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$movements): ?>
                        <tr>
                            <td colspan="4">Nenhuma movimentação registrada.</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($movements as $movement): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($movement['data_movimentacao'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($movement['agente_nome'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($movement['tipo'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($movement['descricao'], ENT_QUOTES, 'UTF-8'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
