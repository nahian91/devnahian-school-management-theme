<?php
/**
 * Template Name: Template Staff
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$staff_metabox_file = get_template_directory() . '/inc/page-staff-metaboxes.php';
if ( ! function_exists( 'devnahian_get_template_staff_directory_meta' ) && file_exists( $staff_metabox_file ) ) {
	require_once $staff_metabox_file;
}

global $wpdb;
$table_staff = esc_sql( $wpdb->prefix . 'devnahian_staff' );

$directory_id = get_queried_object_id();
if ( ! $directory_id ) {
	global $post;
	$directory_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$directory_data = function_exists( 'devnahian_get_template_staff_directory_meta' )
	? devnahian_get_template_staff_directory_meta( $directory_id )
	: array(
		'heading_bn'       => '',
		'heading_en'       => '',
		'intro_text_bn'    => '',
		'intro_text_en'    => '',
		'staff_type'       => '',
		'empty_message_bn' => '',
		'empty_message_en' => '',
	);

$pick_val = static function ( $bn, $en ) {
	if ( function_exists( 'devnahian_get_staff_dir_bilingual_val' ) ) {
		return devnahian_get_staff_dir_bilingual_val( $bn, $en );
	}
	if ( function_exists( 'devnahian_t' ) ) {
		return devnahian_t( $bn, $en );
	}
	return '' !== $bn ? $bn : $en;
};

$active_heading       = $pick_val( $directory_data['heading_bn'], $directory_data['heading_en'] );
$active_intro_text    = $pick_val( $directory_data['intro_text_bn'], $directory_data['intro_text_en'] );
$active_empty_message = $pick_val( $directory_data['empty_message_bn'], $directory_data['empty_message_en'] );

$staff_table_exists = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_staff ) ) === $table_staff );

$staff_members = array();
$raw_type      = isset( $directory_data['staff_type'] ) ? trim( (string) $directory_data['staff_type'] ) : '';
$lower_type    = strtolower( $raw_type );

if ( $staff_table_exists && '' !== $raw_type ) {
	if ( 'all' === $lower_type ) {
		$staff_members = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM `{$table_staff}` WHERE status = %s ORDER BY order_number ASC, id ASC",
				'Active'
			)
		);
	} elseif ( in_array( $lower_type, array( 'school teacher', 'school_teacher', 'school' ), true ) ) {
		$staff_members = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM `{$table_staff}` WHERE status = %s AND (LOWER(staff_type) IN (%s, %s, %s) OR LOWER(staff_type) LIKE %s) ORDER BY order_number ASC, id ASC",
				'Active',
				'school teacher',
				'school_teacher',
				'school',
				'%school%'
			)
		);
	} elseif ( in_array( $lower_type, array( 'college teacher', 'college_teacher', 'college' ), true ) ) {
		$staff_members = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM `{$table_staff}` WHERE status = %s AND (LOWER(staff_type) IN (%s, %s, %s) OR LOWER(staff_type) LIKE %s) ORDER BY order_number ASC, id ASC",
				'Active',
				'college teacher',
				'college_teacher',
				'college',
				'%college%'
			)
		);
	} else {
		$staff_members = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM `{$table_staff}` WHERE status = %s AND (LOWER(staff_type) = LOWER(%s) OR LOWER(staff_type) LIKE %s) ORDER BY order_number ASC, id ASC",
				'Active',
				$raw_type,
				'%' . $wpdb->esc_like( $lower_type ) . '%'
			)
		);
	}
}

$is_english_locale = function_exists( 'devnahian_get_current_lang' )
	? ( 'en' === devnahian_get_current_lang() )
	: ( 0 === strpos( strtolower( (string) determine_locale() ), 'en' ) );

$view_details_label = $pick_val( 'বিস্তারিত দেখুন', 'View Details' );
$lbl_id             = $pick_val( 'আইডি', 'ID' );
$lbl_designation    = $pick_val( 'পদবি', 'Designation' );
$lbl_subject        = $pick_val( 'বিষয় / বিভাগ', 'Subject / Department' );
$lbl_education      = $pick_val( 'শিক্ষাগত যোগ্যতা', 'Education' );
$lbl_joining        = $pick_val( 'যোগদানের তারিখ', 'Joining Date' );
$lbl_phone          = $pick_val( 'মোবাইল', 'Phone' );
$lbl_email          = $pick_val( 'ইমেইল', 'Email' );
$lbl_address        = $pick_val( 'ঠিকানা', 'Address' );
$lbl_close          = $pick_val( 'বন্ধ করুন', 'Close' );
$lbl_profile_title  = $pick_val( 'বিস্তারিত তথ্য', 'Profile Details' );

$directory_inline_css = '
	.dnt-sd-empty{grid-column:1 / -1;text-align:center;}
	.dnt-sd-empty p{margin:0;}
	.dnt-staff-details-btn{
		margin-top:12px;
		display:inline-flex;
		align-items:center;
		justify-content:center;
		gap:6px;
		padding:7px 14px;
		border-radius:6px;
		font-size:0.86rem;
		font-weight:600;
		text-decoration:none;
		background:var(--dnt-color-primary, #006a4e);
		color:#ffffff;
		border:1px solid var(--dnt-color-primary, #006a4e);
		cursor:pointer;
		transition:all 0.2s ease;
	}
	.dnt-staff-details-btn:hover{
		background:#004d38;
		border-color:#004d38;
		color:#ffffff;
	}
	#dntStaffDetailModal.dnt-sm-modal{
		display:none;
		position:fixed;
		inset:0;
		z-index:99999;
		align-items:center;
		justify-content:center;
		padding:16px;
	}
	#dntStaffDetailModal.dnt-sm-modal.is-open{display:flex;}
	#dntStaffDetailModal .dnt-sm-backdrop{
		position:fixed;
		inset:0;
		background:rgba(15,23,42,0.7);
	}
	#dntStaffDetailModal .dnt-sm-dialog{
		position:relative;
		z-index:2;
		width:100%;
		max-width:540px;
		background:#ffffff;
		border-radius:12px;
		box-shadow:0 20px 45px rgba(0,0,0,0.25);
		overflow:hidden;
		color:#1e293b;
	}
	#dntStaffDetailModal .dnt-sm-header{
		background:#006a4e;
		color:#ffffff;
		padding:14px 20px;
		display:flex;
		align-items:center;
		justify-content:space-between;
	}
	#dntStaffDetailModal .dnt-sm-header h3{
		margin:0;
		font-size:1.05rem;
		font-weight:700;
	}
	#dntStaffDetailModal .dnt-sm-close{
		background:transparent;
		border:none;
		color:#ffffff;
		font-size:24px;
		line-height:1;
		cursor:pointer;
	}
	#dntStaffDetailModal .dnt-sm-body{padding:20px;}
	#dntStaffDetailModal .dnt-sm-top{
		display:flex;
		align-items:center;
		gap:14px;
		padding-bottom:14px;
		margin-bottom:14px;
		border-bottom:1px solid #e2e8f0;
	}
	#dntStaffDetailModal .dnt-sm-avatar{
		width:72px;
		height:72px;
		border-radius:50%;
		object-fit:cover;
		border:2px solid #006a4e;
		background:#f1f5f9;
		flex-shrink:0;
	}
	#dntStaffDetailModal .dnt-sm-name{margin:0 0 4px;font-size:1.15rem;font-weight:700;color:#0f172a;}
	#dntStaffDetailModal .dnt-sm-sub{margin:0;font-size:0.9rem;color:#006a4e;font-weight:600;}
	#dntStaffDetailModal .dnt-sm-list{
		list-style:none;
		margin:0;
		padding:0;
		display:grid;
		grid-template-columns:1fr;
		gap:8px;
		font-size:0.9rem;
	}
	#dntStaffDetailModal .dnt-sm-list li{
		padding:8px 10px;
		background:#f8fafc;
		border-radius:6px;
		border:1px solid #e2e8f0;
	}
';
wp_add_inline_style( 'devnahian-main-style', $directory_inline_css );

$directory_inline_js = "document.addEventListener('DOMContentLoaded',function(){var modal=document.getElementById('dntStaffDetailModal');if(!modal)return;var backdrop=modal.querySelector('.dnt-sm-backdrop');var closeBtn=modal.querySelector('.dnt-sm-close');var avatarEl=document.getElementById('dntSmAvatar');var nameEl=document.getElementById('dntSmName');var desigEl=document.getElementById('dntSmDesig');var listEl=document.getElementById('dntSmList');var labels={id:" . wp_json_encode( $lbl_id ) . ",subject:" . wp_json_encode( $lbl_subject ) . ",education:" . wp_json_encode( $lbl_education ) . ",joining:" . wp_json_encode( $lbl_joining ) . ",phone:" . wp_json_encode( $lbl_phone ) . ",email:" . wp_json_encode( $lbl_email ) . ",address:" . wp_json_encode( $lbl_address ) . "};function openModal(btn){var name=btn.getAttribute('data-name')||'';var desig=btn.getAttribute('data-designation')||'';var photo=btn.getAttribute('data-photo')||'';var fields=[{k:'id',v:btn.getAttribute('data-staff-id')||''},{k:'subject',v:btn.getAttribute('data-subject')||''},{k:'education',v:btn.getAttribute('data-education')||''},{k:'joining',v:btn.getAttribute('data-joining')||''},{k:'phone',v:btn.getAttribute('data-phone')||''},{k:'email',v:btn.getAttribute('data-email')||''},{k:'address',v:btn.getAttribute('data-address')||''}];nameEl.textContent=name;desigEl.textContent=desig;if(photo){avatarEl.src=photo;avatarEl.style.display='block';}else{avatarEl.removeAttribute('src');avatarEl.style.display='none';}listEl.innerHTML='';fields.forEach(function(item){if(item.v){var li=document.createElement('li');li.innerHTML='<strong>'+labels[item.k]+':</strong> ';li.appendChild(document.createTextNode(item.v));listEl.appendChild(li);}});modal.classList.add('is-open');modal.setAttribute('aria-hidden','false');}function closeModal(){modal.classList.remove('is-open');modal.setAttribute('aria-hidden','true');}document.querySelectorAll('.dnt-open-staff-modal').forEach(function(btn){btn.addEventListener('click',function(e){e.preventDefault();openModal(this);});});if(closeBtn)closeBtn.addEventListener('click',closeModal);if(backdrop)backdrop.addEventListener('click',closeModal);document.addEventListener('keydown',function(e){if(e.key==='Escape'&&modal.classList.contains('is-open'))closeModal();});});";
wp_add_inline_script( 'devnahian-main', $directory_inline_js );

get_header();

// Dynamic Page Breadcrumb Banner from School Settings -> Pages.
if ( function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $directory_id );
}
?>

	<section class="dnt-page-section">
		<div class="dnt-container">

			<main class="dnt-page-content">

				<?php if ( '' !== $active_heading ) : ?>
					<h2 class="dnt-section-heading">
						<svg class="dnt-icon dnt-icon-lg dnt-text-primary" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 3H3c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h7v2H8v2h8v-2h-2v-2h7c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 14H3V5h18v12z"/><circle cx="12" cy="9" r="2.5"/><path d="M16 16v-1.5c0-1.67-3.33-2.5-5-2.5s-5 .83-5 2.5V16h10z"/></svg>
						<?php echo esc_html( $active_heading ); ?>
					</h2>
				<?php endif; ?>

				<?php if ( '' !== $active_intro_text ) : ?>
					<p class="dnt-intro-text">
						<?php echo wp_kses_post( nl2br( esc_html( $active_intro_text ) ) ); ?>
					</p>
				<?php endif; ?>

				<?php if ( '' !== $raw_type ) : ?>
					<div class="dnt-teacher-grid dnt-grid-3">
						<?php
						if ( ! empty( $staff_members ) ) :
							foreach ( $staff_members as $member ) :
								$has_bn_name  = ! empty( $member->name_bn );
								$has_en_name  = ! empty( $member->full_name );
								$display_name = '';
								if ( $is_english_locale && $has_en_name ) {
									$display_name = $member->full_name;
								} elseif ( $has_bn_name ) {
									$display_name = $member->name_bn;
								} elseif ( $has_en_name ) {
									$display_name = $member->full_name;
								}

								$joining_str = ( ! empty( $member->joining_date ) && '1970-01-01' !== $member->joining_date )
									? date_i18n( 'd M, Y', strtotime( (string) $member->joining_date ) )
									: '';
								?>
								<div class="dnt-teacher-card">
									<div class="dnt-teacher-img">
										<?php if ( ! empty( $member->profile_image ) ) : ?>
											<img src="<?php echo esc_url( $member->profile_image ); ?>" alt="<?php echo esc_attr( $display_name ); ?>">
										<?php else : ?>
											<svg class="dnt-icon dnt-icon-xl dnt-text-muted" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
										<?php endif; ?>
									</div>

									<?php if ( '' !== $display_name ) : ?>
										<h3 class="dnt-teacher-name">
											<?php echo esc_html( $display_name ); ?>
										</h3>
									<?php endif; ?>

									<?php if ( ! empty( $member->designation ) || ! empty( $member->subject_expert ) ) : ?>
										<div class="dnt-teacher-desig">
											<?php echo ! empty( $member->designation ) ? esc_html( $member->designation ) : ''; ?>
											<?php echo ! empty( $member->subject_expert ) ? ' (' . esc_html( $member->subject_expert ) . ')' : ''; ?>
										</div>
									<?php endif; ?>

									<?php if ( ! empty( $member->highest_degree ) ) : ?>
										<div class="dnt-teacher-edu">
											<?php echo esc_html( $member->highest_degree ); ?>
										</div>
									<?php endif; ?>

									<div class="dnt-teacher-social">
										<?php if ( ! empty( $member->email ) ) : ?>
											<a href="mailto:<?php echo esc_attr( $member->email ); ?>" title="<?php esc_attr_e( 'Email', 'devnahian-school-website' ); ?>">
												<svg class="dnt-icon dnt-icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
											</a>
										<?php endif; ?>

										<?php if ( ! empty( $member->facebook_url ) ) : ?>
											<a href="<?php echo esc_url( $member->facebook_url ); ?>" target="_blank" rel="noopener noreferrer" title="<?php esc_attr_e( 'Facebook', 'devnahian-school-website' ); ?>">
												<svg class="dnt-icon dnt-icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/></svg>
											</a>
										<?php endif; ?>

										<?php if ( ! empty( $member->linkedin_url ) ) : ?>
											<a href="<?php echo esc_url( $member->linkedin_url ); ?>" target="_blank" rel="noopener noreferrer" title="<?php esc_attr_e( 'LinkedIn', 'devnahian-school-website' ); ?>">
												<svg class="dnt-icon dnt-icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.32 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.79M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
											</a>
										<?php endif; ?>
									</div>

									<button type="button"
											class="dnt-staff-details-btn dnt-open-staff-modal"
											data-name="<?php echo esc_attr( $display_name ); ?>"
											data-designation="<?php echo esc_attr( (string) ( $member->designation ?? '' ) ); ?>"
											data-photo="<?php echo esc_url( (string) ( $member->profile_image ?? '' ) ); ?>"
											data-staff-id="<?php echo esc_attr( (string) ( $member->staff_id ?? '' ) ); ?>"
											data-subject="<?php echo esc_attr( (string) ( $member->subject_expert ?? '' ) ); ?>"
											data-education="<?php echo esc_attr( (string) ( $member->highest_degree ?? '' ) ); ?>"
											data-joining="<?php echo esc_attr( $joining_str ); ?>"
											data-phone="<?php echo esc_attr( (string) ( $member->phone ?? '' ) ); ?>"
											data-email="<?php echo esc_attr( (string) ( $member->email ?? '' ) ); ?>"
											data-address="<?php echo esc_attr( (string) ( $member->address ?? '' ) ); ?>">
										<?php echo esc_html( $view_details_label ); ?>
									</button>
								</div>
								<?php
							endforeach;
						elseif ( '' !== $active_empty_message ) :
							?>
							<div class="dnt-notice-alert dnt-sd-empty">
								<p><?php echo esc_html( $active_empty_message ); ?></p>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>

			</main>

		</div>
	</section>

	<!-- Staff Details Modal -->
	<div id="dntStaffDetailModal" class="dnt-sm-modal" aria-hidden="true">
		<div class="dnt-sm-backdrop"></div>
		<div class="dnt-sm-dialog" role="dialog" aria-modal="true" aria-labelledby="dntSmName">
			<div class="dnt-sm-header">
				<h3><?php echo esc_html( $lbl_profile_title ); ?></h3>
				<button type="button" class="dnt-sm-close" aria-label="<?php echo esc_attr( $lbl_close ); ?>">&times;</button>
			</div>
			<div class="dnt-sm-body">
				<div class="dnt-sm-top">
					<img id="dntSmAvatar" src="" alt="" class="dnt-sm-avatar" style="display:none;">
					<div>
						<h4 id="dntSmName" class="dnt-sm-name"></h4>
						<p id="dntSmDesig" class="dnt-sm-sub"></p>
					</div>
				</div>
				<ul id="dntSmList" class="dnt-sm-list"></ul>
			</div>
		</div>
	</div>

<?php get_footer(); ?>