<?php

require_once __DIR__ . '/controllers/WalletController.php';

class Router
{
    private $controller;

    public function __construct()
    {
        $this->controller = new WalletController();
    }

    public function handleRequest()
    {
        $action = $_GET['action'] ?? '';

        switch ($action) {
            case 'create-wallet':
                $this->controller->createWallet();
                break;

            case 'make-deposit':
                $this->controller->makeDeposit();
                break;

            case 'make-withdrawal':
                $this->controller->makeWithdrawal();
                break;

            case 'get-transactions':
                $this->controller->getAllTransactions();
                break;

            default:
                // Charger la vue par défaut
                require __DIR__ . '/../views/index.php';
                break;
        }
    }
}
