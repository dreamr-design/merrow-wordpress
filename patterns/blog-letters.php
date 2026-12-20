<?php
/**
 * Title: The Avenue Letter: Latest letters
 * Slug: merrow/blog-letters
 * Categories: merrow
 */
?>
<!-- wp:group {"tagName":"section","className":"section","ariaLabel":"Latest letters"} -->
<section class="wp-block-group section" aria-label="Latest letters"><!-- wp:query {"queryId":1,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"className":"container"} -->
<div class="wp-block-query container"><!-- wp:heading {"className":"sr-only"} -->
<h2 class="wp-block-heading sr-only" id="letters-title">Latest letters</h2>
<!-- /wp:heading -->

<!-- wp:post-template {"className":"post-list"} -->
<!-- wp:html -->
<article class="post-card">
              <figure class="post-card-photo">
                <img src="{theme:post:cover}" width="1200" height="800" loading="lazy" alt="{theme:post:alt}">
                <span class="plate">Letter</span>
              </figure>
              <div class="post-card-body">
                <p class="dossier-place">From Greenwich Avenue</p>
                <h3><a href="{theme:post:url}">{theme:post:title}</a></h3>
                <p class="post-card-excerpt">{theme:post:description}</p>
                <p class="post-card-by"><span>Merrow &amp; Lisle</span><span class="post-date">{theme:post:date}</span></p>
              </div>
            </article>
<!-- /wp:html -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"className":"pagination"} -->
<!-- wp:query-pagination-previous {"label":"\u0026larr; Newer letters","className":"pagination-step"} /-->

<!-- wp:query-pagination-next {"label":"Older letters \u0026rarr;","className":"pagination-step pagination-older"} /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->
