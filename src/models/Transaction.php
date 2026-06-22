<?php

class Transaction
{
    public $id;
    public $wallet_id;
    public $code;
    public $montant;
    public $type;
    public $frais;
    public $dateHeure;

    public function __construct($wallet_id = null, $code = null, $montant = null, $type = null, $frais = 0)
    {
        $this->wallet_id = $wallet_id;
        $this->code = $code;
        $this->montant = $montant;
        $this->type = $type;
        $this->frais = $frais;
    }
}
