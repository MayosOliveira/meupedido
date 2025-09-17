<?php
class BDConexao {
		
	public function getConexao() {
		$conn = new mysqli("sql50.main-hosting.eu", "u376420042_user", "ni37igg5LWIY", "u376420042_lybe");
		return $conn;
	}	
}
?>