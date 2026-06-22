<?php

require_once __DIR__ . '/../../Database.php';
require_once __DIR__ . '/../models/Transaction.php';

class TransactionRepository
{
    private $conn;
    private $table = 'transactions';

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Créer une transaction
    public function create(Transaction $transaction)
    {
        $query = "INSERT INTO " . $this->table . " (wallet_id, code, montant, type, frais) 
                  VALUES (:wallet_id, :code, :montant, :type, :frais)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':wallet_id', $transaction->wallet_id);
        $stmt->bindParam(':code', $transaction->code);
        $stmt->bindParam(':montant', $transaction->montant);
        $stmt->bindParam(':type', $transaction->type);
        $stmt->bindParam(':frais', $transaction->frais);

        return $stmt->execute();
    }

    // Récupérer toutes les transactions
    public function getAll()
    {
        $query = "SELECT t.*, w.nom, w.prenom, w.telephone FROM " . $this->table . " t
                  JOIN wallets w ON t.wallet_id = w.id
                  ORDER BY t.dateHeure DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        $transactions = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $transaction = new Transaction();
            $transaction->id = $row['id'];
            $transaction->wallet_id = $row['wallet_id'];
            $transaction->code = $row['code'];
            $transaction->montant = $row['montant'];
            $transaction->type = $row['type'];
            $transaction->frais = $row['frais'];
            $transaction->dateHeure = $row['dateHeure'];
            $transaction->nom = $row['nom'];
            $transaction->prenom = $row['prenom'];
            $transaction->telephone = $row['telephone'];
            $transactions[] = $transaction;
        }
        return $transactions;
    }

    // Récupérer les transactions d'un wallet
    public function getByWalletId($walletId)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE wallet_id = :wallet_id ORDER BY dateHeure DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':wallet_id', $walletId);
        $stmt->execute();

        $transactions = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $transaction = new Transaction();
            $transaction->id = $row['id'];
            $transaction->wallet_id = $row['wallet_id'];
            $transaction->code = $row['code'];
            $transaction->montant = $row['montant'];
            $transaction->type = $row['type'];
            $transaction->frais = $row['frais'];
            $transaction->dateHeure = $row['dateHeure'];
            $transactions[] = $transaction;
        }
        return $transactions;
    }
}
