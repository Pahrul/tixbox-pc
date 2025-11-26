<?php
if (!isset($_SESSION)) {
    session_start();
}

require_once __DIR__ . "/dbconnect.php";

//Session login
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

try {
    $stmt = db()->prepare("SELECT * FROM users");
    $stmt->execute();
    $users = $stmt->fetchAll();

    // cek hasilnya
    // print_r($users);
} catch (PDOException $e) {
    echo "Query error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" />
    <link rel="icon" href="../images/favicon-2.png" type="image/png" />
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <?php if (isset($_SESSION["error_message"])): ?>
        <div class="alert alert-danger text-center">
            <?= $_SESSION["error_message"];
            unset($_SESSION["error_message"]); ?>
        </div>
    <?php endif; ?>

    <div class="main-content">
        <!-- Kiri: Logo dan tulisan -->
        <div class="brand-area">
            <img src="../images/tixbox.jpeg" width="150%" height="150%" class="mb-2" alt="TixBox Logo">
            <div class="tixbox-brand">Tiket Box</div>
            <div class="tixbox-slogan">Pesen Tiket Mudah ya di TixBox</div>
        </div>

        <!-- Kanan: Form login -->
        <div class="login-container">
            <h5>Login Tiket Box</h5>
            <form action="../module/crud/prosesLogin.php" method="post">
                <?php if (isset($_GET['redirect'])): ?>
                    <input type="hidden" name="redirect" value="<?= htmlspecialchars($_GET['redirect']); ?>">
                <?php endif; ?>
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">
                <div class="mb-2">
                    <input type="email" class="form-control" name="email" placeholder="Email" required>
                </div>
                <div class="mb-2">
                    <input type="password" class="form-control" name="password" placeholder="Password" required>
                </div>
                <button type="submit" class="btn btn-tixbox-login">Log in</button>
            </form>

            <a href="../module/lupaPassword.php" class="forgot-password">Lupa Password ?</a>
            <div class="text-divider">or</div>
            <a href="../module/register.php" class="btn btn-tixbox-register">Register</a>
        </div>
    </div>

</body>

</html>