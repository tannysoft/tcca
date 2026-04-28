<?php
/**
 * Dynamic blocks used by the single-post template.
 *
 * Block patterns evaluate at registration time (no $post context), so the
 * Table of Contents and tag pills — both per-post — have to render through
 * a server-side block callback that fires during template render.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'init', static function () {
	register_block_type( 'tcca/article-toc', [
		'render_callback' => 'tcca_render_article_toc',
	] );
	register_block_type( 'tcca/article-tags', [
		'render_callback' => 'tcca_render_article_tags',
	] );
	register_block_type( 'tcca/archive-hero', [
		'render_callback' => 'tcca_render_archive_hero',
	] );
	register_block_type( 'tcca/archive-list', [
		'render_callback' => 'tcca_render_archive_list',
	] );
	register_block_type( 'tcca/news-categories', [
		'render_callback' => 'tcca_render_news_categories',
	] );
	register_block_type( 'tcca/news-featured', [
		'render_callback' => 'tcca_render_news_featured',
	] );
} );

function tcca_render_article_toc(): string {
	$post_id = (int) ( get_the_ID() ?: get_queried_object_id() );
	if ( ! $post_id ) return '';

	$raw = get_post_field( 'post_content', $post_id );
	if ( empty( $raw ) ) return '';

	$rendered = apply_filters( 'the_content', $raw );

	$items = [];
	if ( preg_match_all( '#<h2[^>]*\bid=([\'"])([^\'"]+)\1[^>]*>(.*?)</h2>#is', $rendered, $matches, PREG_SET_ORDER ) ) {
		foreach ( $matches as $m ) {
			$id    = $m[2];
			$label = trim( html_entity_decode( wp_strip_all_tags( $m[3] ), ENT_QUOTES, 'UTF-8' ) );
			if ( $id !== '' && $label !== '' ) {
				$items[] = [ 'id' => $id, 'label' => $label ];
			}
		}
	}
	if ( empty( $items ) ) return '';

	ob_start(); ?>
	<nav class="tcca-article__toc" aria-label="On this page">
		<div aria-hidden="true" class="tcca-article__toc-bar"></div>
		<div class="tcca-article__toc-head">
			<span aria-hidden="true" class="tcca-article__toc-icon">
				<svg viewBox="0 0 24 24" fill="currentColor"><path d="M4 6h16v2H4zM4 11h16v2H4zM4 16h10v2H4z"/></svg>
			</span>
			<p class="tcca-article__toc-eyebrow">On this page</p>
		</div>
		<ol class="tcca-article__toc-list">
			<?php foreach ( $items as $i => $item ) : ?>
				<li>
					<a href="#<?php echo esc_attr( $item['id'] ); ?>">
						<span class="tcca-article__toc-num" aria-hidden="true"><?php echo str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ); ?></span>
						<span class="tcca-article__toc-label"><?php echo esc_html( $item['label'] ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ol>
	</nav>
	<?php
	return (string) ob_get_clean();
}

function tcca_render_article_tags(): string {
	$post_id = (int) ( get_the_ID() ?: get_queried_object_id() );
	if ( ! $post_id ) return '';

	$tags = get_the_tags( $post_id );
	if ( empty( $tags ) ) return '';

	ob_start(); ?>
	<div class="tcca-article__tags">
		<span class="tcca-article__tags-label">แท็ก</span>
		<?php foreach ( $tags as $tag ) : ?>
			<a class="tcca-article__tag-pill" href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>">
				<span class="tcca-article__tag-hash" aria-hidden="true">#</span><?php echo esc_html( $tag->name ); ?>
			</a>
		<?php endforeach; ?>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Archive hero — breadcrumbs + eyebrow + title + post-count line. Adapts
 * to category, tag, author, date, and search archives.
 */
function tcca_render_archive_hero(): string {
	$queried = get_queried_object();
	$eyebrow = '';
	$title   = '';
	$crumb_label = '';
	$crumb_url   = '';

	if ( is_category() && $queried instanceof WP_Term ) {
		$eyebrow     = 'Category';
		$title       = $queried->name;
		$crumb_label = 'หมวดหมู่';
		$crumb_url   = '/categories/';
	} elseif ( is_tag() && $queried instanceof WP_Term ) {
		$eyebrow     = 'Tag';
		$title       = $queried->name;
		$crumb_label = 'แท็ก';
		$crumb_url   = '/tags/';
	} elseif ( is_author() && $queried instanceof WP_User ) {
		$eyebrow = 'Author';
		$title   = $queried->display_name;
	} elseif ( is_date() ) {
		$eyebrow = 'Archive';
		$title   = single_month_title( ' ', false ) ?: get_the_archive_title();
	} elseif ( is_search() ) {
		$eyebrow = 'Search';
		$title   = '"' . esc_html( get_search_query() ) . '"';
	} else {
		$title = get_the_archive_title();
	}

	global $wp_query;
	$total = isset( $wp_query->found_posts ) ? (int) $wp_query->found_posts : 0;

	$news_url = function_exists( 'get_post_type_archive_link' ) ? get_permalink( get_option( 'page_for_posts' ) ) : '/news/';

	ob_start(); ?>
	<section class="tcca-section tcca-archive-hero">
		<div class="tcca-shell">
			<nav class="tcca-breadcrumbs" aria-label="breadcrumb">
				<a href="/">หน้าแรก</a><span class="sep">/</span><a href="<?php echo esc_url( $news_url ); ?>">ข่าวสาร</a>
				<?php if ( $crumb_label ) : ?>
					<span class="sep">/</span><a href="<?php echo esc_url( $crumb_url ); ?>"><?php echo esc_html( $crumb_label ); ?></a>
				<?php endif; ?>
				<span class="sep">/</span><span class="current"><?php echo esc_html( $title ); ?></span>
			</nav>
			<div class="tcca-archive-hero__inner">
				<?php if ( $eyebrow ) : ?>
					<p class="tcca-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
				<?php endif; ?>
				<h1 class="tcca-archive-hero__title"><?php echo esc_html( $title ); ?></h1>
				<?php if ( $total > 0 ) : ?>
					<p class="tcca-archive-hero__lead">
						<?php
						if ( is_category() || is_tag() ) {
							printf( 'บทความทั้งหมดในหมวด %s — %d บทความ', esc_html( $title ), $total );
						} else {
							printf( '%d บทความ', $total );
						}
						?>
					</p>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
	return (string) ob_get_clean();
}

/**
 * Archive list — renders the current $wp_query results as a grid of
 * cards matching the Next.js reference.
 */
function tcca_render_archive_list(): string {
	global $wp_query;
	if ( ! $wp_query->have_posts() ) {
		return '<section class="tcca-section tcca-archive-list"><div class="tcca-shell"><p class="tcca-archive-list__empty">ยังไม่มีบทความในหมวดนี้</p></div></section>';
	}

	if ( is_category() ) {
		$heading = 'บทความในหมวดนี้';
	} elseif ( is_tag() ) {
		$heading = 'บทความที่ติดแท็กนี้';
	} elseif ( is_home() ) {
		$heading = 'ทั้งหมด';
	} else {
		$heading = 'บทความทั้งหมด';
	}

	// Skip the very first post on the news index — it's already shown
	// as the big featured card above.
	$skip_first = is_home() && get_query_var( 'paged' ) < 2;
	$skipped    = false;

	ob_start(); ?>
	<section class="tcca-section tcca-archive-list">
		<div class="tcca-shell">
			<div class="tcca-archive-list__head">
				<h2><?php echo esc_html( $heading ); ?></h2>
				<span class="tcca-archive-list__count"><?php echo (int) $wp_query->found_posts; ?> บทความ</span>
			</div>
			<div class="tcca-archive-list__grid">
				<?php while ( $wp_query->have_posts() ) : $wp_query->the_post();
					if ( $skip_first && ! $skipped ) { $skipped = true; continue; }
					$cat = ( get_the_category() ?: [] )[0] ?? null;
					$tags = get_the_tags() ?: [];
					$thumb = get_the_post_thumbnail_url( get_the_ID(), 'large' ); ?>
					<a class="tcca-archive-card" href="<?php the_permalink(); ?>">
						<div class="tcca-archive-card__media">
							<?php if ( $thumb ) : ?>
								<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" />
							<?php endif; ?>
							<?php if ( $cat ) : ?>
								<span class="tcca-archive-card__cat"><?php echo esc_html( $cat->name ); ?></span>
							<?php endif; ?>
						</div>
						<div class="tcca-archive-card__body">
							<h3 class="tcca-archive-card__title"><?php the_title(); ?></h3>
							<p class="tcca-archive-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28, '…' ) ); ?></p>
							<?php if ( ! empty( $tags ) ) : ?>
								<div class="tcca-archive-card__tags">
									<?php foreach ( array_slice( $tags, 0, 3 ) as $tag ) : ?>
										<span><span aria-hidden="true">#</span><?php echo esc_html( $tag->name ); ?></span>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
							<div class="tcca-archive-card__foot">
								<span class="tcca-archive-card__date"><?php echo esc_html( get_the_date( 'j M y' ) ); ?></span>
								<span class="tcca-archive-card__more">อ่านต่อ <span aria-hidden="true">→</span></span>
							</div>
						</div>
					</a>
				<?php endwhile; wp_reset_postdata(); ?>
			</div>
			<?php
			$big   = 999999999;
			$paged = max( 1, get_query_var( 'paged' ) );
			$pages = paginate_links( [
				'base'      => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
				'format'    => '?paged=%#%',
				'current'   => $paged,
				'total'     => $wp_query->max_num_pages,
				'prev_text' => '←',
				'next_text' => '→',
				'type'      => 'array',
			] );
			if ( ! empty( $pages ) ) : ?>
				<nav class="tcca-archive-list__pagination" aria-label="pagination">
					<?php foreach ( $pages as $p ) echo wp_kses_post( $p ); ?>
				</nav>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return (string) ob_get_clean();
}

/**
 * Category filter pills shown on the news index. Active = "ทั้งหมด"
 * (the news index itself); others link to the category archive.
 */
function tcca_render_news_categories(): string {
	$cats = get_terms( [
		'taxonomy'   => 'category',
		'hide_empty' => true,
		'orderby'    => 'count',
		'order'      => 'DESC',
	] );
	if ( empty( $cats ) || is_wp_error( $cats ) ) return '';

	$news_url = get_permalink( get_option( 'page_for_posts' ) ) ?: '/news/';
	$is_news_root = is_home() && ! is_category() && ! is_tag();

	ob_start(); ?>
	<section class="tcca-section tcca-news-filters">
		<div class="tcca-shell">
			<div class="tcca-news-filters__row">
				<span class="tcca-news-filters__label">หมวด:</span>
				<a class="tcca-news-filters__pill is-active" href="<?php echo esc_url( $news_url ); ?>">ทั้งหมด</a>
				<?php foreach ( $cats as $cat ) :
					$cat_url = get_term_link( $cat ); ?>
					<a class="tcca-news-filters__pill" href="<?php echo esc_url( is_wp_error( $cat_url ) ? '#' : $cat_url ); ?>">
						<?php echo esc_html( $cat->name ); ?>
						<span class="tcca-news-filters__count"><?php echo (int) $cat->count; ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
	return (string) ob_get_clean();
}

/**
 * Big "featured" card on the news index — uses the latest published post.
 */
function tcca_render_news_featured(): string {
	$posts = get_posts( [ 'posts_per_page' => 1, 'post_type' => 'post' ] );
	if ( empty( $posts ) ) return '';
	$post = $posts[0];
	setup_postdata( $post );
	$cat   = ( get_the_category( $post->ID ) ?: [] )[0] ?? null;
	$thumb = get_the_post_thumbnail_url( $post->ID, 'large' );
	$word_count = str_word_count( wp_strip_all_tags( $post->post_content ) );
	$min_read   = max( 1, (int) round( $word_count / 200 ) );

	ob_start(); ?>
	<section class="tcca-section tcca-news-featured">
		<div class="tcca-shell">
			<a class="tcca-news-featured__card" href="<?php echo esc_url( get_permalink( $post ) ); ?>">
				<div class="tcca-news-featured__media">
					<?php if ( $thumb ) : ?>
						<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( get_the_title( $post ) ); ?>" />
					<?php endif; ?>
					<div aria-hidden="true" class="tcca-news-featured__media-fade-x"></div>
					<div aria-hidden="true" class="tcca-news-featured__media-fade-y"></div>
					<span class="tcca-news-featured__pill">
						<span aria-hidden="true" class="tcca-news-featured__pulse"></span>
						Featured<?php if ( $cat ) echo ' · ' . esc_html( $cat->name ); ?>
					</span>
				</div>
				<div class="tcca-news-featured__body">
					<div aria-hidden="true" class="tcca-news-featured__dots"></div>
					<div aria-hidden="true" class="tcca-news-featured__glow"></div>
					<div class="tcca-news-featured__meta">
						<span><?php echo esc_html( get_the_date( 'j M y', $post ) ); ?></span>
						<span aria-hidden="true" class="tcca-news-featured__bar"></span>
						<span><?php echo (int) $min_read; ?> min read</span>
					</div>
					<h3 class="tcca-news-featured__title"><?php echo esc_html( get_the_title( $post ) ); ?></h3>
					<p class="tcca-news-featured__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt( $post ), 30, '…' ) ); ?></p>
					<div class="tcca-news-featured__foot">
						<span class="tcca-news-featured__byline">TCCA Newsroom</span>
						<span class="tcca-news-featured__cta">อ่านเต็ม
							<span class="tcca-news-featured__cta-icon" aria-hidden="true">
								<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 11 L11 5"/><path d="M5.5 5 H11 V10.5"/></svg>
							</span>
						</span>
					</div>
				</div>
			</a>
		</div>
	</section>
	<?php
	wp_reset_postdata();
	return (string) ob_get_clean();
}
