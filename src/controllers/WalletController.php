<?php

require_once __DIR__ . '/../services/WalletService.php';
require_once __DIR__ . '/../services/TransactionService.php';

class WalletController
{
    private $walletService;
    private $transactionService;

    public function __construct()
    {
        $this->walletService = new WalletService();
        $this->transactionService = new TransactionService();
    }

    // Créer un wallet
    public function createWallet()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $code = $_POST['code'] ?? '';
            $telephone = $_POST['telephone'] ?? '';
            $nom = $_POST['nom'] ?? '';
            $prenom = $_POST['prenom'] ?? '';
            $solde = $_POST['solde'] ?? 0;

            $result = $this->walletService->createWallet($code, $telephone, $nom, $prenom, $solde);
            echo json_encode($result);
            exit;
        }
    }

    // Faire un dépôt
    public function makeDeposit()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $telephone = $_POST['telephone_depot'] ?? '';
            $montant = $_POST['montant_depot'] ?? 0;

            $result = $this->transactionService->makeDeposit($telephone, $montant);
            echo json_encode($result);
            exit;
        }
    }

    // Faire un retrait
    public function makeWithdrawal()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $telephone = $_POST['telephone_retrait'] ?? '';
            $montant = $_POST['montant_retrait'] ?? 0;

            $result = $this->transactionService->makeWithdrawal($telephone, $montant);
            echo json_encode($result);
            exit;
        }
    }

    // Récupérer toutes les transactions
    public function getAllTransactions()
    {
        $transactions = $this->transactionService->getAllTransactions();
        echo json_encode($transactions);
        exit;
    }
}
