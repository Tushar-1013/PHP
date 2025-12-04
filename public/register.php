<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register</title>
  <link rel="stylesheet" href="/PHP/public/css/style.css" />
</head>

<body>
  <div class="container">
    <form class="form-box" method="post" action="../../PHP/controllers/registerController.php">
      <h2>Register</h2>

      <label for="username">Username</label>
      <span>*</span>
      <input type="text" placeholder="Full Name" name="username" required />

      <label for="username">Email</label>
      <span>*</span>
      <input type="email" placeholder="Email" name="email" required />

      <label for="username">Password</label>
      <span>*</span>
      <input type="password" placeholder="Password" name="password" required />

      <label for="username">Confirm Password</label>
      <span>*</span>
      <input type="password" placeholder="Confirm Password" name="confirm" required />

      <button type="submit">Register</button>
      <p class="switch">
        Already have an account? <a href="/PHP/login">Login</a>
      </p>
    </form>
    <div id="toast"
      style="position: fixed; top: 20px; right: 20px; background-color: #4CAF50; color: white; padding: 12px 20px; border-radius: 5px; display: none;">
      Registration Successful!
    </div>

    <div id="toast2"
      style="position: fixed; top: 20px; right: 500px; background-color: #a09e89ff; color: white; padding: 12px 20px; border-radius: 5px; display: none;">
      Redirecting to login...
    </div>

    <script>
      // Check URL params
      const urlParams = new URLSearchParams(window.location.search);
      const success = urlParams.get('success');

      if (success) {
        const toast = document.getElementById('toast');
        toast.style.display = 'block';


        // Hide after 3 seconds
        setTimeout(() => {
          toast.style.display = 'none';

          // Remove the query string so toast doesn't appear again on reload
          const url = new URL(window.location);
          // url.searchParams.delete('success');
          window.history.replaceState({}, document.title, url);
        }, 3000);

        //     setTimeout(()=>{toast2.style.display ='block';}, 3000);

        //     setTimeout(() => {
        //       toast2.style.display = 'none';
        //       const url = new URL(window.location);
        //       window.history.replaceState({}, document.title, url);

        //     }, 6000);
      }
    </script>
  </div>
</body>

</html>