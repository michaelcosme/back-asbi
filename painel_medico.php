<?php
include('header.php');

// Verifica se o usuário está logado e se é um médico
if (!isset($_SESSION['id']) || $_SESSION['tipo'] != 'medico') {
    header("Location: login.php");
    exit();
}
?>

<div style="text-align:center; padding: 20px 0;">
    <h1>Área do Voluntário</h1>
    <h2>Olá, Dr(a). <?php echo htmlspecialchars($_SESSION['nome']); ?>!</h2>
    <p>Seja bem-vindo à sua área de voluntário. Aqui você pode gerenciar sua agenda e pacientes.</p>

    <div class="dashboard-actions">
        <a href="#" class="action-button">Ver Agenda</a>
        <a href="#" class="action-button">Pacientes Atendidos</a>
        <a href="#" class="action-button">Minha Disponibilidade</a>
    </div>
</div>

<?php include('footer.php'); ?>