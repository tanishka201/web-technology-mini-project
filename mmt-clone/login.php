<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  if ($name !== '') {
    $_SESSION['user'] = $name;
  } elseif ($email !== '') {
    $_SESSION['user'] = $email;
  }
  header('Location: index.php');
  exit;
}
?>
<?php include __DIR__ . '/partials/header.php'; ?>

  <main class="container content" style="max-width:640px; padding:40px 16px;">
    <h1 style="margin-bottom:16px;">Login / Signup</h1>
    <form method="post" action="login.php" class="search-form" style="background:#fff; padding:24px; border:1px solid #e5e7eb; border-radius:12px;">
      <div class="field">
        <label for="name">Name</label>
        <input id="name" name="name" type="text" placeholder="Your name" />
      </div>
      <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" placeholder="you@example.com" />
      </div>
      <button class="btn btn-primary" type="submit">Continue</button>
    </form>
  </main>

<?php include __DIR__ . '/partials/footer.php'; ?>
