<?php
/**
 * Template Name: Routine.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wpdb;

$table_routine  = esc_sql( $wpdb->prefix . 'sms_routine' );
$table_units    = esc_sql( $wpdb->prefix . 'sms_academic_units' );
$table_subjects = esc_sql( $wpdb->prefix . 'sms_subjects' );

$all_classes = $wpdb->get_results( "SELECT id, class_name FROM `{$table_units}` ORDER BY id ASC" );

$selected_class_id = isset( $_GET['class_filter'] ) ? sanitize_text_field( wp_unslash( $_GET['class_filter'] ) ) : 'all';

$day_map_bn = array(
	'Saturday'  => __( 'শনিবার', 'devnahian-school-website' ),
	'Sunday'    => __( 'রবিবার', 'devnahian-school-website' ),
	'Monday'    => __( 'সোমবার', 'devnahian-school-website' ),
	'Tuesday'   => __( 'মঙ্গলবার', 'devnahian-school-website' ),
	'Wednesday' => __( 'বুধবার', 'devnahian-school-website' ),
	'Thursday'  => __( 'বৃহস্পতিবার', 'devnahian-school-website' ),
	'Friday'    => __( 'শুক্রবার', 'devnahian-school-website' ),
);

$sql = "SELECT r.*, u.class_name, s.subject_name
		FROM `{$table_routine}` r
		INNER JOIN `{$table_units}` u ON r.class_id = u.id
		INNER JOIN `{$table_subjects}` s ON r.subject_id = s.id";

if ( 'all' !== $selected_class_id && '' !== $selected_class_id ) {
	$db_routines = $wpdb->get_results(
		$wpdb->prepare(
			$sql . " WHERE r.class_id = %d ORDER BY FIELD(r.day_name, 'Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'), r.start_time ASC",
			absint( $selected_class_id )
		)
	);
} else {
	$db_routines = $wpdb->get_results(
		$sql . " ORDER BY FIELD(r.day_name, 'Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'), r.start_time ASC"
	);
}

$grouped_routines = array();
if ( ! empty( $db_routines ) ) {
	foreach ( $db_routines as $r ) {
		$day_key                        = ucfirst( strtolower( trim( (string) $r->day_name ) ) );
		$grouped_routines[ $day_key ][] = $r;
	}
}

$routine_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$routine_inline_css = sprintf(
	'.dnt-routine-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-sep{opacity:0.7;}
	.dnt-breadcrumb-current{color:var(--dnt-color-gray-300);}
	.dnt-routine-main{grid-column:1 / -1;}
	.dnt-routine-heading-icon{margin-right:8px;vertical-align:text-bottom;}
	.dnt-routine-box-spaced{margin-top:30px;}
	.dnt-routine-box-heading{display:flex;align-items:center;gap:8px;}',
	$routine_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $routine_inline_css );

$routine_inline_js = "document.addEventListener('DOMContentLoaded',function(){var classSelect=document.getElementById('dnt-class-select');var filterForm=document.getElementById('dnt-routine-filter-form');if(classSelect&&filterForm){classSelect.addEventListener('change',function(){filterForm.submit();});}var printBtn=document.getElementById('dntPrintRoutineBtn');if(printBtn){printBtn.addEventListener('click',function(){window.print();});}var tabBtns=document.querySelectorAll('.dnt-tab-btn');var matrixRows=document.querySelectorAll('#dnt-routine-matrix-body tr[data-day]');tabBtns.forEach(function(btn){btn.addEventListener('click',function(){tabBtns.forEach(function(b){b.classList.remove('active');});this.classList.add('active');var selectedDay=this.getAttribute('data-day');matrixRows.forEach(function(row){var rowDay=row.getAttribute('data-day');if(selectedDay==='all-days'||rowDay===selectedDay){row.style.display='';}else{row.style.display='none';}});});});});";
wp_add_inline_script( 'devnahian-main', $routine_inline_js );

get_header();
?>

	<!-- ৪. পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-routine-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php esc_html_e( 'ক্লাস রুটিন ও সময়সূচী', 'devnahian-school-website' ); ?></h1>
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
				<span class="dnt-breadcrumb-current"><?php esc_html_e( 'ক্লাস রুটিন', 'devnahian-school-website' ); ?></span>
			</div>
		</div>
	</section>

	<!-- ৫. মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<main class="dnt-page-content dnt-routine-main" id="dnt-printable-routine-area">

				<div class="dnt-routine-header-flex">
					<div>
						<h2 class="dnt-section-heading">
							<svg class="dnt-icon dnt-icon-md dnt-text-primary dnt-routine-heading-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
							<?php esc_html_e( 'দৈনিক ও সাপ্তাহিক ক্লাসের সময়সূচী', 'devnahian-school-website' ); ?>
						</h2>
						<p class="dnt-intro-text">
							<?php esc_html_e( 'স্কুল ম্যানেজমেন্ট সিস্টেমের অ্যাডমিন প্যানেল থেকে হালনাগাদকৃত শ্রেণীভিত্তিক রুটিন নিচে প্রদর্শিত হচ্ছে।', 'devnahian-school-website' ); ?>
						</p>
					</div>
				</div>

				<!-- ফিল্টার ও কন্ট্রোল বার -->
				<div class="dnt-routine-filter-bar dnt-no-print">
					<form method="GET" action="" id="dnt-routine-filter-form">
						<input type="hidden" name="page_id" value="<?php echo esc_attr( get_the_ID() ); ?>">

						<div class="dnt-filter-wrapper">
							<div class="dnt-filter-item">
								<label for="dnt-class-select"><strong><?php esc_html_e( 'শ্রেণী নির্বাচন করুন:', 'devnahian-school-website' ); ?></strong></label>
								<select name="class_filter" id="dnt-class-select" class="dnt-select-control">
									<option value="all" <?php selected( $selected_class_id, 'all' ); ?>><?php esc_html_e( '-- সকল ক্লাস --', 'devnahian-school-website' ); ?></option>
									<?php if ( ! empty( $all_classes ) ) : ?>
										<?php foreach ( $all_classes as $cls ) : ?>
											<option value="<?php echo esc_attr( $cls->id ); ?>" <?php selected( $selected_class_id, (string) $cls->id ); ?>>
												<?php
												/* translators: %s: Class Name */
												printf( esc_html__( 'শ্রেণী: %s', 'devnahian-school-website' ), esc_html( $cls->class_name ) );
												?>
											</option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
							</div>

							<div class="dnt-action-btns">
								<button type="button" id="dntPrintRoutineBtn" class="dnt-btn-print">
									<svg class="dnt-icon dnt-icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
									<?php esc_html_e( 'রুটিন প্রিন্ট করুন', 'devnahian-school-website' ); ?>
								</button>
							</div>
						</div>
					</form>
				</div>

				<!-- সাপ্তাহিক দিনের ট্যাব ফিল্টার -->
				<div class="dnt-weekly-directory dnt-no-print">
					<div class="dnt-day-tabs">
						<button type="button" class="dnt-tab-btn active" data-day="all-days"><?php esc_html_e( 'সকল দিন', 'devnahian-school-website' ); ?></button>
						<button type="button" class="dnt-tab-btn" data-day="Saturday"><?php esc_html_e( 'শনিবার', 'devnahian-school-website' ); ?></button>
						<button type="button" class="dnt-tab-btn" data-day="Sunday"><?php esc_html_e( 'রবিবার', 'devnahian-school-website' ); ?></button>
						<button type="button" class="dnt-tab-btn" data-day="Monday"><?php esc_html_e( 'সোমবার', 'devnahian-school-website' ); ?></button>
						<button type="button" class="dnt-tab-btn" data-day="Tuesday"><?php esc_html_e( 'মঙ্গলবার', 'devnahian-school-website' ); ?></button>
						<button type="button" class="dnt-tab-btn" data-day="Wednesday"><?php esc_html_e( 'বুধবার', 'devnahian-school-website' ); ?></button>
						<button type="button" class="dnt-tab-btn" data-day="Thursday"><?php esc_html_e( 'বৃহস্পতিবার', 'devnahian-school-website' ); ?></button>
					</div>
				</div>

				<!-- প্রিন্ট হেডার -->
				<div class="dnt-print-only-header">
					<h2><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h2>
					<p><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
					<h3><?php esc_html_e( 'শ্রেণী রুটিন - মাষ্টার সময়সূচী', 'devnahian-school-website' ); ?></h3>
				</div>

				<!-- ডাইনামিক রুটিন টেবিল -->
				<div class="dnt-routine-table-wrapper">
					<table class="dnt-matrix-routine-table">
						<thead>
							<tr>
								<th><?php esc_html_e( 'বার / দিন', 'devnahian-school-website' ); ?></th>
								<th><?php esc_html_e( 'শ্রেণী', 'devnahian-school-website' ); ?></th>
								<th><?php esc_html_e( 'বিষয়', 'devnahian-school-website' ); ?></th>
								<th><?php esc_html_e( 'সময়সূচী (Timeline)', 'devnahian-school-website' ); ?></th>
								<th><?php esc_html_e( 'রুম নং', 'devnahian-school-website' ); ?></th>
							</tr>
						</thead>
						<tbody id="dnt-routine-matrix-body">
							<?php
							$weekdays = array( 'Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday' );
							$has_data = false;

							foreach ( $weekdays as $day ) :
								if ( ! empty( $grouped_routines[ $day ] ) ) :
									$has_data     = true;
									$bn_day_title = isset( $day_map_bn[ $day ] ) ? $day_map_bn[ $day ] : $day;
									$total_slots  = count( $grouped_routines[ $day ] );

									foreach ( $grouped_routines[ $day ] as $index => $slot ) :
										$start_ts = ! empty( $slot->start_time ) ? strtotime( $slot->start_time ) : false;
										$end_ts   = ! empty( $slot->end_time ) ? strtotime( $slot->end_time ) : false;
										$start    = $start_ts ? date_i18n( 'h:i A', $start_ts ) : '';
										$end      = $end_ts ? date_i18n( 'h:i A', $end_ts ) : '';
										?>
										<tr class="<?php echo esc_attr( $day ); ?>" data-day="<?php echo esc_attr( $day ); ?>">
											<?php if ( 0 === $index ) : ?>
												<td class="dnt-day-name" rowspan="<?php echo esc_attr( $total_slots ); ?>">
													<strong><?php echo esc_html( $bn_day_title ); ?></strong>
												</td>
											<?php endif; ?>
											<td><strong><?php echo esc_html( $slot->class_name ); ?></strong></td>
											<td><span class="dnt-subject-badge"><?php echo esc_html( $slot->subject_name ); ?></span></td>
											<td>
												<div class="dnt-timeline-badge">
													<svg class="dnt-icon dnt-icon-xs" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
													<?php echo esc_html( trim( $start . ' - ' . $end, ' -' ) ); ?>
												</div>
											</td>
											<td>
												<span class="dnt-room-badge">
													<?php echo ! empty( $slot->room_no ) ? esc_html( $slot->room_no ) : esc_html__( 'N/A', 'devnahian-school-website' ); ?>
												</span>
											</td>
										</tr>
										<?php
									endforeach;
								endif;
							endforeach;

							if ( ! $has_data ) :
								?>
								<tr>
									<td colspan="5" class="dnt-empty-routine">
										<svg class="dnt-empty-routine-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 14 1.45-2.9A2 2 0 0 1 9.24 10H20a2 2 0 0 1 1.94 2.5l-1.55 6a2 2 0 0 1-1.94 1.5H4a2 2 0 0 1-2-2V5c0-1.1.9-2 2-2h3.93a2 2 0 0 1 1.66.9l.82 1.2a2 2 0 0 0 1.66.9H18a2 2 0 0 1 2 2v2"/></svg>
										<?php esc_html_e( 'কোন রুটিন তথ্য পাওয়া যায়নি।', 'devnahian-school-website' ); ?>
									</td>
								</tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>

				<!-- বিশেষ নির্দেশিকা -->
				<div class="dnt-highlight-box dnt-mtop-30 dnt-routine-box-spaced">
					<h4 class="dnt-routine-box-heading">
						<svg class="dnt-icon dnt-icon-md" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
						<?php esc_html_e( 'বিশেষ নির্দেশিকা', 'devnahian-school-website' ); ?>
					</h4>
					<p>
						<?php esc_html_e( 'প্রাতঃকালীন সমাবেশ প্রতিদিন নির্ধারিত সময়ে অনুষ্ঠিত হবে। রুটিন সংক্রান্ত যেকোনো আপডেট অ্যাডমিন প্যানেল থেকে সরাসরি পরিবর্তনযোগ্য।', 'devnahian-school-website' ); ?>
					</p>
				</div>

			</main>

		</div>
	</section>

<?php get_footer(); ?>