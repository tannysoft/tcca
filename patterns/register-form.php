<?php
/**
 * Title: Register — Form
 * Slug: tcca/register-form
 * Categories: tcca
 *
 * The actual form is intentionally a static HTML mock — connect it to a
 * plugin like Contact Form 7, WPForms, or Fluent Forms when you're ready
 * to collect data, then replace the wp:html block.
 */
?>
<!-- wp:group {"align":"full","tagName":"section","className":"tcca-section","style":{"spacing":{"padding":{"top":"3rem","bottom":"5rem"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull tcca-section" id="form" style="padding-top:3rem;padding-bottom:5rem">
	<!-- wp:group {"className":"tcca-shell","layout":{"type":"constrained"}} -->
	<div class="wp-block-group tcca-shell">

		<!-- wp:columns {"className":"tcca-register-grid"} -->
		<div class="wp-block-columns tcca-register-grid">

			<!-- wp:column {"width":"55%"} -->
			<div class="wp-block-column" style="flex-basis:55%">
				<!-- wp:paragraph {"className":"tcca-eyebrow"} -->
				<p class="tcca-eyebrow">Application</p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":2} -->
				<h2 class="wp-block-heading">สมัครสมาชิก<br>ใช้เวลาเพียง 3 นาที</h2>
				<!-- /wp:heading -->

				<!-- wp:html -->
				<form class="tcca-form" onsubmit="alert('แบบฟอร์มสำหรับ demo — ติดตั้งปลั๊กอินเช่น Contact Form 7 / Fluent Forms เพื่อรับข้อมูลจริง');return false;">
					<div class="row-2">
						<div><label>ชื่อ</label><input type="text" placeholder="ชื่อจริง"></div>
						<div><label>นามสกุล</label><input type="text" placeholder="นามสกุล"></div>
					</div>
					<div class="row-2">
						<div><label>อีเมล</label><input type="email" placeholder="you@example.com"></div>
						<div><label>เบอร์โทรศัพท์</label><input type="tel" placeholder="081-xxx-xxxx"></div>
					</div>
					<div><label>ชื่อที่ใช้ในงาน / Creator Name</label><input type="text" placeholder="เช่น Creative Joe"></div>
					<div>
						<label>ช่องทางหลัก</label>
						<div class="channels">
							<label><input type="checkbox">YouTube</label>
							<label><input type="checkbox">TikTok</label>
							<label><input type="checkbox">Instagram</label>
							<label><input type="checkbox">Facebook</label>
							<label><input type="checkbox">X</label>
							<label><input type="checkbox">LINE</label>
						</div>
					</div>
					<div><label>ลิงก์ผลงาน / ช่องหลัก (URL)</label><input type="url" placeholder="https://..."></div>
					<div><label>เล่าให้ฟังหน่อย</label><textarea placeholder="คุณอยากได้อะไรจาก TCCA มากที่สุด?"></textarea></div>
					<label class="terms">
						<input type="checkbox">
						<span>ยอมรับ <a href="#" style="font-weight:600;color:#0b1f38;text-decoration:underline;">ข้อกำหนด</a> และ <a href="#" style="font-weight:600;color:#0b1f38;text-decoration:underline;">นโยบายความเป็นส่วนตัว</a> ของ TCCA</span>
					</label>
					<button type="submit">ส่งใบสมัคร</button>
				</form>
				<!-- /wp:html -->
			</div>
			<!-- /wp:column -->

			<!-- wp:column {"width":"45%","className":"tcca-register-aside"} -->
			<div class="wp-block-column tcca-register-aside" style="flex-basis:45%">

				<!-- wp:group {"className":"tcca-steps","layout":{"type":"constrained"}} -->
				<div class="wp-block-group tcca-steps">
					<!-- wp:paragraph {"className":"tcca-eyebrow is-light"} -->
					<p class="tcca-eyebrow is-light">3 ขั้นตอน</p>
					<!-- /wp:paragraph -->
					<!-- wp:heading {"level":3} -->
					<h3 class="wp-block-heading">สมัครง่ายใน 3 นาที</h3>
					<!-- /wp:heading -->
					<!-- wp:html -->
					<ol>
						<li><span>01</span><div><strong>กรอกข้อมูล</strong><small>ใช้เวลา 3 นาที — ข้อมูลพื้นฐานและลิงก์ช่องทางหลักของคุณ</small></div></li>
						<li><span>02</span><div><strong>ยืนยันตัวตน</strong><small>ทีมงานตรวจสอบความถูกต้องและช่องทางของคุณภายใน 48 ชม.</small></div></li>
						<li><span>03</span><div><strong>Welcome Pack</strong><small>รับอีเมลยืนยันพร้อมเข้าถึงทรัพยากรของสมาชิกและกลุ่มไพรเวต</small></div></li>
					</ol>
					<!-- /wp:html -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"tcca-fee-note","layout":{"type":"constrained"}} -->
				<div class="wp-block-group tcca-fee-note">
					<!-- wp:paragraph -->
					<p><strong>สมัครฟรี ไม่มีเงื่อนไข</strong></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph -->
					<p>TCCA เปิดรับครีเอเตอร์ทุกระดับโดยไม่มีค่าธรรมเนียม ไม่มีรายปี — เพราะเราเชื่อว่าทุกคนควรเข้าถึงโอกาสนี้ได้</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

			</div>
			<!-- /wp:column -->

		</div>
		<!-- /wp:columns -->

	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
