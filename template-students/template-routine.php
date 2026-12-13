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

$t = static function ( $bn, $en ) {
	if ( function_exists( 'devnahian_t' ) ) {
		return devnahian_t( $bn, $en );
	}
	return '' !== $bn ? $bn : $en;
};

$page_id = get_queried_object_id();
if ( ! $page_id ) {
	global $post;
	$page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$base_page_url = $page_id ? get_permalink( $page_id ) : home_url( '/' );
if ( isset( $_GET['lang'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$req_lang = sanitize_key( wp_unslash( $_GET['lang'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( in_array( $req_lang, array( 'bn', 'en' ), true ) ) {
		$base_page_url = add_query_arg( 'lang', $req_lang, $base_page_url );
	}
}

global $wpdb;

$table_routine  = esc_sql( $wpdb->prefix . 'sms_routine' );
$table_units    = esc_sql( $wpdb->prefix . 'sms_academic_units' );
$table_subjects = esc_sql( $wpdb->prefix . 'sms_subjects' );

$routine_tables_ready = (
	$wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_routine ) ) === $table_routine &&
	$wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_units ) ) === $table_units &&
	$wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_subjects ) ) === $table_subjects
);

$all_classes       = $routine_tables_ready ? $wpdb->get_results( "SELECT id, class_name FROM `{$table_units}` ORDER BY id ASC" ) : array();
$selected_class_id = isset( $_GET['class_filter'] ) ? sanitize_text_field( wp_unslash( $_GET['class_filter'] ) ) : 'all'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

$day_labels = array(
	'Saturday'  => $t( 'শনিবার', 'Saturday' ),
	'Sunday'    => $t( 'রবিবার', 'Sunday' ),
	'Monday'    => $t( 'সোমবার', 'Monday' ),
	'Tuesday'   => $t( 'মঙ্গলবার', 'Tuesday' ),
	'Wednesday' => $t( 'বুধবার', 'Wednesday' ),
	'Thursday'  => $t( 'বৃহস্পতিবার', 'Thursday' ),
	'Friday'    => $t( 'শুক্রবার', 'Friday' ),
);

$db_routines = array();
if ( $routine_tables_ready ) {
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
}

$grouped_routines = array();
if ( ! empty( $db_routines ) ) {
	foreach ( $db_routines as $r ) {
		$day_key                        = ucfirst( strtolower( trim( (string) $r->day_name ) ) );
		$grouped_routines[ $day_key ][] = $r;
	}
}

$bc_settings = function_exists( 'devnahian_get_page_breadcrumb_settings' )
	? devnahian_get_page_breadcrumb_settings( $page_id )
	: array();
$has_custom_bc = ! empty( $bc_settings['bg_url'] ) || ! empty( $bc_settings['title'] ) || ! empty( $bc_settings['label'] );

$default_banner_title = $t( 'ক্লাস রুটিন ও সময়সূচী', 'Class Routine & Schedule' );
$default_banner_crumb = $t( 'ক্লাস রুটিন', 'Class Routine' );
$home_label           = $t( 'প্রথম পাতা', 'Home' );

$routine_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$routine_inline_css = sprintf(
	'.dnt-routine-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-sep{opacity:0.7;}
	.dnt-breadcrumb-current{color:var(--dnt-color-gray-300);}
	.dnt-routine-heading-icon{margin-right:8px;vertical-align:text-bottom;}
	.dnt-routine-box-spaced{margin-top:30px;}
	.dnt-routine-box-heading{display:flex;align-items:center;gap:8px;}
	@media print{.dnt-page-grid{display:block !important;}.dnt-sidebar,.dnt-no-print{display:none !important;}}',
	$routine_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $routine_inline_css );

$routine_inline_js = "document.addEventListener('DOMContentLoaded',function(){var classSelect=document.getElementById('dnt-class-select');var filterForm=document.getElementById('dnt-routine-filter-form');if(classSelect&&filterForm){classSelect.addEventListener('change',function(){filterForm.submit();});}var printBtn=document.getElementById('dntPrintRoutineBtn');if(printBtn){printBtn.addEventListener('click',function(){window.print();});}var tabBtns=document.querySelectorAll('.dnt-tab-btn');var matrixRows=document.querySelectorAll('#dnt-routine-matrix-body tr[data-day]');function rebuildDayCells(selectedDay){var groups={};matrixRows.forEach(function(row){var d=row.getAttribute('data-day');if(selectedDay==='all-days'||d===selectedDay){row.style.display='';if(!groups[d]){groups[d]=[];}groups[d].push(row);}else{row.style.display='none';}});matrixRows.forEach(function(row){var oldCell=row.querySelector('.dnt-dynamic-day-cell');if(oldCell){oldCell.remove();}});Object.keys(groups).forEach(function(d){var rows=groups[d];if(!rows||rows.length===0){return;}var label=rows[0].getAttribute('data-day-label')||d;var td=document.createElement('td');td.className='dnt-day-name dnt-dynamic-day-cell';td.rowSpan=rows.length;var strong=document.createElement('strong');strong.textContent=label;td.appendChild(strong);rows[0].insertBefore(td,rows[0].firstChild);});}if(matrixRows.length>0){rebuildDayCells('all-days');}tabBtns.forEach(function(btn){btn.addEventListener('click',function(){tabBtns.forEach(function(b){b.classList.remove('active');});this.classList.add('active');rebuildDayCells(this.getAttribute('data-day')||'all-days');});});});";
wp_add_inline_script( 'devnahian-main', $routine_inline_js );

get_header();

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $page_id, $default_banner_title, $default_banner_crumb );
} else {
	?>
	<!-- ৪. পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-routine-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php echo esc_html( $default_banner_title ); ?></h1>
			<div class="dnt-breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg class="dnt-icon-inline" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true">
						<path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
					</svg> <?php echo esc_html( $home_label ); ?>
				</a>
				<span>
					<svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor" class="dnt-breadcrumb-sep" aria-hidden="true">
						<path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
					</svg>
				</span>
				<span class="dnt-breadcrumb-current"><?php echo esc_html( $default_banner_crumb ); ?></span>
			</div>
		</div>
	</section>
	<?php
}
?>

	<!-- ৫. মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<main class="dnt-page-content dnt-routine-main" id="dnt-printable-routine-area">

				<div class="dnt-routine-header-flex">
					<div>
						<h2 class="dnt-section-heading">
							<svg class="dnt-icon dnt-icon-md dnt-text-primary dnt-routine-heading-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
							<?php echo esc_html( $t( 'দৈনিক ও সাপ্তাহিক ক্লাসের সময়সূচী', 'Daily & Weekly Class Schedule' ) ); ?>
						</h2>
						<p class="dnt-intro-text">
							<?php echo esc_html( $t( 'স্কুল ম্যানেজমেন্ট সিস্টেমের অ্যাডমিন প্যানেল থেকে হালনাগাদকৃত শ্রেণীভিত্তিক রুটিন নিচে প্রদর্শিত হচ্ছে।', 'Class-wise routine updated from the School Management System admin panel is displayed below.' ) ); ?>
						</p>
					</div>
				</div>

				<!-- ফিল্টার ও কন্ট্রোল বার -->
				<div class="dnt-routine-filter-bar dnt-no-print">
					<form method="GET" action="<?php echo esc_url( $base_page_url ); ?>" id="dnt-routine-filter-form">
						<?php if ( $page_id && ! get_option( 'permalink_structure' ) ) : ?>
							<input type="hidden" name="page_id" value="<?php echo esc_attr( $page_id ); ?>">
						<?php endif; ?>
						<?php if ( isset( $_GET['lang'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
							<input type="hidden" name="lang" value="<?php echo esc_attr( sanitize_key( wp_unslash( $_GET['lang'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>">
						<?php endif; ?>

						<div class="dnt-filter-wrapper">
							<div class="dnt-filter-item">
								<label for="dnt-class-select"><strong><?php echo esc_html( $t( 'শ্রেণী নির্বাচন করুন:', 'Select Class:' ) ); ?></strong></label>
								<select name="class_filter" id="dnt-class-select" class="dnt-select-control">
									<option value="all" <?php selected( $selected_class_id, 'all' ); ?>><?php echo esc_html( $t( '-- সকল ক্লাস --', '-- All Classes --' ) ); ?></option>
									<?php if ( ! empty( $all_classes ) ) : ?>
										<?php foreach ( $all_classes as $cls ) : ?>
											<option value="<?php echo esc_attr( $cls->id ); ?>" <?php selected( $selected_class_id, (string) $cls->id ); ?>>
												<?php
												printf(
													/* translators: %s: Class Name */
													esc_html( $t( 'শ্রেণী: %s', 'Class: %s' ) ),
													esc_html( $cls->class_name )
												);
												?>
											</option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
							</div>

							<div class="dnt-action-btns">
								<button type="button" id="dntPrintRoutineBtn" class="dnt-btn-print">
									<svg class="dnt-icon dnt-icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
									<?php echo esc_html( $t( 'রুটিন প্রিন্ট করুন', 'Print Routine' ) ); ?>
								</button>
							</div>
						</div>
					</form>
				</div>

				<!-- সাপ্তাহিক দিনের ট্যাব ফিল্টার -->
				<div class="dnt-weekly-directory dnt-no-print">
					<div class="dnt-day-tabs">
						<button type="button" class="dnt-tab-btn active" data-day="all-days"><?php echo esc_html( $t( 'সকল দিন', 'All Days' ) ); ?></button>
						<button type="button" class="dnt-tab-btn" data-day="Saturday"><?php echo esc_html( $day_labels['Saturday'] ); ?></button>
						<button type="button" class="dnt-tab-btn" data-day="Sunday"><?php echo esc_html( $day_labels['Sunday'] ); ?></button>
						<button type="button" class="dnt-tab-btn" data-day="Monday"><?php echo esc_html( $day_labels['Monday'] ); ?></button>
						<button type="button" class="dnt-tab-btn" data-day="Tuesday"><?php echo esc_html( $day_labels['Tuesday'] ); ?></button>
						<button type="button" class="dnt-tab-btn" data-day="Wednesday"><?php echo esc_html( $day_labels['Wednesday'] ); ?></button>
						<button type="button" class="dnt-tab-btn" data-day="Thursday"><?php echo esc_html( $day_labels['Thursday'] ); ?></button>
					</div>
				</div>

				<!-- প্রিন্ট হেডার -->
				<div class="dnt-print-only-header">
					<h2><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h2>
					<p><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
					<h3><?php echo esc_html( $t( 'শ্রেণী রুটিন - মাষ্টার সময়সূচী', 'Class Routine - Master Schedule' ) ); ?></h3>
				</div>

				<!-- ডাইনামিক রুটিন টেবিল -->
				<div class="dnt-routine-table-wrapper">
					<table class="dnt-matrix-routine-table">
						<thead>
							<tr>
								<th><?php echo esc_html( $t( 'বার / দিন', 'Day' ) ); ?></th>
								<th><?php echo esc_html( $t( 'শ্রেণী', 'Class' ) ); ?></th>
								<th><?php echo esc_html( $t( 'বিষয়', 'Subject' ) ); ?></th>
								<th><?php echo esc_html( $t( 'সময়সূচী (Timeline)', 'Schedule (Timeline)' ) ); ?></th>
								<th><?php echo esc_html( $t( 'রুম নং', 'Room No.' ) ); ?></th>
							</tr>
						</thead>
						<tbody id="dnt-routine-matrix-body">
							<?php
							$weekdays = array( 'Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday' );
							$has_data = false;

							foreach ( $weekdays as $day ) :
								if ( ! empty( $grouped_routines[ $day ] ) ) :
									$has_data      = true;
									$localized_day = isset( $day_labels[ $day ] ) ? $day_labels[ $day ] : $day;

									foreach ( $grouped_routines[ $day ] as $slot ) :
										$start_ts = ! empty( $slot->start_time ) ? strtotime( (string) $slot->start_time ) : false;
										$end_ts   = ! empty( $slot->end_time ) ? strtotime( (string) $slot->end_time ) : false;
										$start    = $start_ts ? date_i18n( 'h:i A', $start_ts ) : '';
										$end      = $end_ts ? date_i18n( 'h:i A', $end_ts ) : '';
										?>
										<tr class="<?php echo esc_attr( $day ); ?>" data-day="<?php echo esc_attr( $day ); ?>" data-day-label="<?php echo esc_attr( $localized_day ); ?>">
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
													<?php echo ! empty( $slot->room_no ) ? esc_html( $slot->room_no ) : esc_html( $t( 'N/A', 'N/A' ) ); ?>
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
										<?php echo esc_html( $t( 'কোন রুটিন তথ্য পাওয়া যায়নি।', 'No routine information found.' ) ); ?>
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
						<?php echo esc_html( $t( 'বিশেষ নির্দেশিকা', 'Special Guidelines' ) ); ?>
					</h4>
					<p>
						<?php echo esc_html( $t( 'প্রাতঃকালীন সমাবেশ প্রতিদিন নির্ধারিত সময়ে অনুষ্ঠিত হবে। রুটিন সংক্রান্ত যেকোনো আপডেট অ্যাডমিন প্যানেল থেকে সরাসরি পরিবর্তনযোগ্য।', 'Morning assembly will be held at the scheduled time every day. Any updates regarding the routine can be managed directly from the admin panel.' ) ); ?>
					</p>
				</div>

			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>