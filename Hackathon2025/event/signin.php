<?php
// Start session to store user login state
session_start();

// Database connection variables
$host = "localhost";
$db_username = "root";
$db_password = "";
$db_name = "ok";

// Connect to the database
$conn = new mysqli($host, $db_username, $db_password, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables for alerts
$userexists = false;
$registered = false;
$invalid = false;
$logged = false;

// Handle registration
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["signin"])) {
    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    // Check if user already exists
    $check_query = "SELECT * FROM cost WHERE username='$username' OR email='$email'";
    $result = $conn->query($check_query);

    if ($result->num_rows > 0) {
        $userexists = true;
    } else {
        $insert_query = "INSERT INTO cost (username, email, password) VALUES ('$username', '$email', '$password')";
        if ($conn->query($insert_query) === TRUE) {
            $registered = true;
        }
    }
}

// Handle login
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["login"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $userType = $_POST["userType"];

    $login_query = "SELECT * FROM cost WHERE username='$username'";
    $result = $conn->query($login_query);

   
        if ($result) {
            if ($result->num_rows === 1) {
                $row = $result->fetch_assoc();
                if ($password === $row['password']) {
                    $_SESSION["username"] = $username;
                    $logged = true;

                    if ($userType === 'student') {
                        header("Location: studentPage.html");
                        exit();
                    } elseif ($userType === 'organizer') {
                        header("Location: organizerPage.html");
                        exit();
                    }
                } else {
                    $invalid = true; // Password mismatch
                }
            } else {
                $invalid = true; // Username not found
            }
        } else {
            die("Query Error: " . $conn->error); // Debugging query error
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signin and login</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="sign.css">
</head>
<body>
    <div class="container">
        <div class="form-box login">
            <form action="signin.php" method="POST">
                <input type="hidden" name="login" value="1">
                <h1>Login</h1>

                <label for="userType">Signin as:</label>
<select id="userType" name="userType" required>
    <option value="" disabled selected>Select user type</option>
    <option value="student">Student</option>
    <option value="organizer">Organizer</option>
</select>

                <div class="input-box">
                    <input type="text" name="username" placeholder="Username" required>
                    <i class='bx bxs-user'></i>
                </div>
                <div class="input-box">
                    <input type="password"  name="password" placeholder="Password" required>
                    <i class='bx bxs-lock-alt' ></i>
                </div>
                <div class="forget-link">
                    <a href="#">Forget password?</a>
                </div>
                <button type="submit" class="btn">Login</button>  
                <p>or login with social platforms</p>
                <div class="social-icons">
                    <a href="#"><i class='bx bxl-google'></i></a>
                    <a href="#"><i class='bx bxl-facebook-square'></i></a>
                    <a href="#"><i class='bx bxl-github'></i></a>
                    <a href="#"><i class='bx bxl-linkedin-square'></i></a>
                </div>
            </form>
        </div>

        <div class="form-box Signin">
            <form action="" method="POST">
                <input type="hidden" name="signin" value="1">
                <h1>Signin</h1>

                <div class="input-box">
                    <input type="text" name="username" placeholder="Username" required>
                    <i class='bx bxs-user'></i>
                </div>
                <div class="input-box">
                    <input type="email" name="email" placeholder="Email" required>
                    <i class='bx bxs-envelope' ></i>
                </div>
                <div class="input-box">
                    <input type="password" name="password" placeholder="Password" required>
                    <i class='bx bxs-lock-alt' ></i>
                </div>
               

                <button type="submit" class="btn">Signin</button>  
                <p>or signin with social platforms</p>
                <div class="social-icons">
                    <a href="#"><i class='bx bxl-google'></i></a>
                    <a href="#"><i class='bx bxl-facebook-square'></i></a>
                    <a href="#"><i class='bx bxl-github'></i></a>
                    <a href="#"><i class='bx bxl-linkedin-square'></i></a>
                </div>
            </form>
        </div>

        <div class="toggle-box">
            <div class="toggle-panel toggle-left">  
                <h1>Hello, Welcome!</h1>  
                <p>Don't have an account?</p>
                <button class="btn signin-btn">Signin</button>
            </div>
            <div class="toggle-panel toggle-right">
                <h1>Welcome Back!</h1>  
                <p>Already have an account?</p>
                <button class="btn login-btn">Login</button>
            </div>
        </div>
    </div>

    <?php
    // Alerts for different statuses
    if ($userexists) {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Error:</strong> User already exists.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
    }

    if ($registered) {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Success:</strong> Registration completed!
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
    }

    if ($invalid) {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Error:</strong> Invalid credentials.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
    }
    if ($logged) {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Success:</strong> Login successful!
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
    }
    ?>

    <script >
        const container = document.querySelector('.container');
const signinBtn = document.querySelector('.signin-btn');
const loginBtn = document.querySelector('.login-btn');

signinBtn.addEventListener('click', () => {
    container.classList.add('active');
});

loginBtn.addEventListener('click', () => {
    container.classList.remove('active');
});
    </script>
</body>
</html>
