<?php defined( 'ABSPATH' ) || exit; ?>
<header id="navigation" data-section="navigation">
  <div class="nav__bar">
    <a class="nav__logo brand-lockup" href="<?php echo esc_url( edish_anchor( 'hero' ) ); ?>" aria-label="Edish, back to the top"><svg class="brand-lockup__svg" viewBox="0 0 860 182" aria-hidden="true"><rect x="0" y="0" width="100" height="22" class="bl-ink"/><rect x="0" y="80" width="76" height="22" class="bl-ink"/><rect x="0" y="160" width="100" height="22" class="bl-ink"/><rect x="137" y="0" width="23" height="182" fill="#CCA04A"/><text x="224" y="98" font-family="Geist, &quot;Geist Fallback&quot;, system-ui, sans-serif" font-size="94" font-weight="700" letter-spacing="14" class="bl-ink">EDISH</text><text x="226" y="166" font-family="Geist, &quot;Geist Fallback&quot;, system-ui, sans-serif" font-size="29" font-weight="500" letter-spacing="7.5" class="bl-sub">GLOBAL CAPABILITY PARTNER</text></svg></a>
    <nav aria-label="Main">
      <ul class="nav__links" data-items=":scope > li">
        <li><a class="m-link" href="<?php echo esc_url( edish_anchor( 'capabilities' ) ); ?>">Offerings</a></li>
        <li><a class="m-link" href="<?php echo esc_url( edish_anchor( 'industries' ) ); ?>">Industries</a></li>
        <li><a class="m-link" href="<?php echo esc_url( edish_anchor( 'case-studies' ) ); ?>">Case studies</a></li>
        <li><a class="m-link" href="<?php echo esc_url( edish_anchor( 'models' ) ); ?>">How we build</a></li>
        <li><a class="m-link" href="<?php echo esc_url( edish_anchor( 'council' ) ); ?>">Expert Council</a></li>
        <li><a class="m-link" href="<?php echo esc_url( edish_blog_url() ); ?>">Blogs</a></li>
      </ul>
    </nav>
    <a class="m-btn nav__cta" href="<?php echo esc_url( edish_anchor( 'contact' ) ); ?>"><span class="m-btn__label">Build with Edish</span></a>
    <button class="m-iconbtn nav__menu" type="button" aria-expanded="false" aria-controls="menu"><span class="sr-only">Open the menu</span><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M4 9h16M4 15h16"/></svg></button>
  </div>
  <div class="menu" id="menu" hidden>
    <img class="menu__mark" src="<?php echo esc_url( get_theme_file_uri( 'assets/logos/edish-connect-EI-mark-white.svg' ) ); ?>" alt="" width="160" height="182">
    <button class="m-iconbtn menu__close" type="button"><span class="sr-only">Close the menu</span><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
    <nav aria-label="Menu">
      <ul class="menu__links" data-items=":scope > li">
        <li><a class="m-text-3" href="<?php echo esc_url( edish_anchor( 'capabilities' ) ); ?>">Offerings</a></li>
        <li><a class="m-text-3" href="<?php echo esc_url( edish_anchor( 'industries' ) ); ?>">Industries</a></li>
        <li><a class="m-text-3" href="<?php echo esc_url( edish_anchor( 'case-studies' ) ); ?>">Case studies</a></li>
        <li><a class="m-text-3" href="<?php echo esc_url( edish_anchor( 'models' ) ); ?>">How we build</a></li>
        <li><a class="m-text-3" href="<?php echo esc_url( edish_anchor( 'council' ) ); ?>">Expert Council</a></li>
        <li><a class="m-text-3" href="<?php echo esc_url( edish_blog_url() ); ?>">Blogs</a></li>
      </ul>
    </nav>
    <a class="m-btn-2 menu__cta" href="<?php echo esc_url( edish_anchor( 'contact' ) ); ?>"><span class="m-btn__label">Build with Edish</span></a>
  </div>
</header>
