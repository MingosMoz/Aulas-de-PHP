<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
</head>

<body>
    <h1>Home Page</h1>
    <hr />
    <div>
        <?php if (!empty($invoice)): ?>
            <strong>Invoice ID:</strong> <?= htmlspecialchars($invoice['id']) ?> <br />
            <strong>Amount:</strong> <?= htmlspecialchars($invoice['amount']) ?> <br />
            <strong>User:</strong> <?= htmlspecialchars($invoice['full_name']) ?> <br />
        <?php else: ?>
            <em>No invoice found.</em>
        <?php endif; ?>
    </div>
</body>

</html>