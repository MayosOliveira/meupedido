<?php require_once ("header.php"); ?>

<!-- SubHeader =============================================== -->

    <div id="subheader">
	<div id="sub_content">
		<br>
    	<h1 style="color: #818181;">Lista de Distribuidores</h1>
        <div style="color: #818181;"><i class="icon_pin"></i> Diversos Distribuidores para sua comodidade.</div>
    </div><!-- End sub_content -->
</div><!-- End subheader -->
<!-- End SubHeader ============================================ -->
    
    <div class="collapse" id="collapseMap">
		<div id="map" class="map"></div>
	</div><!-- End Map -->

<!-- Content ================================================== -->
<div class="container margin_60_35">
	<div class="row">
    
		<div class="col-md-3">
			<p>
				<a class="btn_map" data-toggle="collapse" href="#collapseMap" aria-expanded="false" aria-controls="collapseMap">Visualizar nos mapas</a>
			</p>
			<div id="filters_col">
				<a data-toggle="collapse" href="#collapseFilters" aria-expanded="false" aria-controls="collapseFilters" id="filters_col_bt">Filtro <i class="icon-plus-1 pull-right"></i></a>
				<div class="collapse" id="collapseFilters">
					<div class="filter_type">
                    	<h6>Distância</h6>
                        <input type="text" id="range" value="" name="range">
						<h6>Produtos</h6>
						<ul>
							<li><label><input type="checkbox" checked class="icheck">Todos <small>(49)</small></label></li>
							<li><label><input type="checkbox" class="icheck">Água <small>(12)</small></label><i class="color_1"></i></li>
							<li><label><input type="checkbox" class="icheck">Gás <small>(5)</small></label><i class="color_2"></i></li>
							<li><label><input type="checkbox" class="icheck">Açaí <small>(7)</small></label><i class="color_3"></i></li>
						</ul>
					</div>
					<div class="filter_type">
						<h6>Avaliação</h6>
						<ul>
							<li><label><input type="checkbox" class="icheck"><span class="rating">
							<i class="icon_star voted"></i><i class="icon_star voted"></i><i class="icon_star voted"></i><i class="icon_star voted"></i><i class="icon_star voted"></i>
							</span></label></li>
							<li><label><input type="checkbox" class="icheck"><span class="rating">
							<i class="icon_star voted"></i><i class="icon_star voted"></i><i class="icon_star voted"></i><i class="icon_star voted"></i><i class="icon_star"></i>
							</span></label></li>
							<li><label><input type="checkbox" class="icheck"><span class="rating">
							<i class="icon_star voted"></i><i class="icon_star voted"></i><i class="icon_star voted"></i><i class="icon_star"></i><i class="icon_star"></i>
							</span></label></li>
							<li><label><input type="checkbox" class="icheck"><span class="rating">
							<i class="icon_star voted"></i><i class="icon_star voted"></i><i class="icon_star"></i><i class="icon_star"></i><i class="icon_star"></i>
							</span></label></li>
							<li><label><input type="checkbox" class="icheck"><span class="rating">
							<i class="icon_star voted"></i><i class="icon_star"></i><i class="icon_star"></i><i class="icon_star"></i><i class="icon_star"></i>
							</span></label></li>
						</ul>
					</div>
					<div class="filter_type">
						<h6>Opção</h6>
						<ul class="nomargin">
							<li><label><input type="checkbox" class="icheck">Delivery</label></li>
						</ul>
					</div>
				</div><!--End collapse -->
			</div><!--End filters col-->
		</div><!--End col-md -->
        
		<div class="col-md-9">
        
        <div id="tools">
				<div class="row">
					<div class="col-md-3 col-sm-3 col-xs-6">
						<div class="styled-select">
							<select name="sort_rating" id="sort_rating">
								<option value="" selected>Ordem por ranking</option>
								<option value="lower">Classificação mais baixa</option>
								<option value="higher">Ranking mais alto</option>
							</select>
						</div>
					</div>
					<div class="col-md-9 col-sm-9 hidden-xs">
						<a href="grid_list.php" class="bt_filters"><i class="icon-th"></i></a>
					</div>
				</div>
			</div><!--End tools -->
        
		<?php
require_once ("BD_Distribuidor.php");
require_once ("Distribuidor.php");
$bd = new BDDistribuidor();
$arrayDistribuidor = $bd->select();
foreach ($arrayDistribuidor as $key => $value) {
	try {
		$id = $arrayDistribuidor[$key]->getId();
		$nome = $arrayDistribuidor[$key]->getNome();
		$cnpj = $arrayDistribuidor[$key]->getCnpj();
		$conta = $arrayDistribuidor[$key]->getConta();
		$telefone = $arrayDistribuidor[$key]->getTelefone();
		$email = $arrayDistribuidor[$key]->getEmail();
		$senha = $arrayDistribuidor[$key]->getSenha();
		$img = $arrayDistribuidor[$key]->getImg();
		$h_func_domingo = $arrayDistribuidor[$key]->getH_func_domingo();
		$h_func_segunda = $arrayDistribuidor[$key]->getH_func_segunda();
		$h_func_terca = $arrayDistribuidor[$key]->getH_func_terca();
		$h_func_quarta = $arrayDistribuidor[$key]->getH_func_quarta();
		$h_func_quinta = $arrayDistribuidor[$key]->getH_func_quinta();
		$h_func_sexta = $arrayDistribuidor[$key]->getH_func_sexta();
		$h_func_sabado = $arrayDistribuidor[$key]->getH_func_sabado();
		$membro_desde = $arrayDistribuidor[$key]->getMembro_desde();
		$cep = $arrayDistribuidor[$key]->getCep();
		$rua = $arrayDistribuidor[$key]->getRua();
		$numero = $arrayDistribuidor[$key]->getNumero();
		$bairro = $arrayDistribuidor[$key]->getBairro();
		$cidade = $arrayDistribuidor[$key]->getCidade();
		$estado = $arrayDistribuidor[$key]->getEstado();
		$complemento = $arrayDistribuidor[$key]->getComplemento();
		echo "<div class='strip_list wow fadeIn' data-wow-delay='0.1s'>
	<div class='row'>
		<div class='col-md-9 col-sm-9'>
			<div class='desc'>
				<div class='thumb_strip'>
					<a href='detail_page.php'><img src='img/$img.jpg' alt=''></a>
				</div>
				<div class='rating'>
					<i class='icon_star voted'></i><i class='icon_star voted'></i><i class='icon_star voted'></i><i class='icon_star voted'></i><i class='icon_star'></i> (<small><a href='#0'>98 reviews</a></small>)
				</div>
				<h3>$nome</h3>
				<div class='type'>
					$nome
				</div>
				<div class='location'>
					Rua: $rua. Nº:$numero, $cidade-$estado. CEP: $cep <span class='opening'>$h_func_segunda</span>
				</div>
				<ul>
					<li>Delivery<i class='icon_check_alt2 ok'></i></li>
					<!--<li>Delivery<i class='icon_check_alt2 no'></i></li>-->
				</ul>
			</div>
		</div>
		<div class='col-md-3 col-sm-3'>
			<div class='go_to'>
				<div>
					<a href='distribuidor_produtos.php' class='btn_1'>Exibir Menu</a>
				</div>
			</div>
		</div>
	</div><!-- End row-->
</div>";
	}
	catch (Exception $e) {
		echo "ERRO!!";
		break;
	}
}
?>
            <a href="#0" class="load_more_bt wow fadeIn" data-wow-delay="0.2s">Load more...</a>  
		</div><!-- End col-md-9-->
        
	</div><!-- End row -->
</div><!-- End container -->
<!-- End Content =============================================== -->
    
    
<!-- COMMON SCRIPTS -->
<script src="js/jquery-2.2.4.min.js"></script>
<script src="js/common_scripts_min.js"></script>
<script src="js/functions.js"></script>
<script src="assets/validate.js"></script>

<!-- SPECIFIC SCRIPTS -->
<script  src="js/cat_nav_mobile.js"></script>
<script>$('#cat_nav').mobileMenu();</script>
<script src="http://maps.googleapis.com/maps/api/js"></script>
<script src="js/map.js"></script>
<script src="js/infobox.js"></script>
<script src="js/ion.rangeSlider.js"></script>
<script>
    $(function () {
		 'use strict';
        $("#range").ionRangeSlider({
            hide_min_max: true,
            keyboard: true,
            min: 0,
            max: 15,
            from: 0,
            to:5,
            type: 'double',
            step: 1,
            prefix: "Km ",
            grid: true
        });
    });
</script>


<?php require_once ("footer.php"); ?>