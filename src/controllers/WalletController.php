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
            session_start();
            $code = $_POST['code'] ?? '';
            $telephone = $_POST['telephone'] ?? '';
            $nom = $_POST['nom'] ?? '';
            $prenom = $_POST['prenom'] ?? '';
            $solde = $_POST['solde'] ?? 0;

            $result = $this->walletService->createWallet($code, $telephone, $nom, $prenom, $solde);
            
            $_SESSION['alertType'] = $result['success'] ? 'success' : 'error';
            $_SESSION['alertMessage'] = $result['success'] ? $result['message'] : (isset($result['errors']) ? implode(', ', $result['errors']) : $result['message']);
            
            header('Location: index.php');
            exit;
        }
    }

    // Faire un dépôt
    public function makeDeposit()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            session_start();
            $telephone = $_POST['telephone_depot'] ?? '';
            $montant = $_POST['montant_depot'] ?? 0;

            $result = $this->transactionService->makeDeposit($telephone, $montant);
            
            $_SESSION['alertType'] = $result['success'] ? 'success' : 'error';
            $_SESSION['alertMessage'] = $result['success'] ? $result['message'] : (isset($result['errors']) ? implode(', ', $result['errors']) : $result['message']);
            
            header('Location: index.php');
            exit;
        }
    }

    // Faire un retrait
    public function makeWithdrawal()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            session_start();
            $telephone = $_POST['telephone_retrait'] ?? '';
            $montant = $_POST['montant_retrait'] ?? 0;

            $result = $this->transactionService->makeWithdrawal($telephone, $montant);
            
            $_SESSION['alertType'] = $result['success'] ? 'success' : 'error';
            $_SESSION['alertMessage'] = $result['success'] ? $result['message'] : (isset($result['errors']) ? implode(', ', $result['errors']) : $result['message']);
            
            header('Location: index.php');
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
