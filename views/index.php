<?php
session_start();
require_once __DIR__ . '/../src/services/TransactionService.php';

$transactionService = new TransactionService();
$transactions = $transactionService->getAllTransactions();
$alertMessage = $_SESSION['alertMessage'] ?? '';
$alertType = $_SESSION['alertType'] ?? '';
unset($_SESSION['alertMessage'], $_SESSION['alertType']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion de Wallet</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1200px; margin: 0 auto; padding: 20px; background: #f5f5f5; }
        h1 { text-align: center; color: #333; }
        .section { background: white; padding: 15px; margin: 15px 0; border-radius: 5px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        form { display: grid; gap: 8px; }
        label { font-weight: bold; font-size: 0.9em; }
        input { padding: 8px; border: 1px solid #ddd; border-radius: 3px; }
        button { padding: 10px; background: #007bff; color: white; border: none; border-radius: 3px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .alert { padding: 10px; margin: 8px 0; border-radius: 3px; }
        .alert.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        table { width: 100%; border-collapse: collapse; background: white; margin-top: 10px; }
        th { background: #007bff; color: white; padding: 10px; text-align: left; }
        td { padding: 8px; border-bottom: 1px solid #ddd; }
        tr:hover { background: #f9f9f9; }
    </style>
</head>
<body>
    <h1>Gestion de Wallet</h1>

    <?php if ($alertMessage): ?>
        <div class="alert <?php echo htmlspecialchars($alertType); ?>">
            <?php echo htmlspecialchars($alertMessage); ?>
        </div>
    <?php endif; ?>

    <div class="section">
        <h2>Créer un Wallet</h2>
        <form method="POST" action="index.php?action=create-wallet">
            <label>Code: <input type="text" name="code" required></label>
            <label>Téléphone: <input type="tel" name="telephone" required></label>
            <label>Nom: <input type="text" name="nom" required></label>
            <label>Prénom: <input type="text" name="prenom" required></label>
            <label>Solde: <input type="number" name="solde" value="0" step="0.01"></label>
            <button type="submit">Créer Wallet</button>
        </form>
    </div>

    <div class="section">
        <h2>Dépôt</h2>
        <form method="POST" action="index.php?action=make-deposit">
            <label>Téléphone: <input type="tel" name="telephone_depot" required></label>
            <label>Montant: <input type="number" name="montant_depot" step="0.01" required></label>
            <button type="submit">Déposer</button>
        </form>
    </div>

    <div class="section">
        <h2>Retrait</h2>
        <form method="POST" action="index.php?action=make-withdrawal">
            <label>Téléphone: <input type="tel" name="telephone_retrait" required></label>
            <label>Montant: <input type="number" name="montant_retrait" step="0.01" required></label>
            <button type="submit">Retirer</button>
        </form>
    </div>

    <div class="section">
        <h2>Transactions</h2>
        <table>
            <thead>
                <tr><th>Titulaire</th><th>Téléphone</th><th>Code</th><th>Type</th><th>Montant</th><th>Frais</th><th>Date</th></tr>
            </thead>
            <tbody>
                <?php if (empty($transactions)): ?>
                    <tr><td colspan="7" style="text-align:center;">Aucune transaction</td></tr>
                <?php else: ?>
                    <?php foreach ($transactions as $tx): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($tx->nom . ' ' . $tx->prenom); ?></td>
                            <td><?php echo htmlspecialchars($tx->telephone); ?></td>
                            <td><?php echo htmlspecialchars($tx->code); ?></td>
                            <td><?php echo htmlspecialchars($tx->type); ?></td>
                            <td><?php echo number_format($tx->montant, 2, '.', ''); ?></td>
                            <td><?php echo number_format($tx->frais, 2, '.', ''); ?></td>
                            <td><?php echo htmlspecialchars($tx->dateHeure); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
