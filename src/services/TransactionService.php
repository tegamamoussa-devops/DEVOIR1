<?php

require_once __DIR__ . '/../repository/TransactionRepository.php';
require_once __DIR__ . '/../repository/WalletRepository.php';
require_once __DIR__ . '/../models/Transaction.php';

class TransactionService
{
    private $transactionRepository;
    private $walletRepository;

    public function __construct()
    {
        $this->transactionRepository = new TransactionRepository();
        $this->walletRepository = new WalletRepository();
    }

    // Faire un dépôt
    public function makeDeposit($telephone, $montant)
    {
        $errors = [];

        // Vérifier que le montant est positif
        if (!is_numeric($montant) || $montant <= 0) {
            $errors[] = "Le montant doit être positif";
        }

        // Vérifier que le wallet existe
        $wallet = $this->walletRepository->findByTelephone($telephone);
        if (!$wallet) {
            $errors[] = "Le wallet associé à ce téléphone n'existe pas";
        }

        if (!empty($errors)) {
            return [
                'success' => false,
                'errors' => $errors
            ];
        }

        // Mettre à jour le solde
        $newSolde = $wallet->solde + $montant;
        $this->walletRepository->updateSolde($wallet->id, $newSolde);

        // Créer la transaction
        $transaction = new Transaction(
            $wallet->id,
            $wallet->code,
            $montant,
            'Dépôt',
            0
        );
        $this->transactionRepository->create($transaction);

        return [
            'success' => true,
            'message' => 'Dépôt effectué avec succès',
            'newSolde' => $newSolde
        ];
    }

    // Faire un retrait
    public function makeWithdrawal($telephone, $montant)
    {
        $errors = [];

        // Vérifier que le montant est positif
        if (!is_numeric($montant) || $montant <= 0) {
            $errors[] = "Le montant doit être positif";
        }

        // Vérifier que le wallet existe
        $wallet = $this->walletRepository->findByTelephone($telephone);
        if (!$wallet) {
            $errors[] = "Le wallet associé à ce téléphone n'existe pas";
        }

        if (!empty($errors)) {
            return [
                'success' => false,
                'errors' => $errors
            ];
        }

        // Calculer les frais (1% plafonné à 5000)
        $frais = min($montant * 0.01, 5000);
        $montantTotal = $montant + $frais;

        // Vérifier que le solde est suffisant
        if ($wallet->solde < $montantTotal) {
            return [
                'success' => false,
                'errors' => ['Solde insuffisant pour effectuer ce retrait (frais inclus)']
            ];
        }

        // Mettre à jour le solde
        $newSolde = $wallet->solde - $montantTotal;
        $this->walletRepository->updateSolde($wallet->id, $newSolde);

        // Créer la transaction
        $transaction = new Transaction(
            $wallet->id,
            $wallet->code,
            $montant,
            'Retrait',
            $frais
        );
        $this->transactionRepository->create($transaction);

        return [
            'success' => true,
            'message' => 'Retrait effectué avec succès',
            'frais' => $frais,
            'newSolde' => $newSolde
        ];
    }

    // Obtenir toutes les transactions
    public function getAllTransactions()
    {
        return $this->transactionRepository->getAll();
    }

    // Obtenir les transactions d'un wallet
    public function getWalletTransactions($walletId)
    {
        return $this->transactionRepository->getByWalletId($walletId);
    }
}
