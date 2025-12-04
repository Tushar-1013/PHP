<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
    <link rel="stylesheet" href="/PHP/public/css/style.css" />
  </head>
  <body>
    <div class="container">
      <form class="form-box" action = "../../PHP/controllers/loginController.php" method="POST">
        <h2>Login</h2>
        <input type="email" placeholder="Email" name = "email" required />
        <input type="password" placeholder="Password" name = "password" required />
        <button type="submit">Login</button>
        <p class="switch">
          Don't have an account? <a href="/PHP/register">Register</a>
        </p>
      </form>
    </div>
  </body>
</html>
