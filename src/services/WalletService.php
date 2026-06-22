<?php

require_once __DIR__ . '/../repository/WalletRepository.php';
require_once __DIR__ . '/../models/Wallet.php';

class WalletService
{
    private $walletRepository;

    public function __construct()
    {
        $this->walletRepository = new WalletRepository();
    }

    // Créer un wallet avec validation
    public function createWallet($code, $telephone, $nom, $prenom, $solde = 0)
    {
        $errors = [];

        // Validation
        if (empty($code)) {
            $errors[] = "Le code est obligatoire";
        }

        if (empty($telephone)) {
            $errors[] = "Le téléphone est obligatoire";
        }

        if (empty($nom)) {
            $errors[] = "Le nom est obligatoire";
        }

        if (empty($prenom)) {
            $errors[] = "Le prénom est obligatoire";
        }

        if (!is_numeric($solde) || $solde < 0) {
            $errors[] = "Le solde doit être positif ou nul";
        }

        // Vérifier l'unicité du téléphone
        if (!empty($telephone) && $this->walletRepository->telephoneExists($telephone)) {
            $errors[] = "Le téléphone existe déjà";
        }

        // Vérifier l'unicité du code
        if (!empty($code) && $this->walletRepository->codeExists($code)) {
            $errors[] = "Le code existe déjà";
        }

        if (!empty($errors)) {
            return [
                'success' => false,
                'errors' => $errors
            ];
        }

        // Créer le wallet
        $wallet = new Wallet($code, $telephone, $nom, $prenom, $solde);
        $result = $this->walletRepository->create($wallet);

        return [
            'success' => $result,
            'message' => $result ? 'Wallet créé avec succès' : 'Erreur lors de la création du wallet'
        ];
    }

    // Obtenir un wallet par téléphone
    public function getWalletByTelephone($telephone)
    {
        return $this->walletRepository->findByTelephone($telephone);
    }

    // Obtenir un wallet par code
    public function getWalletByCode($code)
    {
        return $this->walletRepository->findByCode($code);
    }

    // Obtenir tous les wallets
    public function getAllWallets()
    {
        return $this->walletRepository->getAll();
    }
}
