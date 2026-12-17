<!DOCTYPE html>
<html lang="uz">
<head>
    <base href="/admin/">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= e($title) ?> | Jony ac.</title>
    <link rel="stylesheet" href="assets/css/app.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/components.css">
    <link rel="stylesheet" href="assets/css/custom.css">
    <link rel="stylesheet" href="admin.css">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">
</head>
<body>
<div class="loader"></div>
<div id="app">
    <div class="main-wrapper main-wrapper-1">
        <div class="navbar-bg"></div>
        <nav class="navbar navbar-expand-lg main-navbar sticky" aria-label="Admin boshqaruvi">
            <div class="form-inline mr-auto">
                <ul class="navbar-nav mr-3">
                    <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg collapse-btn" aria-label="Menyuni ochish yoki yopish"><i data-feather="align-justify"></i></a></li>
                    <li><a href="#" class="nav-link nav-link-lg fullscreen-btn" aria-label="To‘liq ekran"><i data-feather="maximize"></i></a></li>
                </ul>
            </div>
            <ul class="navbar-nav navbar-right">
                <li class="dropdown">
                    <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user" aria-expanded="false">
                        <i data-feather="user"></i><span class="d-sm-none d-lg-inline-block"><?= e($user['name']) ?></span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right pullDown">
                        <a href="../index.php" class="dropdown-item has-icon"><i class="fas fa-home"></i> Asosiy sayt</a>
                        <div class="dropdown-divider"></div>
                        <form method="post" action="../logout.php">
                            <?= csrfField() ?>
                            <button type="submit" class="dropdown-item has-icon text-danger"><i class="fas fa-sign-out-alt"></i> Chiqish</button>
                        </form>
                    </div>
                </li>
            </ul>
        </nav>
        <div class="main-sidebar sidebar-style-2">
            <aside id="sidebar-wrapper">
                <div class="sidebar-brand">
                    <a href="index.php"><img alt="" src="assets/img/logo.png" class="header-logo"><span class="logo-name">Jony ac.</span></a>
                </div>
                <ul class="sidebar-menu">
                    <li class="menu-header">Boshqaruv</li>
                    <?php $icons = ['courses'=>'book','modules'=>'layers','lessons'=>'play-circle','repositories'=>'github','users'=>'users']; ?>
                    <?php foreach ($sections as $key => $item): ?>
                        <li class="<?= $key === $section ? 'active' : '' ?>">
                            <a href="index.php?section=<?= e($key) ?>" class="nav-link" <?= $key === $section ? 'aria-current="page"' : '' ?>>
                                <i data-feather="<?= e($icons[$key]) ?>"></i><span><?= e($item[0]) ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                    <li><a href="../index.php" class="nav-link"><i data-feather="home"></i><span>Asosiy sayt</span></a></li>
                </ul>
            </aside>
        </div>
        <main class="main-content">
            <section class="section">
                <div class="section-header"><h1><?= e($title) ?></h1></div>
                <div class="section-body">
