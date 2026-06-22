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
        .alert { padding: 10px; margin: 8px 0; border-radius: 3px; display: none; }
        .alert.success { background: #d4edda; color: #155724; display: block; }
        .alert.error { background: #f8d7da; color: #721c24; display: block; }
        table { width: 100%; border-collapse: collapse; background: white; margin-top: 10px; }
        th { background: #007bff; color: white; padding: 10px; text-align: left; }
        td { padding: 8px; border-bottom: 1px solid #ddd; }
        tr:hover { background: #f9f9f9; }
    </style>
</head>
<body>
    <h1>Gestion de Wallet</h1>

    <div class="section">
        <h2>Créer un Wallet</h2>
        <form id="formCreateWallet">
            <div id="alertCreateWallet" class="alert"></div>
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
        <form id="formDeposit">
            <div id="alertDeposit" class="alert"></div>
            <label>Téléphone: <input type="tel" name="telephone_depot" required></label>
            <label>Montant: <input type="number" name="montant_depot" step="0.01" required></label>
            <button type="submit">Déposer</button>
        </form>
    </div>

    <div class="section">
        <h2>Retrait</h2>
        <form id="formWithdrawal">
            <div id="alertWithdrawal" class="alert"></div>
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
            <tbody id="transactionsBody">
                <tr><td colspan="7" style="text-align:center;">Aucune transaction</td></tr>
            </tbody>
        </table>
    </div>

    <script>
        const showAlert = (id, success, msg) => {
            const alert = document.getElementById(id);
            alert.textContent = msg;
            alert.className = 'alert ' + (success ? 'success' : 'error');
        };

        const fetch_post = async (url, formId, alertId) => {
            const form = document.getElementById(formId);
            form.onsubmit = async (e) => {
                e.preventDefault();
                try {
                    const res = await fetch(url, { method: 'POST', body: new FormData(form) });
                    const data = await res.json();
                    showAlert(alertId, data.success, data.success ? data.message : (data.errors?.join(', ') || data.message));
                    if (data.success) form.reset(), loadTransactions();
                } catch (err) {
                    showAlert(alertId, false, 'Erreur: ' + err.message);
                }
            };
        };

        const loadTransactions = async () => {
            try {
                const data = await fetch('index.php?action=get-transactions').then(r => r.json());
                const tbody = document.getElementById('transactionsBody');
                tbody.innerHTML = data.length ? data.map(tx => `
                    <tr>
                        <td>${tx.nom} ${tx.prenom}</td>
                        <td>${tx.telephone}</td>
                        <td>${tx.code}</td>
                        <td>${tx.type}</td>
                        <td>${parseFloat(tx.montant).toFixed(2)}</td>
                        <td>${parseFloat(tx.frais).toFixed(2)}</td>
                        <td>${new Date(tx.dateHeure).toLocaleString('fr-FR')}</td>
                    </tr>
                `).join('') : '<tr><td colspan="7" style="text-align:center;">Aucune transaction</td></tr>';
            } catch (err) {
                console.error(err);
            }
        };

        fetch_post('index.php?action=create-wallet', 'formCreateWallet', 'alertCreateWallet');
        fetch_post('index.php?action=make-deposit', 'formDeposit', 'alertDeposit');
        fetch_post('index.php?action=make-withdrawal', 'formWithdrawal', 'alertWithdrawal');
        window.addEventListener('load', loadTransactions);
    </script>
</body>
</html>
