<?php $page = $_GET['page']; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?php echo ucwords(str_replace('-', ' ', $page)); ?> | MRM ZONE</title>
    <link rel="icon" href="assets/img/logo.svg">
    <link rel="stylesheet" href="assets/css/style.css"/>
</head>
<body>
<header>
    <div class="container">
        <div class="row">
            <div class="col-2 col-m4 h-200 bg-red logo">
                <a href="action.php?page=home"><img src="assets/img/logo.svg" alt="MRM ZONE logo"></a>
            </div>
            <div class="col-10 col-m8 h-200 bg-red banner">
                <h1><span class="navy">MRM</span> <span class="teal">ZONE</span></h1>
                <p class="tagline">Empowering Digital Solutions</p>
                <p>SEO, Web Design, App Development &amp; Digital Marketing</p>
            </div>
        </div>
    </div>
</header>
<nav>
    <div class="container">
        <div class="row">
            <div class="col-3 h-50 menu <?php if($page == 'home'){ echo 'active'; } ?>"><a href="action.php?page=home">Home</a></div>
            <div class="col-3 h-50 menu <?php if($page == 'services'){ echo 'active'; } ?>"><a href="action.php?page=services">Services</a></div>
            <div class="col-3 h-50 menu <?php if($page == 'about'){ echo 'active'; } ?>"><a href="action.php?page=about">About</a></div>
            <div class="col-3 h-50 menu <?php if($page == 'contact'){ echo 'active'; } ?>"><a href="action.php?page=contact">Contact</a></div>
        </div>
    </div>
</nav>
<section>
    <div class="container">
        <div class="row main-row">
            <div class="col-2 col-m4 h-600 sidebar">
                <h3>Our Services</h3>
                <ul>
                    <li class="<?php if($page == 'web-design'){ echo 'active'; } ?>"><a href="action.php?page=web-design">Web Design</a></li>
                    <li class="<?php if($page == 'seo'){ echo 'active'; } ?>"><a href="action.php?page=seo">SEO</a></li>
                    <li class="<?php if($page == 'google-ads'){ echo 'active'; } ?>"><a href="action.php?page=google-ads">Google Ads</a></li>
                    <li class="<?php if($page == 'digital-marketing'){ echo 'active'; } ?>"><a href="action.php?page=digital-marketing">Digital Marketing</a></li>
                    <li class="<?php if($page == 'app-development'){ echo 'active'; } ?>"><a href="action.php?page=app-development">App Development</a></li>
                </ul>
                <div class="side-box">
                    <p>Need a quote?</p>
                    <a class="button" href="https://wa.me/8801302919979">WhatsApp Us</a>
                </div>
            </div>
            <div class="col-10 col-m8 h-600 content">
