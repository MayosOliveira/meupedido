<?php require_once ("header.php"); ?>

<!-- SubHeader =============================================== -->
    <div id="subheader">
    	<div id="sub_content">
    	 <h1 style="color: #818181;">Seja um Distribuidor</h1>
         <p style="color: #818181;">Aumente sua renda e venha ser um de nossos distribuidores.</p>
         <p></p>
        </div><!-- End sub_content -->
	</div><!-- End subheader -->
</section><!-- End section -->
<!-- End SubHeader ============================================ -->

<div class="container margin_50">
	<div class="row">
    	<div class="col-md-8 col-md-offset-2">
        	<form >
						<div class="row">
							<div class="col-md-6 col-sm-6">
								<div class="form-group">
									<label>Nome</label>
									<input type="text" class="form-control" id="name_contact" name="name_contact" placeholder="Nome">
								</div>
							</div>
							<div class="col-md-6 col-sm-6">
								<div class="form-group">
									<label>Sobrenome</label>
									<input type="text" class="form-control" id="lastname_contact" name="lastname_contact" placeholder="Sobrenome">
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6 col-sm-6">
								<div class="form-group">
									<label>Email:</label>
									<input type="email" id="email_contact" name="email_contact" class="form-control " placeholder="exemplo@email.com">
								</div>
							</div>
							<div class="col-md-6 col-sm-6">
								<div class="form-group">
									<label>Phone number:</label>
									<input type="text" id="phone_contact" name="phone_contact" class="form-control" placeholder="99 9999-9999">
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label>Nome da Empresa</label>
                                   <input type="text" id="restaurant" name="restaurant" class="form-control" placeholder="Empresa">
								</div>
							</div>
                            <div class="col-md-6">
								<div class="form-group">
									<label>Website</label>
                                   <input type="text" id="restaurant_web" name="restaurant_web" class="form-control" placeholder="http://">
								</div>
							</div>
						</div><!-- End row  -->
                        <div class="row">
							<div class="col-md-6">
								<div class="form-group">
                                	<label>Cidade</label>
                                   <input type="text" id="restaurant_city" name="restaurant_city" class="form-control" placeholder="Cidade">
								</div>
							</div>
                            <div class="col-md-6">
								<div class="form-group">
                                	<label>CEP</label>
                                   <input type="text" id="restaurant_postal_code" name="restaurant_postal_code" class="form-control" placeholder="111111111">
								</div>
							</div>
						</div><!-- End row  -->
                        <div class="row">
							<div class="col-md-6">
								<div class="form-group">
                                	<label>Senha</label>
                                   <input type="text" class="form-control" placeholder="Senha"  id="password1">
								</div>
							</div>
                            <div class="col-md-6">
								<div class="form-group">
                                	<label>Confirmar Senha</label>
                                   <input type="text" class="form-control" placeholder="Confirmar Senha"  id="password2">
								</div>
							</div>
						</div><!-- End row  -->
                        <div id="pass-info" class="clearfix"></div>
                        <div class="row">
                        	<div class="col-md-6">
									<label><input type="checkbox" name="mobile" value=""> Aceito <a href="termos_condicoes.php">termos e condições</a>.</label>
							</div>
                            </div><!-- End row  -->
                        <hr style="border-color:#ddd;">
                        <div class="text-center"><button class="btn_full_outline">Cadastrar</button></div>
					</form>
        </div><!-- End col  -->
    </div><!-- End row  -->
</div><!-- End container  -->
<!-- End Content =============================================== -->


<?php require_once ("footer.php"); ?>