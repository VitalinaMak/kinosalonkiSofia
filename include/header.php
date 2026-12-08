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
        <a href="../COMMON/index.php" class="logo" style="grid-area: logo">
            <img src="../IMAGES/logot/logo_black.png" alt="logo">
        </a>

        <?php if ($currentPage === "index.php"): echo '<a href="../COMMON/index.php?update=1" style="grid-area: updDates"  >Update dates</a>'; endif; ?>

        <a href="../USER/tapahtumat.php" style="grid-area: tapahtumat">Tapahtumat</a>
        
        <?= !isset($_SESSION['user_id']) ? "<a href='../COMMON/login.php' class='button' style='grid-area: omatili'>Kirjaudu sisään</a>" : ($_SESSION['is_admin'] === true ? "<a href='{$baseUrl}/ADMIN/ad_account.php' class='button'>Oma tili</a>" : "<a href='{$baseUrl}/USER/account.php' class='button'>Oma tili</a>") ?>
            
    </header>