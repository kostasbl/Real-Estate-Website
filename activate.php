<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verification</title>
</head>
<body>
    <h2>Enter the verification code sent to your email</h2>
    <form action="verify_code.php" method="post">
        <label for="code">Verification Code:</label>
        <input type="text" name="code" id="code" maxlength="5" required>
        <input type="submit" value="Verify">
    </form>
</body>
</html>

