<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Dashboard'; ?> - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body>
    <div class="layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h1><?php echo APP_NAME; ?></h1>
                <p class="user-info">
                    <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?><br>
                    <small><?php echo ROLES[$_SESSION['rol']]; ?></small>
                </p>
            </div>
            
            <nav class="sidebar-nav">
                <a href="<?php echo BASE_URL; ?>/index.php" class="nav-item">
                    <span class="nav-icon">📊</span>
                    Dashboard
                </a>
                
                <?php if (hasPermission('productos')): ?>
                <a href="<?php echo BASE_URL; ?>/productos.php" class="nav-item">
                    <span class="nav-icon">📦</span>
                    Productos
                </a>
                <?php endif; ?>
                
                <?php if (hasPermission('movimientos')): ?>
                <a href="<?php echo BASE_URL; ?>/movimientos.php" class="nav-item">
                    <span class="nav-icon">📝</span>
                    Movimientos
                </a>
                <?php endif; ?>
                
                <?php if (hasPermission('platillos') || hasPermission('vender')): ?>
                <a href="<?php echo BASE_URL; ?>/platillos.php" class="nav-item">
                    <span class="nav-icon">🍽️</span>
                    Platillos
                </a>
                <?php endif; ?>
                
                <?php if (hasPermission('alertas')): ?>
                <a href="<?php echo BASE_URL; ?>/alertas.php" class="nav-item">
                    <span class="nav-icon">🔔</span>
                    Alertas
                    <?php 
                    $alertaModel = new Alerta();
                    $totalAlertas = $alertaModel->contarNoLeidas();
                    if ($totalAlertas > 0): 
                    ?>
                        <span class="badge"><?php echo $totalAlertas; ?></span>
                    <?php endif; ?>
                </a>
                <?php endif; ?>
                
                <?php if (hasPermission('reportes')): ?>
                <a href="<?php echo BASE_URL; ?>/reportes.php" class="nav-item">
                    <span class="nav-icon">📈</span>
                    Reportes
                </a>
                <?php endif; ?>
                
                <?php if ($_SESSION['rol'] === 'administrador'): ?>
                <div class="nav-divider"></div>
                
                <a href="<?php echo BASE_URL; ?>/categorias.php" class="nav-item">
                    <span class="nav-icon">🏷️</span>
                    Categorías
                </a>
                
                <a href="<?php echo BASE_URL; ?>/proveedores.php" class="nav-item">
                    <span class="nav-icon">🚚</span>
                    Proveedores
                </a>
                
                <a href="<?php echo BASE_URL; ?>/usuarios.php" class="nav-item">
                    <span class="nav-icon">👥</span>
                    Usuarios
                </a>
                <?php endif; ?>
                
                <div class="nav-divider"></div>
                
                <a href="<?php echo BASE_URL; ?>/logout.php" class="nav-item">
                    <span class="nav-icon">🚪</span>
                    Cerrar Sesión
                </a>
            </nav>
        </aside>
        
        <!-- Main content -->
        <main class="main-content">
            <div class="content-header">
                <h1><?php echo $pageTitle ?? 'Dashboard'; ?></h1>
                <div class="header-actions">
                    <?php if (isset($headerActions)): ?>
                        <?php echo $headerActions; ?>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="content-body">

