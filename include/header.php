<?php
    require_once __DIR__ . '/configuration.php';

    /* for developing purposes; delete later */
    $currentPage = basename($_SERVER['PHP_SELF']); //stores the current PHP File Name
    require_once __DIR__ . '/../MODULES/date_update.php'; //include the file with the function for updating event dates
?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> -->

    <!-- CSS GLOBAL -->
    <link rel="stylesheet" href="<?= $baseUrl ?>/CSS/global.css">
    <!-- CSS variable for php -->
    <?php if (isset($extraCSS)): ?>
        <link rel="stylesheet" href="<?php echo $extraCSS; ?>">
    <?php endif; ?>

    <?php if (isset($ADextraCSS)): ?>
        <link rel="stylesheet" href="<?php echo $ADextraCSS; ?>">
    <?php endif; ?>

</head>
<body>
    <header> 
        <div class="logo-ksofia">
            <a href="../COMMON/index.php" class="logo-link">
                <img src="../IMAGES/logot/logo_black.png" alt="logo" class="logo">
            </a>
            <!-- <h2 class="kinosalonkisofia">Kinosalonki Sofia</h2> -->
        </div>
        <?= !isset($_SESSION['user_id']) ? "<a href='../COMMON/login.php' class='button'>Kirjaudu sisään</a>" : ($_SESSION['is_admin'] === true ? "<a href='{$baseUrl}/ADMIN/ad_account.php' class='button'>Oma tili</a>" : "<a href='{$baseUrl}/USER/account.php' class='button'>Oma tili</a>") ?>

        <!-- DELETE THIS LATER; navigation to all our php files, thought might be useful-->
        <!-- OK. I made them into a drop-down list so they wouldn't interfere with the formatting -->
        <nav class="temporaryNavigation">
            <button class="navButton">List of pages</button>
            <div class="linksToPages">
                <?php if ($currentPage === "index.php"): echo '<a href="../COMMON/index.php?update=1" target="_blank" rel="noopener noreferrer">Update dates</a>'; endif; ?>
                <a href="../ADMIN/addEvent.php" target="_blank" rel="noopener noreferrer">addEvent</a>
                <a href="../USER/bookEvent.php" target="_blank" rel="noopener noreferrer">bookEvent</a>
                <a href="../ADMIN/editEvent.php?id=8" target="_blank" rel="noopener noreferrer">editTHEevent</a>
                <a href="../COMMON/index.php" target="_blank" rel="noopener noreferrer">index</a>
                <a href="../COMMON/login.php" target="_blank" rel="noopener noreferrer">login</a>
                <a href="../COMMON/signup.php" target="_blank" rel="noopener noreferrer">signup</a>
                <a href="../USER/account.php" target="_blank" rel="noopener noreferrer">USER_ACCOUNT</a>
                <a href="../ADMIN/ad_account.php" target="_blank" rel="noopener noreferrer">ADMIN_ACCOUNT</a>
                <a href="../USER/tapahtumat.php" target="_blank" rel="noopener noreferrer">Tapahtumat</a>
            </div>
        </nav> 
            
    </header>