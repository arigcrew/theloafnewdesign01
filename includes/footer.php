</main>

<footer class="site-footer" role="contentinfo">
  <div class="shell">
    <div class="site-footer__top">
      <div class="site-footer__brand">
        <img src="<?= asset('img/logo-wreath.png') ?>" alt="" />
        <div class="mark"><?= htmlspecialchars($SITE['long_name']) ?></div>
        <p>A small kitchen in downtown Fernie. Brunch, pasta and Contemporary Neapolitan Pizza, made with care.</p>
      </div>

      <div class="site-footer__col">
        <h4>Visit</h4>
        <p><?= $SITE['address']['street'] ?><br>
           <?= $SITE['address']['city'] ?>, <?= $SITE['address']['region'] ?> <?= $SITE['address']['postal'] ?></p>
      </div>

      <div class="site-footer__col">
        <h4>Contact</h4>
        <ul>
          <li><a href="tel:<?= $SITE['phone_link'] ?>"><?= $SITE['phone'] ?></a></li>
          <li><a href="mailto:<?= $SITE['email'] ?>"><?= $SITE['email'] ?></a></li>
        </ul>
      </div>

      <div class="site-footer__col">
        <h4>Order</h4>
        <ul>
          <li><a href="<?= $SITE['order_url'] ?>" target="_blank" rel="noopener">Pickup</a></li>
          <li><a href="<?= $SITE['map_link'] ?>" target="_blank" rel="noopener">Directions</a></li>
        </ul>
      </div>
    </div>

    <div class="site-footer__bottom">
      <span>© <?= date('Y') ?> The Loaf Italian Restaurant</span>
      <span>Fernie, British Columbia</span>
    </div>
  </div>
</footer>

<script>
// Mobile nav toggle
(function() {
  const toggle = document.getElementById('nav-toggle');
  const nav = document.getElementById('mobile-nav');
  const backdrop = document.querySelector('.mobile-nav-backdrop');
  if (!toggle || !nav || !backdrop) return;

  const setState = (open) => {
    toggle.setAttribute('aria-expanded', String(open));
    nav.setAttribute('aria-hidden', String(!open));
    nav.classList.toggle('is-open', open);
    backdrop.classList.toggle('is-open', open);
    backdrop.hidden = !open;
    document.body.classList.toggle('mobile-nav-open', open);
    toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
  };

  toggle.addEventListener('click', () => setState(nav.getAttribute('aria-hidden') === 'true'));
  document.querySelectorAll('[data-mobile-nav-close]').forEach(el => {
    el.addEventListener('click', () => setState(false));
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && nav.getAttribute('aria-hidden') === 'false') setState(false);
  });
})();

// Reveal-on-scroll, no library.
(function() {
  const els = document.querySelectorAll('[data-reveal]');
  const reveal = el => el.classList.add('in');

  if (!('IntersectionObserver' in window)) {
    els.forEach(reveal);
    return;
  }

  // Reveal anything already in (or near) the initial viewport immediately
  const vh = window.innerHeight || document.documentElement.clientHeight;
  els.forEach(el => {
    const top = el.getBoundingClientRect().top;
    if (top < vh * 1.1) reveal(el);
  });

  const io = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        reveal(entry.target);
        io.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -6% 0px' });

  els.forEach(el => { if (!el.classList.contains('in')) io.observe(el); });
})();
</script>

</body>
</html>
