<?php

require_once __DIR__ . '/../../Database.php';
require_once __DIR__ . '/../models/Wallet.php';

class WalletRepository
{
    private $conn;
    private $table = 'wallets';

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Créer un wallet
    public function create(Wallet $wallet)
    {
        $query = "INSERT INTO " . $this->table . " (code, telephone, nom, prenom, solde) 
                  VALUES (:code, :telephone, :nom, :prenom, :solde)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':code', $wallet->code);
        $stmt->bindParam(':telephone', $wallet->telephone);
        $stmt->bindParam(':nom', $wallet->nom);
        $stmt->bindParam(':prenom', $wallet->prenom);
        $stmt->bindParam(':solde', $wallet->solde);

        return $stmt->execute();
    }

    // Récupérer un wallet par téléphone
    public function findByTelephone($telephone)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE telephone = :telephone LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':telephone', $telephone);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $wallet = new Wallet();
            $wallet->id = $row['id'];
            $wallet->code = $row['code'];
            $wallet->telephone = $row['telephone'];
            $wallet->nom = $row['nom'];
            $wallet->prenom = $row['prenom'];
            $wallet->solde = $row['solde'];
            $wallet->created_at = $row['created_at'];
            $wallet->updated_at = $row['updated_at'];
            return $wallet;
        }
        return null;
    }

    // Récupérer un wallet par code
    public function findByCode($code)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE code = :code LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':code', $code);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $wallet = new Wallet();
            $wallet->id = $row['id'];
            $wallet->code = $row['code'];
            $wallet->telephone = $row['telephone'];
            $wallet->nom = $row['nom'];
            $wallet->prenom = $row['prenom'];
            $wallet->solde = $row['solde'];
            $wallet->created_at = $row['created_at'];
            $wallet->updated_at = $row['updated_at'];
            return $wallet;
        }
        return null;
    }

    // Vérifier si le téléphone existe
    public function telephoneExists($telephone)
    {
        return $this->findByTelephone($telephone) !== null;
    }

    // Vérifier si le code existe
    public function codeExists($code)
    {
        return $this->findByCode($code) !== null;
    }

    // Mettre à jour le solde
    public function updateSolde($walletId, $newSolde)
    {
        $query = "UPDATE " . $this->table . " SET solde = :solde WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':solde', $newSolde);
        $stmt->bindParam(':id', $walletId);

        return $stmt->execute();
    }

    // Récupérer tous les wallets
    public function getAll()
    {
        $query = "SELECT * FROM " . $this->table . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        $wallets = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $wallet = new Wallet();
            $wallet->id = $row['id'];
            $wallet->code = $row['code'];
            $wallet->telephone = $row['telephone'];
            $wallet->nom = $row['nom'];
            $wallet->prenom = $row['prenom'];
            $wallet->solde = $row['solde'];
            $wallet->created_at = $row['created_at'];
            $wallet->updated_at = $row['updated_at'];
            $wallets[] = $wallet;
        }
        return $wallets;
    }
}
