<?php
include("conexão.php");
include("header.php");
$feedback = ['message' => '', 'type' => ''];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST['nome']);
    $cro = trim($_POST['cro']);
    $especialidade = trim($_POST['especialidade']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);
    $senha = $_POST['senha'];
    $nome_clinica = trim($_POST['nome_clinica']);
    $cep = trim($_POST['cep']);
    $rua = trim($_POST['rua']);
    $numero = trim($_POST['numero']);
    $bairro = trim($_POST['bairro']);
    $cidade = trim($_POST['cidade']);
    $estado = trim($_POST['estado']);
    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO medicos (nome, cro, especialidade, email, telefone, senha, nome_clinica, cep, rua, numero, bairro, cidade, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nome, $cro, $especialidade, $email, $telefone, $senha_hash, $nome_clinica, $cep, $rua, $numero, $bairro, $cidade, $estado]);
        header("Location: login.php?status=registered");
        exit();
    } catch (PDOException $e) {
        if ($e->errorInfo[1] == 1062) {
            $feedback = ['message' => "❌ Erro: O CRO ou E-mail informado já está cadastrado.", 'type' => 'error'];
        } else {
            $feedback = ['message' => "❌ Erro ao cadastrar: " . $e->getMessage(), 'type' => 'error'];
        }
    }
}
?>

<div class="form-container">
    <h2>Cadastro de Voluntário</h2>
    <?php if (!empty($feedback['message'])): ?>
        <div class="feedback-message <?php echo $feedback['type']; ?>"><?php echo $feedback['message']; ?></div>
    <?php endif; ?>
    
    <form id="formMedico" method="POST" action="cadastro_medico.php">
        <label>Nome Completo:</label><input type="text" name="nome" required>
        <label>CRO (Conselho Regional de Odontologia):</label><input type="text" name="cro" required>
        <label>Especialidade:</label><input type="text" name="especialidade" required>
        <label>Email:</label><input type="email" name="email" required>
        <label>Telefone:</label><input type="text" name="telefone" id="telefone">
        <label>Senha:</label><input type="password" name="senha" required>
        <hr style="margin: 20px 0;">
        <h4>Endereço da Clínica (Opcional)</h4>
        <label>Nome da Clínica:</label><input type="text" name="nome_clinica">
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