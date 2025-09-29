<?php
include("conexão.php");
include("header.php");

$step = 1;
$feedback = ['message' => '', 'type' => ''];
$usuario = null;
$tipo = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Processamento do Passo 1: Validação de dados
    if (isset($_POST['identificador'])) {
        $identificador = $_POST['identificador'];
        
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

        if ($usuario) {
            $dados_validos = false;
            if ($tipo == 'cliente') {
                if ($usuario['nome_mae'] == $_POST['nome_mae'] && $usuario['data_nascimento'] == $_POST['data_nascimento']) {
                    $dados_validos = true;
                } else {
                    $feedback = ['message' => '❌ Dados de validação (nome da mãe ou data de nascimento) incorretos.', 'type' => 'error'];
                }
            } elseif ($tipo == 'medico') {
                $dados_validos = true; // Validação simplificada para médico
            }

            if ($dados_validos) {
                $step = 2; // Avança para o passo de criar nova senha
            }
        } else {
            $feedback = ['message' => '❌ Usuário não encontrado.', 'type' => 'error'];
        }
    }
}
?>

<div class="form-container">
    <h2>Recuperar Senha</h2>
    
    <?php if (!empty($feedback['message'])): ?>
        <div class="feedback-message <?php echo $feedback['type']; ?>"><?php echo $feedback['message']; ?></div>
    <?php endif; ?>

    <?php if ($step == 1): ?>
        <p>Preencha seus dados. Se for cliente, preencha também os dados da criança para validação.</p>
        <form action="esqueci_senha.php" method="POST">
            <label>CPF, CRO ou E-mail:</label>
            <input type="text" name="identificador" required>

            <label>Nome completo da Mãe (apenas para clientes):</label>
            <input type="text" name="nome_mae">

            <label>Data de Nascimento da Criança (apenas para clientes):</label>
            <input type="date" name="data_nascimento">

            <button type="submit">Validar Dados</button>
        </form>
    <?php elseif ($step == 2): ?>
        <p>✅ Validação concluída! Agora crie sua nova senha:</p>
        <form method="POST" action="salvar_nova_senha.php">
            <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">
            <input type="hidden" name="tipo" value="<?php echo $tipo; ?>">
            <label>Nova Senha:</label>
            <input type="password" name="nova_senha" required>
            <button type="submit">Salvar Nova Senha</button>
        </form>
    <?php endif; ?>
</div>

<?php include('footer.php'); ?>