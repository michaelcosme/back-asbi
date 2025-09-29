<?php
include("conexão.php");
include("header.php"); // Inclui o cabeçalho e inicia a sessão

// Se o usuário já estiver logado, redireciona para o painel
if (isset($_SESSION['id'])) {
    $dashboard_link = ($_SESSION['tipo'] == 'medico') ? 'painel_medico.php' : 'painel_cliente.php';
    header("Location: " . $dashboard_link);
    exit();
}

$feedback = ['message' => '', 'type' => ''];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $identificador = $_POST['identificador'];
    $senha = $_POST['senha'];
    $usuario = null;
    $tipo = null;

    try {
        $stmt_medico = $pdo->prepare("SELECT * FROM medicos WHERE cro = ? OR email = ?");
        $stmt_medico->execute([$identificador, $identificador]);
        $usuario = $stmt_medico->fetch(PDO::FETCH_ASSOC);
        if ($usuario) $tipo = 'medico';
        else {
            $stmt_cliente = $pdo->prepare("SELECT * FROM clientes WHERE cpf = ? OR email = ?");
            $stmt_cliente->execute([$identificador, $identificador]);
            $usuario = $stmt_cliente->fetch(PDO::FETCH_ASSOC);
            if ($usuario) $tipo = 'cliente';
        }
    } catch (PDOException $e) {
        $feedback = ['message' => "❌ Erro na consulta: " . $e->getMessage(), 'type' => 'error'];
    }

    if ($usuario && !$feedback['message']) {
        if (password_verify($senha, $usuario['senha'])) {
            $_SESSION['id'] = $usuario['id'];
            $_SESSION['nome'] = ($tipo == "medico") ? $usuario['nome'] : $usuario['nome_responsavel'];
            $_SESSION['tipo'] = $tipo;

            if ($tipo == 'medico') header("Location: painel_medico.php");
            else header("Location: painel_cliente.php");
            exit();
        } else {
            $feedback = ['message' => '❌ Senha incorreta.', 'type' => 'error'];
        }
    } elseif (!$feedback['message']) {
        $feedback = ['message' => '❌ Usuário não encontrado.', 'type' => 'error'];
    }
} else {
    // Verifica mensagens de status via GET (de outras páginas)
    if (isset($_GET['status'])) {
        if ($_GET['status'] == 'registered') {
            $feedback = ['message' => '✅ Cadastro realizado com sucesso! Faça o login.', 'type' => 'success'];
        }
        if ($_GET['status'] == 'pass_changed') {
            $feedback = ['message' => '✅ Senha alterada com sucesso! Faça o login.', 'type' => 'success'];
        }
    }
}
?>

<div class="form-container">
    <h2>Login</h2>

    <?php if (!empty($feedback['message'])): ?>
        <div class="feedback-message <?php echo $feedback['type']; ?>">
            <?php echo $feedback['message']; ?>
        </div>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <label for="identificador">CPF, CRO ou E-mail:</label>
        <input type="text" id="identificador" name="identificador" required>

        <label for="senha">Senha:</label>
        <input type="password" id="senha" name="senha" required>

        <button type="submit">Entrar</button>
    </form>

    <div class="form-links">
        <a href="esqueci_senha.php">Esqueci minha Senha</a>
        <hr style="margin: 20px 0;">
        <p>Ainda não tem conta?</p>
        <a href="cadastro_cliente.php" class="link-button">Cadastrar como Cliente</a>
        <a href="cadastro_medico.php" class="link-button">Cadastrar como Voluntário</a>
    </div>
</div>

<?php include('footer.php'); ?>