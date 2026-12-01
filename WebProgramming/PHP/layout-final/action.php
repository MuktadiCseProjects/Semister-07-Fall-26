<?php
require_once 'vendor/autoload.php';
use App\classes\Home;

if(isset($_GET['page'])) {
    include 'pages/header.php';

    if ($_GET['page'] == 'home'){
        include 'pages/home.php';
    }
    elseif ($_GET['page'] == 'services'){
        include 'pages/services.php';
    }
    elseif ($_GET['page'] == 'web-design'){
        include 'pages/web-design.php';
    }
    elseif ($_GET['page'] == 'seo'){
        include 'pages/seo.php';
    }
    elseif ($_GET['page'] == 'google-ads'){
        include 'pages/google-ads.php';
    }
    elseif ($_GET['page'] == 'digital-marketing'){
        include 'pages/digital-marketing.php';
    }
    elseif ($_GET['page'] == 'app-development'){
        include 'pages/app-development.php';
    }
    elseif ($_GET['page'] == 'about'){
        include 'pages/about.php';
    }
    elseif ($_GET['page'] == 'contact'){
        include 'pages/contact.php';
    }
    else{
        include 'pages/home.php';
    }

    include 'pages/footer.php';
}
