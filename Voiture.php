<?php
class Voiture{
    private $marque;
    private $couleur;
    private $vitess;
    public function accelerer(){
        return $this->vitess+10;
    }
    public function afficherInfos(){}
}