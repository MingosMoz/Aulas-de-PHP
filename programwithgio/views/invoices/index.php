<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoices</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        table tr th,
        table tr td {
            border: 1px #eee solid;
            padding: 5px;
            text-align: left;
        }
        h1 {
            font-family: Arial, sans-serif;
        }
    </style>
</head>
<body>
    <h1>Invoices</h1>
    <hr />

    <?php
    // Mapear status numérico para mensagens
    $statusMap = [
        0 => 'Pending',
        1 => 'Paid',
        2 => 'Cancelled',
    ];
    ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Invoice Number</th>
                <th>Amount</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($invoices)): ?>
                <?php foreach ($invoices as $invoice): ?>
                    <tr>
                        <td><?= htmlspecialchars($invoice['id'] ?? '') ?></td>
                        <td><?= htmlspecialchars($invoice['invoice_number'] ?? '') ?></td>
                        <td><?= htmlspecialchars($invoice['amount'] ?? '') ?></td>
                        <td>
                            <?php
                            $status = $invoice['status'] ?? '';
                            echo htmlspecialchars($statusMap[$status] ?? (string)$status);
                            ?>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">No invoices found.</td>
                </tr>
            <?php endif ?>
        </tbody>
    </table>
</body>
</html>