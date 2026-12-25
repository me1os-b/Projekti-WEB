<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Services — Anili Car Rental</title>
    <meta
      name="description"
      content="Our services at Anili Car Rental — car rental add-ons and booking process."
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
      <section id="services" class="block block--subtle">
        <div class="container">
          <div class="section-head">
            <p class="eyebrow">Services</p>
            <h2 class="display-2">Everything you need on the road.</h2>
            <p class="lead">Simple add-ons you can pick when you book.</p>
          </div>
          <div class="cards">
            <article class="card">
              <div class="card__icon">
                <svg
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >
                  <rect x="3" y="4" width="18" height="17" rx="3" />
                  <path d="M8 2v4M16 2v4M3 10h18" />
                </svg>
              </div>
              <h3 class="heading-2">Daily &amp; weekly rental</h3>
              <p>
                Rent for a day, a week or longer, with better rates the longer
                you stay.
              </p>
            </article>
            <article class="card">
              <div class="card__icon">
                <svg
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >
                  <path d="M12 22s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12z" />
                  <circle cx="12" cy="10" r="2.5" />
                </svg>
              </div>
              <h3 class="heading-2">Airport pick-up</h3>
              <p>
                Your car waiting at arrivals, so you can skip the queue and go.
              </p>
            </article>
            <article class="card">
              <div class="card__icon">
                <svg
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >
                  <circle cx="12" cy="8" r="4" />
                  <path d="M4 21c0-4 4-6 8-6s8 2 8 6" />
                </svg>
              </div>
              <h3 class="heading-2">Driver on request</h3>
              <p>
                Prefer not to drive? Book a professional driver for the day.
              </p>
            </article>
            <article class="card">
              <div class="card__icon">
                <svg
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >
                  <path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9v-6z" />
                  <path d="M9 12l2 2 4-4" />
                </svg>
              </div>
              <h3 class="heading-2">Full insurance</h3>
              <p>
                Optional full coverage and 24/7 roadside assistance for peace of
                mind.
              </p>
            </article>
          </div>

          <h3 class="heading-2" style="margin: 64px 0 24px">How it works</h3>
          <ol class="steps">
            <li>
              <h4 class="heading-2">Pick your dates</h4>
              <p>Search by dates and see only the cars that are really free.</p>
            </li>
            <li>
              <h4 class="heading-2">Book in a minute</h4>
              <p>
                Reserve online, see the exact price up front and cancel any time
                before pick-up.
              </p>
            </li>
            <li>
              <h4 class="heading-2">Pick up and drive</h4>
              <p>
                Your car is ready when you arrive. Return it and you are done.
              </p>
            </li>
          </ol>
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
