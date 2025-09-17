 <div class="container">
            <div class="row">
                <div class="col-md-4 col-sm-3">
                    <h3>Pagamentos seguros</h3>
                    <p><img src="img/cards.png" alt="" class="img-responsive"></p>
                    
                </div>
                <div class="col-md-3 col-sm-3">
                    <h3>Acessibilidade</h3>
                    <ul>
                        <li><a href="about.php">Sobre-nós</a></li>
                        <!--<li><a href="faq.php">Faq</a></li>-->
                         <li><a href="contacts.php">Contatos</a></li>
                        <li><a href="#0" data-toggle="modal" data-target="#login_2">Login</a></li>
                        <li><a href="#0" data-toggle="modal" data-target="#register">Registrar</a></li>
                        <li><a href="#0">Termos e Condições</a></li>
                    </ul>
                </div>
                <div class="col-md-3 col-sm-3"  id="newsletter">
                    <h3>Boletim de Notícias</h3>
                    <p>Participe para se manter informado sobre ofertas e novidades.</p>
                    <div id="message-newsletter_2"></div>
                        <form method="post" action="assets/newsletter.php" name="newsletter_2" id="newsletter_2">
                        <div class="form-group">
                            <input name="email_newsletter_2" id="email_newsletter_2"  type="email" value=""  placeholder="E-mail" class="form-control">
                          </div>
                            <input type="submit" value="Inscreva-se" class="btn_1" id="submit-newsletter_2">
                        </form>
                </div>

       <div class="col-md-2 col-sm-3">
                <h3>Definições</h3>
                <div class="styled-select">
                    <select class="form-control" name="lang" id="lang">
                        <option value="English" selected>Inglês</option>
                        <option value="French">Francês</option>
                        <option value="Spanish">Espanhol</option>
                        <option value="Russian">Russo</option>
                    </select>
                </div>
                <div class="styled-select">
                    <select class="form-control" name="currency" id="currency">
                        <option value="USD" selected>USD</option>
                        <option value="EUR">EUR</option>
                        <option value="GBP">GBP</option>
                        <option value="RUB">RUB</option>
                    </select>
                </div>
            </div>
        </div><!-- End row -->