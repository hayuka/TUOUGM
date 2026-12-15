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
<p class="press-kit__reading">TUOUGM の読み：Too-Oh-G-M</p>
</div>

<section class="press-kit__section" aria-labelledby="press-overview-ja">
<h2 id="press-overview-ja">01. PROJECT OVERVIEW</h2>
<h3>THE ULTIMATE SIN OF UNBUILT GUNPLA MOUNTAIN (TUOUGM)</h3>
<p><strong>Born from Hardcore. Built on Gunpla. Driven by Noise.</strong></p>
<p>TUOUGM（トゥーオGM）は、ガンプラ文化をテーマにした日本発の音楽プロジェクト。</p>
<p>1980年代のハードコアパンクをルーツに、パンク、メタル、オルタナティブロック、エレクトロニックなど、ジャンルの枠にとらわれない楽曲を制作している。</p>
<p>積みプラ、制作への情熱、コレクター心理など、ガンプラファンならではの体験を、ユーモアとエネルギーに満ちた音楽として表現する。</p>
</section>

<section class="press-kit__section" aria-labelledby="press-bio-ja">
<h2 id="press-bio-ja">02. ARTIST BIOGRAPHY</h2>
<div class="press-kit__copy-grid">
<div>
<h3>Biography</h3>
<p>TUOUGMは、1980年代の日本のハードコアパンクシーンで活動したミュージシャンによって立ち上げられた音楽プロジェクト。</p>
<p>その音楽的背景には、ハードコアパンクをはじめ、スラッシュメタル、ニューウェーブ、オルタナティブロックなど、さまざまなジャンルからの影響がある。</p>
<p>かつてのバンド活動で培った音楽的感覚と、長年親しんできたガンプラ文化を組み合わせ、現在はAIを含むデジタル制作技術を活用して楽曲と映像を制作している。</p>
<p>音楽ジャンルを固定せず、ガンプラを作る人、積む人、集める人の喜びや葛藤を、時にシリアスに、時にユーモラスに描いている。</p>
<h3>BACKGROUND / SELECTED HISTORY</h3>
<ul>
<li><strong>1980年代</strong> — 14歳でハードコアパンクバンド「LOST FIGHTS」を結成。ベーシストとして活動を開始。</li>
<li><strong>1989年</strong> — フランスのPanx Productionsによる7インチ盤『Panx Vinyl Zine 03』に、LOST FIGHTSの「We Shall Over Come」が収録される。</li>
<li><strong>その後</strong> — OIL SHOCK、Manekin、NEARMISSなど、ジャンルの異なるバンドで活動。</li>
<li><strong>現在</strong> — ハードコアパンクを出発点とする音楽的背景とガンプラ文化を融合させ、TUOUGMとして楽曲・映像制作を展開。</li>
</ul>
</div>
</div>
</section>

<section class="press-kit__section" aria-labelledby="press-music-ja">
<h2 id="press-music-ja">03. MUSIC &amp; VIDEO</h2>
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

<section class="press-kit__section" aria-labelledby="press-assets-ja">
<h2 id="press-assets-ja">04. PRESS ASSETS</h2>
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
<p class="press-kit__resources-description">メディア・編集者向けのプレス素材、アーティストの背景、記録写真、代表曲。</p>
<article class="press-kit__resource">
<div class="press-kit__resource-icon" aria-hidden="true"><svg viewBox="0 0 48 56" focusable="false"><path d="M8 2h21l11 11v41H8z"/><path d="M29 2v12h11M14 31h20M14 38h20M14 45h13"/><path d="M5 24h38v15H5z" class="press-kit__resource-icon-label"/><text x="24" y="35" text-anchor="middle">PDF</text></svg></div>
<div class="press-kit__resource-content">
<p class="press-kit__resource-number">01</p>
<h4 class="press-kit__resource-title">From Yokosuka Hardcore to Gunpla Punk</h4>
<p class="press-kit__resource-summary">アーティスト背景／活動年表／代表曲</p>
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

<section class="press-kit__section" aria-labelledby="press-contact-ja">
<h2 id="press-contact-ja">05. MEDIA CONTACT</h2>
<p>一般のお問い合わせ・プレスのお問い合わせ共通の窓口です。</p>
<div class="press-kit__form-placeholder" role="note">
<?php echo do_shortcode("[contact-form-7 id=\"958\" title=\"コンタクトフォーム 1\"]"); ?>
</div>
</section>
</div>
