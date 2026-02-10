<?php
class Utilisateur{
    protected $nom; 
    protected $email;
    public static $counter = 0;

    public function __construct(){
        self::$counter++;
    }

}