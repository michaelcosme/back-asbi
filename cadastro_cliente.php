<?php
include("conexão.php");
include("header.php");
$feedback = ['message' => '', 'type' => ''];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome_responsavel = trim($_POST['nome_responsavel']);
    $cpf = trim($_POST['cpf']);
    $telefone = trim($_POST['telefone']);
    $email = trim($_POST['email']);
    $cep = trim($_POST['cep']);
    $rua = trim($_POST['rua']);
    $numero = trim($_POST['numero']);
    $bairro = trim($_POST['bairro']);
    $cidade = trim($_POST['cidade']);
    $estado = trim($_POST['estado']);
    $senha = $_POST['senha'];
    $nome_crianca = trim($_POST['nome_crianca']);
    $data_nascimento = $_POST['data_nascimento'];
    $nome_mae = trim($_POST['nome_mae']);
    $sexo = $_POST['sexo'];
    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO clientes (nome_responsavel, cpf, telefone, email, cep, rua, numero, bairro, cidade, estado, senha, nome_crianca, data_nascimento, nome_mae, sexo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nome_responsavel, $cpf, $telefone, $email, $cep, $rua, $numero, $bairro, $cidade, $estado, $senha_hash, $nome_crianca, $data_nascimento, $nome_mae, $sexo]);
        header("Location: login.php?status=registered");
        exit();
    } catch (PDOException $e) {
        if ($e->errorInfo[1] == 1062) {
            $feedback = ['message' => "❌ Erro: O CPF ou E-mail informado já está cadastrado.", 'type' => 'error'];
        } else {
            $feedback = ['message' => "❌ Erro ao cadastrar: " . $e->getMessage(), 'type' => 'error'];
        }
    }
}
?>

<div class="form-container">
    <h2>Cadastro de Cliente</h2>
    <?php if (!empty($feedback['message'])): ?>
        <div class="feedback-message <?php echo $feedback['type']; ?>"><?php echo $feedback['message']; ?></div>
    <?php endif; ?>
    
    <form id="formCliente" method="POST" action="cadastro_cliente.php">
        <h4>Dados do Responsável</h4>
        <label>Nome Completo do Responsável:</label><input type="text" name="nome_responsavel" required>
        <label>CPF:</label><input type="text" name="cpf" id="cpf" required>
        <label>Telefone:</label><input type="text" name="telefone" id="telefone">
        <label>Email:</label><input type="email" name="email" required>
        <label>Senha:</label><input type="password" name="senha" required>

        <hr style="margin: 20px 0;">
        <h4>Dados da Criança</h4>
        <label>Nome Completo da Criança:</label><input type="text" name="nome_crianca" required>
        <label>Data de Nascimento:</label><input type="date" name="data_nascimento" required>
        <label>Nome da Mãe (para validação):</label><input type="text" name="nome_mae" required>
        <label>Sexo:</label>
        <select name="sexo" required>
            <option value="">Selecione...</option>
            <option value="M">Masculino</option>
            <option value="F">Feminino</option>
        </select>

        <hr style="margin: 20px 0;">
        <h4>Endereço</h4>
        <label>CEP:</label><input type="text" name="cep" id="cep">
        <label>Rua:</label><input type="text" name="rua" id="rua">
        <label>Número:</label><input type="text" name="numero">
        <label>Bairro:</label><input type="text" name="bairro" id="bairro">
        <label>Cidade:</label><input type="text" name="cidade" id="cidade">
        <label>Estado:</label><input type="text" name="estado" id="estado">

        <button type="submit">Cadastrar</button>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
<script>
$(document).ready(function(){
    $('#cpf').mask('000.000.000-00');
    $('#telefone').mask('(00) 00000-0000');
    $('#cep').mask('00000-000');
    $('#cep').blur(function(){
        const cep = $(this).val().replace(/\D/g, '');
        if(cep.length == 8){
            $.getJSON(`https://viacep.com.br/ws/${cep}/json/`, function(dados){
                if(!("erro" in dados)){
                    $('#rua').val(dados.logradouro);
                    $('#bairro').val(dados.bairro);
                    $('#cidade').val(dados.localidade);
                    $('#estado').val(dados.uf);
                }
            });
        }
    });
});
</script>

<?php include('footer.php'); ?>