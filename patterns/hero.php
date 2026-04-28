<?php
/**
 * Title: Home — Hero
 * Slug: tcca/hero
 * Categories: tcca
 * Description: Headline + subheading + CTAs + animated marquee.
 */
?>
<!-- wp:group {"align":"full","tagName":"section","className":"tcca-section tcca-hero","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull tcca-section tcca-hero">
	<!-- wp:columns {"className":"tcca-shell tcca-hero__grid","verticalAlignment":"center"} -->
	<div class="wp-block-columns are-vertically-aligned-center tcca-shell tcca-hero__grid">

		<!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">
			<!-- wp:heading {"level":1} -->
			<h1 class="wp-block-heading">บ้านของ<br><span class="tcca-hero__highlight"><span class="brand-gradient-text">คอนเทนต์ครีเอเตอร์</span></span><br>ของประเทศไทย</h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"tcca-hero__lead"} -->
			<p class="tcca-hero__lead"><strong>Thailand Content Creator Associaton</strong> รวมพลังครีเอเตอร์ อินฟลูเอนเซอร์ และนักขายออนไลน์ เพื่อยกระดับมาตรฐานวิชาชีพ สร้างโอกาส และขับเคลื่อน Creator Economy ของไทยให้เติบโตอย่างสร้างสรรค์และยั่งยืน</p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons {"className":"tcca-hero__ctas","layout":{"type":"flex","flexWrap":"wrap"}} -->
			<div class="wp-block-buttons tcca-hero__ctas">
				<!-- wp:button {"className":"tcca-btn"} -->
				<div class="wp-block-button tcca-btn"><a class="wp-block-button__link wp-element-button" href="/register">ร่วมเป็นสมาชิก</a></div>
				<!-- /wp:button -->
				<!-- wp:button {"className":"tcca-btn-outline"} -->
				<div class="wp-block-button tcca-btn-outline"><a class="wp-block-button__link wp-element-button" href="/about">รู้จักเรามากขึ้น</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","width":"45%","className":"tcca-hero__visual"} -->
		<div class="wp-block-column is-vertically-aligned-center tcca-hero__visual" style="flex-basis:45%">
			<!-- wp:html -->
			<div class="tcca-hero-visual">
				<div class="tcca-hero-visual__card">
					<div aria-hidden="true" class="tcca-hero-visual__dots"></div>
					<div aria-hidden="true" class="tcca-hero-visual__glow tcca-hero-visual__glow--orange"></div>
					<div aria-hidden="true" class="tcca-hero-visual__glow tcca-hero-visual__glow--brand"></div>

					<svg aria-hidden="true" viewBox="0 0 100 100" class="tcca-hero-visual__ring tcca-hero-visual__ring--tr" fill="none" stroke="currentColor" stroke-width="0.8" stroke-dasharray="3 3"><circle cx="50" cy="50" r="45"/></svg>
					<svg aria-hidden="true" viewBox="0 0 100 100" class="tcca-hero-visual__ring tcca-hero-visual__ring--bl" fill="none" stroke="currentColor" stroke-width="1"><circle cx="50" cy="50" r="45" stroke-dasharray="2 6"/></svg>

					<div class="tcca-hero-visual__camera tcca-hero-float-slow">
						<svg viewBox="0 0 200 160" xmlns="http://www.w3.org/2000/svg">
							<path d="M36 52 L58 38 L96 38 L114 52 Z" fill="#0b1f38" stroke="#fff" stroke-opacity="0.3" stroke-width="1"/>
							<rect x="14" y="48" width="172" height="96" rx="14" fill="#e87a26"/>
							<rect x="14" y="48" width="172" height="14" fill="#d2631b"/>
							<rect x="160" y="52" width="18" height="8" rx="2" fill="#fff8ef"/>
							<rect x="26" y="54" width="16" height="5" rx="1.5" fill="#fff8ef"/>
							<circle cx="100" cy="104" r="36" fill="#04101d"/>
							<circle cx="100" cy="104" r="30" fill="#081729" stroke="#fff" stroke-opacity="0.2" stroke-width="1"/>
							<circle cx="100" cy="104" r="22" fill="url(#tccaLensGrad)"/>
							<circle cx="100" cy="104" r="14" fill="#0b1f38"/>
							<ellipse cx="92" cy="96" rx="6" ry="3" fill="#fff" fill-opacity="0.55"/>
							<circle cx="44" cy="70" r="5" fill="#04101d"/>
							<circle cx="168" cy="120" r="4" fill="#ff5a8a"><animate attributeName="opacity" values="1;0.3;1" dur="1.4s" repeatCount="indefinite"/></circle>
							<defs>
								<radialGradient id="tccaLensGrad" cx="0.3" cy="0.3">
									<stop offset="0%" stop-color="#3ed0e6"/>
									<stop offset="55%" stop-color="#8a5cff"/>
									<stop offset="100%" stop-color="#04101d"/>
								</radialGradient>
							</defs>
						</svg>
					</div>

					<div class="tcca-hero-visual__bulb tcca-hero-float">
						<svg viewBox="0 0 80 100" xmlns="http://www.w3.org/2000/svg">
							<g stroke="#f9e24a" stroke-width="3" stroke-linecap="round">
								<line x1="40" y1="4" x2="40" y2="14"/>
								<line x1="14" y1="14" x2="20" y2="22"/>
								<line x1="66" y1="14" x2="60" y2="22"/>
								<line x1="4" y1="40" x2="14" y2="40"/>
								<line x1="76" y1="40" x2="66" y2="40"/>
							</g>
							<path d="M40 18 C 20 18, 12 34, 18 52 C 22 64, 30 66, 30 74 L 50 74 C 50 66, 58 64, 62 52 C 68 34, 60 18, 40 18 Z" fill="#f9e24a"/>
							<path d="M34 30 C 28 34, 26 42, 28 50" fill="none" stroke="#fff8ef" stroke-opacity="0.7" stroke-width="2.5" stroke-linecap="round"/>
							<rect x="28" y="76" width="24" height="8" rx="1" fill="#0b1f38"/>
							<rect x="30" y="86" width="20" height="5" rx="1" fill="#0b1f38"/>
							<rect x="32" y="93" width="16" height="4" rx="2" fill="#0b1f38"/>
						</svg>
					</div>

					<div class="tcca-hero-visual__pencil">
						<svg viewBox="0 0 200 40" xmlns="http://www.w3.org/2000/svg">
							<polygon points="0,20 14,10 14,30" fill="#0b1f38"/>
							<polygon points="14,10 26,4 26,36 14,30" fill="#fff8ef"/>
							<rect x="26" y="4" width="140" height="32" fill="#e87a26"/>
							<rect x="156" y="4" width="10" height="32" fill="#d2631b"/>
							<rect x="166" y="4" width="14" height="32" fill="#3ed0e6"/>
							<rect x="166" y="4" width="14" height="6" fill="#2aa8bc"/>
							<rect x="166" y="30" width="14" height="6" fill="#2aa8bc"/>
							<rect x="180" y="6" width="18" height="28" rx="3" fill="#ff5a8a"/>
						</svg>
					</div>

					<div class="tcca-hero-visual__paper tcca-hero-float-slow">
						<svg viewBox="0 0 80 100" xmlns="http://www.w3.org/2000/svg">
							<rect x="4" y="4" width="72" height="92" rx="4" fill="#fff8ef" stroke="#0b1f38" stroke-width="2"/>
							<path d="M60 4 L76 4 L76 20 Z" fill="#fdecd8" stroke="#0b1f38" stroke-width="2"/>
							<g stroke="#0b1f38" stroke-width="2" stroke-linecap="round">
								<line x1="12" y1="32" x2="68" y2="32"/>
								<line x1="12" y1="42" x2="58" y2="42"/>
								<line x1="12" y1="52" x2="64" y2="52"/>
								<line x1="12" y1="62" x2="52" y2="62"/>
								<line x1="12" y1="72" x2="60" y2="72"/>
							</g>
							<rect x="12" y="82" width="20" height="6" rx="1" fill="#e87a26"/>
						</svg>
					</div>

					<div class="tcca-hero-visual__mic tcca-hero-float">
						<svg viewBox="0 0 60 110" xmlns="http://www.w3.org/2000/svg">
							<rect x="16" y="6" width="28" height="54" rx="14" fill="#fff8ef"/>
							<g stroke="#0b1f38" stroke-width="1.8" stroke-linecap="round">
								<line x1="22" y1="18" x2="38" y2="18"/>
								<line x1="22" y1="28" x2="38" y2="28"/>
								<line x1="22" y1="38" x2="38" y2="38"/>
								<line x1="22" y1="48" x2="38" y2="48"/>
							</g>
							<path d="M8 56 C 8 80, 52 80, 52 56" stroke="#e87a26" stroke-width="4" fill="none" stroke-linecap="round"/>
							<line x1="30" y1="72" x2="30" y2="92" stroke="#0b1f38" stroke-width="4" stroke-linecap="round"/>
							<line x1="14" y1="98" x2="46" y2="98" stroke="#0b1f38" stroke-width="4" stroke-linecap="round"/>
						</svg>
					</div>

					<div class="tcca-hero-visual__play tcca-hero-float-slow">
						<svg viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg">
							<circle cx="30" cy="30" r="28" fill="#ff5a8a" stroke="#fff8ef" stroke-width="3"/>
							<polygon points="23,18 23,42 44,30" fill="#fff8ef"/>
						</svg>
					</div>

					<div class="tcca-hero-visual__heart tcca-hero-float">
						<svg viewBox="0 0 60 56" xmlns="http://www.w3.org/2000/svg">
							<path d="M30 52 C 16 42, 4 30, 4 18 C 4 10, 10 4, 18 4 C 24 4, 28 8, 30 13 C 32 8, 36 4, 42 4 C 50 4, 56 10, 56 18 C 56 30, 44 42, 30 52 Z" fill="#ff5a8a" stroke="#fff8ef" stroke-width="3"/>
						</svg>
					</div>

					<svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor" class="tcca-hero-visual__sparkle tcca-hero-visual__sparkle--1"><path d="M12 0 L14 10 L24 12 L14 14 L12 24 L10 14 L0 12 L10 10 Z"/></svg>
					<svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor" class="tcca-hero-visual__sparkle tcca-hero-visual__sparkle--2"><path d="M12 0 L14 10 L24 12 L14 14 L12 24 L10 14 L0 12 L10 10 Z"/></svg>
					<svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor" class="tcca-hero-visual__sparkle tcca-hero-visual__sparkle--3"><path d="M12 0 L14 10 L24 12 L14 14 L12 24 L10 14 L0 12 L10 10 Z"/></svg>

					<div class="tcca-hero-visual__manifesto">
						<p class="tcca-hero-visual__eyebrow">Manifesto</p>
						<p class="tcca-hero-visual__quote">&ldquo;ทุกคนคือครีเอเตอร์ —<br>และทุกเสียงมีพื้นที่ให้เติบโตไปด้วยกัน&rdquo;</p>
					</div>
				</div>

				<a class="tcca-hero-visual__event" href="#events">
					<div aria-hidden="true" class="tcca-hero-visual__event-bar"></div>
					<div class="tcca-hero-visual__event-row">
						<div class="tcca-hero-visual__event-date">
							<div aria-hidden="true" class="tcca-hero-visual__dots tcca-hero-visual__dots--small"></div>
							<strong>27</strong>
							<span>APR 26</span>
						</div>
						<div class="tcca-hero-visual__event-info">
							<div class="tcca-hero-visual__event-meta">
								<span class="tcca-hero-visual__event-dot"></span>
								<span class="tcca-hero-visual__event-tag">Upcoming Event</span>
							</div>
							<p class="tcca-hero-visual__event-title">Press Conference · เปิดตัวสมาคม</p>
							<p class="tcca-hero-visual__event-when">13:00 · SCBX Next Tech, Siam Paragon</p>
						</div>
						<span aria-hidden="true" class="tcca-hero-visual__event-arrow"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 11 L11 5"/><path d="M5.5 5 H11 V10.5"/></svg></span>
					</div>
				</a>
			</div>
			<!-- /wp:html -->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

	<!-- wp:html -->
	<div class="alignfull tcca-marquee">
		<div class="tcca-marquee__track">
			<div class="tcca-marquee__group">
				<span class="tcca-marquee__word">CREATE</span>
				<span class="tcca-marquee__word">CONNECT</span>
				<span class="tcca-marquee__word">COLLABORATE</span>
				<span class="tcca-marquee__word">CULTIVATE</span>
				<span class="tcca-marquee__word">COMMUNITY</span>
				<span class="tcca-marquee__word">CREATIVITY</span>
				<span class="tcca-marquee__word">CREDIBILITY</span>
			</div>
			<div class="tcca-marquee__group" aria-hidden="true">
				<span class="tcca-marquee__word">CREATE</span>
				<span class="tcca-marquee__word">CONNECT</span>
				<span class="tcca-marquee__word">COLLABORATE</span>
				<span class="tcca-marquee__word">CULTIVATE</span>
				<span class="tcca-marquee__word">COMMUNITY</span>
				<span class="tcca-marquee__word">CREATIVITY</span>
				<span class="tcca-marquee__word">CREDIBILITY</span>
			</div>
		</div>
	</div>
	<!-- /wp:html -->
</section>
<!-- /wp:group -->
