<?php
session_start();

require_once 'config/Database.php';
require_once 'models/User.php';
require_once 'models/Proposal.php';
require_once 'models/Offer.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Initialize models
$user = new User($db);
$proposal = new Proposal($db);
$offer = new Offer($db);

// Simple routing
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$action = isset($_GET['action']) ? $_GET['action'] : '';

// Handle login
if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($user->login($username, $password)) {
        $_SESSION['user_id'] = $user->id;
        $_SESSION['username'] = $user->username;
        $_SESSION['role'] = $user->role;
        $_SESSION['first_name'] = $user->first_name;
        $_SESSION['last_name'] = $user->last_name;

        if ($user->isClient()) {
            header('Location: index.php?page=client-dashboard');
        } else {
            header('Location: index.php?page=freelancer-dashboard');
        }
        exit();
    } else {
        $error_message = "Invalid username or password";
    }
}

// Handle logout
if ($action === 'logout') {
    session_destroy();
    header('Location: index.php');
    exit();
}

// Handle offer submission
if ($action === 'submit-offer' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
        header('Location: index.php');
        exit();
    }

    $offer->client_id = $_SESSION['user_id'];
    $offer->proposal_id = $_POST['proposal_id'];
    $offer->message = $_POST['message'];
    $offer->budget = $_POST['budget'];
    $offer->delivery_time = $_POST['delivery_time'];
    $offer->status = 'pending';

    if ($offer->create()) {
        $success_message = "Offer submitted successfully!";
    } else {
        $error_message = "You have already submitted an offer to this proposal!";
    }
}

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
$current_user = null;
if ($is_logged_in) {
    $current_user = new User($db);
    $current_user->getById($_SESSION['user_id']);
}

// Include header
include 'includes/header.php';

// Include the appropriate page content
switch($page) {
    case 'login':
        include 'pages/login.php';
        break;
    case 'client-dashboard':
        include 'pages/client-dashboard.php';
        break;
    case 'freelancer-dashboard':
        include 'pages/freelancer-dashboard.php';
        break;
    case 'proposals':
        include 'pages/proposals.php';
        break;
    case 'submit-offer':
        include 'pages/submit-offer.php';
        break;
    default:
        include 'pages/home.php';
        break;
}

// Include footer
include 'includes/footer.php';
?>
