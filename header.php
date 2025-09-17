<!DOCTYPE html>
<!--[if IE 9]><html class="ie ie9"> <![endif]-->
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="pizza, delivery food, fast food, sushi, take away, chinese, italian food">
    <meta name="description" content="">
    <meta name="author" content="Ansonika">
    <title>Meu Pedido | Entrega de Produtos</title>

    <!-- Função de chamada -->

<script> $(document).ready(function() { 
    window.location.href='#contato';
}); 
</script>

<!-- End chamada -->


    <!-- Favicons-->
    <link rel="shortc
    ut icon" href="img/favicon2.ico" type="image/x-icon">
    <link rel="apple-touch-icon" type="image/x-icon" href="img/apple-touch-icon-57x57-precomposed.png">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="72x72" href="img/apple-touch-icon-72x72-precomposed.png">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="114x114" href="img/apple-touch-icon-114x114-precomposed.png">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="144x144" href="img/apple-touch-icon-144x144-precomposed.png">
    
    <!-- GOOGLE WEB FONT -->
    <link href='https://fonts.googleapis.com/css?family=Lato:400,700,900,400italic,700italic,300,300italic' rel='stylesheet' type='text/css'>

    <!-- BASE CSS -->
    <link href="css/base.css" rel="stylesheet">
    
    <!-- Modernizr -->
	<script src="js/modernizr.js"></script> 

    <!--[if lt IE 9]>
      <script src="js/html5shiv.min.js"></script>
      <script src="js/respond.min.js"></script>
    <![endif]-->

</head>

 <!-- Botão Voltar ao Topo -->
		
       <div style='float:right;'>
	   <script>
			var scrollTop = function() {
    window.scrollTo(0, 0);
};
	</script>
        <a href='#'>
        <img src='img/setaa.png' style='display:scroll; position:fixed; bottom:5px; right:5px;' title='Voltar ao Topo da Página'/>
        </a>
    </div>

<body>

    <!--[if lte IE 8]>
        <p class="chromeframe">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a>.</p>
    <![endif]-->
    
    <div id="preloader">
        <div class="sk-spinner sk-spinner-wave" id="status">
            <div class="sk-rect1"></div>
            <div class="sk-rect2"></div>
            <div class="sk-rect3"></div>
            <div class="sk-rect4"></div>
            <div class="sk-rect5"></div>
        </div>
    </div><!-- End Preload -->
    
    <!-- Header ================================================== -->
    <header>
    <div class="container-fluid">
        <div class="row">
            <div class="col--md-4 col-sm-4 col-xs-4">
                <a href="index.php" id="logo">
                <img style="margin-top: -3.5%;" src="img/logo_2.png" width="150" height="100%" alt="" data-retina="true" class="hidden-xs">
                <img src="img/logo_2.png"  alt="" data-retina="true" class="hidden-lg hidden-md hidden-sm">
                </a>
            </div>
            <nav class="col--md-8 col-sm-8 col-xs-8">
            <a class="cmn-toggle-switch cmn-toggle-switch__htx open_close" href="javascript:void(0);"><span>Menu mobile</span></a>
            <div class="main-menu">
                <div id="header_menu">
                    <img src="img/logo1.png" alt="" data-retina="true">
                </div>
                <a href="#" class="open_close" id="close_in"><i class="icon_close"></i></a>
                <ul>
                  <!--  <li class="submenu">
                    <a href="javascript:void(0);" class="show-submenu">Home<i class="icon-down-open-mini"></i></a>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="index_2.html">Home Static image</a></li>
                        <li><a href="index_3.html">Home Text rotator</a></li>
                        <li><a href="index_8.html">Home Layer slider</a></li>
                        <li><a href="index_4.html">Home Cookie bar</a></li>
                        <li><a href="index_5.html">Home Popup</a></li>
                        <li><a href="index_6.html">Home Mobile synthetic</a></li>
                        <li><a href="index_7.html">Top Menu version 2</a></li> 
                    </ul> 
                    </li> -->
                    <li><a href="about.php">Sobre Nós</a></li>

                    <li class="submenu">
                        <a href="javascript:void(0);" class="show-submenu">Entrar ou Cadastrar<i class="icon-down-open-mini"></i></a>
                        <ul>
                            <li><a href="#0" data-toggle="modal" data-target="#login_2">Login</a></li>
                            <li><a href="#0" data-toggle="modal" data-target="#register">Cadastrar</a></li>
                    </ul>
                    </li>
                    <li><a href="cadastro_distribuidor.php">Seja um Distribuidor</a></li>
                   <!-- <li class="submenu">
                    <a href="javascript:void(0);" class="show-submenu">Distribuidores<i class="icon-down-open-mini"></i></a>
                    <ul>
                        <li><a href="list_page.php">Água e Gás</a></li>
                        <li><a href="grid_list.php">Gás do Brasil</a></li>
                        <li><a href="map_listing.php">Gás do Pará</a></li>
                        <li><a href="detail_page.html">Restaurant Menu</a></li>
                        <li><a href="submit_restaurant.html">Submit Restaurant</a></li>
                        <li><a href="cart.html">Order step 1</a></li>
                        <li><a href="cart_2.html">Order step 2</a></li>
                        <li><a href="cart_3.html">Order step 3</a></li>
                        <li><a href="cart_datepicker.html">Order Date/Time picker</a></li> 
                    </ul> 
                    </li> -->
                   <!-- <li><a href="faq.php">Faq</a></li> -->
                 <!--   <li class="submenu">
                    <a href="javascript:void(0);" class="show-submenu">Páginas<i class="icon-down-open-mini"></i></a>
                    <ul>
                        <li><a href="RTL_version/index.php">RTL version</a></li>
                        <li><a href="admin.php">Admin section</a></li>
                        <li><a href="submit_driver.php">Submit Driver</a></li>
                        <li><a href="#0" data-toggle="modal" data-target="#login_2">User Login</a></li>
                        <li><a href="#0" data-toggle="modal" data-target="#register">User Register</a></li>
                        <li><a href="detail_page_2.php">Restaurant detail page</a></li>
                        <li><a href="blog.php">Blog</a></li>
                        <li><a href="coming_soon/index.php">Coming soon page</a></li>
                        <li><a href="shortcodes.php">Shortcodes</a></li>
                        <li><a href="icon_pack_1.php">Icon pack 1</a></li>
                        <li><a href="icon_pack_2.php">Icon pack 2</a></li>
                    </ul>
                    </li> -->
                   <!-- <li><a href="#0">Purchase this template</a></li> -->
                    <li><a href="index.php#contato">Contato</a></li>
                    <li><a href="cart.php" class="icon-cart"></a></li>
                    <li><a href="https://facebook.com/Meu-Pedido-Velox-1393343984131319/?ref=br_rs"><i class="icon-facebook"></i></a></li>
                        <li><a href="https://instagram.com/meupedidovelox"><i class="icon-instagram"></i></a></li>
                </ul>
            </div><!-- End main-menu -->
            </nav>
        </div><!-- End row -->
    </div><!-- End container -->
    </header>
	<!-- End Header =============================================== -->