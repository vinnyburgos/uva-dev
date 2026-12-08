<?php

class Leads extends Crm {

    public $nome;
    public $sobrenome;
    public $tipoDoc;
    public $cpf;
    public $codPais;
    public $dddCel;
    public $cel;
    public $email;
    public $turno;
    public $campus;
    public $formaIngresso;
    public $dataCadastro;
    public $guid;
    public $empresa;

    function getDataCadastro() {
        return $this->dataCadastro;
    }

    function setDataCadastro($dataCadastro) {
        $this->dataCadastro = $dataCadastro;
    }

    function getFormaIngresso() {
        return $this->formaIngresso;
    }
    function getEmpresa(){
      return $this->empresa;
    }
    function setFormaIngresso($formaIngresso) {
        $this->formaIngresso = $formaIngresso;
    }

    function getNome() {
        $nome = $this->nome;
        $nome = explode(" ", $nome);
        $nome = $nome[0];
        return $nome;
    }

    function getSobrenome() {
        $sobrenome = $this->sobrenome;
        $pos = strpos($sobrenome, " ");
        $sobrenome = ($pos !== false) ? substr($sobrenome, ($pos + 1)) : "";
        return $sobrenome;
    }

    function getTipoDoc() {
        return $this->tipoDoc;
    }

    function getCpf() {
        $cpf = $this->cpf;
        $cpf = trim($cpf);
        $cpf = str_replace(".", "", $cpf);
        $cpf = str_replace("-", "", $cpf);
        return $cpf;
    }

    function getCodPais() {
        return $this->codPais;
    }

    function getDddCel() {
        $dddCel = $this->dddCel;
        $dddCel = substr($dddCel, 0, 4);
        $dddCel = str_replace(array('(', ')'), '', $dddCel);
        return $dddCel;
    }

    function getCel() {
        $cel = $this->cel;
        $cel = substr($cel, 4, 11);
        $cel = str_replace("-", "", $cel);
        $cel = str_replace(array('(', ')'), '', $cel);
        return $cel;
    }

    function getEmail() {
        return $this->email;
    }

    function getTurno() {
        return $this->turno;
    }

    function getCampus() {
        return $this->campus;
    }

    function setNome($nome) {
        $this->nome = $nome;
    }

    function setSobrenome($sobrenome) {
        $this->sobrenome = $sobrenome;
    }

    function setTipoDoc($tipoDoc) {
        $this->tipoDoc = $tipoDoc;
    }

    function setCpf($cpf) {
        $this->cpf = $cpf;
    }

    function setCodPais($codPais) {
        $this->codPais = $codPais;
    }

    function setDddCel($dddCel) {
        $this->dddCel = $dddCel;
    }

    function setCel($cel) {
        $this->cel = $cel;
    }

    function setEmail($email) {
        $this->email = $email;
    }

    function setTurno($turno) {
        $this->turno = $turno;
    }

    function setCampus($campus) {
        $this->campus = $campus;
    }
    function setEmpresa($empresa){
      $this->$empresa = $empresa;
    }

}

?>
