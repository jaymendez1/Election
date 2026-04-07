<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Simple Election System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white border-bottom">
    <div class="container">
        <a class="navbar-brand" href="index.php">Election System</a>
        <div class="navbar-nav">
            <a class="nav-link" href="positions.php">Positions</a>
            <a class="nav-link" href="candidates.php">Candidates</a>
            <a class="nav-link" href="voters.php">Voters</a>
            <a class="nav-link" href="voter_login.php">Voting</a>
            <a class="nav-link" href="results.php">Results</a>
            <a class="nav-link" href="winners.php">Winners</a>
        </div>
    </div>
</nav>
<div class="page-wrap container">
