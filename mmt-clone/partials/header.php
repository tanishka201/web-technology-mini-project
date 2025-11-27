<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Holiday Packages | Static UI</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <header class="site-header">
    <div class="container header-wrap">
      <div class="brand">
        <div class="logo">TWU</div>
        <div class="brand-text">
          <div class="brand-title">TripWithUs</div>
          <div class="brand-sub">Book your next journey on TripWithUs</div>
        </div>
      </div>
      <nav class="nav">
        <a href="holidays.html" class="nav-link active">Holidays</a>
        <a href="flights.html" class="nav-link">Flights</a>
        <a href="hotels.html" class="nav-link">Hotels</a>
        <a href="trains.html" class="nav-link">Trains</a>
        <a href="buses.html" class="nav-link">Buses</a>
      </nav>
      <div class="header-cta">
        <?php if (!empty($_SESSION['user'])): ?>
          <span class="user-name"><?php echo htmlspecialchars($_SESSION['user']); ?></span>
          <a class="btn btn-light" href="logout.php">Logout</a>
        <?php else: ?>
          <a class="btn btn-light" href="login.php">Login / Signup</a>
        <?php endif; ?>
      </div>
    </div>
  </header>
