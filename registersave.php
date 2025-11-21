<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$email) {
        echo "Invalid email address.";
        exit;
    }

    if (empty($full_name) || empty($password)) {
        echo "Please fill all fields.";
        exit;
    }

    $csv_file = 'users.csv';

    if (!file_exists($csv_file)) {
        $file = fopen($csv_file, 'w');
        if (!$file) {
            echo "Error: Can't create file.";
            exit;
        }
        fputcsv($file, ['full_name', 'email', 'password_hash', 'registered_at']);
        fclose($file);
    }

    $file_check = fopen($csv_file, 'r');
    if (!$file_check) {
        echo "Error: Can't open file for reading.";
        exit;
    }
    fgetcsv($file_check); // skip header
    while (($row = fgetcsv($file_check)) !== false) {
        if (strtolower($row[1]) === strtolower($email)) {
            fclose($file_check);
            echo "Email already registered.";
            exit;
        }
    }
    fclose($file_check);

    // Hash password securely
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $file = fopen($csv_file, 'a');
    if (!$file) {
        echo "Error: Can't open file for appending.";
        exit;
    }

    $registered_at = date('Y-m-d H:i:s');
    if (!fputcsv($file, [$full_name, $email, $hashed_password, $registered_at])) {
        fclose($file);
        echo "Error: Failed to write to file.";
        exit;
    }
    fclose($file);

    echo "Registration successful! , Go to Log in";
} else {
    echo "Invalid request method.";
}
?>
