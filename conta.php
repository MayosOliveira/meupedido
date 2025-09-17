<?php require_once ("header.php"); ?>

	<!-- SubHeader =============================================== -->
	<br>
		<div id="subheader">
			<div id="sub_content">
				<h1 style="color: #818181;">Olá Usuário</h1>
				<p style="color: #818181;">Bem-Vindo a sua conta.</p>
				<p></p>
			</div><!-- End sub_content -->
		</div><!-- End subheader -->

	<!-- Content ================================================== -->
	<div class="container margin_60">
		<div id="tabs" class="tabs">

<!-- Table de Conta -->

	<script type="text/javascript" src="http://code.jquery.com/jquery-1.7.2.min.js"></script>

	<script type="text/javascript">
  $(document).ready(function(){
      $("#content div:nth-child(1)").show();
      $(".abas li:first div").addClass("selected");       
      $(".aba").click(function(){
          $(".aba").removeClass("selected");
          $(this).addClass("selected");
          var indice = $(this).parent().index();
          indice++;
          $("#content div").hide();
          $("#content div:nth-child("+indice+")").show();
      });
      
      $(".aba").hover(
          function(){$(this).addClass("ativa")},
          function(){$(this).removeClass("ativa")}
      );              
  });
 </script>


			<div class="TabControl">
				<style>
    body{font-family:Calibri, Tahoma, Arial}
    .TabControl{ width:100%; overflow:hidden; height:400px; border-radius: 10px}
    .TabControl #header{ width:100%; border: solid 1px; overflow:hidden; cursor:hand}
    .TabControl #content{ width:100%; border: solid 1px;overflow:hidden; height:100%; }
    .TabControl .abas{display:inline;}
    .TabControl .abas li{float:left}
    .aba{width:100px; height:30px; border:solid 1px;
        text-align:center; padding-top:5px; background:#f9f9f9; color: #1a222f}
    .ativa{width:100px; height:30px; border:solid 1 px; border-radius:5px 5px 0 0;
        text-align:center; padding-top:5px; background:#1a222f;}
    .ativa span, .selected span{color:#f9f9f9}
    .TabControl #content{background:#f9f9f9}
    .TabControl .conteudo{width:100%;  background:#7a7a7a; display:none; height:100%;color:#f9f9f9}
    .selected{width:100px; height:30px; border:solid 1 px; border-radius:5px 5px 0 0;
        text-align:center; padding-top:5px; background:#1a222f}
</style>
    <div id="header">
        <ul class="abas">
            <li>
                <div class="aba">
                    <span>Visão Geral</span>
                </div>
            </li>
            <li>
                <div class="aba">
                    <span>Indicações</span>
                </div>
            </li>
            <li>
                <div class="aba">
                    <span>Perfil</span>
                </div>
            </li>
            <li>
                <div class="aba">
                    <span>Sair</span>
                </div>
            </li>
        </ul>
    </div>
    <div id="content">
        <div class="conteudo">
        	<br>
            <p style="font-size: 20px; margin-left: 10px; color: #1a222f;">Usuário</p>
            <p style="font-size: 18px; margin-left: 10px; color: #1a222f;">Afiliado desde</p>
            <br>
        </div>
        <div class="conteudo">
            Conteúdo da aba 2
        </div>
        <div class="conteudo">
            Conteúdo da aba 3
        </div>
        <div class="conteudo">
            Conteúdo da aba 4
        </div>
    </div>
</div>
</div>
</div>

	
<?php require_once ("footer.php"); ?>