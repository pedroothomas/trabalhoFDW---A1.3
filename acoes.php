<?php
session_start();
include "db.php";

/* LOGIN */
if (isset($_GET['acao']) && $_GET['acao'] === "login") {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header("Location: login.html");
        exit;
    }

    $usuario = trim($_POST['usuario']);
    $senha = trim($_POST['senha']);

    // Login admin direto
    if ($usuario === "admin" && $senha === "admin") {
        $_SESSION['usuario_id'] = 0;
        $_SESSION['usuario_nome'] = "Administrador";
        header("Location: admin.php");
        exit;
    }

    $stmt = $con->prepare("SELECT id, nome, senha FROM usuarios WHERE usuario = ? LIMIT 1");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows !== 1) {
        header("Location: login.html?erro=login_invalido");
        exit;
    }

    $user = $result->fetch_assoc();

    if (password_verify($senha, $user['senha'])) {
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['usuario_nome'] = $user['nome'];
        header("Location: admin.php");
        exit;
    }

    header("Location: login.html?erro=login_invalido");
    exit;
}


/* LOGOUT */
if (isset($_GET['acao']) && $_GET['acao'] === "logout") {
    $_SESSION = [];
    session_destroy();
    header("Location: login.html");
    exit;
}


/* REGISTRAR */
if (isset($_GET['acao']) && $_GET['acao'] === "registrar") {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header("Location: login.html");
        exit;
    }

    $nome = trim($_POST['nome']);
    $usuario = trim($_POST['usuario']);
    $senha_raw = trim($_POST['senha']);

    if (empty($nome) || empty($usuario) || empty($senha_raw)) {
        header("Location: login.html?erro=erro_cadastro");
        exit;
    }

    if ($usuario === "admin") {
        header("Location: login.html?erro=usuario_invalido");
        exit;
    }

    $stmt = $con->prepare("SELECT id FROM usuarios WHERE usuario = ? LIMIT 1");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        header("Location: login.html?erro=usuario_existe");
        exit;
    }

    $senha_hash = password_hash($senha_raw, PASSWORD_DEFAULT);

    $stmt = $con->prepare("INSERT INTO usuarios (nome, usuario, senha) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nome, $usuario, $senha_hash);

    if ($stmt->execute()) {
        header("Location: login.html?msg=registrado");
        exit;
    }

    header("Location: login.html?erro=erro_cadastro");
    exit;
}


/* ENVIAR ORÇAMENTO */
if (isset($_GET['acao']) && $_GET['acao'] === "orcamento") {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header("Location: index.html");
        exit;
    }

    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $servico = trim($_POST['servico']);
    $telefone = trim($_POST['telefone']);
    $endereco = trim($_POST['endereco']);
    $cidade = trim($_POST['cidade']);
    $uf = trim($_POST['uf']);
    $data_servico = $_POST['data_servico'];
    $observacoes = trim($_POST['observacoes']);

    if (empty($nome) || empty($email) || empty($telefone) || empty($endereco) ||
        empty($cidade) || empty($uf) || empty($data_servico) || empty($servico)) {

        header("Location: index.html?orcamento=erro");
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: index.html?orcamento=erro_email");
        exit;
    }

    $stmt = $con->prepare("INSERT INTO orcamentos 
        (nome, email, servico, telefone, endereco, cidade, uf, data_servico, observacoes)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param("sssssssss",
        $nome, $email, $servico, $telefone, $endereco, $cidade, $uf, $data_servico, $observacoes
    );

    if ($stmt->execute()) {
        header("Location: index.html?orcamento=enviado");
        exit;
    }

    header("Location: index.html?orcamento=erro_bd");
    exit;
}


/* ENVIAR CONTATO */
if (isset($_GET['acao']) && $_GET['acao'] === "contato") {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header("Location: index.html");
        exit;
    }

    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $tipo = trim($_POST['tipo']);
    $mensagem = trim($_POST['mensagem']);

    if (empty($nome) || empty($email) || empty($tipo) || empty($mensagem)) {
        header("Location: index.html?contato=erro");
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: index.html?contato=erro_email");
        exit;
    }

    $stmt = $con->prepare("INSERT INTO contatos (nome, email, tipo, mensagem) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nome, $email, $tipo, $mensagem);

    if ($stmt->execute()) {
        header("Location: index.html?contato=enviado");
        exit;
    }

    header("Location: index.html?contato=erro_bd");
    exit;
}


/* MARCAR CONTATO COMO LIDO */
if (isset($_GET['acao']) && $_GET['acao'] === "lido_cont") {

    $id = intval($_GET['id']);
    $con->query("UPDATE contatos SET lido = 1 WHERE id = $id");

    header("Location: admin.php?aba=contatos");
    exit;
}


/* MARCAR ORÇAMENTO COMO LIDO */
if (isset($_GET['acao']) && $_GET['acao'] === "lido_orc") {

    $id = intval($_GET['id']);
    $con->query("UPDATE orcamentos SET lido = 1 WHERE id = $id");

    header("Location: admin.php?aba=orcamentos");
    exit;
}


/* DELETAR CONTATO */
if (isset($_GET['acao']) && $_GET['acao'] === "del_cont") {

    $id = intval($_GET['id']);
    $con->query("DELETE FROM contatos WHERE id = $id");

    header("Location: admin.php?aba=contatos");
    exit;
}


/* DELETAR ORÇAMENTO */
if (isset($_GET['acao']) && $_GET['acao'] === "del_orc") {

    $id = intval($_GET['id']);
    $con->query("DELETE FROM orcamentos WHERE id = $id");

    header("Location: admin.php?aba=orcamentos");
    exit;
}

?>