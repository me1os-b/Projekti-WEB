<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Booking — Anili Car Rental</title>
    <meta
      name="description"
      content="Book your rental at Anili Car Rental — pick a car and reserve your dates."
    />
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <svg width="0" height="0" style="position: absolute" aria-hidden="true">
      <symbol id="car" viewBox="0 0 400 170" fill="none">
        <ellipse cx="200" cy="147" rx="168" ry="8" fill="rgba(0,0,0,.06)" />
        <path
          d="M28 118C28 100 40 98 56 96L84 60C90 51 100 46 111 46L268 46C280 46 291 51 298 60L326 96C342 98 354 101 358 116C359 120 359 124 358 128L344 128"
          stroke="currentColor"
          stroke-width="4"
          stroke-linecap="round"
          stroke-linejoin="round"
        />
        <path
          d="M42 128L330 128"
          stroke="currentColor"
          stroke-width="4"
          stroke-linecap="round"
        />
        <path
          d="M100 60L120 26C123 21 128 18 134 18L246 18C252 18 257 21 260 26L282 60"
          stroke="currentColor"
          stroke-width="3.5"
          stroke-linecap="round"
          stroke-linejoin="round"
        />
        <path
          d="M108 58L124 27L258 27L276 58Z"
          fill="currentColor"
          fillOpacity=".07"
        />
        <line
          x1="191"
          y1="27"
          x2="191"
          y2="58"
          stroke="currentColor"
          strokeOpacity=".3"
          strokeWidth="2"
        />
        <path
          d="M56 96L326 96"
          stroke="currentColor"
          strokeOpacity=".22"
          strokeWidth="2"
        />
        <path
          d="M186 96L186 128"
          stroke="currentColor"
          strokeOpacity=".16"
          strokeWidth="2"
        />
        <rect
          x="150"
          y="86"
          width="22"
          height="4"
          rx="2"
          fill="currentColor"
          fillOpacity=".55"
        />
        <path
          d="M96 58C92 53 92 47 98 44"
          stroke="currentColor"
          strokeWidth="2.5"
          strokeLinecap="round"
        />
        <circle
          cx="100"
          cy="128"
          r="22"
          fill="#fff"
          stroke="currentColor"
          strokeWidth="4"
        />
        <circle
          cx="100"
          cy="128"
          r="9"
          stroke="currentColor"
          strokeWidth="2.5"
        />
        <circle
          cx="300"
          cy="128"
          r="22"
          fill="#fff"
          stroke="currentColor"
          strokeWidth="4"
        />
        <circle
          cx="300"
          cy="128"
          r="9"
          stroke="currentColor"
          strokeWidth="2.5"
        />
      </symbol>
    </svg>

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

    <main class="booking">
      <div class="container">
        <a class="back" href="index.php">← Back to cars</a>

        <section class="car-panel" id="polo">
          <div class="car-box">
            <div class="car-box__media">
              <span class="badge">Economy</span>
              <svg
                viewBox="0 0 400 170"
                style="color: #1d1d1f"
                role="img"
                aria-label="Compact car"
              >
                <use href="#car" />
              </svg>
            </div>
            <div class="car-box__body">
              <p class="slide__meta">2023 · Automatic</p>
              <h1>Volkswagen Polo</h1>
              <div class="price">€35 <small>/day</small></div>
              <div class="car-box__list">
                <div><span>Seats</span><strong>5</strong></div>
                <div><span>Fuel</span><strong>Petrol</strong></div>
                <div><span>Gearbox</span><strong>Automatic</strong></div>
                <div><span>Year</span><strong>2023</strong></div>
              </div>
              <p class="lead" style="font-size: 14px">
                Free cancellation before pick-up. Full tank, A/C and 24/7
                roadside support included.
              </p>
            </div>
          </div>

          <form class="book-form" action="#" method="post">
            <h2>Book this car</h2>
            <input type="hidden" name="car" value="Volkswagen Polo" />
            <div class="form-row">
              <div class="field">
                <label for="from-polo">Pick-up</label
                ><input id="from-polo" name="from" type="date" required />
              </div>
              <div class="field">
                <label for="to-polo">Return</label
                ><input id="to-polo" name="to" type="date" required />
              </div>
            </div>
            <div class="field">
              <label for="name-polo">Full name</label
              ><input
                id="name-polo"
                name="name"
                type="text"
                autocomplete="name"
                required
              />
            </div>
            <div class="field">
              <label for="email-polo">Email</label
              ><input
                id="email-polo"
                name="email"
                type="email"
                autocomplete="email"
                required
              />
            </div>
            <div class="field">
              <label for="phone-polo">Phone</label
              ><input
                id="phone-polo"
                name="phone"
                type="tel"
                autocomplete="tel"
                required
              />
            </div>
            <button class="btn btn--primary" type="submit">
              Confirm booking
            </button>
            <p class="book-note">€35 per day · you only pay at pick-up</p>
          </form>
        </section>

        <section class="car-panel" id="cclass">
          <div class="car-box">
            <div class="car-box__media">
              <span class="badge">Comfort</span>
              <svg
                viewBox="0 0 400 170"
                style="color: #0a2d6e"
                role="img"
                aria-label="Sedan"
              >
                <use href="#car" />
              </svg>
            </div>
            <div class="car-box__body">
              <p class="slide__meta">2024 · Automatic</p>
              <h1>Mercedes C-Class</h1>
              <div class="price">€72 <small>/day</small></div>
              <div class="car-box__list">
                <div><span>Seats</span><strong>5</strong></div>
                <div><span>Fuel</span><strong>Diesel</strong></div>
                <div><span>Gearbox</span><strong>Automatic</strong></div>
                <div><span>Year</span><strong>2024</strong></div>
              </div>
              <p class="lead" style="font-size: 14px">
                Free cancellation before pick-up. Full tank, A/C and 24/7
                roadside support included.
              </p>
            </div>
          </div>

          <form class="book-form" action="#" method="post">
            <h2>Book this car</h2>
            <input type="hidden" name="car" value="Mercedes C-Class" />
            <div class="form-row">
              <div class="field">
                <label for="from-cclass">Pick-up</label
                ><input id="from-cclass" name="from" type="date" required />
              </div>
              <div class="field">
                <label for="to-cclass">Return</label
                ><input id="to-cclass" name="to" type="date" required />
              </div>
            </div>
            <div class="field">
              <label for="name-cclass">Full name</label
              ><input
                id="name-cclass"
                name="name"
                type="text"
                autocomplete="name"
                required
              />
            </div>
            <div class="field">
              <label for="email-cclass">Email</label
              ><input
                id="email-cclass"
                name="email"
                type="email"
                autocomplete="email"
                required
              />
            </div>
            <div class="field">
              <label for="phone-cclass">Phone</label
              ><input
                id="phone-cclass"
                name="phone"
                type="tel"
                autocomplete="tel"
                required
              />
            </div>
            <button class="btn btn--primary" type="submit">
              Confirm booking
            </button>
            <p class="book-note">€72 per day · you only pay at pick-up</p>
          </form>
        </section>

        <section class="car-panel" id="kodiaq">
          <div class="car-box">
            <div class="car-box__media">
              <span class="badge">Family</span>
              <svg
                viewBox="0 0 400 170"
                style="color: #6e6e73"
                role="img"
                aria-label="Family SUV"
              >
                <use href="#car" />
              </svg>
            </div>
            <div class="car-box__body">
              <p class="slide__meta">2022 · Manual</p>
              <h1>Skoda Kodiaq</h1>
              <div class="price">€58 <small>/day</small></div>
              <div class="car-box__list">
                <div><span>Seats</span><strong>7</strong></div>
                <div><span>Fuel</span><strong>Diesel</strong></div>
                <div><span>Gearbox</span><strong>Manual</strong></div>
                <div><span>Year</span><strong>2022</strong></div>
              </div>
              <p class="lead" style="font-size: 14px">
                Free cancellation before pick-up. Full tank, A/C and 24/7
                roadside support included.
              </p>
            </div>
          </div>

          <form class="book-form" action="#" method="post">
            <h2>Book this car</h2>
            <input type="hidden" name="car" value="Skoda Kodiaq" />
            <div class="form-row">
              <div class="field">
                <label for="from-kodiaq">Pick-up</label
                ><input id="from-kodiaq" name="from" type="date" required />
              </div>
              <div class="field">
                <label for="to-kodiaq">Return</label
                ><input id="to-kodiaq" name="to" type="date" required />
              </div>
            </div>
            <div class="field">
              <label for="name-kodiaq">Full name</label
              ><input
                id="name-kodiaq"
                name="name"
                type="text"
                autocomplete="name"
                required
              />
            </div>
            <div class="field">
              <label for="email-kodiaq">Email</label
              ><input
                id="email-kodiaq"
                name="email"
                type="email"
                autocomplete="email"
                required
              />
            </div>
            <div class="field">
              <label for="phone-kodiaq">Phone</label
              ><input
                id="phone-kodiaq"
                name="phone"
                type="tel"
                autocomplete="tel"
                required
              />
            </div>
            <button class="btn btn--primary" type="submit">
              Confirm booking
            </button>
            <p class="book-note">€58 per day · you only pay at pick-up</p>
          </form>
        </section>

        <section class="car-panel" id="rav4">
          <div class="car-box">
            <div class="car-box__media">
              <span class="badge">SUV</span>
              <svg
                viewBox="0 0 400 170"
                style="color: #0052cc"
                role="img"
                aria-label="Hybrid SUV"
              >
                <use href="#car" />
              </svg>
            </div>
            <div class="car-box__body">
              <p class="slide__meta">2024 · Automatic</p>
              <h1>Toyota RAV4</h1>
              <div class="price">€64 <small>/day</small></div>
              <div class="car-box__list">
                <div><span>Seats</span><strong>5</strong></div>
                <div><span>Fuel</span><strong>Hybrid</strong></div>
                <div><span>Gearbox</span><strong>Automatic</strong></div>
                <div><span>Year</span><strong>2024</strong></div>
              </div>
              <p class="lead" style="font-size: 14px">
                Free cancellation before pick-up. Full tank, A/C and 24/7
                roadside support included.
              </p>
            </div>
          </div>

          <form class="book-form" action="#" method="post">
            <h2>Book this car</h2>
            <input type="hidden" name="car" value="Toyota RAV4" />
            <div class="form-row">
              <div class="field">
                <label for="from-rav4">Pick-up</label
                ><input id="from-rav4" name="from" type="date" required />
              </div>
              <div class="field">
                <label for="to-rav4">Return</label
                ><input id="to-rav4" name="to" type="date" required />
              </div>
            </div>
            <div class="field">
              <label for="name-rav4">Full name</label
              ><input
                id="name-rav4"
                name="name"
                type="text"
                autocomplete="name"
                required
              />
            </div>
            <div class="field">
              <label for="email-rav4">Email</label
              ><input
                id="email-rav4"
                name="email"
                type="email"
                autocomplete="email"
                required
              />
            </div>
            <div class="field">
              <label for="phone-rav4">Phone</label
              ><input
                id="phone-rav4"
                name="phone"
                type="tel"
                autocomplete="tel"
                required
              />
            </div>
            <button class="btn btn--primary" type="submit">
              Confirm booking
            </button>
            <p class="book-note">€64 per day · you only pay at pick-up</p>
          </form>
        </section>
      </div>
    </main>

    <footer class="footer">
      <div class="container">
        <div class="footer__top">
          <div class="footer__about">
            <a href="index.php" class="brand"
              ><span class="brand__mark">R</span>RentAnili</a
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
