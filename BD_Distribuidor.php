<?php
require_once("Banco.php");
require_once("Distribuidor.php");

class BDDistribuidor{
	public function insert($Distribuidor){
 		$banco = new BDConexao();
		$conn = $banco->getConexao();
		$id = ($Distribuidor->getId());
		$nome = ($Distribuidor->getNome());
		$cnpj = ($Distribuidor->getCnpj());
		$conta = ($Distribuidor->getConta());
		$telefone = ($Distribuidor->getTelefone());
		$email = ($Distribuidor->getEmail());
		$senha = ($Distribuidor->getSenha());
		$img = ($Distribuidor->getImg());
		$h_func_domingo = ($Distribuidor->getH_func_domingo());
		$h_func_segunda = ($Distribuidor->getH_func_segunda());
		$h_func_terca = ($Distribuidor->getH_func_terca());
		$h_func_quarta = ($Distribuidor->getH_func_quarta());
		$h_func_quinta = ($Distribuidor->getH_func_quinta());
		$h_func_sexta = ($Distribuidor->getH_func_sexta());
		$h_func_sabado = ($Distribuidor->getH_func_sabado());
		$membro_desde = ($Distribuidor->getMembro_desde());
		$cep = ($Distribuidor->getCep());
		$rua = ($Distribuidor->getRua());
		$numero = ($Distribuidor->getNumero());
		$bairro = ($Distribuidor->getBairro());
		$cidade = ($Distribuidor->getCidade());
		$estado = ($Distribuidor->getEstado());
		$complemento = ($Distribuidor->getComplemento());
		$sql = "INSERT INTO distribuidor (id, nome, cnpj, conta, telefone, email, senha, img, h_func_domingo, h_func_segunda, h_func_terca, h_func_quarta, h_func_quinta, h_func_sexta, h_func_sabado, membro_desde, cep, rua, numero, bairro, cidade, estado, complemento) VALUES ('$id', '$nome', '$cnpj', '$conta', '$telefone', '$email', '$senha', '$img', '$h_func_domingo', '$h_func_segunda', '$h_func_terca', '$h_func_quarta', '$h_func_quinta', '$h_func_sexta', '$h_func_sabado', '$membro_desde', '$cep', '$rua', '$numero', '$bairro', '$cidade', '$estado', '$complemento')";
		$conn->query($sql);
	}

	public function delete($Distribuidor){
 		$banco = new BDConexao();
		$conn = $banco->getConexao();
		$id = $Distribuidor->getId();
		$sql = "DELETE FROM  distribuidor WHERE id = $id";
		$conn->query($sql);
	}

	public function update($Distribuidor){
 		$banco = new BDConexao();
		$conn = $banco->getConexao();
		$id = $Distribuidor->getId();
		$nome = $Distribuidor->getNome();
		$cnpj = $Distribuidor->getCnpj();
		$conta = $Distribuidor->getConta();
		$telefone = $Distribuidor->getTelefone();
		$email = $Distribuidor->getEmail();
		$senha = $Distribuidor->getSenha();
		$img = $Distribuidor->getImg();
		$h_func_domingo = $Distribuidor->getH_func_domingo();
		$h_func_segunda = $Distribuidor->getH_func_segunda();
		$h_func_terca = $Distribuidor->getH_func_terca();
		$h_func_quarta = $Distribuidor->getH_func_quarta();
		$h_func_quinta = $Distribuidor->getH_func_quinta();
		$h_func_sexta = $Distribuidor->getH_func_sexta();
		$h_func_sabado = $Distribuidor->getH_func_sabado();
		$membro_desde = $Distribuidor->getMembro_desde();
		$cep = $Distribuidor->getCep();
		$rua = $Distribuidor->getRua();
		$numero = $Distribuidor->getNumero();
		$bairro = $Distribuidor->getBairro();
		$cidade = $Distribuidor->getCidade();
		$estado = $Distribuidor->getEstado();
		$complemento = $Distribuidor->getComplemento();
		$sql = "UPDATE distribuidor SET nome = '$nome', cnpj = '$cnpj', conta = '$conta', telefone = '$telefone', email = '$email', senha = '$senha', img = '$img', h_func_domingo = '$h_func_domingo', h_func_segunda = '$h_func_segunda', h_func_terca = '$h_func_terca', h_func_quarta = '$h_func_quarta', h_func_quinta = '$h_func_quinta', h_func_sexta = '$h_func_sexta', h_func_sabado = '$h_func_sabado', membro_desde = '$membro_desde', cep = '$cep', rua = '$rua', numero = '$numero', bairro = '$bairro', cidade = '$cidade', estado = '$estado', complemento = '$complemento' WHERE id = '$id'";
		$conn->query($sql);
	}

	public function select() {
		$banco = new BDConexao();
		$conn = $banco->getConexao();
		$sql = "SELECT * FROM distribuidor";
		$result = $conn->query($sql);
		$resposta = array();
		while ($linha = mysqli_fetch_array($result)) {
			$distribuidor = new Distribuidor();
			$distribuidor->setId($linha["id"]);
			$distribuidor->setNome($linha["nome"]);
			$distribuidor->setCnpj($linha["cnpj"]);
			$distribuidor->setConta($linha["conta"]);
			$distribuidor->setTelefone($linha["telefone"]);
			$distribuidor->setEmail($linha["email"]);
			$distribuidor->setSenha($linha["senha"]);
			$distribuidor->setImg($linha["img"]);
			$distribuidor->setH_func_domingo($linha["h_func_domingo"]);
			$distribuidor->setH_func_segunda($linha["h_func_segunda"]);
			$distribuidor->setH_func_terca($linha["h_func_terca"]);
			$distribuidor->setH_func_quarta($linha["h_func_quarta"]);
			$distribuidor->setH_func_quinta($linha["h_func_quinta"]);
			$distribuidor->setH_func_sexta($linha["h_func_sexta"]);
			$distribuidor->setH_func_sabado($linha["h_func_sabado"]);
			$distribuidor->setMembro_desde($linha["membro_desde"]);
			$distribuidor->setCep($linha["cep"]);
			$distribuidor->setRua($linha["rua"]);
			$distribuidor->setNumero($linha["numero"]);
			$distribuidor->setBairro($linha["bairro"]);
			$distribuidor->setCidade($linha["cidade"]);
			$distribuidor->setEstado($linha["estado"]);
			$distribuidor->setComplemento($linha["complemento"]);
			$resposta[] = $distribuidor;
		}
	return $resposta;
	}
}