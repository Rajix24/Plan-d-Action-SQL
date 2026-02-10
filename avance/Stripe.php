<?php
include 'PaiementInterface.php';

class Stripe implements PaiementInterface{
  public function  payer($montant){
    return true;
  }


}