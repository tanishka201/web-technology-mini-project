<?php
$q = trim($_GET['to'] ?? '');
$dur = $_GET['duration'] ?? '';
$bud = $_GET['budget'] ?? '';

function inDuration($days, $sel){
  if($sel === '' ) return true;
  if($sel === '3-5') return $days >= 3 && $days <= 5;
  if($sel === '6-8') return $days >= 6 && $days <= 8;
  if($sel === '9-12') return $days >= 9 && $days <= 12;
  return true;
}
function inBudget($price, $sel){
  if($sel === '') return true;
  if($sel === 'lt-30000') return $price < 30000;
  if($sel === '30-60') return $price >= 30000 && $price <= 60000;
  if(strpos($sel, '>') === 0) return $price > 60000;
  return true;
}
function matchDestination($c, $q){
  if($q === '') return true;
  $q = strtolower(trim($q));
  $d = strtolower($c['destination'] ?? '');
  $t = strtolower($c['theme'] ?? '');
  $title = strtolower($c['title'] ?? '');
  return strpos($d, $q) !== false || strpos($t, $q) !== false || strpos($title, $q) !== false;
}

$cards = [
  [
    'destination' => 'bali', 'days' => 6, 'price' => 54999, 'theme' => 'beach',
    'img' => 'img-bali', 'title' => 'Bali Escape: Beaches & Temples', 'rating' => '4.6★',
    'sub' => '5N/6D • Flights • 3-star stays • Breakfast', 'href' => 'bali.html', 'priceText' => '₹54,999'
  ],
  [
    'destination' => 'kashmir', 'days' => 5, 'price' => 29499, 'theme' => 'hills',
    'img' => 'img-kashmir', 'title' => 'Kashmir Meadows & Lakes', 'rating' => '4.7★',
    'sub' => '4N/5D • Houseboat • Transfers • Breakfast', 'href' => 'kashmir.html', 'priceText' => '₹29,499'
  ],
  [
    'destination' => 'dubai', 'days' => 5, 'price' => 49999, 'theme' => 'city',
    'img' => 'img-dubai', 'title' => 'Dubai Highlights', 'rating' => '4.5★',
    'sub' => '4N/5D • City tour • Desert safari • Visa', 'href' => 'dubai.html', 'priceText' => '₹49,999'
  ],
  [
    'destination' => 'goa', 'days' => 4, 'price' => 18999, 'theme' => 'beach',
    'img' => 'img-goa', 'title' => 'Goa Chill & Thrill', 'rating' => '4.4★',
    'sub' => '3N/4D • Beach resort • Breakfast • Transfers', 'href' => 'goa.html', 'priceText' => '₹18,999'
  ],
];

$filtered = array_values(array_filter($cards, function($c) use ($q, $dur, $bud){
  return matchDestination($c, $q) && inDuration($c['days'], $dur) && inBudget($c['price'], $bud);
}));
$count = count($filtered);
?>
<?php include __DIR__ . '/partials/header.php'; ?>

  <div class="breadcrumbs">
    <div class="container">
      <nav aria-label="Breadcrumb">
        <ol class="crumbs">
          <li><a href="home.html">Home</a></li>
          <li><a href="holidays.html">Holidays</a></li>
          <li aria-current="page"><a href="index.php">Leisure Packages</a></li>
        </ol>
      </nav>
    </div>
  </div>

  <section class="hero">
    <div class="container">
      <div class="hero-card">
        <h1 class="hero-title">Find your perfect holiday package</h1>
        <p class="hero-sub">Handpicked itineraries. Best prices. Easy booking.</p>
        <form id="searchForm" class="search-form" method="get" action="index.php">
          <div class="field">
            <label for="fromInput">From</label>
            <input id="fromInput" name="from" type="text" placeholder="City or Airport" />
          </div>
          <div class="field">
            <label for="toInput">To</label>
            <input id="toInput" name="to" type="text" placeholder="Destination" value="<?php echo htmlspecialchars($q); ?>" />
          </div>
          <div class="field">
            <label for="dateInput">Start Date</label>
            <input id="dateInput" type="date" />
          </div>
          <div class="field">
            <label for="durationSelect">Duration</label>
            <select id="durationSelect" name="duration">
              <option value="" <?php echo $dur===''?'selected':''; ?>>Any</option>
              <option value="3-5" <?php echo $dur==='3-5'?'selected':''; ?>>3-5 days</option>
              <option value="6-8" <?php echo $dur==='6-8'?'selected':''; ?>>6-8 days</option>
              <option value="9-12" <?php echo $dur==='9-12'?'selected':''; ?>>9-12 days</option>
            </select>
          </div>
          <div class="field">
            <label for="budgetSelect">Budget</label>
            <select id="budgetSelect" name="budget">
              <option value="" <?php echo $bud===''?'selected':''; ?>>Any</option>
              <option value="lt-30000" <?php echo $bud==='lt-30000'?'selected':''; ?>>Below ₹30,000</option>
              <option value="30-60" <?php echo $bud==='30-60'?'selected':''; ?>>₹30,000 - ₹60,000</option>
              <option value=">60" <?php echo $bud==='>60'?'selected':''; ?>>Above ₹60,000</option>
            </select>
          </div>
          <div style="display:flex; gap:8px;">
            <button class="btn btn-primary search-btn" type="submit">Search Packages</button>
            <button class="btn btn-outline" type="submit" name="ssr" value="1">Server Search</button>
          </div>
        </form>
        <div class="hero-tags">
          <a class="tag" href="family.html">Family</a>
          <a class="tag" href="adventure.html">Adventure</a>
          <a class="tag" href="beach.html">Beach</a>
          <a class="tag" href="hills.html">Hills</a>
        </div>
      </div>
    </div>
  </section>

  <section class="offers">
    <div class="container">
      <div class="offer-strip">
        <div class="offer-card">
          <div class="offer-badge">Bank Offer</div>
          <div class="offer-text"><strong>Flat ₹5000 off</strong> on ICICI Credit Cards</div>
        </div>
        <div class="offer-card">
          <div class="offer-badge green">Deal</div>
          <div class="offer-text"><strong>Early Bird</strong> discounts on Summer packages</div>
        </div>
        <div class="offer-card">
          <div class="offer-badge blue">Cashback</div>
          <div class="offer-text"><strong>MMT Wallet</strong> up to ₹2000</div>
        </div>
      </div>
    </div>
  </section>

  <div class="sticky-tools">
    <div class="container sticky-wrap">
      <div class="chips">
        <a class="chip active" href="index.php">All</a>
        <a class="chip" href="international.html">International</a>
        <a class="chip" href="india.html">India</a>
        <a class="chip" href="budget.html">Budget</a>
        <a class="chip" href="luxury.html">Luxury</a>
        <a class="chip" href="weekend.html">Weekend</a>
      </div>
      <div class="right-tools">
        <div class="results-count"><?php echo $count . ($count === 1 ? ' package' : ' packages'); ?></div>
        <div class="sort">
          <label>Sort by</label>
          <select>
            <option>Popularity</option>
            <option>Price: Low to High</option>
            <option>Price: High to Low</option>
            <option>Duration</option>
          </select>
        </div>
      </div>
    </div>
  </div>

  <main class="container content">
    <aside class="sidebar">
      <div class="filter-card">
        <h3 class="filter-title">Price Range</h3>
        <div class="range">
          <input type="range" min="10000" max="200000" value="60000" />
          <div class="range-values">
            <span>₹10k</span>
            <span>₹2L</span>
          </div>
        </div>
      </div>

      <div class="filter-card">
        <h3 class="filter-title">Duration</h3>
        <ul class="checklist">
          <li><label><input type="checkbox"/> 1-3 days</label></li>
          <li><label><input type="checkbox"/> 4-6 days</label></li>
          <li><label><input type="checkbox"/> 7-10 days</label></li>
        </ul>
      </div>

      <div class="filter-card">
        <h3 class="filter-title">Theme</h3>
        <ul class="checklist">
          <li><label><input type="checkbox"/> Family</label></li>
          <li><label><input type="checkbox"/> Adventure</label></li>
          <li><label><input type="checkbox"/> Beach</label></li>
        </ul>
      </div>

      <div class="filter-card">
        <h3 class="filter-title">Star Rating</h3>
        <ul class="checklist">
          <li><label><input type="checkbox"/> ★★★★★</label></li>
          <li><label><input type="checkbox"/> ★★★★</label></li>
          <li><label><input type="checkbox"/> ★★★</label></li>
        </ul>
      </div>
    </aside>

    <section class="results">
      <div class="grid">
        <?php foreach ($filtered as $c): ?>
        <article class="card" data-destination="<?php echo htmlspecialchars($c['destination']); ?>" data-days="<?php echo (int)$c['days']; ?>" data-price="<?php echo (int)$c['price']; ?>" data-theme="<?php echo htmlspecialchars($c['theme']); ?>">
          <div class="card-media <?php echo htmlspecialchars($c['img']); ?>"></div>
          <div class="card-body">
            <div class="card-top">
              <h3 class="card-title"><?php echo htmlspecialchars($c['title']); ?></h3>
              <span class="rating"><?php echo htmlspecialchars($c['rating']); ?></span>
            </div>
            <p class="card-sub"><?php echo htmlspecialchars($c['sub']); ?></p>
            <div class="card-bottom">
              <div class="price">
                <span class="price-label">Starting from</span>
                <div class="price-value"><?php echo htmlspecialchars($c['priceText']); ?></div>
              </div>
              <a class="btn btn-outline" href="<?php echo htmlspecialchars($c['href']); ?>">View Details</a>
            </div>
          </div>
        </article>
        <?php endforeach; ?>
      </div>

      <nav class="pagination" aria-label="Pagination">
        <a href="#" class="page prev">Prev</a>
        <a href="#" class="page is-active">1</a>
        <a href="#" class="page">2</a>
        <a href="#" class="page">3</a>
        <a href="#" class="page next">Next</a>
      </nav>

      <section class="faqs">
        <h2 class="faq-title">Frequently Asked Questions</h2>
        <details class="faq-item">
          <summary>What is included in a holiday package?</summary>
          <p>Typically stays, select meals, transfers and sightseeing as listed on the package card.</p>
        </details>
        <details class="faq-item">
          <summary>Can I customize the itinerary?</summary>
          <p>Yes, packages are often customizable. Contact support to tailor the plan.</p>
        </details>
        <details class="faq-item">
          <summary>Do prices change?</summary>
          <p>Prices vary with demand, season and availability. Book early for better rates.</p>
        </details>
      </section>
    </section>
  </main>

<?php include __DIR__ . '/partials/footer.php'; ?>
