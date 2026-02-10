<?php
class CompteBancaire{
    private $sold;

    public function deposit($amount){}
    public function retirer($amount){
        if ($this->sold < $amount) {
            echo 'you dont have money your sold is '.$this->sold . '';
        }
    }
}