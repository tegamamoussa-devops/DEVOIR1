<?php

class Wallet
{
    public $id;
    public $code;
    public $telephone;
    public $nom;
    public $prenom;
    public $solde;
    public $created_at;
    public $updated_at;

    public function __construct($code = null, $telephone = null, $nom = null, $prenom = null, $solde = 0)
    {
        $this->code = $code;
        $this->telephone = $telephone;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->solde = $solde;
    }
}
