<?php
/**
 * Template Name: Exam Schedule
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

get_header();

global $wpdb;
$table_exams = $wpdb->prefix . 'sms_exams';

// Fetch active examination schemes
$exams = $wpdb->get_results( "SELECT exam_name, start_date, end_date FROM {$table_exams} ORDER BY start_date ASC" );
?>

	<!-- ৪. পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-exam-schedule-banner" data-bg="<?php echo esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' ); ?>">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php esc_html_e( 'পরীক্ষার সময়সূচী', 'devnahian-school-website' ); ?></h1>
			<div class="dnt-breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg class="dnt-icon-inline" viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
						<path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
					</svg> <?php esc_html_e( 'প্রথম পাতা', 'devnahian-school-website' ); ?>
				</a>
				<span>
					<svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor" class="dnt-breadcrumb-sep">
						<path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
					</svg>
				</span>
				<span class="dnt-breadcrumb-current"><?php esc_html_e( 'পরীক্ষার সময়সূচী', 'devnahian-school-website' ); ?></span>
			</div>
		</div>
	</section>

	<!-- ৫. মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<main class="dnt-page-content">
				<h2 class="dnt-section-heading">
					<i class="fa-solid fa-calendar-check"></i> <?php esc_html_e( 'পরীক্ষার সময়সূচী তালিকা', 'devnahian-school-website' ); ?>
				</h2>

				<!-- পরীক্ষার সময়সূচী টেবিল -->
				<div class="dnt-routine-table-wrapper">
					<table class="dnt-routine-table">
						<thead>
							<tr>
								<th><?php esc_html_e( 'পরীক্ষার নাম', 'devnahian-school-website' ); ?></th>
								<th><?php esc_html_e( 'শুরুর তারিখ', 'devnahian-school-website' ); ?></th>
								<th><?php esc_html_e( 'শেষের তারিখ', 'devnahian-school-website' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php
							if ( ! empty( $exams ) ) :
								foreach ( $exams as $exam ) :
									?>
									<tr>
										<td><strong><?php echo esc_html( $exam->exam_name ); ?></strong></td>
										<td><?php echo esc_html( date_i18n( 'd F, Y', strtotime( $exam->start_date ) ) ); ?></td>
										<td><?php echo esc_html( date_i18n( 'd F, Y', strtotime( $exam->end_date ) ) ); ?></td>
									</tr>
									<?php
								endforeach;
							else :
								?>
								<tr>
									<td colspan="3" class="dnt-empty-schedule">
										<?php esc_html_e( 'কোন পরীক্ষার সময়সূচী পাওয়া যায়নি।', 'devnahian-school-website' ); ?>
									</td>
								</tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</main>

			<?php get_sidebar(); ?>
		</div>
	</section>

	<style id="dnt-exam-schedule-style">
		.dnt-exam-schedule-banner {
			background-size: cover;
			background-position: center;
		}
		.dnt-breadcrumb-sep {
			opacity: 0.7;
		}
		.dnt-breadcrumb-current {
			color: #d1d5db;
		}
		.dnt-routine-table tbody tr {
			cursor: pointer;
			transition: background-color 0.2s ease;
		}
		.dnt-routine-table tbody tr.is-selected {
			background-color: #eff6ff;
		}
		.dnt-empty-schedule {
			text-align: center;
			color: #64748b;
			padding: 20px;
		}
	</style>

	<script id="dnt-exam-schedule-script">
		document.addEventListener('DOMContentLoaded', function () {
			var banner = document.querySelector('.dnt-exam-schedule-banner[data-bg]');
			if (banner) {
				var bgUrl = banner.getAttribute('data-bg');
				if (bgUrl) {
					banner.style.backgroundImage = 'url("' + bgUrl + '")';
				}
			}

			var rows = document.querySelectorAll('.dnt-routine-table tbody tr');
			rows.forEach(function (row) {
				row.addEventListener('click', function () {
					if (row.querySelector('.dnt-empty-schedule')) {
						return;
					}
					rows.forEach(function (item) {
						item.classList.remove('is-selected');
					});
					row.classList.add('is-selected');
				});
			});
		});
	</script>

<?php get_footer(); ?>