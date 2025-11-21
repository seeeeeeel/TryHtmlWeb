<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$email || empty($password)) {
        echo "<script>
                alert('Please enter a valid email and password.');
                window.history.back();
              </script>";
        exit;
    }

    $csv_file = 'users.csv';

    if (!file_exists($csv_file)) {
        echo "<script>
                alert('No users registered yet.');
                window.history.back();
              </script>";
        exit;
    }

    $file = fopen($csv_file, 'r');
    fgetcsv($file); // Skip header

    $found = false;

    while (($row = fgetcsv($file)) !== false) {
        $stored_fullname = $row[0];
        $stored_email = $row[1];
        $stored_hash = $row[2];

        if (strtolower($stored_email) === strtolower($email)) {
            $found = true;

            if (password_verify($password, $stored_hash)) {
                // Success!
                $_SESSION['user_email'] = $stored_email;
                $_SESSION['user_name'] = $stored_fullname;

                if ($stored_email === 'admin@example.com') {
                    $_SESSION['adminLoggedIn'] = true;
                }

                fclose($file);

                echo "<script>
                        alert('Login successful!');
                        window.location.href = 'Maindash.html';
                      </script>";
                exit;
            } else {
                fclose($file);
                echo "<script>
                        alert('Wrong email or password. Please try again.');
                        window.history.back();
                      </script>";
                exit;
            }
        }
    }
    fclose($file);

    if (!$found) {
        echo "<script>
                alert('Email not found. Please register first.');
                window.history.back()
              </script>";
    }
} else {
    echo "<script>
            alert('Invalid request method.');
            window.history.back();
          </script>";
}
?>
