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
 * Handle AJAX request for fetching exam results.
 */
function dnt_handle_exam_results_ajax() {
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnt_exam_result_nonce' ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'সিকিউরিটি টোকেন মেলাতে ব্যর্থ হয়েছে। পেজটি রিফ্রেশ দিয়ে চেষ্টা করুন।', 'devnahian-school-website' ) ) );
	}

	global $wpdb;

	$table_students = esc_sql( $wpdb->prefix . 'sms_students' );
	$table_results  = esc_sql( $wpdb->prefix . 'sms_results' );
	$table_exams    = esc_sql( $wpdb->prefix . 'sms_exams' );

	$exam_id      = isset( $_POST['exam_id'] ) ? absint( wp_unslash( $_POST['exam_id'] ) ) : 0;
	$class_name   = isset( $_POST['class_name'] ) ? sanitize_text_field( wp_unslash( $_POST['class_name'] ) ) : '';
	$section_name = isset( $_POST['section_name'] ) ? sanitize_text_field( wp_unslash( $_POST['section_name'] ) ) : '';
	$roll_no      = isset( $_POST['roll_no'] ) ? sanitize_text_field( wp_unslash( $_POST['roll_no'] ) ) : '';

	if ( empty( $exam_id ) || empty( $class_name ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'অনুগ্রহ করে পরীক্ষা এবং শ্রেণি নির্বাচন করুন।', 'devnahian-school-website' ) ) );
	}

	$exam_info = $wpdb->get_row(
		$wpdb->prepare(
			"SELECT exam_name FROM `{$table_exams}` WHERE id = %d",
			$exam_id
		)
	);

	$sql = "SELECT s.roll_no, s.student_id, s.full_name, s.section_name, s.class_name,
				   r.obtained_marks, r.total_marks, r.grade, r.gpa, r.subject_name
			FROM `{$table_students}` s
			INNER JOIN `{$table_results}` r ON s.id = r.student_id
			WHERE r.exam_id = %d AND TRIM(LOWER(s.class_name)) = TRIM(LOWER(%s))";

	$query_args = array( $exam_id, $class_name );

	if ( ! empty( $section_name ) ) {
		$sql         .= ' AND TRIM(LOWER(s.section_name)) = TRIM(LOWER(%s))';
		$query_args[] = $section_name;
	}

	if ( ! empty( $roll_no ) ) {
		$sql         .= ' AND (s.roll_no = %s OR s.student_id = %s)';
		$query_args[] = $roll_no;
		$query_args[] = $roll_no;
	}

	$sql    .= ' ORDER BY CAST(s.roll_no AS UNSIGNED) ASC, r.subject_name ASC';
	$results = $wpdb->get_results( $wpdb->prepare( $sql, ...$query_args ) );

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
			foreach ( $results as $row ) :
				$is_fail = ( 'F' === strtoupper( trim( (string) $row->grade ) ) );
				?>
				<tr>
					<td><strong>#<?php echo esc_html( $row->roll_no ); ?></strong></td>
					<td><code><?php echo esc_html( $row->student_id ); ?></code></td>
					<td class="dnt-align-left dnt-student-name"><?php echo esc_html( $row->full_name ); ?></td>
					<td class="dnt-align-left"><?php echo esc_html( $row->subject_name ); ?></td>
					<td>
						<strong><?php echo esc_html( floatval( $row->obtained_marks ) ); ?></strong> / <?php echo esc_html( floatval( $row->total_marks ) ); ?>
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

global $wpdb;

$table_exams    = esc_sql( $wpdb->prefix . 'sms_exams' );
$table_units    = esc_sql( $wpdb->prefix . 'sms_academic_units' );
$table_students = esc_sql( $wpdb->prefix . 'sms_students' );

$dynamic_exams    = $wpdb->get_results( "SELECT id, exam_name FROM `{$table_exams}` ORDER BY id DESC" );
$dynamic_classes  = $wpdb->get_col( "SELECT DISTINCT class_name FROM `{$table_units}` WHERE class_name IS NOT NULL AND class_name != '' ORDER BY CAST(class_name AS UNSIGNED) ASC, class_name ASC" );
$dynamic_sections = $wpdb->get_col( "SELECT DISTINCT section_name FROM `{$table_students}` WHERE section_name IS NOT NULL AND section_name != '' ORDER BY section_name ASC" );

$result_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$result_inline_css = sprintf(
	'.dnt-result-banner{padding:40px 0;background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-result-page-title{margin:0;color:#ffffff;}
	.dnt-result-breadcrumb{color:#e2e8f0;margin-top:5px;}
	.dnt-result-breadcrumb a{color:#ffffff;}
	.dnt-result-section{padding:40px 0;}
	.dnt-filter-card{background:#ffffff;padding:25px;border-radius:10px;border:1px solid #e2e8f0;margin-bottom:30px;}
	.dnt-result-form-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:15px;}
	.dnt-result-label{display:block;font-weight:700;margin-bottom:5px;}
	.dnt-required{color:#dc2626;}
	.dnt-result-control{width:100%%;padding:10px;border:1px solid #cbd5e1;border-radius:6px;}
	.dnt-result-actions{margin-top:20px;display:flex;gap:10px;}
	.dnt-reset-btn{padding:10px 20px;cursor:pointer;border:1px solid #cbd5e1;border-radius:6px;background:#f8fafc;}
	.dnt-search-btn{padding:10px 20px;background:#006a4e;color:#ffffff;border:none;border-radius:6px;cursor:pointer;font-weight:700;}
	.dnt-hidden{display:none;}
	.dnt-result-list-heading{font-size:1.4rem;margin-top:30px;}
	#dnt-ajax-result-container{min-height:150px;background:#ffffff;padding:20px;border-radius:8px;border:1px solid #e2e8f0;}
	.dnt-alert{padding:15px;border-radius:6px;}
	.dnt-alert-info{background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;}
	.dnt-alert-warning{background:#fffbe3;border:1px solid #fde68a;color:#92400e;}
	.dnt-alert-danger{background:#fef2f2;border:1px solid #fecaca;color:#991b1b;}
	.dnt-result-loading{text-align:center;padding:40px;}
	.dnt-result-loading-icon{color:#006a4e;}
	.dnt-result-loading-text{margin-top:10px;color:#64748b;}
	.dnt-result-header-meta{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;background:#f8fafc;padding:15px 20px;border-radius:8px;border:1px solid #e2e8f0;}
	.dnt-result-exam-title{margin:0;font-size:1.25rem;color:#0f172a;font-weight:800;}
	.dnt-result-meta-sub{font-size:0.95rem;color:#64748b;font-weight:600;}
	.dnt-print-btn{display:inline-flex;align-items:center;gap:8px;background:#0284c7;color:#ffffff;border:none;padding:10px 18px;border-radius:6px;cursor:pointer;font-weight:700;}
	.dnt-results-table{width:100%%;border-collapse:collapse;}
	.dnt-results-table thead tr{background:#f1f5f9;text-align:center;}
	.dnt-results-table th,.dnt-results-table td{padding:10px;border:1px solid #cbd5e1;}
	.dnt-results-table tbody tr{text-align:center;border-bottom:1px solid #e2e8f0;}
	.dnt-col-roll{width:80px;}
	.dnt-col-id{width:100px;}
	.dnt-align-left{text-align:left;}
	.dnt-student-name{font-weight:700;color:#0f172a;}
	.dnt-grade-cell{font-weight:700;}
	.dnt-grade-cell.is-pass{color:#10b981;}
	.dnt-grade-cell.is-fail{color:#ef4444;}
	.dnt-status-badge{padding:4px 8px;border-radius:4px;font-weight:700;font-size:12px;}
	.dnt-status-badge.is-pass{background-color:#d1fae5;color:#065f46;}
	.dnt-status-badge.is-fail{background-color:#fee2e2;color:#991b1b;}
	@media print{body *{visibility:hidden;}#dnt-ajax-result-container,#dnt-ajax-result-container *{visibility:visible;}#dnt-ajax-result-container{position:absolute;left:0;top:0;width:100%%;padding:0;margin:0;border:none;background:transparent;}.dnt-no-print{display:none !important;}.dnt-results-table,.dnt-results-table th,.dnt-results-table td{border:1px solid #000000;}}',
	$result_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $result_inline_css );

$ajax_url_js       = esc_url( admin_url( 'admin-ajax.php' ) );
$nonce_js          = esc_js( wp_create_nonce( 'dnt_exam_result_nonce' ) );
$msg_select_js     = esc_js( __( 'অনুগ্রহ করে পরীক্ষা এবং শ্রেণি সিলেক্ট করুন।', 'devnahian-school-website' ) );
$msg_loading_js    = esc_js( __( 'ফলাফল লোড হচ্ছে...', 'devnahian-school-website' ) );
$msg_not_found_js  = esc_js( __( 'কোনো তথ্য পাওয়া যায়নি।', 'devnahian-school-website' ) );
$msg_conn_err_js   = esc_js( __( 'সার্ভার কানেকশন ত্রুটি:', 'devnahian-school-website' ) );
$msg_idle_info_js  = esc_js( __( 'সকল শিক্ষার্থীদের ফলাফল একসাথে দেখতে পরীক্ষা এবং শ্রেণি সিলেক্ট করে "ফলাফল খুঁজুন" চাপুন।', 'devnahian-school-website' ) );

$result_inline_js = "(function($){'use strict';$(document).ready(function(){var ajaxUrl='" . $ajax_url_js . "';var nonce='" . $nonce_js . "';$(document).on('click','.dnt-print-btn',function(){window.print();});$(document).on('submit','#dnt-ajax-result-form',function(e){e.preventDefault();var examId=$('#result-exam').val();var className=$('#result-class').val();var sectionName=$('#result-section').val();var rollNo=$('#student-roll').val();if(!examId||!className){alert('" . $msg_select_js . "');return false;}$('#dnt-btn-search .btn-text').hide();$('#dnt-btn-search .btn-spinner').show();$('#dnt-btn-search').prop('disabled',true);$('#dnt-ajax-result-container').html('<div class=\"dnt-result-loading\"><i class=\"fa-solid fa-spinner fa-spin fa-2x dnt-result-loading-icon\" aria-hidden=\"true\"></i><p class=\"dnt-result-loading-text\">" . $msg_loading_js . "</p></div>');$.ajax({url:ajaxUrl,type:'POST',dataType:'json',data:{action:'dnt_fetch_exam_results',nonce:nonce,exam_id:examId,class_name:className,section_name:sectionName,roll_no:rollNo},success:function(response){if(response.success&&response.data.html){$('#dnt-ajax-result-container').html(response.data.html);}else{var errorMsg=(response.data&&response.data.message)?response.data.message:'" . $msg_not_found_js . "';$('#dnt-ajax-result-container').html('<div class=\"dnt-alert dnt-alert-warning\"><i class=\"fa-solid fa-triangle-exclamation\" aria-hidden=\"true\"></i> '+errorMsg+'</div>');}},error:function(xhr,status,error){$('#dnt-ajax-result-container').html('<div class=\"dnt-alert dnt-alert-danger\"><i class=\"fa-solid fa-circle-exclamation\" aria-hidden=\"true\"></i> " . $msg_conn_err_js . " '+error+'</div>');},complete:function(){$('#dnt-btn-search .btn-spinner').hide();$('#dnt-btn-search .btn-text').show();$('#dnt-btn-search').prop('disabled',false);}});});$(document).on('click','#dnt-btn-reset',function(){$('#dnt-ajax-result-container').html('<div class=\"dnt-alert dnt-alert-info\"><i class=\"fa-solid fa-circle-info\" aria-hidden=\"true\"></i> " . $msg_idle_info_js . "</div>');});});})(jQuery);";
wp_add_inline_script( 'devnahian-main', $result_inline_js );
?>

	<!-- Page Banner -->
	<section class="dnt-page-banner dnt-no-print dnt-result-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title dnt-result-page-title"><?php esc_html_e( 'সকল পরীক্ষার ফলাফল', 'devnahian-school-website' ); ?></h1>
			<div class="dnt-breadcrumb dnt-result-breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'প্রথম পাতা', 'devnahian-school-website' ); ?></a>
				<span>/</span>
				<span><?php esc_html_e( 'ফলাফল', 'devnahian-school-website' ); ?></span>
			</div>
		</div>
	</section>

	<!-- Main Content Section -->
	<section class="dnt-page-section dnt-result-section">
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
										foreach ( $dynamic_exams as $ex ) :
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
										foreach ( $dynamic_classes as $cls ) :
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
										foreach ( $dynamic_sections as $sec ) :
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