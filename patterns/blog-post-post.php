<?php
/**
 * Title: The Avenue Letter: blog-post-post
 * Slug: merrow/blog-post-post
 * Categories: merrow
 */
?>
<!-- wp:group {"tagName":"article","className":"post"} -->
<article class="wp-block-group post"><!-- wp:html -->
<header class="post-head">
        <div class="container post-narrow">
          <p class="kicker">The Avenue Letter &middot; Merrow &amp; Lisle</p>
          <h1>{theme:post:title}</h1>
          <p class="post-meta"><span>From Greenwich Avenue</span><span>{theme:post:date}</span></p>
        </div>
      </header>

      <div class="container post-wide">
        <figure class="window post-lead">
          <img src="{theme:post:cover}" width="1200" height="800" alt="{theme:post:alt}">
        </figure>
      </div>
<!-- /wp:html -->

<!-- wp:group {"className":"container post-narrow"} -->
<div class="wp-block-group container post-narrow"><!-- wp:post-content {"className":"post-body"} /-->

<!-- wp:paragraph {"className":"post-back"} -->
<p class="post-back"><a class="link-arrow" href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Back to the Journal</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></article>
<!-- /wp:group -->
