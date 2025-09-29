<?php
include('header.php'); // O header já inicia a sessão e faz a verificação básica

// Verifica se o usuário está logado e se é um cliente
if (!isset($_SESSION['id']) || $_SESSION['tipo'] != 'cliente') {
    header("Location: login.php");
    exit();
}
?>

<div style="text-align:center; padding: 20px 0;">
    <h1>Área do Cliente</h1>
    <h2>Olá, <?php echo htmlspecialchars($_SESSION['nome']); ?>!</h2>
    <p>Bem-vindo ao seu painel. Aqui você poderá gerenciar suas informações e agendar consultas.</p>
    
    <div class="dashboard-actions">
        <a href="#" class="action-button">Agendar Consulta</a>
        <a href="#" class="action-button">Ver Histórico</a>
        <a href="#" class="action-button">Meus Dados</a>
    </div>
</div>

<?php include('footer.php'); ?>