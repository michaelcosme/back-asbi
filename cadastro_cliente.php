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
    $confirma_senha = $_POST['confirma_senha'];
    $nome_crianca = trim($_POST['nome_crianca']);
    $data_nascimento = $_POST['data_nascimento'];
    $nome_mae = trim($_POST['nome_mae']);
    $sexo = $_POST['sexo'];

    // Validação de confirmação de senha
    if ($senha !== $confirma_senha) {
        $feedback = ['message' => "❌ Erro: As senhas não coincidem. Por favor, verifique e tente novamente.", 'type' => 'error'];
    } else {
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
}
?>

<div class="form-container">
    <h2>Cadastro Social</h2>
    <?php if (!empty($feedback['message'])): ?>
        <div class="feedback-message <?php echo $feedback['type']; ?>"><?php echo $feedback['message']; ?></div>
    <?php endif; ?>
    
    <form id="formCliente" method="POST" action="cadastro_cliente.php">
        <h4>Dados do Responsável</h4>
        <label>Nome Completo do Responsável:</label>
        <input type="text" name="nome_responsavel" required>
        
        <label>CPF:</label>
        <input type="text" name="cpf" id="cpf" required>
        
        <label>Telefone:</label>
        <input type="text" name="telefone" id="telefone">
        
        <label>Email:</label>
        <input type="email" name="email" required>
        
        <label>Senha:</label>
        <input type="password" name="senha" id="senha" required minlength="6">
        <small class="password-hint">Mínimo 6 caracteres</small>
        
        <label>Confirmar Senha:</label>
        <input type="password" name="confirma_senha" id="confirma_senha" required>
        <div id="senha-feedback" class="senha-feedback"></div>

        <hr style="margin: 20px 0;">
        <h4>Dados da Criança</h4>
        <label>Nome Completo da Criança:</label>
        <input type="text" name="nome_crianca" required>
        
        <label>Data de Nascimento:</label>
        <input type="date" name="data_nascimento" required>
        
        <label>Nome da Mãe (para validação):</label>
        <input type="text" name="nome_mae" required>
        
        <label>Sexo:</label>
        <select name="sexo" required>
            <option value="">Selecione...</option>
            <option value="M">Masculino</option>
            <option value="F">Feminino</option>
        </select>

        <hr style="margin: 20px 0;">
        <h4>Endereço</h4>
        <label>CEP:</label>
        <input type="text" name="cep" id="cep">
        
        <label>Rua:</label>
        <input type="text" name="rua" id="rua">
        
        <label>Número:</label>
        <input type="text" name="numero">
        
        <label>Bairro:</label>
        <input type="text" name="bairro" id="bairro">
        
        <label>Cidade:</label>
        <input type="text" name="cidade" id="cidade">
        
        <label>Estado:</label>
        <input type="text" name="estado" id="estado">

        <button type="submit" id="btnCadastrar" disabled>Cadastrar</button>
    </form>
</div>

<style>
.senha-feedback {
    margin-top: 5px;
    font-size: 14px;
    font-weight: bold;
}

.senha-feedback.match {
    color: #28a745;
}

.senha-feedback.no-match {
    color: #dc3545;
}

.password-hint {
    color: #6c757d;
    font-size: 12px;
    margin-top: 2px;
    display: block;
}

#btnCadastrar:disabled {
    background-color: #6c757d;
    cursor: not-allowed;
    opacity: 0.6;
}

#btnCadastrar:enabled {
    background-color: #28a745;
    cursor: pointer;
    opacity: 1;
}

.feedback-message.error {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
    padding: 12px;
    border-radius: 5px;
    margin-bottom: 20px;
}

.feedback-message.success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
    padding: 12px;
    border-radius: 5px;
    margin-bottom: 20px;
}
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
<script>
$(document).ready(function(){
    // Máscaras
    $('#cpf').mask('000.000.000-00');
    $('#telefone').mask('(00) 00000-0000');
    $('#cep').mask('00000-000');
    
    // Busca CEP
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

    // Validação de senha em tempo real
    function verificarSenhas() {
        const senha = $('#senha').val();
        const confirmaSenha = $('#confirma_senha').val();
        const feedback = $('#senha-feedback');
        const btnCadastrar = $('#btnCadastrar');

        if (confirmaSenha === '') {
            feedback.text('').removeClass('match no-match');
            btnCadastrar.prop('disabled', true);
            return;
        }

        if (senha === confirmaSenha) {
            feedback.text('✅ Senhas coincidem').removeClass('no-match').addClass('match');
            
            // Verifica se a senha tem pelo menos 6 caracteres
            if (senha.length >= 6) {
                btnCadastrar.prop('disabled', false);
            } else {
                feedback.text('❌ Senha deve ter pelo menos 6 caracteres').removeClass('match').addClass('no-match');
                btnCadastrar.prop('disabled', true);
            }
        } else {
            feedback.text('❌ Senhas não coincidem').removeClass('match').addClass('no-match');
            btnCadastrar.prop('disabled', true);
        }
    }

    // Eventos para validação
    $('#senha, #confirma_senha').on('input', verificarSenhas);

    // Validação adicional no submit
    $('#formCliente').on('submit', function(e) {
        const senha = $('#senha').val();
        const confirmaSenha = $('#confirma_senha').val();

        if (senha !== confirmaSenha) {
            e.preventDefault();
            alert('❌ As senhas não coincidem. Por favor, verifique e tente novamente.');
            $('#confirma_senha').focus();
            return false;
        }

        if (senha.length < 6) {
            e.preventDefault();
            alert('❌ A senha deve ter pelo menos 6 caracteres.');
            $('#senha').focus();
            return false;
        }

        return true;
    });

    // Inicialização - botão desabilitado
    $('#btnCadastrar').prop('disabled', true);
});
</script>

<?php include('footer.php'); ?>