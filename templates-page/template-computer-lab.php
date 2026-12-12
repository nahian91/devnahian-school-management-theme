<?php
/**
 * Template Name: Computer Lab.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$lab_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$lab_inline_css = sprintf(
	'.dnt-lab-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-sep{opacity:0.7;}
	.dnt-breadcrumb-current{color:#d1d5db;}
	.dnt-instrument-card{cursor:pointer;transition:transform 0.2s ease,box-shadow 0.2s ease;}
	.dnt-instrument-card.is-active{transform:translateY(-2px);box-shadow:0 6px 18px rgba(0,0,0,0.08);}
	.dnt-rules-list li{display:flex;align-items:flex-start;gap:8px;margin-bottom:10px;}
	.dnt-rules-list svg{flex-shrink:0;margin-top:4px;}',
	$lab_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $lab_inline_css );

$lab_inline_js = "document.addEventListener('DOMContentLoaded',function(){var cards=document.querySelectorAll('.dnt-instrument-card');cards.forEach(function(card){card.addEventListener('click',function(){cards.forEach(function(item){item.classList.remove('is-active');});card.classList.add('is-active');});});});";
wp_add_inline_script( 'devnahian-main', $lab_inline_js );
?>

	<!-- ৪. পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-lab-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php esc_html_e( 'কম্পিউটার ল্যাব', 'devnahian-school-website' ); ?></h1>
			<div class="dnt-breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg class="dnt-icon-inline" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true">
						<path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
					</svg> <?php esc_html_e( 'প্রথম পাতা', 'devnahian-school-website' ); ?>
				</a>
				<span>
					<svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor" class="dnt-breadcrumb-sep" aria-hidden="true">
						<path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
					</svg>
				</span>
				<span class="dnt-breadcrumb-current"><?php esc_html_e( 'কম্পিউটার ল্যাব', 'devnahian-school-website' ); ?></span>
			</div>
		</div>
	</section>

	<!-- ৫. মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<!-- বাম পাশ: ল্যাবরেটরি কন্টেন্ট -->
			<main class="dnt-page-content">

				<h2 class="dnt-section-heading"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336h24V272H216c-13.3 0-24-10.7-24-24s10.7-24 24-24h48c13.3 0 24 10.7 24 24v88h8c13.3 0 24 10.7 24 24s-10.7 24-24 24H216c-13.3 0-24-10.7-24-24s10.7-24 24-24zm40-208a32 32 0 1 1 0 64 32 32 0 1 1 0-64z"/></svg> <?php esc_html_e( 'ল্যাব পরিচিতি', 'devnahian-school-website' ); ?></h2>
				<p class="dnt-intro-text">
					<?php esc_html_e( 'শিক্ষার্থীদের আধুনিক তথ্য ও যোগাযোগ প্রযুক্তি (ICT) এবং প্রোগ্রামিং বিষয়ে দক্ষ করে তুলতে আমাদের প্রতিষ্ঠানে রয়েছে একটি শীতাতপ নিয়ন্ত্রিত অত্যাধুনিক কম্পিউটার ল্যাব। ল্যাবটিতে শিক্ষার্থীদের জন্য উচ্চ ক্ষমতাসম্পন্ন ডেস্কটপ কম্পিউটার, দ্রুতগতির ইন্টারনেট সংযোগ এবং মাল্টিমিডিয়া প্রজেক্টরের ব্যবস্থা রয়েছে। ডিজিটাল বাংলাদেশ গড়ার লক্ষ্যে শিক্ষার্থীদের হাতে-কলমে প্রযুক্তি শিক্ষা প্রদানে এই ল্যাব গুরুত্বপূর্ণ ভূমিকা পালন করছে।', 'devnahian-school-website' ); ?>
				</p>

				<h2 class="dnt-section-heading"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M384 96V224H256V96H384zm0 192V416H256V288H384zM192 224H64V96H192V224zM64 288H192V416H64V288zM448 224H576V96H448V224zm128 64H448V416H576V288z"/></svg> <?php esc_html_e( 'প্রধান যন্ত্রপাতি ও সুবিধা', 'devnahian-school-website' ); ?></h2>
				<div class="dnt-instrument-grid">
					<div class="dnt-instrument-card">
						<div class="dnt-ins-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M64 32C28.7 32 0 60.7 0 96v256c0 35.3 28.7 64 64 64H288v48H160c-17.7 0-32 14.3-32 32s14.3 32 32 32H416c17.7 0 32-14.3 32-32s-14.3-32-32-32H352V416H512c35.3 0 64-28.7 64-64V96c0-35.3-28.7-64-64-64H64zM64 96H512V352H64V96z"/></svg></div>
						<div class="dnt-ins-info">
							<h4><?php esc_html_e( 'উচ্চ ক্ষমতাসম্পন্ন কম্পিউটার', 'devnahian-school-website' ); ?></h4>
							<p><?php esc_html_e( 'প্রোগ্রামিং, গ্রাফিক্স ডিজাইন ও অন্যান্য ব্যবহারিক কাজের জন্য আধুনিক কনফিগারেশনের ডেস্কটপ পিসি।', 'devnahian-school-website' ); ?></p>
						</div>
					</div>
					<div class="dnt-instrument-card">
						<div class="dnt-ins-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M352 256c0 22.2-1.2 43.6-3.3 64H163.3c-2.2-20.4-3.3-41.8-3.3-64s1.2-43.6 3.3-64H348.7c2.2 20.4 3.3 41.8 3.3 64zm28.8-64H503.9c5.3 20.5 8.1 41.9 8.1 64s-2.8 43.5-8.1 64H380.8c2.1-20.6 3.2-42 3.2-64s-1.1-43.4-3.2-64zm112.6-32H376.7c-10-63.9-29.8-117.4-55.3-151.6c78.3 20.7 142 77.5 171.9 151.6zm-149.1 0H167.7c6.1-36.4 15.5-68.6 27-94.7c10.5-23.6 22.2-40.7 33.5-51.5C239.4 3.2 248.7 0 256 0s16.6 3.2 27.8 13.8c11.3 10.8 23 27.9 33.5 51.5c11.6 26.1 20.9 58.3 27 94.7zm-209 0H18.6C48.6 85.9 112.2 29.1 190.6 8.4C165.1 42.6 145.3 96.1 135.3 160zM8.1 192H131.2c-2.1 20.6-3.2 42-3.2 64s1.1 43.4 3.2 64H8.1C2.8 299.5 0 278.1 0 256s2.8-43.5 8.1-64zM190.6 503.6c-78.3-20.7-142-77.5-171.9-151.6h116.8c10 63.9 29.8 117.4 55.3 151.6zm130.8 0c25.5-34.2 45.3-87.7 55.3-151.6h116.8c-29.9 74.1-93.6 130.9-171.9 151.6zM283.8 498.2c-11.3 10.8-23 27.9-33.5 51.5c-11.6 26.1-20.9 58.3-27 94.7h149.1c-6.1-36.4-15.5-68.6-27-94.7c-10.5-23.6-22.2-40.7-33.5-51.5C304.6 508.8 295.3 512 288 512s-16.6-3.2-27.8-13.8z"/></svg></div>
						<div class="dnt-ins-info">
							<h4><?php esc_html_e( 'দ্রুতগতির ইন্টারনেট', 'devnahian-school-website' ); ?></h4>
							<p><?php esc_html_e( 'তথ্য অনুসন্ধান ও অনলাইন গবেষণার জন্য ব্রডব্যান্ড এবং ওয়াই-ফাই নেটওয়ার্কের সুব্যবস্থা।', 'devnahian-school-website' ); ?></p>
						</div>
					</div>
					<div class="dnt-instrument-card">
						<div class="dnt-ins-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M0 128C0 92.7 28.7 64 64 64H320c35.3 0 64 28.7 64 64V384c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V128zM559.1 99.8c10.4 5.6 16.9 16.4 16.9 28.2V384c0 11.8-6.5 22.6-16.9 28.2s-23 5-32.9-1.6l-96-64L416 337.1V320 192 174.9l14.2-9.5 96-64c9.8-6.5 22.4-7.2 32.9-1.6z"/></svg></div>
						<div class="dnt-ins-info">
							<h4><?php esc_html_e( 'মাল্টিমিডিয়া প্রজেক্টর', 'devnahian-school-website' ); ?></h4>
							<p><?php esc_html_e( 'ডিজিটাল ক্লাস গ্রহণ, প্রেজেন্টেশন ও সফটওয়্যার ডেমোনস্ট্রেশনের জন্য আধুনিক প্রজেকশন সুবিধা।', 'devnahian-school-website' ); ?></p>
						</div>
					</div>
					<div class="dnt-instrument-card">
						<div class="dnt-ins-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M128 0C92.7 0 64 28.7 64 64v96h64V64H384v96h64V64c0-35.3-28.7-64-64-64H128zM19.2 384C8.6 384 0 392.6 0 403.2C0 445.6 34.4 480 76.8 480H563.2c42.4 0 76.8-34.4 76.8-76.8c0-10.6-8.6-19.2-19.2-19.2H19.2zM64 192c-35.3 0-64 28.7-64 64v96h64V256h384v96h64v-96c0-35.3-28.7-64-64-64H64zm64 64h256v128H128V256z"/></svg></div>
						<div class="dnt-ins-info">
							<h4><?php esc_html_e( 'প্রিন্টার ও স্ক্যানার', 'devnahian-school-website' ); ?></h4>
							<p><?php esc_html_e( 'প্রয়োজনীয় ডকুমেন্ট, অ্যাসাইনমেন্ট ও প্রজেক্ট রিপোর্ট প্রিন্ট এবং স্ক্যান করার সুবিধা।', 'devnahian-school-website' ); ?></p>
						</div>
					</div>
				</div>

				<h2 class="dnt-section-heading"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M256 32c14.2 0 27.3 7.5 34.5 19.8l216 368c7.3 12.4 7.3 27.7 .2 40.1S486.3 480 472 480H40c-14.3 0-27.6-7.7-34.7-20.1s-7-27.8 .2-40.1l216-368C228.7 39.5 241.8 32 256 32zm0 128c-13.3 0-24 10.7-24 24V296c0 13.3 10.7 24 24 24s24-10.7 24-24V184c0-13.3-10.7-24-24-24zm32 224a32 32 0 1 0 -64 0 32 32 0 1 0 64 0z"/></svg> <?php esc_html_e( 'ল্যাবরেটরির নিয়মাবলী ও সতর্কতা', 'devnahian-school-website' ); ?></h2>
				<ul class="dnt-rules-list">
					<li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg> <?php esc_html_e( 'ল্যাবে প্রবেশের পূর্বে অবশ্যই জুতো খুলে নির্দিষ্ট স্থানে রাখতে হবে এবং পরিচ্ছন্নতা বজায় রাখতে হবে।', 'devnahian-school-website' ); ?></li>
					<li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg> <?php esc_html_e( 'শিক্ষকের অনুমতি ছাড়া কোনো কম্পিউটারের ক্যাবল পরিবর্তন বা পেনড্রাইভ সংযোগ করা সম্পূর্ণ নিষেধ।', 'devnahian-school-website' ); ?></li>
					<li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg> <?php esc_html_e( 'শিক্ষা বহির্ভূত কোনো কাজ, গেম খেলা বা অপ্রয়োজনীয় ওয়েবসাইট ব্রাউজ করা যাবে না।', 'devnahian-school-website' ); ?></li>
					<li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg> <?php esc_html_e( 'কাজ শেষে কম্পিউটার সঠিকভাবে শাটডাউন (Shutdown) করতে হবে এবং চেয়ার গুছিয়ে রাখতে হবে।', 'devnahian-school-website' ); ?></li>
					<li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg> <?php esc_html_e( 'ল্যাবের ভেতরে যেকোনো ধরনের খাবার বা পানীয় গ্রহণ করা সম্পূর্ণ নিষিদ্ধ।', 'devnahian-school-website' ); ?></li>
				</ul>
			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>