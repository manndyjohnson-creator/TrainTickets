<?php
if (!defined('SITE_NAME')) {
    include_once __DIR__ . '/../config.php';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php if (defined('GTM_ID') && GTM_ID): ?>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','<?php echo GTM_ID; ?>');</script>
    <!-- End Google Tag Manager -->
    <?php endif; ?>

    <meta charset="utf-8" />
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) : SITE_NAME; ?></title>
    <meta name="description" content="<?php echo isset($meta_description) ? htmlspecialchars($meta_description) : 'Book train tickets online. Compare schedules, find cheap fares, and reserve seats with 24/7 support.'; ?>" />
    <meta name="viewport" content="width=device-width,minimum-scale=1,initial-scale=1" />

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;500;700&display=swap">
    <link rel="stylesheet" media="print" onload="this.onload=null;this.removeAttribute('media');" href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;500;700&display=swap">
    <noscript>
      <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;500;700&display=swap">
    </noscript>

    <link rel="stylesheet" href="./resources/css/header.css">
    <link rel="stylesheet" href="./resources/css/footer.css">
    <?php
    if (isset($extra_css) && is_array($extra_css)) {
        foreach ($extra_css as $css_file) {
            echo '<link rel="stylesheet" href="./resources/css/' . htmlspecialchars($css_file) . '">' . "\n";
        }
    }
    ?>
    <script src="./resources/js/main.js" defer></script>
</head>
<body>
    <?php if (defined('GTM_ID') && GTM_ID): ?>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?php echo GTM_ID; ?>"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <?php endif; ?>

    <!-- TOP NAV -->
    <div class="top-disclaimer">
      <strong>Disclaimer:</strong> We are an independent travel agency. We are not affiliated with any rail carrier, airline, cruise line, or government agency.
    </div>
    <header class="site-header">
      <div class="site-header__inner">
        <a class="site-header__brand" href="./index.php"><?php echo SITE_NAME; ?></a>
        <div class="site-header__links">
          <a href="./about.php">About</a>
          <a href="./contact.php">Contact</a>
          <a class="site-header__call" href="<?php echo PHONE_NUMBER_TEL; ?>"><?php echo PHONE_NUMBER; ?></a>
        </div>
      </div>
    </header>
