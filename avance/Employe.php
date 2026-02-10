<?php
abstract class Employe{
    public $fix;
    public $bonne;
    public function getSalaire(){
        $res = $this->bonne + $this->fix;
        return $res;
    }
}