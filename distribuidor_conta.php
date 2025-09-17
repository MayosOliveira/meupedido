<?php require_once ("header.php"); ?>

<!-- SubHeader =============================================== -->

<div id="subheader">
	<div id="sub_content">
		<br>
		<h1 style="color: #818181;">Minha Conta</h1>
		<h3 style="color: #818181;"> $nome_distribuidor</h3>
	</div><!-- End sub_content -->
</div><!-- End subheader -->
<!-- End SubHeader ============================================ -->

<!-- Content ================================================== -->
<div class="container margin_60_35">
	<div class="row">

		<div class="col-md-6">
			<div id="filters_col">
				<h3 style="text-align: justify;">Lista de Pedidos</h3>
				<br>
				<style>
					td, th {
							    padding: 8px;
							}
				</style>
				<div class="collapse" id="collapseFilters">
					<div class="filter_type">
						<i class="icon-search"></i>
						<input style="border: none; width: 50%; height: 30px; font-size: 16px;" type="search" class="ue-bl ue-bm ue-bn ue-c0 ue-c1 ue-c2 ue-c3 ue-c4 ue-c5 ue-c6 ue-c7 ue-c8 ue-c9 ue-ca ue-cb ue-n ue-cc ue-bt ue-bl ue-bm ue-bn ue-bo ue-bp ue-bq" placeholder="Pequisar Pedidos" size="30" autocomplete="off" id="$pedidos" value="">
						<br>
						<br>
						<h4>Pedidos Realizados</h4>
						<table style="border-collapse: collapse; width: 100%;">
						  <tr style="background-color: #ff401a; color: #f9f9f9;">
						    <th style="text-align: justify;">Código</th>
						    <th style="text-align: justify;">Pedido</th>
						    <th style="text-align: justify;">Valor</th>
						    <th style="text-align: justify;">Status</th>
						  </tr>
						  <tr>
						    <td>0020181</td>
						    <td>Gás de Cozinha</td>
						    <td>R$ 65,00</td>
						    <td><select style="width: 100%; border: none;" class="form" id="status" name="status"> 
								    <option value="0" selected disabled>Status do Pedido</option> 
								    <option style="color: #004370;" value="Recebido">Recebido</option> 
								    <option style="color: #ff401a;" value="Em Preparo">Em preparo</option> 
								    <option style="color: green;" value="Concluído">Concluído</option> 
								</select>
							</td>
						  </tr>
						  <tr>
						    <td>0020182</td>
						    <td>Água</td>
						    <td>R$ 7,00</td>
						    <td><select style="width: 100%; border: none;" class="form" id="status" name="status"> 
								    <option value="0" selected disabled>Status do Pedido</option> 
								    <option style="color: #004370;" value="Recebido">Recebido</option> 
								    <option style="color: #ff401a;" value="Em Preparo">Em preparo</option> 
								    <option style="color: green;" value="Concluído">Concluído</option> 
								</select>
							</td>
						  </tr>
						  <tr>
						    <td>0020183</td>
						    <td>Açaí 300g</td>
						    <td>R$ 17,00</td>
						    <td><select style="width: 100%; border: none;" class="form" id="status" name="status"> 
								    <option value="0" selected disabled>Status do Pedido</option> 
								    <option style="color: #004370;" value="Recebido">Recebido</option> 
								    <option style="color: #ff401a;" value="Em Preparo">Em preparo</option> 
								    <option style="color: green;" value="Concluído">Concluído</option> 
								</select>
							</td>
						  </tr>
						  <tr>
						</table>
					</div>
				</div><!--End collapse -->
			</div><!--End filters col-->
		</div><!--End col-md -->

		<div class="col-md-6">

			<div id="tools">
				<div class="row">
					<div class="col-md-6 col-sm-6 col-xs-8">
						<div class="filter_type">
							<h4 style="margin-left: 10px;">Produtos Cadastrados</h4>
						</div>
					</div>
				</div>
			</div><!--End tools -->

		<div class='strip_list wow fadeIn' data-wow-delay='0.1s'>
	<div class='row'>
		<div class='col-md-9 col-sm-9'>
			<div class='desc'>
				<div class='thumb_strip'>
					<a href='detail_page.php'><img src='img/$img.jpg' alt=''></a>
				</div>
				<div class='rating'>
				</div>
				<h3>$nome_produto</h3>
				<div class='type'>
					Fone: $telefone
				</div>
				<div class='location'>
					Rua: $rua. Nº:$numero <br>
					$cidade - $estado. <br>
					CEP: $cep
					<br>
					<span class='opening'>$h_func_segunda - $diasemana_numero</span>
				</div>
				<br>
				<ul>";	

									
				<li>Delivery<i class='icon_check_alt2 ok'></i></li>
				</ul>
			</div>
		</div>
		<div class='col-md-3 col-sm-3'>
			<div class='go_to'>
			</div>
		</div>
	</div><!-- End row-->

<style>
	.modalDialog {
	  position: fixed;
	  font-family: Arial, Helvetica, sans-serif;
	  top: 0;
	  right: 0;
	  bottom: 0;
	  left: 0;
	  background: rgba(0, 0, 0, 0.8);
	  z-index: 99999;
	  opacity: 0;
	  -webkit-transition: opacity 400ms ease-in;
	  -moz-transition: opacity 400ms ease-in;
	  transition: opacity 400ms ease-in;
	  pointer-events: none;
	}
	.modalDialog:target {
	  opacity: 1;
	  pointer-events: auto;
	}
	.modalDialog > div {
	  width: 400px;
	  position: relative;
	  margin: 10% auto;
	  padding: 5px 20px 13px 20px;
	  border-radius: 10px;
	  background: #fff;
	  background: -moz-linear-gradient(#fff, #999);
	  background: -webkit-linear-gradient(#ff401a, #ff401a);
	  background: -o-linear-gradient(#fff, #999);
	}
	.close {
	  background: #606061;
	  color: #FFFFFF;
	  line-height: 25px;
	  position: absolute;
	  right: -12px;
	  text-align: center;
	  top: -10px;
	  width: 24px;
	  text-decoration: none;
	  font-weight: bold;
	  -webkit-border-radius: 12px;
	  -moz-border-radius: 12px;
	  border-radius: 12px;
	  -moz-box-shadow: 1px 1px 3px #000;
	  -webkit-box-shadow: 1px 1px 3px #000;
	  box-shadow: 1px 1px 3px #000;
	}
	.close:hover {
	  background: #00d9ff;
	}
</style>
<br>
<center><div class="btn btn-danger"><a style="color: #f9f9f9;" href="#openModal">Alterar Produto</a></div></center>
	<div id="openModal" class="modalDialog">
	  <div>
	    <a href="#close" title="Close" class="close">X</a>
	    <h2 style="color: #f9f9f9; text-align: center;">Alterar $nome_produto</h2>
	    <p style="color: #f9f9f9; text-align: center;">Preencha Corretamente.</p>
	    <input style="background-color: transparent;"  type="text" class="form-control" id="name_contact" name="nome" placeholder="Nome" required>
	    <input style="background-color: transparent;" type="text" class="form-control" id="name_contact" name="nome" placeholder="Categoria" required>
	    <input style="background-color: transparent;" type="text" class="form-control" id="name_contact" name="nome" placeholder="Preço" required>
	    <br>
	    <div class="text-center"><input class="btn_full_outline" type="submit" name="method" value="Alterar" /></div>
	  </div>
	</div>

</div>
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