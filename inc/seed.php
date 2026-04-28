<?php
/**
 * Seed pages, sample posts, and the primary navigation menu when the theme
 * is activated. Re-running activation is safe — existing rows are detected
 * by slug and left alone.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'after_switch_theme', 'tcca_seed_all' );
add_action( 'init', 'tcca_seed_rich_post_bodies' );

function tcca_seed_all() {
	tcca_remove_default_content();
	tcca_seed_pages();
	tcca_seed_sample_posts();
	tcca_seed_rich_post_bodies();
	tcca_seed_primary_menu();
	tcca_set_site_logo();

	$home = get_page_by_path( 'home' );
	if ( $home ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home->ID );
	}

	$news = get_page_by_path( 'news' );
	if ( $news ) {
		update_option( 'page_for_posts', $news->ID );
	}

	// Pretty permalinks: /news/<post-slug>/. This matches the URL shape the
	// Next.js site used (and the navigation/cards baked into the patterns),
	// while still letting /news/ itself resolve to the news index page.
	update_option( 'permalink_structure', '/news/%postname%/' );

	flush_rewrite_rules();
}

function tcca_pattern_ref( $slug ) {
	return '<!-- wp:pattern {"slug":"' . $slug . '"} /-->';
}

/**
 * Strip the default WP "Hello world!" post and "Sample Page" so the seeded
 * news index doesn't pick them up.
 */
function tcca_remove_default_content() {
	$hello = get_post( 1 );
	if ( $hello && $hello->post_name === 'hello-world' ) {
		wp_delete_post( 1, true );
	}
	$sample = get_page_by_path( 'sample-page' );
	if ( $sample ) {
		wp_delete_post( $sample->ID, true );
	}
}

function tcca_seed_pages() {
	$pages = [
		[
			'slug'     => 'home',
			'title'    => 'หน้าแรก',
			'template' => 'page-home',
			'content'  => implode( "\n\n", [
				tcca_pattern_ref( 'tcca/hero' ),
				tcca_pattern_ref( 'tcca/about' ),
				tcca_pattern_ref( 'tcca/pillars' ),
				tcca_pattern_ref( 'tcca/events' ),
				tcca_pattern_ref( 'tcca/news' ),
				tcca_pattern_ref( 'tcca/partners' ),
				tcca_pattern_ref( 'tcca/join-cta' ),
			] ),
		],
		[
			'slug'     => 'about',
			'title'    => 'เกี่ยวกับเรา',
			'template' => 'page-about',
			'content'  => implode( "\n\n", [
				tcca_pattern_ref( 'tcca/about-hero' ),
				tcca_pattern_ref( 'tcca/about-story' ),
				tcca_pattern_ref( 'tcca/about-values' ),
				tcca_pattern_ref( 'tcca/about-timeline' ),
				tcca_pattern_ref( 'tcca/about-committee' ),
				tcca_pattern_ref( 'tcca/about-final-cta' ),
			] ),
		],
		[
			'slug'     => 'register',
			'title'    => 'สมัครสมาชิก',
			'template' => 'page-register',
			'content'  => implode( "\n\n", [
				tcca_pattern_ref( 'tcca/register-hero' ),
				tcca_pattern_ref( 'tcca/register-benefits' ),
				tcca_pattern_ref( 'tcca/register-form' ),
			] ),
		],
		[
			// Slug "news" is paired with a /news/%postname%/ permalink
			// structure, so /news/ → this page (archive), /news/<slug>/ → post.
			'slug'     => 'news',
			'title'    => 'ข่าวสาร',
			'template' => 'page-news',
			'content'  => '',
		],
	];

	foreach ( $pages as $p ) {
		$existing = get_page_by_path( $p['slug'] );
		if ( $existing ) {
			// Update template + leave user-edited content alone.
			update_post_meta( $existing->ID, '_wp_page_template', $p['template'] . '.html' );
			continue;
		}
		$id = wp_insert_post( [
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_name'    => $p['slug'],
			'post_title'   => $p['title'],
			'post_content' => $p['content'],
		] );
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_wp_page_template', $p['template'] . '.html' );
		}
	}
}

function tcca_seed_sample_posts() {
	if ( get_option( 'tcca_sample_posts_seeded' ) ) return;

	$theme_uri = get_stylesheet_directory_uri();

	$posts = [
		[
			'slug'      => 'tcca-launch-2026',
			'title'     => 'TCCA เปิดตัวอย่างเป็นทางการ พร้อมประกาศวิสัยทัศน์ยกระดับวงการครีเอเตอร์ไทย',
			'excerpt'   => 'สมาคมผู้สร้างสรรค์คอนเทนต์แห่งประเทศไทยเปิดตัวอย่างเป็นทางการ ณ SCBX Next Tech พร้อมเวทีเสวนาพิเศษโดยผู้นำอุตสาหกรรม',
			'date'      => '2026-04-27 10:00:00',
			'category'  => 'แถลงการณ์',
			'cover_url' => $theme_uri . '/assets/news/press-conference.jpg',
			'tags'      => [ 'TCCA', 'Launch' ],
		],
		[
			'slug'      => 'creator-economy-report-2026',
			'title'     => 'Creator Economy Thailand Report 2026 — โตอย่างไร โตไปทางไหน',
			'excerpt'   => 'รายงานข้อมูลเชิงลึกฉบับแรกของ TCCA พร้อมตัวเลขสำคัญที่แบรนด์และครีเอเตอร์ต้องรู้ในปีนี้',
			'date'      => '2026-04-10 10:00:00',
			'category'  => 'Insight',
			'cover_url' => $theme_uri . '/assets/news/agenda.jpg',
			'tags'      => [ 'Insight', 'Report' ],
		],
		[
			'slug'      => 'founding-members-1000',
			'title'     => 'เปิดรับสมาชิกรุ่นก่อตั้ง 1,000 คนแรก',
			'excerpt'   => 'Workshop ฟรีตลอดปีแรก เครือข่ายพาร์ทเนอร์ และสิทธิพิเศษอีกมากมายสำหรับครีเอเตอร์ที่เข้าร่วมในรอบก่อตั้ง',
			'date'      => '2026-04-01 10:00:00',
			'category'  => 'Community',
			'cover_url' => $theme_uri . '/assets/news/invite.jpg',
			'tags'      => [ 'Community', 'Membership' ],
		],
		[
			'slug'      => 'creator-summit-2026',
			'title'     => 'Thailand Creator Summit 2026 เตรียมจัดเดือนกรกฎาคม',
			'excerpt'   => 'เวทีรวมครีเอเตอร์ แบรนด์ และแพลตฟอร์มชั้นนำของไทย พร้อมประกาศ Speaker Lineup ในเร็วๆ นี้',
			'date'      => '2026-03-22 10:00:00',
			'category'  => 'Events',
			'cover_url' => $theme_uri . '/assets/news/agenda.jpg',
			'tags'      => [ 'Events', 'Summit' ],
		],
		[
			'slug'      => 'creator-standards-draft',
			'title'     => 'ร่างมาตรฐานวิชาชีพครีเอเตอร์ไทย ฉบับที่ 1',
			'excerpt'   => 'TCCA เปิดร่างมาตรฐานวิชาชีพให้สมาชิกร่วมเสนอความเห็น ก่อนประกาศใช้เป็นแนวทางอ้างอิงของวงการ',
			'date'      => '2026-03-14 10:00:00',
			'category'  => 'Policy',
			'cover_url' => $theme_uri . '/assets/news/press-conference.jpg',
			'tags'      => [ 'Policy', 'Standards' ],
		],
		[
			'slug'      => 'brand-match-program',
			'title'     => 'เปิดตัว TCCA Match — ระบบจับคู่ครีเอเตอร์กับแบรนด์',
			'excerpt'   => 'แพลตฟอร์มภายในสำหรับสมาชิก ช่วยจับคู่งานและพาร์ทเนอร์ที่ตรงกับสไตล์และผู้ติดตามของคุณ',
			'date'      => '2026-03-02 10:00:00',
			'category'  => 'Program',
			'cover_url' => $theme_uri . '/assets/news/invite.jpg',
			'tags'      => [ 'Program', 'TCCA Match' ],
		],
		[
			'slug'      => 'masterclass-series-launch',
			'title'     => 'Masterclass Series ซีซันแรก เปิดให้สมาชิกลงทะเบียนแล้ว',
			'excerpt'   => '8 คลาสจากผู้นำอุตสาหกรรม ครอบคลุมตั้งแต่ Storytelling, Brand Deal ไปจนถึง Tax & Legal สำหรับครีเอเตอร์',
			'date'      => '2026-02-20 10:00:00',
			'category'  => 'Education',
			'cover_url' => $theme_uri . '/assets/news/agenda.jpg',
			'tags'      => [ 'Education', 'Masterclass' ],
		],
		[
			'slug'      => 'advisory-board-announcement',
			'title'     => 'ประกาศคณะที่ปรึกษาสมาคม ชุดก่อตั้ง',
			'excerpt'   => '8 ผู้นำจากวงการสื่อ เอเจนซี่ และแพลตฟอร์มดิจิทัล เข้าร่วมเป็นที่ปรึกษาของ TCCA',
			'date'      => '2026-02-12 10:00:00',
			'category'  => 'แถลงการณ์',
			'cover_url' => $theme_uri . '/assets/news/press-conference.jpg',
			'tags'      => [ 'Committee', 'Advisor' ],
		],
		[
			'slug'      => 'research-call-2026',
			'title'     => 'เปิดรับงานวิจัยร่วม Creator Economy 2026',
			'excerpt'   => 'TCCA ร่วมกับมหาวิทยาลัยพันธมิตร เปิดรับโจทย์วิจัยเชิงลึกเกี่ยวกับเศรษฐกิจครีเอเตอร์ไทย',
			'date'      => '2026-02-01 10:00:00',
			'category'  => 'Insight',
			'cover_url' => $theme_uri . '/assets/news/invite.jpg',
			'tags'      => [ 'Research', 'Insight' ],
		],
	];

	foreach ( $posts as $p ) {
		$existing = get_page_by_path( $p['slug'], OBJECT, 'post' );
		if ( $existing ) continue;

		$cat_id = tcca_get_or_create_category( $p['category'] );

		$body = "<!-- wp:paragraph -->\n<p>" . esc_html( $p['excerpt'] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
			. "<!-- wp:paragraph -->\n<p>เนื้อหาตัวอย่าง — แก้ไขโพสต์นี้ใน WP Admin → Posts เพื่อใส่เนื้อหาจริงและรูป Featured Image ที่ต้องการ</p>\n<!-- /wp:paragraph -->";

		$id = wp_insert_post( [
			'post_type'     => 'post',
			'post_status'   => 'publish',
			'post_name'     => $p['slug'],
			'post_title'    => $p['title'],
			'post_excerpt'  => $p['excerpt'],
			'post_content'  => $body,
			'post_date'     => $p['date'],
			'post_date_gmt' => get_gmt_from_date( $p['date'] ),
			'post_category' => [ $cat_id ],
			'tags_input'    => $p['tags'],
		] );

		if ( $id && ! is_wp_error( $id ) && ! empty( $p['cover_url'] ) ) {
			$attach_id = tcca_sideload_local_image( $p['cover_url'], $id );
			if ( $attach_id ) set_post_thumbnail( $id, $attach_id );
		}
	}

	update_option( 'tcca_sample_posts_seeded', 1 );
}

function tcca_get_or_create_category( $name ) {
	$term = get_term_by( 'name', $name, 'category' );
	if ( $term ) return $term->term_id;
	$res = wp_insert_term( $name, 'category' );
	if ( is_wp_error( $res ) ) return 1;
	return (int) $res['term_id'];
}

function tcca_sideload_local_image( $url, $post_id ) {
	$path = parse_url( $url, PHP_URL_PATH );
	if ( ! $path ) return 0;

	// Map theme URI back to filesystem path.
	$theme_uri  = get_stylesheet_directory_uri();
	$theme_path = get_stylesheet_directory();
	$theme_uri_path = parse_url( $theme_uri, PHP_URL_PATH );
	if ( strpos( $path, $theme_uri_path ) === 0 ) {
		$rel = substr( $path, strlen( $theme_uri_path ) );
		$abs = $theme_path . $rel;
	} else {
		$abs = ABSPATH . ltrim( $path, '/' );
	}
	if ( ! file_exists( $abs ) ) return 0;

	$filename = basename( $abs );
	$upload   = wp_upload_dir();
	$dest     = trailingslashit( $upload['path'] ) . wp_unique_filename( $upload['path'], $filename );
	if ( ! @copy( $abs, $dest ) ) return 0;

	$wp_filetype = wp_check_filetype( $dest, null );
	$attach_id   = wp_insert_attachment( [
		'guid'           => trailingslashit( $upload['url'] ) . basename( $dest ),
		'post_mime_type' => $wp_filetype['type'],
		'post_title'     => sanitize_file_name( pathinfo( $dest, PATHINFO_FILENAME ) ),
		'post_content'   => '',
		'post_status'    => 'inherit',
	], $dest, $post_id );

	if ( ! $attach_id || is_wp_error( $attach_id ) ) return 0;

	require_once ABSPATH . 'wp-admin/includes/image.php';
	$attach_data = wp_generate_attachment_metadata( $attach_id, $dest );
	wp_update_attachment_metadata( $attach_id, $attach_data );

	return (int) $attach_id;
}

function tcca_seed_primary_menu() {
	$locations = get_theme_mod( 'nav_menu_locations' );
	if ( ! empty( $locations['primary'] ) && wp_get_nav_menu_object( $locations['primary'] ) ) return;

	$menu_id = wp_create_nav_menu( 'TCCA Primary' );
	if ( is_wp_error( $menu_id ) ) return;

	$items = [
		[ 'title' => 'เกี่ยวกับสมาคม', 'url' => '/about' ],
		[ 'title' => 'พันธกิจ',         'url' => '/#pillars' ],
		[ 'title' => 'กิจกรรม',         'url' => '/#events' ],
		[ 'title' => 'ข่าวสาร',         'url' => '/news/' ],
		[ 'title' => 'เครือข่าย',       'url' => '/#partners' ],
	];
	foreach ( $items as $i ) {
		wp_update_nav_menu_item( $menu_id, 0, [
			'menu-item-title'   => $i['title'],
			'menu-item-url'     => $i['url'],
			'menu-item-status'  => 'publish',
			'menu-item-type'    => 'custom',
		] );
	}
	$locations['primary'] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

function tcca_set_site_logo() {
	if ( get_option( 'site_logo' ) || get_theme_mod( 'custom_logo' ) ) return;

	$theme_path = get_stylesheet_directory();
	$logo_src   = $theme_path . '/assets/img/logo.svg';
	if ( ! file_exists( $logo_src ) ) return;

	$upload = wp_upload_dir();
	$dest   = trailingslashit( $upload['path'] ) . 'tcca-logo.svg';
	if ( ! @copy( $logo_src, $dest ) ) return;

	$attach_id = wp_insert_attachment( [
		'guid'           => trailingslashit( $upload['url'] ) . 'tcca-logo.svg',
		'post_mime_type' => 'image/svg+xml',
		'post_title'     => 'TCCA Logo',
		'post_status'    => 'inherit',
	], $dest );

	if ( ! is_wp_error( $attach_id ) && $attach_id ) {
		update_option( 'site_logo', $attach_id );
		set_theme_mod( 'custom_logo', $attach_id );
	}
}

add_action( 'after_setup_theme', static function () {
	register_nav_menus( [ 'primary' => __( 'Primary Menu', 'tcca' ) ] );
} );

/**
 * Manual re-seed: visit /?tcca_seed=1 while logged in as admin to rerun the
 * seed (handy if DB was unreachable during the first activation).
 */
add_action( 'init', static function () {
	if ( empty( $_GET['tcca_seed'] ) ) return;
	if ( ! current_user_can( 'manage_options' ) ) return;
	delete_option( 'tcca_sample_posts_seeded' );
	delete_option( 'tcca_rich_bodies_seeded_v1' );
	tcca_seed_all();
	wp_safe_redirect( home_url( '/' ) );
	exit;
} );

/**
 * One-shot pass that swaps the bare placeholder body of each seed post for
 * a richer body with <h2> sections. The Table of Contents pattern reads
 * those headings to build the sidebar nav.
 */
function tcca_seed_rich_post_bodies() {
	if ( get_option( 'tcca_rich_bodies_seeded_v1' ) ) return;

	$h2 = static function ( string $text ) {
		return "<!-- wp:heading -->\n<h2>" . esc_html( $text ) . "</h2>\n<!-- /wp:heading -->\n\n";
	};
	$p = static function ( string $text ) {
		return "<!-- wp:paragraph -->\n<p>" . $text . "</p>\n<!-- /wp:paragraph -->\n\n";
	};
	$quote = static function ( string $text, string $cite ) {
		return "<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\"><p>" . esc_html( $text ) . "</p><cite>" . esc_html( $cite ) . "</cite></blockquote>\n<!-- /wp:quote -->\n\n";
	};
	$list = static function ( array $items ) {
		$lis = '';
		foreach ( $items as $it ) $lis .= '<li>' . esc_html( $it ) . '</li>';
		return "<!-- wp:list {\"ordered\":true} -->\n<ol class=\"wp-block-list\">{$lis}</ol>\n<!-- /wp:list -->\n\n";
	};

	$bodies = [
		'tcca-launch-2026' =>
			$p( '<strong>Thailand Content Creator Association (TCCA)</strong> เปิดตัวอย่างเป็นทางการเมื่อวันที่ 27 เมษายน 2569 ณ SCBX Next Tech ชั้น 4 ศูนย์การค้าสยามพารากอน — ประกาศวิสัยทัศน์การยกระดับวงการครีเอเตอร์ไทยให้เป็นวิชาชีพที่ภูมิใจและเติบโตได้อย่างยั่งยืน' )
			. $quote( 'เราเชื่อว่าครีเอเตอร์ไทยมีศักยภาพระดับโลก — สิ่งที่ต้องการคือโครงสร้างที่รองรับ และชุมชนที่เข้าใจกัน', 'TCCA Manifesto' )
			. $h2( 'วิสัยทัศน์ของสมาคม' )
			. $p( 'TCCA ตั้งเป้าหมายให้ครีเอเตอร์ไทยเป็นวิชาชีพที่ <strong>น่าภูมิใจและเติบโตได้ยั่งยืน</strong> ผ่านการสร้างมาตรฐานวิชาชีพ การคุ้มครองสิทธิ์ และการผลักดันนโยบายที่เอื้อต่อการเติบโต' )
			. $p( 'สมาคมจะทำงานในบทบาท 3 ประการ — เป็น Gatekeeper ในเรื่องมาตรฐาน เป็น Bridge เชื่อมระหว่างครีเอเตอร์กับภาครัฐและเอกชน และเป็น Accelerator ที่ช่วยให้ครีเอเตอร์เติบโตได้เร็วขึ้น' )
			. $h2( '6 พันธกิจหลัก' )
			. $list( [
				'มาตรฐานวิชาชีพและจรรยาบรรณ',
				'พัฒนาทักษะครีเอเตอร์ทุกระดับ',
				'สร้างโอกาสทางธุรกิจและเครือข่าย',
				'คุ้มครองสิทธิ์ สัญญา และความปลอดภัย',
				'Research & Insight ของวงการ',
				'เชื่อมภาครัฐ-เอกชนและผลักดันนโยบาย',
			] )
			. $h2( 'เวทีเสวนาพิเศษ · อนาคตวงการและวิชาชีพ' )
			. $p( 'ช่วงไฮไลต์ของงานคือเวทีเสวนาที่รวบรวมผู้นำวงการ 7 คน — จาก GMM Grammy, Woody World, YouWeeVee, Salmon House, Buff Geek, Tellscore และ The Zero Publishing — มาถกประเด็นเรื่องความเป็นไปได้ของอาชีพคอนเทนต์ครีเอเตอร์ในอีก 5 ปีข้างหน้า' )
			. $h2( 'ก้าวต่อไปของ TCCA' )
			. $p( 'สมาคมจะเปิดรับสมาชิกรุ่นก่อตั้งจำนวนจำกัด 1,000 คนแรก พร้อมเริ่มโปรแกรม Masterclass และ Mentorship ตั้งแต่เดือนพฤษภาคม นอกจากนี้ยังเตรียมจัดงาน Thailand Creator Summit ครั้งแรกในเดือนกรกฎาคม 2569' ),

		'creator-economy-report-2026' =>
			$p( 'รายงาน <strong>Creator Economy Thailand 2026</strong> ฉบับแรกของ TCCA สรุปแนวโน้มสำคัญของวงการครีเอเตอร์ไทย ตัวเลขสำคัญที่แบรนด์ต้องรู้ และคาดการณ์ทิศทางในปีหน้า' )
			. $h2( 'ภาพรวมตลาดในปี 2569' )
			. $p( 'มูลค่ารวมของ Creator Economy ไทยเติบโตเฉลี่ย 18% ต่อปี ทั้ง Brand Deal, Affiliate, Live Commerce และ Membership Subscription' )
			. $h2( 'ครีเอเตอร์ไทย — ใครคือผู้ขับเคลื่อน' )
			. $p( 'จาก Survey 1,200 ครีเอเตอร์ พบว่า 64% ทำงานเต็มเวลา และ 41% มีรายได้หลักจากแพลตฟอร์มเดียว — สะท้อนทั้งโอกาสและความเสี่ยงในเชิงโครงสร้าง' )
			. $h2( 'แนวโน้มที่ต้องจับตา' )
			. $list( [
				'AI-assisted creation กลายเป็นมาตรฐาน',
				'Live Commerce เติบโตเร็วที่สุดในเอเชียตะวันออกเฉียงใต้',
				'Niche & Community-led จะแซง Mass-reach',
			] )
			. $h2( 'ข้อเสนอเชิงนโยบาย' )
			. $p( 'TCCA เสนอ 3 มาตรการ — กรอบสัญญามาตรฐาน, สิทธิประโยชน์ทางภาษีสำหรับ SME-Creator, และกองทุนสนับสนุนการผลิตคอนเทนต์ไทย' ),

		'founding-members-1000' =>
			$p( 'TCCA เปิดรับสมาชิกรุ่นก่อตั้ง <strong>1,000 คนแรก</strong> โดยไม่มีค่าใช้จ่าย — สิทธิประโยชน์เต็ม และเป็นส่วนหนึ่งในการกำหนดทิศทางสมาคมตั้งแต่ก้าวแรก' )
			. $h2( 'สิทธิ์ของสมาชิกรุ่นก่อตั้ง' )
			. $list( [
				'Workshop และ Masterclass ฟรีตลอดปีแรก',
				'Network ครีเอเตอร์, แบรนด์, และเอเจนซี่พันธมิตร',
				'สิทธิเข้าร่วมเวทีเสวนาและงานวงในเฉพาะสมาชิก',
				'Badge "Founding Member" ในโปรไฟล์',
			] )
			. $h2( 'คุณสมบัติผู้สมัคร' )
			. $p( 'เปิดสำหรับครีเอเตอร์ทุกระดับ ทั้ง YouTuber, TikToker, Podcaster, Streamer, นักเขียน, นักออกแบบ และผู้ขายออนไลน์ ที่มีตัวตนสร้างสรรค์และพร้อมเติบโตไปด้วยกัน' )
			. $h2( 'ขั้นตอนการสมัคร' )
			. $p( 'กรอกแบบฟอร์มออนไลน์ที่หน้า "สมัครสมาชิก" — ทีมงานจะตรวจคุณสมบัติและตอบกลับภายใน 7 วัน' ),
	];

	foreach ( $bodies as $slug => $body ) {
		$post = get_page_by_path( $slug, OBJECT, 'post' );
		if ( ! $post ) continue;
		wp_update_post( [ 'ID' => $post->ID, 'post_content' => $body ] );
	}

	update_option( 'tcca_rich_bodies_seeded_v1', 1 );
}
