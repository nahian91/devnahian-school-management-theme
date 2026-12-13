<?php
/**
 * Template Name: Exam Result.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ==========================================================================
// 1. BACKEND: AJAX PROCESSOR ENGINE (All Class Results Engine)
// ==========================================================================
add_action( 'wp_ajax_dnt_fetch_exam_results', 'dnt_handle_exam_results_ajax' );
add_action( 'wp_ajax_nopriv_dnt_fetch_exam_results', 'dnt_handle_exam_results_ajax' );

/**
 * Check if a custom table exists in the current WordPress database.
 *
 * @param string $table_name Full prefixed table name.
 * @return bool
 */
function dnt_result_table_exists( $table_name ) {
	global $wpdb;
	$found =$wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE \%s',$table_name ) );
	return ( $found ===$table_name );
}

/**
 * Handle AJAX request for fetching exam results.
 */
function dnt_handle_exam_results_ajax() {
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnt_exam_result_nonce' ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'সিকিউরিটি টোকেন মেলাতে ব্যর্থ হয়েছে। পেজটি রিফ্রেশ দিয়ে চেষ্টা করুন।', 'devnahian-school-website' ) ) );
	}

	global $wpdb;

	$table_students = $wpdb->prefix . 'devnahian_students';
	$table_results  = $wpdb->prefix . 'devnahian_results';
	$table_exams    = $wpdb->prefix . 'devnahian_exams';

	if ( ! dnt_result_table_exists( $table_students ) || ! dnt_result_table_exists( $table_results ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'ফলাফল ডাটাবেস টেবিল পাওয়া যায়নি।', 'devnahian-school-website' ) ) );
	}

	$exam_id      = isset( $_POST['exam_id'] ) ? absint( wp_unslash( $_POST['exam_id'] ) ) : 0;
	$class_name   = isset( $_POST['class_name'] ) ? sanitize_text_field( wp_unslash( $_POST['class_name'] ) ) : '';
	$section_name = isset( $_POST['section_name'] ) ? sanitize_text_field( wp_unslash( $_POST['section_name'] ) ) : '';
	$roll_no      = isset( $_POST['roll_no'] ) ? sanitize_text_field( wp_unslash( $_POST['roll_no'] ) ) : '';

	if ( empty( $exam_id ) || empty( $class_name ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'অনুগ্রহ করে পরীক্ষা এবং শ্রেণি নির্বাচন করুন।', 'devnahian-school-website' ) ) );
	}

	$exam_info = null;
	if ( dnt_result_table_exists( $table_exams ) ) {
		$exam_info = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT exam_name FROM `{$table_exams}` WHERE id = %d", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				$exam_id
			)
		);
	}

	$sql = "SELECT s.roll_no, s.student_id, s.full_name, s.section_name, s.class_name,
				   r.obtained_marks, r.total_marks, r.grade, r.gpa, r.subject_name
			FROM `{$table_students}` s
			INNER JOIN `{$table_results}` r ON s.id = r.student_id
			WHERE r.exam_id = %d AND TRIM(LOWER(s.class_name)) = TRIM(LOWER(%s))"; // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared

	$query_args = array( $exam_id, $class_name );

	if ( ! empty( $section_name ) ) {$sql         .= ' AND TRIM(LOWER(s.section_name)) = TRIM(LOWER(%s))';
		$query_args[] =$section_name;
	}

	if ( ! empty( $roll_no ) ) {$sql         .= ' AND (s.roll_no = %s OR s.student_id = %s)';
		$query_args[] =$roll_no;
		$query_args[] =$roll_no;
	}

	$sql    .= ' ORDER BY CAST(s.roll_no AS UNSIGNED) ASC, r.subject_name ASC';$results = $wpdb->get_results($wpdb->prepare( $sql, ...$query_args ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared

	if ( empty( $results ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'কোনো ফলাফল পাওয়া যায়নি। তথ্য সঠিক আছে কিনা যাচাই করুন।', 'devnahian-school-website' ) ) );
	}

	$exam_heading = ( $exam_info && ! empty( $exam_info->exam_name ) )
		? $exam_info->exam_name
		: __( 'পরীক্ষার ফলাফল', 'devnahian-school-website' );

	ob_start();
	?>

	<!-- Print Header Meta Info -->
	<div class="dnt-result-header-meta">
		<div>
			<h3 class="dnt-result-exam-title"><?php echo esc_html( $exam_heading ); ?></h3>
			<span class="dnt-result-meta-sub">
				<?php
				printf(
					/* translators: 1: Class name */
					esc_html__( 'শ্রেণি: %1$s', 'devnahian-school-website' ),
					esc_html( $class_name )
				);
				if ( ! empty( $section_name ) ) {
					printf(
						/* translators: 1: Section name */
						esc_html__( ' | শাখা/গ্রুপ: %1$s', 'devnahian-school-website' ),
						esc_html( $section_name )
					);
				}
				?>
			</span>
		</div>
		<button type="button" class="dnt-btn dnt-btn-secondary dnt-no-print dnt-print-btn">
			<i class="fa-solid fa-print" aria-hidden="true"></i> <?php esc_html_e( 'প্রিন্ট করুন', 'devnahian-school-website' ); ?>
		</button>
	</div>

	<!-- Complete Results Master Table -->
	<table class="dnt-results-table">
		<thead>
			<tr>
				<th class="dnt-col-roll"><?php esc_html_e( 'রোল', 'devnahian-school-website' ); ?></th>
				<th class="dnt-col-id"><?php esc_html_e( 'আইডি', 'devnahian-school-website' ); ?></th>
				<th class="dnt-align-left"><?php esc_html_e( 'শিক্ষার্থীর নাম', 'devnahian-school-website' ); ?></th>
				<th class="dnt-align-left"><?php esc_html_e( 'বিষয়', 'devnahian-school-website' ); ?></th>
				<th><?php esc_html_e( 'প্রাপ্ত নম্বর', 'devnahian-school-website' ); ?></th>
				<th><?php esc_html_e( 'গ্রেড', 'devnahian-school-website' ); ?></th>
				<th><?php esc_html_e( 'জিপিএ', 'devnahian-school-website' ); ?></th>
				<th><?php esc_html_e( 'স্ট্যাটাস', 'devnahian-school-website' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php
			foreach ( $results as$row ) :
				$is_fail = ( 'F' === strtoupper( trim( (string)$row->grade ) ) );
				?>
				<tr>
					<td><strong>#<?php echo esc_html( $row->roll_no ); ?></strong></td>
					<td><code><?php echo esc_html( $row->student_id ); ?></code></td>
					<td class="dnt-align-left dnt-student-name"><?php echo esc_html( $row->full_name ); ?></td>
					<td class="dnt-align-left"><?php echo esc_html( $row->subject_name ); ?></td>
					<td>
						<strong><?php echo esc_html( floatval( $row->obtained_marks ) ); ?></strong> / <?php echo esc_html( floatval($row->total_marks ) ); ?>
					</td>
					<td class="dnt-grade-cell <?php echo $is_fail ? 'is-fail' : 'is-pass'; ?>">
						<?php echo esc_html( $row->grade ); ?>
					</td>
					<td><?php echo esc_html( number_format( floatval( $row->gpa ), 2 ) ); ?></td>
					<td>
						<?php if ( $is_fail ) : ?>
							<span class="dnt-status-badge is-fail"><?php esc_html_e( 'অকৃতকার্য', 'devnahian-school-website' ); ?></span>
						<?php else : ?>
							<span class="dnt-status-badge is-pass"><?php esc_html_e( 'উত্তীর্ণ', 'devnahian-school-website' ); ?></span>
						<?php endif; ?>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>

	<?php
	$html = ob_get_clean();
	wp_send_json_success( array( 'html' => $html ) );
}

// ==========================================================================
// 2. FRONTEND TEMPLATE RENDER & AJAX DELEGATION
// ==========================================================================
get_header();

$result_page_id = get_queried_object_id();
if ( ! $result_page_id ) {
	global $post;
	$result_page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$bc_settings   = function_exists( 'devnahian_get_page_breadcrumb_settings' )
	? devnahian_get_page_breadcrumb_settings( $result_page_id )
	: array();
$has_custom_bc = ! empty( $bc_settings['bg_url'] ) || ! empty( $bc_settings['title'] ) || ! empty( $bc_settings['label'] );

global $wpdb;

$table_exams    =$wpdb->prefix . 'devnahian_exams';
$table_units    =$wpdb->prefix . 'devnahian_academic_units';
$table_students =$wpdb->prefix . 'devnahian_students';

$dynamic_exams    = dnt_result_table_exists($table_exams )
	? $wpdb->get_results( "SELECT id, exam_name FROM `{$table_exams}` ORDER BY id DESC" ) // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	: array();
$dynamic_classes  = dnt_result_table_exists($table_units )
	? $wpdb->get_col( "SELECT DISTINCT class_name FROM `{$table_units}` WHERE class_name IS NOT NULL AND class_name != '' ORDER BY CAST(class_name AS UNSIGNED) ASC, class_name ASC" ) // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	: array();
$dynamic_sections = dnt_result_table_exists($table_students )
	? $wpdb->get_col( "SELECT DISTINCT section_name FROM `{$table_students}` WHERE section_name IS NOT NULL AND section_name != '' ORDER BY section_name ASC" ) // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	: array();

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $result_page_id, '', '' );
}
?>

	<!-- Main Content Section -->
	<section class="dnt-page-section dnt-result-section"
		data-ajax-url="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>"
		data-nonce="<?php echo esc_attr( wp_create_nonce( 'dnt_exam_result_nonce' ) ); ?>"
		data-msg-select="<?php esc_attr_e( 'অনুগ্রহ করে পরীক্ষা এবং শ্রেণি সিলেক্ট করুন।', 'devnahian-school-website' ); ?>"
		data-msg-loading="<?php esc_attr_e( 'ফলাফল লোড হচ্ছে...', 'devnahian-school-website' ); ?>"
		data-msg-not-found="<?php esc_attr_e( 'কোনো তথ্য পাওয়া যায়নি।', 'devnahian-school-website' ); ?>"
		data-msg-conn-err="<?php esc_attr_e( 'সার্ভার কানেকশন ত্রুটি:', 'devnahian-school-website' ); ?>"
		data-msg-idle-info="<?php esc_attr_e( 'সকল শিক্ষার্থীদের ফলাফল একসাথে দেখতে পরীক্ষা এবং শ্রেণি সিলেক্ট করে "ফলাফল খুঁজুন" চাপুন।', 'devnahian-school-website' ); ?>">
		<div class="dnt-container dnt-page-grid">

			<main class="dnt-page-content">
				<h2 class="dnt-section-heading dnt-no-print"><i class="fa-solid fa-magnifying-glass-chart" aria-hidden="true"></i> <?php esc_html_e( 'ফলাফল অনুসন্ধান করুন', 'devnahian-school-website' ); ?></h2>

				<!-- Search Form -->
				<div class="dnt-filter-card dnt-no-print">
					<form id="dnt-ajax-result-form" method="post">
						<div class="dnt-form-grid dnt-result-form-grid">

							<!-- Exam Dropdown -->
							<div class="dnt-form-group">
								<label for="result-exam" class="dnt-result-label"><?php esc_html_e( 'পরীক্ষার নাম', 'devnahian-school-website' ); ?> <span class="dnt-required">*</span></label>
								<select id="result-exam" name="exam_id" class="dnt-form-control dnt-result-control" required>
									<option value=""><?php esc_html_e( '-- পরীক্ষা নির্বাচন করুন --', 'devnahian-school-website' ); ?></option>
									<?php
									if ( ! empty( $dynamic_exams ) ) :
										foreach ( $dynamic_exams as$ex ) :
											?>
											<option value="<?php echo absint( $ex->id ); ?>">
												<?php echo esc_html( $ex->exam_name ); ?>
											</option>
											<?php
										endforeach;
									endif;
									?>
								</select>
							</div>

							<!-- Class Dropdown -->
							<div class="dnt-form-group">
								<label for="result-class" class="dnt-result-label"><?php esc_html_e( 'শ্রেণি', 'devnahian-school-website' ); ?> <span class="dnt-required">*</span></label>
								<select id="result-class" name="class_name" class="dnt-form-control dnt-result-control" required>
									<option value=""><?php esc_html_e( '-- শ্রেণি নির্বাচন করুন --', 'devnahian-school-website' ); ?></option>
									<?php
									if ( ! empty( $dynamic_classes ) ) :
										foreach ( $dynamic_classes as$cls ) :
											?>
											<option value="<?php echo esc_attr( $cls ); ?>">
												<?php echo esc_html( $cls ); ?>
											</option>
											<?php
										endforeach;
									endif;
									?>
								</select>
							</div>

							<!-- Section Dropdown (Optional) -->
							<div class="dnt-form-group">
								<label for="result-section" class="dnt-result-label"><?php esc_html_e( 'শাখা / বিভাগ (ঐচ্ছিক)', 'devnahian-school-website' ); ?></label>
								<select id="result-section" name="section_name" class="dnt-form-control dnt-result-control">
									<option value=""><?php esc_html_e( '-- সকল শাখা / বিভাগ --', 'devnahian-school-website' ); ?></option>
									<?php
									if ( ! empty( $dynamic_sections ) ) :
										foreach ( $dynamic_sections as$sec ) :
											?>
											<option value="<?php echo esc_attr( $sec ); ?>">
												<?php echo esc_html( $sec ); ?>
											</option>
											<?php
										endforeach;
									endif;
									?>
								</select>
							</div>

							<!-- Single Roll / ID (Optional) -->
							<div class="dnt-form-group">
								<label for="student-roll" class="dnt-result-label"><?php esc_html_e( 'রোল / আইডি (ঐচ্ছিক)', 'devnahian-school-website' ); ?></label>
								<input type="text" id="student-roll" name="roll_no" class="dnt-form-control dnt-result-control" placeholder="<?php esc_attr_e( 'নির্দিষ্ট কারো জন্য রোল লিখুন', 'devnahian-school-website' ); ?>">
							</div>
						</div>

						<div class="dnt-form-actions dnt-result-actions">
							<button type="reset" id="dnt-btn-reset" class="dnt-btn dnt-btn-secondary dnt-reset-btn"><i class="fa-solid fa-rotate-left" aria-hidden="true"></i> <?php esc_html_e( 'রিসেট', 'devnahian-school-website' ); ?></button>
							<button type="submit" id="dnt-btn-search" class="dnt-btn dnt-btn-primary dnt-search-btn">
								<span class="btn-text"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> <?php esc_html_e( 'ফলাফল খুঁজুন', 'devnahian-school-website' ); ?></span>
								<span class="btn-spinner dnt-hidden"><i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i> <?php esc_html_e( 'খোঁজা হচ্ছে...', 'devnahian-school-website' ); ?></span>
							</button>
						</div>
					</form>
				</div>

				<!-- Results Output Table Container -->
				<h3 class="dnt-section-heading dnt-no-print dnt-result-list-heading"><i class="fa-solid fa-list-check" aria-hidden="true"></i> <?php esc_html_e( 'ফলাফল তালিকা', 'devnahian-school-website' ); ?></h3>

				<div class="dnt-table-responsive" id="dnt-ajax-result-container">
					<div class="dnt-alert dnt-alert-info">
						<i class="fa-solid fa-circle-info" aria-hidden="true"></i> <?php esc_html_e( 'সকল শিক্ষার্থীদের ফলাফল একসাথে দেখতে পরীক্ষা এবং শ্রেণি সিলেক্ট করে "ফলাফল খুঁজুন" চাপুন।', 'devnahian-school-website' ); ?>
					</div>
				</div>
			</main>

			<div class="dnt-no-print">
				<?php get_sidebar(); ?>
			</div>

		</div>
	</section>

<?php get_footer(); ?>