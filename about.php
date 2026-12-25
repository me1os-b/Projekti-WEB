<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>About — Anili Car Rental</title>
    <meta
      name="description"
      content="About Anili Car Rental — premium mobility made simple."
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

    <main>
      <section id="about" class="block">
        <div class="container about">
          <div>
            <p class="eyebrow">About us</p>
            <h2 class="display-2">Premium mobility, made simple.</h2>
            <p class="lead" style="margin-top: 14px; max-width: 480px">
              RentAnili is a local car rental company built around one idea:
              renting a car should take a minute, not an afternoon. Flexible
              rentals, a well-kept fleet and a booking flow without surprises.
            </p>
            <ul class="about__list">
              <li>
                <span class="tick">✓</span>
                <div>
                  <strong>Clear prices</strong>
                  <p>
                    You see the exact total before you book. No hidden fees at
                    the counter.
                  </p>
                </div>
              </li>
              <li>
                <span class="tick">✓</span>
                <div>
                  <strong>Well-kept cars</strong>
                  <p>Every car is cleaned and checked between rentals.</p>
                </div>
              </li>
              <li>
                <span class="tick">✓</span>
                <div>
                  <strong>Real people</strong>
                  <p>
                    A friendly local team that answers the phone, day or night.
                  </p>
                </div>
              </li>
            </ul>
          </div>
          <div class="about__panel">
            <h3 class="display-2" style="font-size: clamp(1.5rem, 2.6vw, 2rem)">
              Free cancellation before pick-up.
            </h3>
            <p>
              Plans change. Cancel any time before you collect the car and you
              pay nothing.
            </p>
            <div class="stats" style="margin-top: 32px">
              <div>
                <strong>10k+</strong>
                <span>Happy rentals</span>
              </div>
              <div>
                <strong>4.9</strong>
                <span>Average rating</span>
              </div>
            </div>
          </div>
        </div>
      </section>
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
