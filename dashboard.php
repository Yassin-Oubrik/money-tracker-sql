<?php

require_once "check_auth.php";
require_once "connexion.php";

$user_id = $_SESSION["user_id"];

// 1. Calculer le total des revenus
$sql = "SELECT SUM(amount) AS total_income
        FROM transactions
        WHERE user_id = ?
        AND type = 'income'";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$income = $result->fetch_assoc();

$total_income = $income["total_income"] ?? 0;

$stmt->close();


// 2. Calculer le total des dépenses
$sql = "SELECT SUM(amount) AS total_expense
        FROM transactions
        WHERE user_id = ?
        AND type = 'expense'";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$expense = $result->fetch_assoc();

$total_expense = $expense["total_expense"] ?? 0;

$stmt->close();


// 3. Calculer le solde
$balance = $total_income - $total_expense;
// 4. Dépenses par catégorie

$sql = "SELECT c.name, SUM(t.amount) AS total
        FROM transactions t
        INNER JOIN categories c ON t.category_id = c.id
        WHERE t.user_id = ?
        AND t.type = 'expense'
        GROUP BY c.id, c.name
        ORDER BY total DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

$expenses_by_category = $result->fetch_all(MYSQLI_ASSOC);

$stmt->close();
// 5. Dernières transactions

$sql = "SELECT t.id, t.amount, t.description,
               t.type, t.transaction_date,
               c.name AS category_name
        FROM transactions t
        INNER JOIN categories c ON t.category_id = c.id
        WHERE t.user_id = ?
        ORDER BY t.transaction_date DESC, t.id DESC
        LIMIT 5";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

$last_transactions = $result->fetch_all(MYSQLI_ASSOC);

$stmt->close();

?><!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - FinTrack</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <main class="dashboard">

        <!-- HEADER -->
        <div class="dashboard-header">
            <div>
                <h1>Dashboard</h1>
                <p>Bienvenue sur votre espace financier.</p>
            </div>
        </div>

        <!-- RÉSUMÉ FINANCIER -->
        <h2 class="dashboard-section-title">Résumé financier</h2>

        <div class="dashboard-cards">

            <div class="dashboard-card dashboard-income">
                <h3>Total des revenus</h3>
                <p>
                    <?= number_format($total_income, 2) ?> DH
                </p>
            </div>

            <div class="dashboard-card dashboard-expense">
                <h3>Total des dépenses</h3>
                <p>
                    <?= number_format($total_expense, 2) ?> DH
                </p>
            </div>

            <div class="dashboard-card dashboard-balance">
                <h3>Solde actuel</h3>
                <p>
                    <?= number_format($balance, 2) ?> DH
                </p>
            </div>

        </div>

        <!-- DERNIÈRES TRANSACTIONS -->
        <h2 class="dashboard-section-title">Dernières transactions</h2>

        <div class="dashboard-table-container">

            <?php if (count($last_transactions) > 0): ?>

                <table class="dashboard-table">

                    <thead>
                        <tr>
                            <th>Description</th>
                            <th>Montant</th>
                            <th>Type</th>
                            <th>Catégorie</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($last_transactions as $transaction): ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($transaction["description"]) ?>
                                </td>

                                <td>
                                    <?= number_format($transaction["amount"], 2) ?> DH
                                </td>

                                <td>
                                    <?php if ($transaction["type"] === "income"): ?>
                                        <span class="dashboard-type dashboard-type-income">
                                            Revenu
                                        </span>
                                    <?php else: ?>
                                        <span class="dashboard-type dashboard-type-expense">
                                            Dépense
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($transaction["category_name"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($transaction["transaction_date"]) ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            <?php else: ?>

                <p class="dashboard-empty">
                    Aucune transaction enregistrée.
                </p>

            <?php endif; ?>

        </div>

        <!-- DÉPENSES PAR CATÉGORIE -->
        <h2 class="dashboard-section-title">Dépenses par catégorie</h2>

        <div class="dashboard-table-container">

            <?php if (count($expenses_by_category) > 0): ?>

                <table class="dashboard-table">

                    <thead>
                        <tr>
                            <th>Catégorie</th>
                            <th>Total dépensé</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($expenses_by_category as $item): ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($item["name"]) ?>
                                </td>

                                <td>
                                    <?= number_format($item["total"], 2) ?> DH
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            <?php else: ?>

                <p class="dashboard-empty">
                    Aucune dépense enregistrée.
                </p>

            <?php endif; ?>

        </div>

        <!-- NAVIGATION -->
        <h2 class="dashboard-section-title">Navigation</h2>

        <div class="dashboard-navigation">

            <a href="incomes/index.php">
                Mes revenus
            </a>

            <a href="expenses/index.php">
                Mes dépenses
            </a>

            <a href="categories/index.php">
                Mes catégories
            </a>

            <a href="logout.php">
                Déconnexion
            </a>

        </div>

    </main>

</body>
</html>