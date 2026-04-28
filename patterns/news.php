<?php
/**
 * Title: Home — News
 * Slug: tcca/news
 * Categories: tcca
 *
 * Three latest posts. Card design matches the Next.js reference: a large
 * navy "featured" card on the left (spans 2 cols × 2 rows), an "insight"
 * white card top-right with chart wave + 2026 number, and an orange
 * "community" card bottom-right.
 *
 * Each card pulls its post via a core wp:query block (offset 0/1/2),
 * wp:post-template wraps the variant markup. Static decorations (chart,
 * sparkle, watermark, "2026", "1,000 คนแรก") stay hardcoded.
 */
?>
<!-- wp:group {"align":"full","tagName":"section","className":"tcca-section tcca-news","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull tcca-section tcca-news" id="news">
	<!-- wp:group {"className":"tcca-shell","layout":{"type":"constrained"}} -->
	<div class="wp-block-group tcca-shell">

		<!-- wp:group {"className":"tcca-news__head","layout":{"type":"constrained"}} -->
		<div class="wp-block-group tcca-news__head">
			<!-- wp:group {"layout":{"type":"constrained"}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"className":"tcca-eyebrow"} -->
				<p class="tcca-eyebrow">Newsroom</p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":2} -->
				<h2 class="wp-block-heading">ข่าวสารและ<br><span class="brand-gradient-text">บทความล่าสุด</span></h2>
				<!-- /wp:heading -->
			</div>
			<!-- /wp:group -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"tcca-news__more"} -->
				<div class="wp-block-button tcca-news__more"><a class="wp-block-button__link wp-element-button" href="/news/">ดูทั้งหมด</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"tcca-news__grid","layout":{"type":"constrained"}} -->
		<div class="wp-block-group tcca-news__grid">

			<!-- ===== Featured card (offset 0) ====================================== -->
			<!-- wp:query {"queryId":1,"query":{"perPage":1,"offset":0,"postType":"post","order":"desc","orderBy":"date","exclude":[],"sticky":"","inherit":false}} -->
			<div class="wp-block-query">
				<!-- wp:post-template -->

					<!-- wp:group {"tagName":"article","className":"tcca-news-card tcca-news-card--featured","layout":{"type":"constrained"}} -->
					<article class="wp-block-group tcca-news-card tcca-news-card--featured">

						<!-- wp:group {"className":"tcca-news-card__media","layout":{"type":"constrained"}} -->
						<div class="wp-block-group tcca-news-card__media">
							<!-- wp:post-featured-image {"isLink":true} /-->
							<!-- wp:html -->
							<span class="tcca-news-card__pill"><span class="tcca-news-card__pill-dot"></span>Featured · แถลงการณ์</span>
							<!-- /wp:html -->
						</div>
						<!-- /wp:group -->

						<!-- wp:group {"className":"tcca-news-card__pane","layout":{"type":"constrained"}} -->
						<div class="wp-block-group tcca-news-card__pane">
							<!-- wp:html -->
							<div aria-hidden="true" class="tcca-news-card__pane-dots"></div>
							<div aria-hidden="true" class="tcca-news-card__pane-glow"></div>
							<div aria-hidden="true" class="tcca-news-card__pane-watermark">tcca</div>
							<!-- /wp:html -->

							<!-- wp:group {"className":"tcca-news-card__pane-inner","layout":{"type":"constrained"}} -->
							<div class="wp-block-group tcca-news-card__pane-inner">

								<!-- wp:group {"className":"tcca-news-card__meta","layout":{"type":"constrained"}} -->
								<div class="wp-block-group tcca-news-card__meta">
									<!-- wp:post-date {"format":"j M y","className":"tcca-news-card__date"} /-->
									<!-- wp:html -->
									<span class="tcca-news-card__meta-divider"></span><span class="tcca-news-card__readtime">6 MIN READ</span>
									<!-- /wp:html -->
								</div>
								<!-- /wp:group -->

								<!-- wp:post-title {"level":3,"isLink":true,"className":"tcca-news-card__title"} /-->
								<!-- wp:post-excerpt {"className":"tcca-news-card__excerpt","excerptLength":28,"moreText":"","showMoreOnNewLine":false} /-->

								<!-- wp:html -->
								<div class="tcca-news-card__foot">
									<div class="tcca-news-card__byline">
										<span class="tcca-news-card__avatar">T</span>
										<div>
											<p class="tcca-news-card__author">Newsroom</p>
											<p class="tcca-news-card__role">TCCA Official</p>
										</div>
									</div>
									<span class="tcca-news-card__cta-pill">อ่านเต็ม <span class="tcca-news-card__arrow"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 11 L11 5"/><path d="M5.5 5 H11 V10.5"/></svg></span></span>
								</div>
								<!-- /wp:html -->

							</div>
							<!-- /wp:group -->
						</div>
						<!-- /wp:group -->

					</article>
					<!-- /wp:group -->

				<!-- /wp:post-template -->
			</div>
			<!-- /wp:query -->

			<!-- ===== Insight card (offset 1) ======================================= -->
			<!-- wp:query {"queryId":2,"query":{"perPage":1,"offset":1,"postType":"post","order":"desc","orderBy":"date","exclude":[],"sticky":"","inherit":false}} -->
			<div class="wp-block-query">
				<!-- wp:post-template -->

					<!-- wp:group {"tagName":"article","className":"tcca-news-card tcca-news-card--insight","layout":{"type":"constrained"}} -->
					<article class="wp-block-group tcca-news-card tcca-news-card--insight">

						<!-- wp:group {"className":"tcca-news-card__media tcca-news-card__media--insight","layout":{"type":"constrained"}} -->
						<div class="wp-block-group tcca-news-card__media tcca-news-card__media--insight">
							<!-- wp:post-featured-image {"isLink":true} /-->
							<!-- wp:html -->
							<span class="tcca-news-card__pill tcca-news-card__pill--dark">Insight</span>
							<span class="tcca-news-card__bignum"><span class="brand-gradient-text">2026</span></span>
							<!-- /wp:html -->
						</div>
						<!-- /wp:group -->

						<!-- wp:group {"className":"tcca-news-card__pane tcca-news-card__pane--insight","layout":{"type":"constrained"}} -->
						<div class="wp-block-group tcca-news-card__pane tcca-news-card__pane--insight">
							<!-- wp:html -->
							<svg aria-hidden="true" viewBox="0 0 200 80" preserveAspectRatio="none" class="tcca-news-card__chart">
								<defs>
									<linearGradient id="tccaInsightFill" x1="0" y1="0" x2="0" y2="1">
										<stop offset="0%" stop-color="#e87a26" stop-opacity="0.22"/>
										<stop offset="100%" stop-color="#e87a26" stop-opacity="0"/>
									</linearGradient>
								</defs>
								<path d="M0 60 L20 50 L40 55 L60 35 L80 40 L100 20 L120 30 L140 15 L160 22 L180 10 L200 15 L200 80 L0 80 Z" fill="url(#tccaInsightFill)"/>
								<path d="M0 60 L20 50 L40 55 L60 35 L80 40 L100 20 L120 30 L140 15 L160 22 L180 10 L200 15" fill="none" stroke="#e87a26" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
							<!-- /wp:html -->

							<!-- wp:group {"className":"tcca-news-card__pane-inner","layout":{"type":"constrained"}} -->
							<div class="wp-block-group tcca-news-card__pane-inner">
								<!-- wp:post-title {"level":3,"isLink":true,"className":"tcca-news-card__title"} /-->
								<!-- wp:html --><p class="tcca-news-card__subtitle">โตอย่างไร · โตไปทางไหน</p><!-- /wp:html -->
								<!-- wp:post-excerpt {"className":"tcca-news-card__excerpt","excerptLength":18,"moreText":"","showMoreOnNewLine":false} /-->

								<!-- wp:group {"className":"tcca-news-card__foot","layout":{"type":"constrained"}} -->
								<div class="wp-block-group tcca-news-card__foot">
									<!-- wp:post-date {"format":"j M y","className":"tcca-news-card__date"} /-->
									<!-- wp:html -->
									<span class="tcca-news-card__cta">ดูรายงาน <span class="tcca-news-card__cta-icon" aria-hidden="true"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8 H13"/><path d="M9 4 L13 8 L9 12"/></svg></span></span>
									<!-- /wp:html -->
								</div>
								<!-- /wp:group -->
							</div>
							<!-- /wp:group -->
						</div>
						<!-- /wp:group -->

					</article>
					<!-- /wp:group -->

				<!-- /wp:post-template -->
			</div>
			<!-- /wp:query -->

			<!-- ===== Community card (offset 2) ===================================== -->
			<!-- wp:query {"queryId":3,"query":{"perPage":1,"offset":2,"postType":"post","order":"desc","orderBy":"date","exclude":[],"sticky":"","inherit":false}} -->
			<div class="wp-block-query">
				<!-- wp:post-template -->

					<!-- wp:group {"tagName":"article","className":"tcca-news-card tcca-news-card--community","layout":{"type":"constrained"}} -->
					<article class="wp-block-group tcca-news-card tcca-news-card--community">

						<!-- wp:group {"className":"tcca-news-card__media tcca-news-card__media--community","layout":{"type":"constrained"}} -->
						<div class="wp-block-group tcca-news-card__media tcca-news-card__media--community">
							<!-- wp:post-featured-image {"isLink":true} /-->
							<!-- wp:html -->
							<span class="tcca-news-card__pill">Community</span>
							<svg aria-hidden="true" viewBox="0 0 24 24" fill="#fff" class="tcca-news-card__sparkle"><path d="M12 0 L14 10 L24 12 L14 14 L12 24 L10 14 L0 12 L10 10 Z"/></svg>
							<!-- /wp:html -->
						</div>
						<!-- /wp:group -->

						<!-- wp:group {"className":"tcca-news-card__pane tcca-news-card__pane--community","layout":{"type":"constrained"}} -->
						<div class="wp-block-group tcca-news-card__pane tcca-news-card__pane--community">
							<!-- wp:html -->
							<div aria-hidden="true" class="tcca-news-card__pane-stripes"></div>
							<!-- /wp:html -->

							<!-- wp:group {"className":"tcca-news-card__pane-inner","layout":{"type":"constrained"}} -->
							<div class="wp-block-group tcca-news-card__pane-inner">
								<!-- wp:post-title {"level":3,"isLink":true,"className":"tcca-news-card__title"} /-->
								<!-- wp:html --><p class="tcca-news-card__highlight"><span>1,000 คนแรก</span></p><!-- /wp:html -->
								<!-- wp:post-excerpt {"className":"tcca-news-card__excerpt","excerptLength":22,"moreText":"","showMoreOnNewLine":false} /-->

								<!-- wp:group {"className":"tcca-news-card__foot","layout":{"type":"constrained"}} -->
								<div class="wp-block-group tcca-news-card__foot">
									<!-- wp:post-date {"format":"j M y","className":"tcca-news-card__date"} /-->
									<!-- wp:html -->
									<span class="tcca-news-card__bubble" aria-hidden="true"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 11 L11 5"/><path d="M5.5 5 H11 V10.5"/></svg></span>
									<!-- /wp:html -->
								</div>
								<!-- /wp:group -->
							</div>
							<!-- /wp:group -->
						</div>
						<!-- /wp:group -->

					</article>
					<!-- /wp:group -->

				<!-- /wp:post-template -->
			</div>
			<!-- /wp:query -->

		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
