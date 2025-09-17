<?php 
class Distribuidor{
	private $id;
	public function setId($newId){
		$this->id = $newId;
	}
	public function getId(){
		return $this->id;
	}

	private $nome;
	public function setNome($newNome){
		$this->nome = $newNome;
	}
	public function getNome(){
		return $this->nome;
	}

	private $cnpj;
	public function setCnpj($newCnpj){
		$this->cnpj = $newCnpj;
	}
	public function getCnpj(){
		return $this->cnpj;
	}

	private $conta;
	public function setConta($newConta){
		$this->conta = $newConta;
	}
	public function getConta(){
		return $this->conta;
	}

	private $telefone;
	public function setTelefone($newTelefone){
		$this->telefone = $newTelefone;
	}
	public function getTelefone(){
		return $this->telefone;
	}

	private $email;
	public function setEmail($newEmail){
		$this->email = $newEmail;
	}
	public function getEmail(){
		return $this->email;
	}

	private $senha;
	public function setSenha($newSenha){
		$this->senha = $newSenha;
	}
	public function getSenha(){
		return $this->senha;
	}

	private $img;
	public function setImg($newImg){
		$this->img = $newImg;
	}
	public function getImg(){
		return $this->img;
	}

	private $h_func_domingo;
	public function setH_func_domingo($newH_func_domingo){
		$this->h_func_domingo = $newH_func_domingo;
	}
	public function getH_func_domingo(){
		return $this->h_func_domingo;
	}

	private $h_func_segunda;
	public function setH_func_segunda($newH_func_segunda){
		$this->h_func_segunda = $newH_func_segunda;
	}
	public function getH_func_segunda(){
		return $this->h_func_segunda;
	}

	private $h_func_terca;
	public function setH_func_terca($newH_func_terca){
		$this->h_func_terca = $newH_func_terca;
	}
	public function getH_func_terca(){
		return $this->h_func_terca;
	}

	private $h_func_quarta;
	public function setH_func_quarta($newH_func_quarta){
		$this->h_func_quarta = $newH_func_quarta;
	}
	public function getH_func_quarta(){
		return $this->h_func_quarta;
	}

	private $h_func_quinta;
	public function setH_func_quinta($newH_func_quinta){
		$this->h_func_quinta = $newH_func_quinta;
	}
	public function getH_func_quinta(){
		return $this->h_func_quinta;
	}

	private $h_func_sexta;
	public function setH_func_sexta($newH_func_sexta){
		$this->h_func_sexta = $newH_func_sexta;
	}
	public function getH_func_sexta(){
		return $this->h_func_sexta;
	}

	private $h_func_sabado;
	public function setH_func_sabado($newH_func_sabado){
		$this->h_func_sabado = $newH_func_sabado;
	}
	public function getH_func_sabado(){
		return $this->h_func_sabado;
	}

	private $membro_desde;
	public function setMembro_desde($newMembro_desde){
		$this->membro_desde = $newMembro_desde;
	}
	public function getMembro_desde(){
		return $this->membro_desde;
	}

	private $cep;
	public function setCep($newCep){
		$this->cep = $newCep;
	}
	public function getCep(){
		return $this->cep;
	}

	private $rua;
	public function setRua($newRua){
		$this->rua = $newRua;
	}
	public function getRua(){
		return $this->rua;
	}

	private $numero;
	public function setNumero($newNumero){
		$this->numero = $newNumero;
	}
	public function getNumero(){
		return $this->numero;
	}

	private $bairro;
	public function setBairro($newBairro){
		$this->bairro = $newBairro;
	}
	public function getBairro(){
		return $this->bairro;
	}

	private $cidade;
	public function setCidade($newCidade){
		$this->cidade = $newCidade;
	}
	public function getCidade(){
		return $this->cidade;
	}

	private $estado;
	public function setEstado($newEstado){
		$this->estado = $newEstado;
	}
	public function getEstado(){
		return $this->estado;
	}

	private $complemento;
	public function setComplemento($newComplemento){
		$this->complemento = $newComplemento;
	}
	public function getComplemento(){
		return $this->complemento;
	}


}
?>