<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/menu-render.php';
$menu = loadMenu();
include __DIR__ . '/includes/header.php';
?>

<!-- ============================================================ HERO -->
<section class="hero">
  <img class="hero__wreath" src="<?= asset('img/logo-wreath.png') ?>" alt="" aria-hidden="true">
  <div class="shell">
    <div class="hero__inner">
      <div class="hero__eyebrow eyebrow" data-reveal>Fernie,&nbsp;British&nbsp;Columbia <span class="dot-sep">·</span> Est.&nbsp;2024</div>
      <h1 class="display hero__headline" data-reveal data-delay="1">A small kitchen, <em>in downtown</em> Fernie.</h1>
      <p class="lead hero__lead" data-reveal data-delay="2">
        Brunch plates, fresh pasta, and a Contemporary Neapolitan Pizza we ferment
        for seventy-two hours. The focaccia is shaped each morning from the same dough.
      </p>
      <div class="hero__cta" data-reveal data-delay="3">
        <a class="btn btn--ink" href="<?= $SITE['order_url'] ?>" target="_blank" rel="noopener">
          Order online <span class="arrow">→</span>
        </a>
        <a class="btn" href="#menu">See the menu</a>
      </div>

      <dl class="hero__meta" data-reveal data-delay="4">
        <div>
          <dt>Open daily</dt>
          <dd>10am to 10pm</dd>
        </div>
        <div>
          <dt>Find us</dt>
          <dd><?= $SITE['address']['street'] ?><br><?= $SITE['address']['city'] ?>, <?= $SITE['address']['region'] ?></dd>
        </div>
        <div>
          <dt>Call</dt>
          <dd><a href="tel:<?= $SITE['phone_link'] ?>" class="linklike"><?= $SITE['phone'] ?></a></dd>
        </div>
      </dl>
    </div>
  </div>
</section>

<!-- ============================================================ STORY -->
<section class="story" id="story">
  <div class="shell">
    <div class="story__grid">
      <div class="story__label">
        <div class="eyebrow" data-reveal>About us · 01</div>
      </div>
      <div class="story__body" data-reveal data-delay="1">
        <p>The Loaf sits in a quiet, high-ceilinged room in the heart of Fernie. We took over the space a couple of years ago and have been cooking the food we love to eat ever since.</p>
        <p>We are <em>not from Italy</em>. We just trust good ingredients, change the menu often, and bake the focaccia every morning from the same dough we use for our pizza.</p>
      </div>
    </div>
  </div>
</section>

<!-- ============================================================ BRUNCH CALLOUT -->
<section class="brunch" id="brunch-section">
  <div class="shell">
    <div class="brunch__inner">
      <div class="brunch__copy" data-reveal>
        <div class="eyebrow" style="margin-bottom: 28px;">Brunch · the heart of it</div>
        <h2 class="display">A <em>focaccia</em> we shape each morning.</h2>
        <p>Pizza dough, slow-fermented, then pressed and proofed overnight into focaccia.
          It cools just in time for breakfast. Eggs over crispy potato, smoked salmon on
          toasted slices, and a French toast that wants to be tiramisu.</p>
        <p>Sandwiches stay on through the afternoon, until five.</p>

        <dl class="brunch__hours">
          <div>
            <dt>Monday – Friday</dt>
            <dd>Brunch until 1pm</dd>
          </div>
          <div>
            <dt>Saturday – Sunday</dt>
            <dd>Brunch until 3pm</dd>
          </div>
          <div>
            <dt>Focaccia Sandwich</dt>
            <dd>Available until 5pm</dd>
          </div>
        </dl>
      </div>

      <figure class="brunch__visual" data-reveal data-delay="1">
        <img class="brunch__photo" src="<?= asset('img/focaccia.png') ?>" alt="A fresh-baked focaccia, scored and topped with rosemary and sea salt." />
        <figcaption class="caption">
          <span>No. 01</span>
          <span>Focaccia, daily</span>
        </figcaption>
      </figure>
    </div>
  </div>
</section>

<!-- ============================================================ MENU -->
<section class="menu" id="menu">
  <div class="shell">
    <div class="menu__header" data-reveal>
      <div>
        <div class="eyebrow" style="margin-bottom: 18px;">The Menu</div>
        <h2 class="display">Read it like <em>a small book</em>.</h2>
      </div>
      <ul class="menu__tags" aria-label="Menu tag legend">
        <?php foreach ($menu['tagLegend'] as $code => $meaning): ?>
          <li><b><?= htmlspecialchars($code) ?></b> <?= htmlspecialchars($meaning) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <?php foreach ($menu['sections'] as $i => $section): ?>
      <?= renderSection($section, $i) ?>
    <?php endforeach; ?>

    <div style="margin-top: 80px; text-align: center;" data-reveal>
      <a class="btn btn--ink" href="<?= $SITE['order_url'] ?>" target="_blank" rel="noopener">
        Order online <span class="arrow">→</span>
      </a>
    </div>
  </div>
</section>

<!-- ============================================================ VISIT -->
<section class="visit" id="visit">
  <div class="shell">
    <div class="visit__inner">
      <div class="visit__copy" data-reveal>
        <div class="eyebrow" style="margin-bottom: 18px;">Visit</div>
        <h2 class="display">Come <em>sit</em> with us.</h2>

        <div class="visit__group">
          <div class="visit__label">Address</div>
          <div class="visit__value">
            <a href="<?= $SITE['map_link'] ?>" target="_blank" rel="noopener" class="linklike">
              <?= $SITE['address']['street'] ?><br>
              <?= $SITE['address']['city'] ?>, <?= $SITE['address']['region'] ?> <?= $SITE['address']['postal'] ?>
            </a>
          </div>
        </div>

        <div class="visit__group">
          <div class="visit__label">Phone</div>
          <div class="visit__value">
            <a href="tel:<?= $SITE['phone_link'] ?>"><?= $SITE['phone'] ?></a>
          </div>
        </div>

        <div class="visit__group">
          <div class="visit__label">Open daily</div>
          <dl class="visit__hours">
            <?php
              $grouped = ['Monday – Sunday' => '10am – 10pm'];
              foreach ($grouped as $days => $time):
            ?>
              <dt><?= htmlspecialchars($days) ?></dt>
              <dd><?= htmlspecialchars($time) ?></dd>
            <?php endforeach; ?>
          </dl>
        </div>

        <div class="visit__group">
          <a class="btn btn--ink" href="<?= $SITE['order_url'] ?>" target="_blank" rel="noopener">
            Order for pickup <span class="arrow">→</span>
          </a>
        </div>
      </div>

      <div class="visit__map" data-reveal data-delay="1" aria-label="Map showing The Loaf in Fernie">
        <iframe
          src="<?= $SITE['map_embed'] ?>"
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          allowfullscreen
          title="Map to The Loaf">
        </iframe>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
