<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html?erro=nao_logado");
    exit;
}

include "db.php";

$aba = $_GET['aba'] ?? 'orcamentos';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Painel Administrativo</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body { background: #f5f5f5; }
    .card { border-radius: 12px; }
    .nav-link.active { background-color: #027ac6 !important; color:#fff !important; }
</style>
</head>

<body>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="m-0">Painel Administrativo</h2>
        <a href="acoes.php?acao=logout" class="btn btn-danger">Sair</a>
    </div>

    <ul class="nav nav-tabs">
        <li class="nav-item">
            <a class="nav-link <?php echo ($aba === 'orcamentos' ? 'active' : ''); ?>" 
               data-bs-toggle="tab" href="#orcamentos">Orçamentos</a>
        </li>

        <li class="nav-item">
            <a class="nav-link <?php echo ($aba === 'contatos' ? 'active' : ''); ?>" 
               data-bs-toggle="tab" href="#contatos">Contatos</a>
        </li>
    </ul>

    <div class="tab-content mt-3">

        <div class="tab-pane fade <?php echo ($aba === 'orcamentos' ? 'show active' : ''); ?>" id="orcamentos">
            <?php include "listar_orcamentos.php"; ?>
        </div>

        <div class="tab-pane fade <?php echo ($aba === 'contatos' ? 'show active' : ''); ?>" id="contatos">
            <?php include "listar_contatos.php"; ?>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>