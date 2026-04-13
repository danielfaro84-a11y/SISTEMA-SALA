<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Uninassau - Sistema de Salas</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
<link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-uninassau shadow-lg">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center logo-uninassau" href="<?php echo BASE_URL; ?>dashboard">
      <img src="<?php echo BASE_URL; ?>assets/img/uninassau-logo.png" alt="UNINASSAU" class="me-2" onerror="this.style.display='none'">
      <div>
        <div class="fs-6 fw-bold">UNINASSAU</div>
        <div class="brand-text">Sistema de Salas</div>
      </div>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="#mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <?php
      $uri = $_SERVER['REQUEST_URI'];
      $active = fn($p) => strpos($uri, $p) !== false ? ' active' : '';
      $nivel = strtolower(trim($_SESSION['nivel'] ?? ''));
      $isAdmin = in_array($nivel, ['admin','administrador']);
      $isManutencao = in_array($nivel, ['manutencao','manutenção']);
      $isRecepcao = in_array($nivel, ['recepcao','recepção']);
      $isApoio = in_array($nivel, ['apoio', 'recepcao', 'recepção']);
      $isNti = ($nivel === 'nti');
      $canAccessManutencao = $isAdmin || $isManutencao;
      $canAccessAprovacao = $isAdmin || $isManutencao || $isRecepcao;
    ?>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link<?php echo $active('/dashboard'); ?>"    href="<?php echo BASE_URL; ?>dashboard">Dashboard</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle<?php echo (strpos($uri,'/salas')!==false)?' active':''; ?>" href="#" role="button" data-bs-toggle="dropdown">Salas</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>salas">Lista de Salas</a></li>
            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>salas/calendario">Calendário</a></li>
            <?php if($isAdmin): ?>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>salas/cadastro">Nova Sala</a></li>
            <?php endif; ?>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle<?php echo (strpos($uri,'/equipamentos')!==false)?' active':''; ?>" href="#" role="button" data-bs-toggle="dropdown">Equipamentos</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>equipamentos">Listar Equipamentos</a></li>
            <?php if($isAdmin || $isNti): ?>
            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>equipamentos/inventario">Bate Inventário</a></li>
            <?php endif; ?>
            <?php if($isAdmin): ?>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>equipamentos/cadastro">Novo Equipamento</a></li>
            <?php endif; ?>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle<?php echo (strpos($uri,'/chamados')!==false)?' active':''; ?>" href="#" role="button" data-bs-toggle="dropdown">Chamados</a>
          <ul class="dropdown-menu">
            <?php if($isAdmin): ?>
              <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>chamados">Lista Geral</a></li>
              <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>chamados/categorias">Categorias</a></li>
            <?php endif; ?>
            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>chamados/abrir">Abrir Chamado</a></li>
            <?php if($canAccessManutencao): ?>
              <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>chamados/manutencao">Painel Manutenção</a></li>
            <?php endif; ?>
            <?php if($isAdmin || $isNti): ?>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>chamados/nti">Painel NTI</a></li>
            <?php endif; ?>
            <?php if($isAdmin || $isApoio): ?>
              <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>chamados/apoio">Painel Apoio</a></li>
            <?php endif; ?>
          </ul>
        </li>
        <?php if($canAccessAprovacao): ?>
          <li class="nav-item"><a class="nav-link<?php echo $active('/aprovacao'); ?>"    href="<?php echo BASE_URL; ?>manutencao/aprovacao">Aprovação</a></li>
        <?php endif; ?>
        <?php if($isAdmin): ?>
          <li class="nav-item"><a class="nav-link<?php echo $active('/auditoria'); ?>"    href="<?php echo BASE_URL; ?>auditoria">Auditoria</a></li>
        <?php endif; ?>
        <li class="nav-item"><a class="nav-link<?php echo $active('/tv'); ?>"           href="<?php echo BASE_URL; ?>tv">TV</a></li>
      </ul>
      <div class="d-flex flex-column flex-md-row align-items-md-center gap-2">
        <a class="btn btn-success btn-sm" href="<?php echo BASE_URL; ?>reservas/solicitar">+ Solicitar Reserva</a>
        <span class="text-white small ms-2">Olá, <strong><?php echo htmlspecialchars($_SESSION['usuario'] ?? ''); ?></strong></span>
        <?php if (isset($_SESSION['usuario'])): ?>
          <!-- Logout agora usa POST + CSRF para evitar logoff forçado por links externos. -->
          <form method="POST" action="<?php echo BASE_URL; ?>logout" class="m-0">
            <?php csrf_input(); ?>
            <button type="submit" class="btn btn-outline-light btn-sm">Sair</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<div class="container py-4">