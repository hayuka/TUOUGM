<div class="press-kit">
<?php
$press_article_locale = get_locale();
$press_article_link = static function ( $slug ) use ( $press_article_locale ) {
	if ( ! function_exists( 'bogo_get_page_by_path' ) ) {
		return '';
	}

	$page = bogo_get_page_by_path( 'press/' . $slug, $press_article_locale, 'page' );
	if ( ! $page || 'publish' !== get_post_status( $page ) || bogo_get_post_locale( $page->ID ) !== $press_article_locale ) {
		return '';
	}

	$parent = get_post( wp_get_post_parent_id( $page->ID ) );
	if ( ! $parent || 'press' !== $parent->post_name ) {
		return '';
	}

	return get_permalink( $page );
};
?>
<div class="press-kit__masthead">
<p class="press-kit__eyebrow">PRESS / MEDIA KIT</p>
<h1 class="press-kit__title">THE ULTIMATE SIN OF UNBUILT GUNPLA MOUNTAIN</h1>
<p class="press-kit__tagline">Born from Hardcore. Built on Gunpla. Driven by Noise.</p>
<p class="press-kit__reading">TUOUGM is pronounced “Too-Oh-G-M”.</p>
</div>

<section class="press-kit__section" aria-labelledby="press-overview-en">
<h2 id="press-overview-en">01. PROJECT OVERVIEW</h2>
<h3>THE ULTIMATE SIN OF UNBUILT GUNPLA MOUNTAIN (TUOUGM)</h3>
<p><strong>Born from Hardcore. Built on Gunpla. Driven by Noise.</strong></p>
<p>TUOUGM (pronounced "Too-Oh-G-M") is a music project from Japan built around Gunpla culture.</p>
<p>Rooted in the Japanese hardcore punk scene of the 1980s, TUOUGM creates genre-bending music that draws from punk, metal, alternative rock, electronic music, and beyond.</p>
<p>From the thrill of building model kits to the obsession with collecting and stacking unopened boxes, TUOUGM turns the experiences of Gunpla enthusiasts into music filled with energy, humor, and attitude.</p>
</section>

<section class="press-kit__section" aria-labelledby="press-bio-en">
<h2 id="press-bio-en">02. ARTIST BIOGRAPHY</h2>
<div class="press-kit__copy-grid">
<div>
<h3>Biography</h3>
<p>TUOUGM was founded by a musician with roots in Japan's 1980s hardcore punk scene.</p>
<p>Its musical influences extend beyond hardcore punk to thrash metal, new wave, alternative rock, and other genres.</p>
<p>Combining the musical instincts developed through years of band experience with a lifelong passion for Gunpla, the project now uses modern digital production techniques, including AI-assisted tools, to create original music and videos.</p>
<p>Rather than committing to a single genre, TUOUGM explores the joys, frustrations, and obsessions of Gunpla builders and collectors — sometimes seriously, often with a sense of humor.</p>
<h3>BACKGROUND / SELECTED HISTORY</h3>
<ul>
<li><strong>1980s</strong> — Formed the hardcore punk band LOST FIGHTS at age 14 and began performing as a bassist.</li>
<li><strong>1989</strong> — LOST FIGHTS' track "We Shall Over Come" appeared on <em>Panx Vinyl Zine 03</em>, a 7-inch release by France's Panx Productions.</li>
<li><strong>Later years</strong> — Played in bands including OIL SHOCK, Manekin, and NEARMISS, exploring different musical styles.</li>
<li><strong>Today</strong> — Brings together a hardcore punk background and Gunpla culture through TUOUGM's music and visual productions.</li>
</ul>
</div>
</div>
</section>

<section class="press-kit__section" aria-labelledby="press-music-en">
<h2 id="press-music-en">03. MUSIC &amp; VIDEO</h2>
<div class="press-kit__subsection">
<h3>FEATURED TRACKS</h3>
<div class="press-kit__track-list">
<div><?php echo do_shortcode("[tuougm_track id=\"748\" label=\"BUILD NOTHING! MAKE EVERYTHING\"]"); ?></div>
<div><?php echo do_shortcode("[tuougm_track id=\"529\" label=\"IS THIS EVOLVED OR WRECKED?\"]"); ?></div>
<div><?php echo do_shortcode("[tuougm_track id=\"664\" label=\"Until Official Bandai Notices Us\"]"); ?></div>
</div>
</div>
<div class="press-kit__subsection">
<h3>FEATURED VIDEO</h3>
<h4><a href="https://www.youtube.com/watch?v=ar8pi5OeDuY" target="_blank" rel="noopener noreferrer">STACKISM — Official Trailer</a></h4><a class="press-kit__video-link" href="https://www.youtube.com/watch?v=ar8pi5OeDuY" target="_blank" rel="noopener noreferrer" aria-label="STACKISM — Official TrailerをYouTubeで見る"><img src="https://img.youtube.com/vi/ar8pi5OeDuY/hqdefault.jpg" alt="STACKISM — Official Trailerの動画サムネイル" width="480" height="360" loading="lazy"></a>
</div>
<div class="press-kit__subsection">
<h3>MUSIC VIDEOS</h3>
<div class="press-kit__video-grid">
<div>
<h4><a href="https://www.youtube.com/watch?v=a8O1AgxWJbA" target="_blank" rel="noopener noreferrer">IS THIS EVOLVED OR WRECKED?</a></h4><a class="press-kit__video-link" href="https://www.youtube.com/watch?v=a8O1AgxWJbA" target="_blank" rel="noopener noreferrer" aria-label="IS THIS EVOLVED OR WRECKED?をYouTubeで見る"><img src="https://img.youtube.com/vi/a8O1AgxWJbA/hqdefault.jpg" alt="IS THIS EVOLVED OR WRECKED?の動画サムネイル" width="480" height="360" loading="lazy"></a>
</div>
<div>
<h4><a href="https://www.youtube.com/watch?v=R3qHdZU51Ik" target="_blank" rel="noopener noreferrer">ニッパー片手に (Nipper Katate ni)</a></h4><a class="press-kit__video-link" href="https://www.youtube.com/watch?v=R3qHdZU51Ik" target="_blank" rel="noopener noreferrer" aria-label="ニッパー片手に (Nipper Katate ni)をYouTubeで見る"><img src="https://img.youtube.com/vi/R3qHdZU51Ik/hqdefault.jpg" alt="ニッパー片手に (Nipper Katate ni)の動画サムネイル" width="480" height="360" loading="lazy"></a>
</div>
</div>
</div>
</section>

<section class="press-kit__section" aria-labelledby="press-assets-en">
<h2 id="press-assets-en">04. PRESS ASSETS</h2>
<?php
$press_kit_path = get_template_directory() . "/press-assets/TUOUGM_Press_Kit.pdf";
$press_kit_bytes = is_readable( $press_kit_path ) ? filesize( $press_kit_path ) : false;
$press_kit_02_path = get_template_directory() . "/press-assets/TUOUGM_IDIOTEQ_Press_Kit.pdf";
$press_kit_02_bytes = is_readable( $press_kit_02_path ) ? filesize( $press_kit_02_path ) : false;
$press_kit_03_path = get_template_directory() . "/press-assets/TUOUGM_EKLEKTIK_Press_Kit.pdf";
$press_kit_03_bytes = is_readable( $press_kit_03_path ) ? filesize( $press_kit_03_path ) : false;
$press_kit_04_path = get_template_directory() . "/press-assets/TUOUGM_RIOT_Press_Kit.pdf";
$press_kit_04_bytes = is_readable( $press_kit_04_path ) ? filesize( $press_kit_04_path ) : false;
?>
<div class="press-kit__resources">
<p class="press-kit__resources-eyebrow">PRESS / MEDIA RESOURCES</p>
<h3 class="press-kit__resources-title">PRESS KIT</h3>
<p class="press-kit__resources-description">Press materials, artist background, archival photographs and selected tracks for media and editorial use.</p>
<article class="press-kit__resource">
<div class="press-kit__resource-icon" aria-hidden="true"><svg viewBox="0 0 48 56" focusable="false"><path d="M8 2h21l11 11v41H8z"/><path d="M29 2v12h11M14 31h20M14 38h20M14 45h13"/><path d="M5 24h38v15H5z" class="press-kit__resource-icon-label"/><text x="24" y="35" text-anchor="middle">PDF</text></svg></div>
<div class="press-kit__resource-content">
<p class="press-kit__resource-number">01</p>
<h4 class="press-kit__resource-title">From Yokosuka Hardcore to Gunpla Punk</h4>
<p class="press-kit__resource-summary">Artist Background / Career Timeline / Selected Tracks</p>
<?php if ( false !== $press_kit_bytes ) : ?>
<p class="press-kit__resource-meta">English · PDF · 6 pages · <?php echo esc_html( number_format_i18n( $press_kit_bytes / 1000000, 2 ) . " MB" ); ?></p>
<?php endif; ?>
<?php $article_url = $press_article_link( 'yokosuka-hardcore' ); ?>
<?php if ( $article_url ) : ?>
<p class="btn"><a href="<?php echo esc_url( $article_url ); ?>">READ ARTICLE</a></p>
<?php endif; ?>
<p class="btn"><a href="<?php echo esc_url( get_template_directory_uri() . "/press-assets/TUOUGM_Press_Kit.pdf" ); ?>" download="TUOUGM_Press_Kit.pdf" data-no-swup="">DOWNLOAD PDF</a></p>
</div>
</article>
<article class="press-kit__resource">
<div class="press-kit__resource-icon" aria-hidden="true"><svg viewBox="0 0 48 56" focusable="false"><path d="M8 2h21l11 11v41H8z"/><path d="M29 2v12h11M14 31h20M14 38h20M14 45h13"/><path d="M5 24h38v15H5z" class="press-kit__resource-icon-label"/><text x="24" y="35" text-anchor="middle">PDF</text></svg></div>
<div class="press-kit__resource-content">
<p class="press-kit__resource-number">02</p>
<h4 class="press-kit__resource-title">Different Tools. Same DIY Spirit.</h4>
<p class="press-kit__resource-summary">From 1980s Japanese Hardcore to AI-Powered Gunpla Punk</p>
<?php if ( false !== $press_kit_02_bytes ) : ?>
<p class="press-kit__resource-meta">English · PDF · 6 pages · <?php echo esc_html( number_format_i18n( $press_kit_02_bytes / 1000000, 2 ) . " MB" ); ?></p>
<?php endif; ?>
<?php $article_url = $press_article_link( 'different-tools-same-diy-spirit' ); ?>
<?php if ( $article_url ) : ?>
<p class="btn"><a href="<?php echo esc_url( $article_url ); ?>">READ ARTICLE</a></p>
<?php endif; ?>
<p class="btn"><a href="<?php echo esc_url( get_template_directory_uri() . "/press-assets/TUOUGM_IDIOTEQ_Press_Kit.pdf" ); ?>" download="TUOUGM_IDIOTEQ_Press_Kit.pdf" data-no-swup="">DOWNLOAD PDF</a></p>
</div>
</article>
<article class="press-kit__resource">
<div class="press-kit__resource-icon" aria-hidden="true"><svg viewBox="0 0 48 56" focusable="false"><path d="M8 2h21l11 11v41H8z"/><path d="M29 2v12h11M14 31h20M14 38h20M14 45h13"/><path d="M5 24h38v15H5z" class="press-kit__resource-icon-label"/><text x="24" y="35" text-anchor="middle">PDF</text></svg></div>
<div class="press-kit__resource-content">
<p class="press-kit__resource-number">03</p>
<h4 class="press-kit__resource-title">Du Japon à la France, et retour</h4>
<p class="press-kit__resource-summary">37 ans de musique underground, d’esprit DIY et de chaos plastique</p>
<?php if ( false !== $press_kit_03_bytes ) : ?>
<p class="press-kit__resource-meta">French · PDF · 6 pages · <?php echo esc_html( number_format_i18n( $press_kit_03_bytes / 1000000, 2 ) . " MB" ); ?></p>
<?php endif; ?>
<?php $article_url = $press_article_link( 'japan-france' ); ?>
<?php if ( $article_url ) : ?>
<p class="btn"><a href="<?php echo esc_url( $article_url ); ?>">READ ARTICLE</a></p>
<?php endif; ?>
<p class="btn"><a href="<?php echo esc_url( get_template_directory_uri() . "/press-assets/TUOUGM_EKLEKTIK_Press_Kit.pdf" ); ?>" download="TUOUGM_EKLEKTIK_Press_Kit.pdf" data-no-swup="">DOWNLOAD PDF</a></p>
</div>
</article>
<article class="press-kit__resource">
<div class="press-kit__resource-icon" aria-hidden="true"><svg viewBox="0 0 48 56" focusable="false"><path d="M8 2h21l11 11v41H8z"/><path d="M29 2v12h11M14 31h20M14 38h20M14 45h13"/><path d="M5 24h38v15H5z" class="press-kit__resource-icon-label"/><text x="24" y="35" text-anchor="middle">PDF</text></svg></div>
<div class="press-kit__resource-content">
<p class="press-kit__resource-number">04</p>
<h4 class="press-kit__resource-title">GUNPLA IS NOT DEAD.</h4>
<p class="press-kit__resource-summary">When Plastic Models Become Punk Music</p>
<?php if ( false !== $press_kit_04_bytes ) : ?>
<p class="press-kit__resource-meta">English · PDF · 6 pages · <?php echo esc_html( number_format_i18n( $press_kit_04_bytes / 1000000, 2 ) . " MB" ); ?></p>
<?php endif; ?>
<?php $article_url = $press_article_link( 'gunpla-is-not-dead' ); ?>
<?php if ( $article_url ) : ?>
<p class="btn"><a href="<?php echo esc_url( $article_url ); ?>">READ ARTICLE</a></p>
<?php endif; ?>
<p class="btn"><a href="<?php echo esc_url( get_template_directory_uri() . "/press-assets/TUOUGM_RIOT_Press_Kit.pdf" ); ?>" download="TUOUGM_RIOT_Press_Kit.pdf" data-no-swup="">DOWNLOAD PDF</a></p>
</div>
</article>
</div>
<div class="press-kit__asset-grid">
<div class="press-kit__asset-placeholder"><strong>LOGO ASSET 01</strong><img src="/wp-content/themes/TUOUGM5pjax/img/logo.webp" alt="TUOUGM公式ロゴ" width="624" height="135" loading="lazy"></div>
<div class="press-kit__asset-placeholder"><strong>LOGO ASSET 02</strong><img src="/wp-content/themes/TUOUGM5pjax/img/newlogo.png" alt="TUOUGM公式ロゴ" width="624" height="135" loading="lazy"></div>
</div>
</section>

<section class="press-kit__section" aria-labelledby="press-contact-en">
<h2 id="press-contact-en">05. MEDIA CONTACT</h2>
<p>Use the same contact form for general and press inquiries.</p>
<div class="press-kit__form-placeholder" role="note">
<?php echo do_shortcode("[contact-form-7 id=\"958\" title=\"コンタクトフォーム 1\"]"); ?>
</div>
</section>
</div>
