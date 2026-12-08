<?php

class Crm {

    public $oportunidade;
    public $universidade;
    public $tipoPrograma;
    public $programa;
    public $modal;
    public $origem;
    public $servico;
    public $carga;
    public $campanha;
    public $msgErro;
    public $landingContent;
    public $landingIP;
    public $landingMedium;
    public $landingSource;
    public $landingTerm;
    public $formaIngresso;
    public $empresa;

    function getMsgErro() {
        return $this->msgErro;
    }

    function setMsgErro($msgErro) {
        $this->msgErro = $msgErro;
    }

    function getLandingContent() {
        return $this->landingContent;
    }

    function getLandingIP() {
        return $this->landingIP;
    }

    function getLandingMedium() {
        return $this->landingMedium;
    }

    function getLandingSource() {
        return $this->landingSource;
    }

    function getLandingTerm() {
        return $this->landingTerm;
    }

    function getFormaIngresso() {
        return $this->formaIngresso;
    }
    function getEmpresa(){
      return $this->empresa;
    }

    function setLandingContent($landingContent) {
        $this->landingContent = $landingContent;
    }

    function setLandingIP($landingIP) {
        $this->landingIP = $landingIP;
    }

    function setLandingMedium($landingMedium) {
        $this->landingMedium = $landingMedium;
    }

    function setLandingSource($landingSource) {
        $this->landingSource = $landingSource;
    }

    function setLandingTerm($landingTerm) {
        $this->landingTerm = $landingTerm;
    }

    function setFormaIngresso($formaIngresso) {
        $this->formaIngresso = $formaIngresso;
    }

    function getCampanha() {
        return $this->campanha;
    }

    function setCampanha($campanha) {
        $this->campanha = $campanha;
    }
    function setEmpresa($empresa){
      $this->empresa = $empresa;
    }

    function getOportunidade() {
        $oportunidade = $this->oportunidade;

        switch ($oportunidade) {
            case 'grad':
                $oportunidade = "PRE";
                break;
            case 'pos':
                $oportunidade = "POS";
                break;
            default:
        }
        return $oportunidade;
    }

    function getUniversidade() {
        return $this->universidade;
    }

    function getTipoPrograma() {
        return $this->tipoPrograma;
    }

    function getPrograma() {
        $programa = $this->programa;
        $programa = explode(";", $programa);
        $idPrograma = $programa[0];
        return $idPrograma;
    }

    function getModal() {
        $modal = $this->modal;

        switch ($modal) {
            case 'presencial':
                $modal = "PRES";
                break;
            case 'virtual':
                $modal = "VIR";
                break;
            case 'Semipresencial':
                $modal = "SEMI";
                break;
            default:
        }
        return $modal;
    }

    function getOrigem() {
        return $this->origem;
    }

    function getServico() {
        return $this->servico;
    }

    function getCarga() {
        return $this->carga;
    }

    function setOportunidade($oportunidade) {
        $this->oportunidade = $oportunidade;
    }

    function setUniversidade($universidade) {
        $this->universidade = $universidade;
    }

    function setTipoPrograma($tipoPrograma) {
        $this->tipoPrograma = $tipoPrograma;
    }

    function setPrograma($programa) {
        $this->programa = $programa;
    }

    function setModal($modal) {
        $this->modal = $modal;
    }

    function setOrigem($origem) {
        $this->origem = $origem;
    }

    function setServico($servico) {
        $this->servico = $servico;
    }

    function setCarga($carga) {
        $this->carga = $carga;
    }

}

?>
