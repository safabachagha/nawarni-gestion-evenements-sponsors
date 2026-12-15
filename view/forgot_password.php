<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
</head>
<body>
    <h2>Forgot Password</h2>
    <form action="verify_phone.php" method="POST">
        <label for="phone">Enter your phone number:</label><br>
        <input type="tel" id="phone" name="phone" required><br><br>
        <button type="submit">Send Code</button>
    </form>
</body>
</html>
