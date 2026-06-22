<?php

class Database
{
    private $host = 'localhost';
    private $db_name = 'wallet_db';
    private $user = 'root';
    private $password = '';
    private $conn;

    public function connect()
    {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                'mysql:host=' . $this->host . ';dbname=' . $this->db_name,
                $this->user,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->createTables();
        } catch (PDOException $e) {
            echo 'Erreur de connexion: ' . $e->getMessage();
        }

        return $this->conn;
    }

    private function createTables()
    {
        $sql = "
            CREATE TABLE IF NOT EXISTS wallets (
                id INT AUTO_INCREMENT PRIMARY KEY,
                code VARCHAR(50) UNIQUE NOT NULL,
                telephone VARCHAR(20) UNIQUE NOT NULL,
                nom VARCHAR(100) NOT NULL,
                prenom VARCHAR(100) NOT NULL,
                solde DECIMAL(15, 2) NOT NULL DEFAULT 0,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS transactions (
                id INT AUTO_INCREMENT PRIMARY KEY,
                wallet_id INT NOT NULL,
                code VARCHAR(50) NOT NULL,
                montant DECIMAL(15, 2) NOT NULL,
                type ENUM('Dépôt', 'Retrait') NOT NULL,
                frais DECIMAL(15, 2) DEFAULT 0,
                dateHeure TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (wallet_id) REFERENCES wallets(id) ON DELETE CASCADE
            );

            CREATE INDEX IF NOT EXISTS idx_telephone ON wallets(telephone);
            CREATE INDEX IF NOT EXISTS idx_code ON wallets(code);
        ";

        try {
            $this->conn->exec($sql);
        } catch (PDOException $e) {
            // Tables déjà créées, pas d'erreur
        }
    }
}
