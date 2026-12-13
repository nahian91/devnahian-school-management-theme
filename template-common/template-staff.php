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
$norm_type     = strtolower( (string) preg_replace( '/[\s_-]+/', ' ', $raw_type ) );

$page_slug  = $directory_id ? strtolower( (string) get_post_field( 'post_name', $directory_id ) ) : '';
$page_title = $directory_id ? strtolower( (string) get_the_title( $directory_id ) ) : '';
$page_hint  = $page_slug . ' ' . $page_title . ' ' . strtolower( (string) $active_heading );

$is_generic_teacher = in_array( $norm_type, array( 'teacher', 'teachers' ), true );
$is_school_query    = ( false !== strpos( $norm_type, 'school' ) )
	|| ( $is_generic_teacher && ( false !== strpos( $page_hint, 'school' ) || false !== strpos( $page_hint, 'স্কুল' ) || false !== strpos( $page_hint, 'বিদ্যালয়' ) ) );
$is_college_query   = ( false !== strpos( $norm_type, 'college' ) || false !== strpos( $norm_type, 'lecturer' ) )
	|| ( $is_generic_teacher && ( false !== strpos( $page_hint, 'college' ) || false !== strpos( $page_hint, 'কলেজ' ) ) );

$select_cols = 'id, name_bn, full_name, designation, subject_expert, highest_degree, profile_image, email, facebook_url, linkedin_url';

if ( $staff_table_exists && ( '' !== $raw_type || '' !== $page_slug ) ) {
	if ( 'all' === $norm_type ) {
		$staff_members = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT {$select_cols} FROM `{$table_staff}` WHERE LOWER(TRIM(status)) = %s ORDER BY order_number ASC, id ASC", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				'active'
			)
		);
	} elseif ( $is_school_query ) {
		$staff_members = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT {$select_cols} FROM `{$table_staff}`
				 WHERE LOWER(TRIM(status)) = %s
				   AND (
					   REPLACE(REPLACE(LOWER(TRIM(staff_type)), '_', ' '), '-', ' ') IN (%s, %s, %s, %s)
					   OR LOWER(staff_type) LIKE %s
					   OR (
						   REPLACE(REPLACE(LOWER(TRIM(staff_type)), '_', ' '), '-', ' ') IN (%s, %s)
						   AND (
							   LOWER(designation) LIKE %s
							   OR LOWER(designation) LIKE %s
							   OR LOWER(subject_expert) LIKE %s
						   )
					   )
				   )
				 ORDER BY order_number ASC, id ASC", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				'active',
				'school teacher',
				'school teachers',
				'school',
				'teacher school',
				'%school%',
				'teacher',
				'teachers',
				'%school%',
				'%assistant teacher%',
				'%school%'
			)
		);
	} elseif ( $is_college_query ) {
		$staff_members = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT {$select_cols} FROM `{$table_staff}`
				 WHERE LOWER(TRIM(status)) = %s
				   AND (
					   REPLACE(REPLACE(LOWER(TRIM(staff_type)), '_', ' '), '-', ' ') IN (%s, %s, %s, %s, %s)
					   OR LOWER(staff_type) LIKE %s
					   OR (
						   REPLACE(REPLACE(LOWER(TRIM(staff_type)), '_', ' '), '-', ' ') IN (%s, %s)
						   AND (
							   LOWER(designation) LIKE %s
							   OR LOWER(designation) LIKE %s
							   OR LOWER(designation) LIKE %s
							   OR LOWER(subject_expert) LIKE %s
						   )
					   )
				   )
				 ORDER BY order_number ASC, id ASC", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				'active',
				'college teacher',
				'college teachers',
				'college',
				'lecturer',
				'teacher college',
				'%college%',
				'teacher',
				'teachers',
				'%college%',
				'%lecturer%',
				'%professor%',
				'%college%'
			)
		);
	} elseif ( $is_generic_teacher ) {
		$staff_members = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT {$select_cols} FROM `{$table_staff}`
				 WHERE LOWER(TRIM(status)) = %s
				   AND LOWER(staff_type) LIKE %s
				 ORDER BY order_number ASC, id ASC", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				'active',
				'%teacher%'
			)
		);
	} elseif ( '' !== $norm_type ) {
		$staff_members = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT {$select_cols} FROM `{$table_staff}`
				 WHERE LOWER(TRIM(status)) = %s
				   AND (
					   REPLACE(REPLACE(LOWER(TRIM(staff_type)), '_', ' '), '-', ' ') = %s
					   OR LOWER(staff_type) LIKE %s
				   )
				 ORDER BY order_number ASC, id ASC", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				'active',
				$norm_type,
				'%' . $wpdb->esc_like( $norm_type ) . '%'
			)
		);
	}
}

$is_english_locale = function_exists( 'devnahian_get_current_lang' )
	? ( 'en' === devnahian_get_current_lang() )
	: ( 0 === strpos( strtolower( (string) determine_locale() ), 'en' ) );

$view_details_label = $pick_val( 'বিস্তারিত দেখুন', 'View Details' );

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

				<?php if ( '' !== $raw_type || ! empty( $staff_members ) ) : ?>
					<div class="dnt-teacher-grid dnt-grid-3">
						<?php
						if ( ! empty( $staff_members ) ) :
							foreach ( $staff_members as $member ) :
								$has_bn_name  = ! empty( $member->name_bn );
								$has_en_name  = ! empty( $member->full_name );
								$display_name = '';
								if ( $is_english_locale && $has_en_name ) {
									$display_name = (string) $member->full_name;
								} elseif ( $has_bn_name ) {
									$display_name = (string) $member->name_bn;
								} elseif ( $has_en_name ) {
									$display_name = (string) $member->full_name;
								}

								$default_single_url = add_query_arg( 'id', absint( $member->id ), home_url( '/single-staff/' ) );
								$details_url        = apply_filters( 'devnahian_staff_details_url', $default_single_url, $member, $directory_id );
								$has_social         = ( ! empty( $member->email ) || ! empty( $member->facebook_url ) || ! empty( $member->linkedin_url ) );
								?>
								<div class="dnt-teacher-card">
									<div class="dnt-teacher-img">
										<?php if ( ! empty( $member->profile_image ) ) : ?>
											<img src="<?php echo esc_url( $member->profile_image ); ?>" alt="<?php echo esc_attr( $display_name ); ?>" loading="lazy" decoding="async">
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

									<?php if ( $has_social ) : ?>
										<div class="dnt-teacher-social">
											<?php if ( ! empty( $member->email ) ) : ?>
												<a href="mailto:<?php echo esc_attr( sanitize_email( $member->email ) ); ?>" title="<?php esc_attr_e( 'Email', 'devnahian-school-website' ); ?>" aria-label="<?php esc_attr_e( 'Email', 'devnahian-school-website' ); ?>">
													<svg class="dnt-icon dnt-icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
												</a>
											<?php endif; ?>

											<?php if ( ! empty( $member->facebook_url ) ) : ?>
												<a href="<?php echo esc_url( $member->facebook_url ); ?>" target="_blank" rel="noopener noreferrer" title="<?php esc_attr_e( 'Facebook', 'devnahian-school-website' ); ?>" aria-label="<?php esc_attr_e( 'Facebook', 'devnahian-school-website' ); ?>">
													<svg class="dnt-icon dnt-icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/></svg>
												</a>
											<?php endif; ?>

											<?php if ( ! empty( $member->linkedin_url ) ) : ?>
												<a href="<?php echo esc_url( $member->linkedin_url ); ?>" target="_blank" rel="noopener noreferrer" title="<?php esc_attr_e( 'LinkedIn', 'devnahian-school-website' ); ?>" aria-label="<?php esc_attr_e( 'LinkedIn', 'devnahian-school-website' ); ?>">
													<svg class="dnt-icon dnt-icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.32 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.79M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
												</a>
											<?php endif; ?>
										</div>
									<?php endif; ?>

									<a href="<?php echo esc_url( $details_url ); ?>" class="dnt-staff-details-btn">
										<span><?php echo esc_html( $view_details_label ); ?></span>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
											<line x1="5" y1="12" x2="19" y2="12"></line>
											<polyline points="12 5 19 12 12 19"></polyline>
										</svg>
									</a>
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

<?php get_footer(); ?>