<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login — Anili Car Rental</title>
    <meta
      name="description"
      content="Log in to Anili Car Rental — see and manage your bookings."
    />
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <header class="nav">
      <div class="container nav__inner">
        <a href="index.php" class="brand" aria-label="Anili Car Rental home">
          <span class="brand__mark">R</span>Anili Car Rental
        </a>

        <input
          type="checkbox"
          id="nav-toggle"
          class="nav__toggle"
          aria-label="Toggle menu"
        />
        <label for="nav-toggle" class="nav__burger" aria-hidden="true"
          ><span></span
        ></label>

        <nav class="nav__links" aria-label="Main">
          <a href="index.php">Home</a>
          <a href="about.php">About</a>
          <a href="services.php">Services</a>
          <a href="login.php" class="nav__login">Login</a>
          <a href="register.php">Register</a>
        </nav>
      </div>
    </header>

    <main class="auth">
      <form class="auth__card" action="#" method="post">
        <h1 class="display-2" style="font-size: 1.875rem">Welcome back</h1>
        <p class="lead">Log in to see and manage your bookings.</p>

        <div class="field">
          <label for="email">Email</label>
          <input
            id="email"
            name="email"
            type="email"
            autocomplete="email"
            placeholder="you@example.com"
            required
          />
        </div>
        <div class="field">
          <label for="password">Password</label>
          <input
            id="password"
            name="password"
            type="password"
            autocomplete="current-password"
            placeholder="••••••••"
            required
          />
          <button
            type="button"
            class="btn toggle-password"
            data-target="password"
          >
            Show
          </button>
        </div>

        <button class="btn btn--primary" type="submit">Login</button>
        <p class="auth__alt">
          New here? <a href="register.php">Create an account</a>
        </p>
      </form>
    </main>

    <footer class="footer">
      <div class="container">
        <div class="footer__top">
          <div class="footer__about">
            <a href="index.php" class="brand"
              ><span class="brand__mark">R</span>Anili Car Rental</a
            >
            <p>
              Premium mobility, made simple. Flexible rentals and a seamless
              booking experience.
            </p>
          </div>
          <div class="footer__cols">
            <div class="footer__col">
              <p>Explore</p>
              <a href="index.php">Home</a>
              <a href="about.php">About</a>
              <a href="services.php">Services</a>
            </div>
            <div class="footer__col">
              <p>Account</p>
              <a href="login.php">Login</a>
              <a href="register.php">Register</a>
            </div>
          </div>
        </div>
        <div class="footer__legal">
          &copy; 2026 Anili Car Rental. All rights reserved.
        </div>
      </div>
    </footer>

    <script src="main.js"></script>
  </body>
</html>
