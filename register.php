<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Register — Anili Car Rental</title>
    <meta
      name="description"
      content="Create your Anili Car Rental account — cars, dates and booking management in one place."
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
        <h1 class="display-2" style="font-size: 1.875rem">Create account</h1>
        <p class="lead">Register to book and manage your rentals.</p>

        <div class="field">
          <label for="username">Username</label>
          <input
            type="text"
            id="username"
            name="username"
            placeholder="Username"
            required
          />
        </div>
        <div class="field">
          <label for="email">Email</label>
          <input
            type="email"
            id="email"
            name="email"
            placeholder="you@example.com"
            required
          />
        </div>
        <div class="field">
          <label for="password">Password</label>
          <input
            type="password"
            id="password"
            name="password"
            placeholder="Password"
            required
            minlength="6"
          />
          
          <button
            type="button"
            class="btn toggle-password"
            data-target="password"
          >
            Show
          </button>
        </div>
        </div>
         <div class="field">
          <label for="confirm-password">Confirm password</label>
          <input
            type="password"
            id="confirm-password"
            name="confirm-password"
            placeholder="Repeat your password"
            required
          />
        </div>
        <div class="field">
          <label for="role">Registration type</label>
          <select id="role" name="role" required>
            <option value="" disabled selected>Select...</option>
            <option value="customer">Customer</option>
            <option value="business">Business</option>
          </select>
        </div>
        <div class="field">
          <fieldset class="radio-group">
            <legend>Preferred contact method</legend>
            <label
              ><input type="radio" name="contact" value="email" required />
              Email</label
            >
            <label
              ><input type="radio" name="contact" value="phone" required />
              Phone</label
            >
          </fieldset>
        </div>
        <div class="field">
          <label class="checkbox-group">
            <input type="checkbox" name="terms" required /> I accept the terms
            and conditions
          </label>
        </div>
        <button type="submit" class="btn btn--primary">Register</button>
        <p class="auth__alt">
          Already have an account? <a href="login.php">Login</a>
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
