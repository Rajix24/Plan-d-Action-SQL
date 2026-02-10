<?php
include 'PaiementInterface.php';
class Paypal implements PaiementInterface {
  public function  payer($montant){
    return true;
  }
}