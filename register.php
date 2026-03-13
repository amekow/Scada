<?php
session_start();
require_once "db.php";

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = trim($_POST['user'] ?? '');
    $pass = $_POST['pass'] ?? '';
    $pass2 = $_POST['pass2'] ?? '';

    if (empty($user) || empty($pass) || empty($pass2)) {
        $error = 'Wszystkie pola są wymagane.';
    } elseif ($pass !== $pass2) {
        $error = 'Hasła nie są takie same.';
    } else {
        // Sprawdzenie czy użytkownik istnieje
        $stmt = $polaczenie->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $user);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = 'Użytkownik o takim loginie już istnieje.';
        } else {
            $stmt->close();
            // Bezpieczne haszowanie hasła
            $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
            
            $stmt = $polaczenie->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->bind_param("ss", $user, $hashed_pass);
            
            if ($stmt->execute()) {
                $success = 'Konto zostało utworzone. Możesz się zalogować.';
                
                // Obsługa przesyłania awatara
                if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
                    $avatars_dir = "avatary/";
                    // Tworzenie katalogu na awatary, jeśli nie istnieje
                    if (!is_dir($avatars_dir)) {
                        mkdir($avatars_dir, 0777, true);
                    }
                    
                    $check = getimagesize($_FILES["avatar"]["tmp_name"]);
                    if($check !== false) {
                        $target_file = $avatars_dir . $user . ".jpg"; // Zapisujemy zawsze jako login.jpg
                        move_uploaded_file($_FILES["avatar"]["tmp_name"], $target_file);
                    }
                }
            } else {
                $error = 'Wystąpił błąd podczas rejestracji.';
            }
        }
        if (isset($stmt) && $stmt instanceof mysqli_stmt) {
             $stmt->close();
        }
    }
}
?>
<!doctype html>
<html lang="pl" data-bs-theme="dark">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Rejestracja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        html, body {
            height: 100%;
        }
        .form-signin {
            max-width: 330px;
            padding: 1rem;
        }
        .form-signin .form-floating:focus-within {
            z-index: 2;
        }
        /* Style do zgrupowania pól tekstowych */
        #user { margin-bottom: -1px; border-bottom-right-radius: 0; border-bottom-left-radius: 0; }
        #pass { margin-bottom: -1px; border-radius: 0; }
        #pass2 { margin-bottom: 15px; border-top-left-radius: 0; border-top-right-radius: 0; }
    </style>
</head>
<body class="d-flex align-items-center py-4 bg-body-tertiary">
    <main class="form-signin w-100 m-auto">
        
        <form method="post" action="register.php" enctype="multipart/form-data">
            <h1 class="h3 mb-3 fw-normal">Create account</h1>

            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Błąd:</strong> <?= htmlspecialchars($error) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($success) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="form-floating">
                <input type="text" name="user" class="form-control" id="user" placeholder="Login" required />
                <label for="user">Login</label>
            </div>
            
            <div class="form-floating">
                <input type="password" name="pass" class="form-control" id="pass" placeholder="Password" required />
                <label for="pass">Password</label>
            </div>
            
            <div class="form-floating">
                <input type="password" name="pass2" class="form-control" id="pass2" placeholder="Confirm password" required />
                <label for="pass2">Confirm password</label>
            </div>

            <div class="mb-3 text-center">
                <label for="avatar" class="form-label text-secondary mb-1">Wybierz avatar (opcjonalnie)</label>
                <input class="form-control form-control-sm bg-dark text-light border-secondary" type="file" id="avatar" name="avatar" accept="image/*">
            </div>
            
            <button class="btn btn-primary w-100 py-2 mb-2" type="submit">Create account</button>
        </form>

        <form action="login.php" method="get">
            <button class="btn btn-primary w-100 py-2" type="submit">Login</button>
        </form>

        <p class="mt-5 mb-3 text-body-secondary">&copy; 2017–2025</p>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>