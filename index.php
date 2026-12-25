<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Anili — Car rental</title>
    <meta
      name="description"
      content="Choose your dates, compare cars and book online. Clear prices, no surprises at the counter."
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
        <a href="index.php" class="brand" aria-label="Anili home">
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
      <section id="home" class="hero">
        <div class="container hero__grid">
          <div class="hero__copy">
            <p class="eyebrow">Anili Car Rental</p>
            <h1 class="display-1">The right car, ready when you are.</h1>
            <p class="lead">
              Choose your dates, compare cars and book online. Clear prices, no
              surprises at the counter.
            </p>
            <div class="hero__cta">
              <a class="btn btn--primary" href="booking.php#polo"
                >Explore cars</a
              >
              <a class="btn btn--outline" href="login.php">Login</a>
            </div>
            <div class="stats">
              <div><strong>40+</strong><span>Cars in the fleet</span></div>
              <div><strong>24/7</strong><span>Roadside support</span></div>
              <div>
                <strong>0&nbsp;€</strong><span>Cancel before pick-up</span>
              </div>
            </div>
          </div>

          <div
            class="slider"
            id="slider"
            aria-roledescription="carousel"
            aria-label="Featured cars"
          >
            <div class="slider__viewport">
              <div class="slider__track">
                <article
                  class="slide"
                  aria-roledescription="slide"
                  aria-label="1 of 4"
                >
                  <div class="slide__media">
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
                  <div class="slide__body">
                    <p class="slide__meta">2023 · Automatic</p>
                    <h3 class="slide__title">Volkswagen Polo</h3>
                    <div class="slide__specs">
                      <span>5 seats</span><span>Petrol</span><span>A/C</span>
                    </div>
                    <div class="slide__foot">
                      <div class="price">€35 <small>/day</small></div>
                      <a
                        class="btn btn--primary btn--sm"
                        href="booking.php#polo"
                        >Book</a
                      >
                    </div>
                  </div>
                </article>
                <article
                  class="slide"
                  aria-roledescription="slide"
                  aria-label="2 of 4"
                >
                  <div class="slide__media">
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
                  <div class="slide__body">
                    <p class="slide__meta">2024 · Automatic</p>
                    <h3 class="slide__title">Mercedes C-Class</h3>
                    <div class="slide__specs">
                      <span>5 seats</span><span>Diesel</span><span>A/C</span>
                    </div>
                    <div class="slide__foot">
                      <div class="price">€72 <small>/day</small></div>
                      <a
                        class="btn btn--primary btn--sm"
                        href="booking.php#cclass"
                        >Book</a
                      >
                    </div>
                  </div>
                </article>
                <article
                  class="slide"
                  aria-roledescription="slide"
                  aria-label="3 of 4"
                >
                  <div class="slide__media">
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
                  <div class="slide__body">
                    <p class="slide__meta">2022 · Manual</p>
                    <h3 class="slide__title">Skoda Kodiaq</h3>
                    <div class="slide__specs">
                      <span>7 seats</span><span>Diesel</span><span>A/C</span>
                    </div>
                    <div class="slide__foot">
                      <div class="price">€58 <small>/day</small></div>
                      <a
                        class="btn btn--primary btn--sm"
                        href="booking.php#kodiaq"
                        >Book</a
                      >
                    </div>
                  </div>
                </article>
                <article
                  class="slide"
                  aria-roledescription="slide"
                  aria-label="4 of 4"
                >
                  <div class="slide__media">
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
                  <div class="slide__body">
                    <p class="slide__meta">2024 · Automatic</p>
                    <h3 class="slide__title">Toyota RAV4</h3>
                    <div class="slide__specs">
                      <span>5 seats</span><span>Hybrid</span><span>A/C</span>
                    </div>
                    <div class="slide__foot">
                      <div class="price">€64 <small>/day</small></div>
                      <a
                        class="btn btn--primary btn--sm"
                        href="booking.php#rav4"
                        >Book</a
                      >
                    </div>
                  </div>
                </article>
              </div>
            </div>

            <button
              class="slider__btn slider__btn--prev"
              type="button"
              aria-label="Previous car"
            >
              &#8592;
            </button>
            <button
              class="slider__btn slider__btn--next"
              type="button"
              aria-label="Next car"
            >
              &#8594;
            </button>

            <div class="slider__dots">
              <button
                class="slider__dot"
                type="button"
                aria-label="Car 1"
                aria-current="true"
              ></button>
              <button
                class="slider__dot"
                type="button"
                aria-label="Car 2"
              ></button>
              <button
                class="slider__dot"
                type="button"
                aria-label="Car 3"
              ></button>
              <button
                class="slider__dot"
                type="button"
                aria-label="Car 4"
              ></button>
            </div>
          </div>
        </div>
      </section>

      <section class="block">
        <div class="container">
          <div class="cta">
            <h2 class="display-2">Plan your next trip today.</h2>
            <p>
              Free cancellation before pick-up. Log in to see all your bookings
              in one place.
            </p>
            <div class="cta__row">
              <a class="btn btn--primary" href="login.php">Login</a>
              <a class="btn btn--light" href="services.php">Our services</a>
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
