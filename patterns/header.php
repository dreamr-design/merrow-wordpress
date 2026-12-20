<?php
/**
 * Title: Header
 * Slug: merrow/header
 * Categories: merrow
 * Block Types: core/template-part/header
 * Inserter: no
 */
?>
<!-- wp:html -->
<a class="skip" href="#main">Skip to content</a>

  <header class="site-header">
    <div class="container header-inner">
      <a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Merrow and Lisle, home">
        <svg class="logo-mark" viewBox="0 0 40 40" aria-hidden="true" fill="none" stroke="currentColor"><rect x="1.5" y="1.5" width="37" height="37" stroke-width="3"/><path d="M20 3v34M3 14h34M11.5 3v11M28.5 3v11" stroke-width="1.5"/></svg>
        <span class="logo-word">Merrow &amp; Lisle<small>Private Real Estate</small></span>
      </a>
      <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-nav">Menu <span class="menu-bars" aria-hidden="true"></span></button>
      <nav class="site-nav" id="site-nav" aria-label="Main">
        <ul>
          <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"{theme:current:/}>Home</a></li>
          <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#listings">Listings</a></li>
          <li><a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>"{theme:current:/pricing/}>Fees</a></li>
          <li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"{theme:current:/about/}>About</a></li>
          <li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"{theme:current:/blog/}>Journal</a></li>
          <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"{theme:current:/contact/}>Contact</a></li>
          <li class="nav-cta-mobile"><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Private valuation</a></li>
        </ul>
      </nav>
      <a class="btn btn-primary header-cta" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Private valuation</a>
    </div>
  </header>
<!-- /wp:html -->
