
<?php
session_start();

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Function to get logged in user data
function getLoggedInUser() {
    if (isLoggedIn()) {
        return [
            'id' => $_SESSION['user_id'],
            'username' => isset($_SESSION['username']) ? $_SESSION['username'] : '',
            'nama_lengkap' => isset($_SESSION['nama_lengkap']) ? $_SESSION['nama_lengkap'] : '',
            'email' => isset($_SESSION['email']) ? $_SESSION['email'] : ''
        ];
    }
    return null;
}

// Function to login user
function loginUser($user_data) {
    $_SESSION['user_id'] = $user_data['id'];
    $_SESSION['username'] = isset($user_data['username']) ? $user_data['username'] : '';
    $_SESSION['nama_lengkap'] = isset($user_data['nama_lengkap']) ? $user_data['nama_lengkap'] : '';
    $_SESSION['email'] = isset($user_data['email']) ? $user_data['email'] : '';
}

// Function to logout user
function logoutUser() {
    session_destroy();
    header('Location: index.php');
    exit();
}
?>
