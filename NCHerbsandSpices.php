<?php
session_start();
require_once 'db_connect.php';

// Hardcoded credentials for the owner
$ownerUsername = 'ncpowderspices@gmail.com'; // Replace with actual username
$ownerPassword = 'admin123!'; // Replace with actual password

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == "login") {
            $username = $_POST['username'];
            $password = $_POST['password'];

            // Check if owner credentials
            if ($username === $ownerUsername && $password === $ownerPassword) {
                $_SESSION['username'] = $username;
                $_SESSION['role'] = 'owner';
                header("Location: dashboard.php");
                exit();
            } else {
                // Check regular user login
                $stmt = $conn->prepare("SELECT * FROM userTable WHERE email = ?");
                $stmt->bind_param("s", $username);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    $user = $result->fetch_assoc();
                    // First verify password
                    if (password_verify($password, $user['password'])) {
                        // Then check if account is enabled
                        if ($user['status'] === 'enabled') {
                            $_SESSION['username'] = $user['email'];
                            $_SESSION['role'] = 'user';
                            $_SESSION['user_id'] = $user['id'];
                            $_SESSION['name'] = $user['name'];
                            
                            // Store success message in session
                            $_SESSION['login_success'] = true;
                            $_SESSION['login_name'] = $user['name'];
                            header("Location: dashboard.php");
                            exit();
                        } else {
                            $error = "Your account is currently disabled. Please contact administrator.";
                        }
                    } else {
                        $error = "Invalid password!";
                    }
                } else {
                    $error = "Username not found!";
                }
                $stmt->close();
            }
        } elseif ($_POST['action'] == "register") {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];

            if ($password !== $confirm_password) {
                $error = "Passwords do not match!";
            } else {
                // Check if email already exists
                $stmt = $conn->prepare("SELECT * FROM userTable WHERE email = ?");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                if ($stmt->get_result()->num_rows > 0) {
                    $error = "Email already exists!";
                } else {
                    // Insert new user
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("INSERT INTO userTable (name, email, password, status) VALUES (?, ?, ?, 'disabled')");
                    $stmt->bind_param("sss", $name, $email, $hashed_password);
                    
                    if ($stmt->execute()) {
                        $success = "Registration successful! Please wait for admin to enable your account.";
                    } else {
                        $error = "Registration failed! Please try again.";
                    }
                }
                $stmt->close();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en" class="hydrated">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>N&C Herbs and Spices | Login</title>
    <link rel="icon" type="image/png" href="Images/LOGO.png">
    <link rel="stylesheet" href="style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <!-- Add SweetAlert2 CSS and JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <?php if (isset($success)): ?>
    <script>
        Swal.fire({
            title: 'Successfully Registered!',
            text: 'Please wait for admin approval to enable your account.',
            icon: 'success',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'NCHerbsandSpices.php';
            }
        });
    </script>
    <?php endif; ?>

    <div class="wrapper-container">
        <div class="wrapper">
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <h1>Login</h1>
                <?php if (isset($error)) { ?>
                    <div class="error-message"><?php echo $error; ?></div>
                <?php } ?>
                <div class="input-box">
                    <input type="text" name="username" placeholder="Username" required value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                    <i class='bx bxs-user'></i>
                </div>
                <div class="input-box">
                    <input type="password" name="password" placeholder="Password" required>
                    <i class='bx bxs-lock-alt'></i>
                </div>
                <input type="hidden" name="action" value="login">

                <div class="remember-forgot">
                    <label><input type="checkbox" name="remember"> Remember me</label>
                    <a href="#">Forgot password?</a>
                </div>

                <button type="submit" class="btn">Login</button>

                <div class="register-link">
                    <p>Don't have an account? <a href="#" id="opener">Register</a></p>
                </div>
            </form>
        </div>
    </div>

    <div class="wrapper-container" style="display: none;">
        <div class="wrapper1">
            <form method="POST" action="" id="registerForm" onsubmit="return validateForm()">
                <h1>Sign Up</h1>
                <?php if (isset($success)) { ?>
                    <div class="success-message"><?php echo $success; ?></div>
                <?php } ?>
                <?php if (isset($error)) { ?>
                    <div class="error-message"><?php echo $error; ?></div>
                <?php } ?>
    
                <div class="input-box">
                    <input type="text" name="name" placeholder="Name" required>
                    <i class='bx bxs-user'></i>
                </div>
                <div class="input-box">
                    <input type="email" name="email" placeholder="Email" required>
                    <i class='bx bxs-envelope'></i>
                </div>
                <div class="input-box">
                    <input type="password" name="password" id="password" placeholder="Password" required>
                    <i class='bx bxs-lock-alt'></i>
                </div>
                <div class="input-box">
                    <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>
                    <i class='bx bxs-lock-alt'></i>
                </div>
                <input type="hidden" name="action" value="register">
                <button type="submit" class="btn">Register</button>

                <div class="login-link">
                    <p>Already have an account? <a href="#" id="login-opener">Login</a></p>
                </div>
            </form>
        </div>
    </div>

    <script>
    function validateForm() {
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirm_password').value;

        if (password !== confirmPassword) {
            Swal.fire({
                title: 'Error!',
                text: 'Passwords do not match!',
                icon: 'error',
                confirmButtonColor: '#d33',
                confirmButtonText: 'OK'
            });
            return false;
        }
        return true;
    }

    // Show success message if registration was successful
    <?php if (isset($success)): ?>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            title: 'Successfully Registered!',
            text: 'Please wait for admin approval to enable your account.',
            icon: 'success',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'NCHerbsandSpices.php';
            }
        });
    });
    <?php endif; ?>

    // Show error message if there was an error
    <?php if (isset($error)): ?>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            title: 'Error!',
            text: '<?php echo addslashes($error); ?>',
            icon: 'error',
            confirmButtonColor: '#d33',
            confirmButtonText: 'OK'
        });
    });
    <?php endif; ?>
    </script>

    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    <script src="admin.js"></script>
</body>

</html>