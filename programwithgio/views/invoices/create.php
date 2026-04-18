<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Invoice</title>
</head>
<body>
    <h1>Create Invoice</h1>
    <form action="/invoices/store" method="post">
        <label>Amount</label>
        <input type="text" name="amount" required>
        <button type="submit">Save</button>
    </form>
</body>
</html>