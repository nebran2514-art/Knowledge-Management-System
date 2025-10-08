<!DOCTYPE html>
<html>
<head>
    <title>Administrator Login - Barangay ProfilePlus</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Notification styling */
        .notification {
            display: none;
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #f44336;
            color: white;
            padding: 15px;
            border-radius: 5px;
            z-index: 1000;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <div id="home" class="banner">
        <div class="navbar">
            <img src="logo.png" class="logo">
            <h1 class="title">Barangay ProfilePlus</h1>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><a href="#map">Map</a></li>
            </ul>
        </div>
        <div class="content">
            <h1>Admin Login</h1>
            <div class="login-box">
                <form action="admin_login.php" method="POST">
                    <input type="text" name="username" placeholder="Username" required><br><br>
                    <input type="password" name="password" placeholder="Password" required><br><br>
                    <div class="login-buttons">
                        <button type="button" onclick="window.location.href='login.php'"><span></span>Cancel</button>
                        <button type="submit"><span></span>Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Notification Popup -->
    <div id="notification" class="notification"></div>

    <?php
    session_start();
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "Profiling";

    // Create a connection
    $conn = new mysqli($servername, $username, $password, $database);

    // Check the connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // When the form is submitted
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Get the username and password from the form
        $inputUsername = $conn->real_escape_string($_POST['username']);
        $inputPassword = $_POST['password'];

        // Query to find the administrator with the provided username
        $sql = "SELECT * FROM administrators WHERE username = '$inputUsername'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            // Fetch the user data
            $admin = $result->fetch_assoc();

            // Verify the password
            if ($inputPassword === $admin['password']) {  // Ensure plain text match if no hashing
                // Password is correct
                $_SESSION['username'] = $admin['username'];
                $_SESSION['role'] = $admin['role'];
                header("Location: admin_dashboard.php"); // Redirect to the dashboard
                exit();
            } else {
                // Incorrect password
                $_SESSION['error_message'] = 'Incorrect password.';
                header("Location: admin_login.php");
                exit();
            }
        } else {
            // Username not found
            $_SESSION['error_message'] = 'Username not found.';
            header("Location: admin_login.php");
            exit();
        }
    }

    // Close the connection
    $conn->close();
    ?>

    <script>
        // Display notification if there is an error message in the session
        <?php if (isset($_SESSION['error_message'])) : ?>
            document.getElementById("notification").innerText = "<?php echo $_SESSION['error_message']; ?>";
            document.getElementById("notification").style.display = "block";

            // Remove the error message from the session after displaying it
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>
    </script>
</body>
</html>
