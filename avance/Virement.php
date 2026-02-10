<?php 
include 'PaiementInterface.php';
class Virement implements PaiementInterface{
  public function  payer($montant){
    return true ;
  }

}