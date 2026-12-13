<?php
/**
 * Template Name: Single Staff
 *
 * @package Devnahian_School_Website
 * @subpackage DNT_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wpdb;
$table_staff = esc_sql( $wpdb->prefix . 'devnahian_staff' );

$t = static function ( $bn, $en ) {
	if ( function_exists( 'devnahian_t' ) ) {
		return devnahian_t( $bn, $en );
	}
	return '' !== $bn ? $bn : $en;
};

$is_en = function_exists( 'devnahian_get_current_lang' )
	? ( 'en' === devnahian_get_current_lang() )
	: ( 0 === strpos( strtolower( (string) determine_locale() ), 'en' ) );

$page_id = get_queried_object_id();
if ( ! $page_id ) {
	global $post;
	$page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$staff_id_param = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$staff_code     = isset( $_GET['staff_id'] ) ? sanitize_text_field( wp_unslash( $_GET['staff_id'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

$member       = null;
$table_exists = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_staff ) ) === $table_staff );

$select_cols = 'id, staff_id, staff_type, name_bn, full_name, designation, subject_expert, highest_degree, joining_date, blood_group, phone, email, profile_image, facebook_url, linkedin_url, website_url';

if ( $table_exists ) {
	if ( $staff_id_param > 0 ) {
		$member = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT {$select_cols} FROM `{$table_staff}` WHERE id = %d AND LOWER(TRIM(status)) = %s LIMIT 1", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				$staff_id_param,
				'active'
			)
		);
	} elseif ( '' !== $staff_code ) {
		$member = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT {$select_cols} FROM `{$table_staff}` WHERE staff_id = %s AND LOWER(TRIM(status)) = %s LIMIT 1", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				$staff_code,
				'active'
			)
		);
	} else {
		$member = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT {$select_cols} FROM `{$table_staff}` WHERE LOWER(TRIM(status)) = %s ORDER BY order_number ASC, id ASC LIMIT 1", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				'active'
			)
		);
	}
}

if ( ! $member && ! headers_sent() ) {
	status_header( 404 );
}

if ( ! function_exists( 'devnahian_convert_to_bangla_nums' ) ) {
	/**
	 * Convert English digits and month names to Bangla when active language is Bangla.
	 *
	 * @param string|int $str Input string or number.
	 * @return string
	 */
	function devnahian_convert_to_bangla_nums( $str ) {
		$current_is_en = function_exists( 'devnahian_get_current_lang' )
			? ( 'en' === devnahian_get_current_lang() )
			: false;
		if ( $current_is_en ) {
			return (string) $str;
		}
		$eng = array(
			'0', '1', '2', '3', '4', '5', '6', '7', '8', '9',
			'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December',
			'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec',
		);
		$ban = array(
			'০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯',
			'জানুয়ারি', 'ফেব্রুয়ারি', 'মার্চ', 'এপ্রিল', 'মে', 'জুন', 'জুলাই', 'আগস্ট', 'সেপ্টেম্বর', 'অক্টোবর', 'নভেম্বর', 'ডিসেম্বর',
			'জানু', 'ফেব্রু', 'মার্চ', 'এপ্রিল', 'মে', 'জুন', 'জুলাই', 'আগস্ট', 'সেপ্টে', 'অক্টো', 'নভে', 'ডিসে',
		);
		return str_replace( $eng, $ban, (string) $str );
	}
}

$display_name = '';
$alt_name     = '';
if ( $member ) {
	$has_bn = ! empty( $member->name_bn );
	$has_en = ! empty( $member->full_name );
	if ( $is_en && $has_en ) {
		$display_name = (string) $member->full_name;
		$alt_name     = $has_bn ? (string) $member->name_bn : '';
	} elseif ( $has_bn ) {
		$display_name = (string) $member->name_bn;
		$alt_name     = $has_en ? (string) $member->full_name : '';
	} elseif ( $has_en ) {
		$display_name = (string) $member->full_name;
	}
}

$bc_settings = function_exists( 'devnahian_get_page_breadcrumb_settings' )
	? devnahian_get_page_breadcrumb_settings( $page_id )
	: array();
$has_custom_bc = ! empty( $bc_settings['bg_url'] ) || ! empty( $bc_settings['title'] ) || ! empty( $bc_settings['label'] );

get_header();

$banner_title      = '' !== $display_name ? $display_name : $t( 'শিক্ষক ও কর্মচারী প্রোফাইল', 'Staff & Teacher Profile' );
$banner_crumb      = $t( 'বিস্তারিত প্রোফাইল', 'Profile Details' );
$default_banner_bg = get_template_directory_uri() . '/assets/img/breadcrumb.jpg';

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $page_id, $banner_title, $banner_crumb );
} else {
	?>
	<section class="dnt-page-banner" data-bg="<?php echo esc_url( $default_banner_bg ); ?>">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php echo esc_html( $banner_title ); ?></h1>
			<div class="dnt-breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( $t( 'প্রথম পাতা', 'Home' ) ); ?></a>
				<span aria-hidden="true">/</span>
				<span class="dnt-breadcrumb-current"><?php echo esc_html( $banner_crumb ); ?></span>
			</div>
		</div>
	</section>
	<?php
}

$referer_url = wp_get_referer();
$back_url    = $referer_url ? wp_validate_redirect( $referer_url, home_url( '/' ) ) : home_url( '/' );
?>

<section class="dnt-page-section">
	<div class="dnt-container dnt-page-grid">

		<main class="dnt-ss-wrapper">
			<?php
			if ( $member ) :
				$joining_display = '';
				if ( ! empty( $member->joining_date ) && '1970-01-01' !== $member->joining_date ) {
					$j_ts            = strtotime( (string) $member->joining_date );
					$j_formatted     = $j_ts ? gmdate( 'j F, Y', $j_ts ) : (string) $member->joining_date;
					$joining_display = $is_en ? $j_formatted : devnahian_convert_to_bangla_nums( $j_formatted );
				}

				$staff_type_label = ! empty( $member->staff_type ) ? (string) $member->staff_type : $t( 'শিক্ষক / কর্মকর্তা', 'Faculty / Staff' );
				$phone_raw        = ! empty( $member->phone ) ? preg_replace( '/[^0-9+]/', '', (string) $member->phone ) : '';
				?>
				<div class="dnt-ss-hero">
					<div class="dnt-ss-avatar">
						<?php if ( ! empty( $member->profile_image ) ) : ?>
							<img src="<?php echo esc_url( $member->profile_image ); ?>" alt="<?php echo esc_attr( $display_name ); ?>" loading="eager" decoding="async">
						<?php else : ?>
							<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
						<?php endif; ?>
					</div>

					<div class="dnt-ss-hero-info">
						<span class="dnt-ss-type-pill"><?php echo esc_html( $staff_type_label ); ?></span>
						<h1 class="dnt-ss-name"><?php echo esc_html( $display_name ); ?></h1>

						<?php if ( '' !== $alt_name ) : ?>
							<p class="dnt-ss-subname"><?php echo esc_html( $alt_name ); ?></p>
						<?php endif; ?>

						<?php if ( ! empty( $member->designation ) ) : ?>
							<p class="dnt-ss-desig">
								<?php
								echo esc_html( $member->designation );
								if ( ! empty( $member->subject_expert ) ) {
									echo ' — ' . esc_html( $member->subject_expert );
								}
								?>
							</p>
						<?php endif; ?>

						<?php if ( ! empty( $member->email ) || ! empty( $member->facebook_url ) || ! empty( $member->linkedin_url ) || ! empty( $member->website_url ) ) : ?>
							<div class="dnt-ss-social-row">
								<?php if ( ! empty( $member->email ) ) : ?>
									<a href="mailto:<?php echo esc_attr( sanitize_email( $member->email ) ); ?>" class="dnt-ss-social-link" title="<?php esc_attr_e( 'Email', 'devnahian-school-website' ); ?>" aria-label="<?php esc_attr_e( 'Email', 'devnahian-school-website' ); ?>">
										<svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
									</a>
								<?php endif; ?>
								<?php if ( ! empty( $member->facebook_url ) ) : ?>
									<a href="<?php echo esc_url( $member->facebook_url ); ?>" target="_blank" rel="noopener noreferrer" class="dnt-ss-social-link" title="<?php esc_attr_e( 'Facebook', 'devnahian-school-website' ); ?>" aria-label="<?php esc_attr_e( 'Facebook', 'devnahian-school-website' ); ?>">
										<svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/></svg>
									</a>
								<?php endif; ?>
								<?php if ( ! empty( $member->linkedin_url ) ) : ?>
									<a href="<?php echo esc_url( $member->linkedin_url ); ?>" target="_blank" rel="noopener noreferrer" class="dnt-ss-social-link" title="<?php esc_attr_e( 'LinkedIn', 'devnahian-school-website' ); ?>" aria-label="<?php esc_attr_e( 'LinkedIn', 'devnahian-school-website' ); ?>">
										<svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.32 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.79M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
									</a>
								<?php endif; ?>
								<?php if ( ! empty( $member->website_url ) ) : ?>
									<a href="<?php echo esc_url( $member->website_url ); ?>" target="_blank" rel="noopener noreferrer" class="dnt-ss-social-link" title="<?php esc_attr_e( 'Website', 'devnahian-school-website' ); ?>" aria-label="<?php esc_attr_e( 'Website', 'devnahian-school-website' ); ?>">
										<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
									</a>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</div>
				</div>

				<div class="dnt-ss-body">
					<h2 class="dnt-ss-section-title">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#006a4e" stroke-width="2" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
						<span><?php echo esc_html( $t( 'পেশাগত ও যোগাযোগের তথ্য', 'Professional & Contact Information' ) ); ?></span>
					</h2>

					<div class="dnt-ss-info-grid">
						<?php if ( ! empty( $member->staff_id ) ) : ?>
							<div class="dnt-ss-info-box">
								<div class="dnt-ss-info-icon">
									<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><line x1="7" y1="9" x2="17" y2="9"/><line x1="7" y1="13" x2="13" y2="13"/></svg>
								</div>
								<div class="dnt-ss-info-text">
									<span><?php echo esc_html( $t( 'আইডি নম্বর', 'Staff ID' ) ); ?></span>
									<strong><?php echo esc_html( $member->staff_id ); ?></strong>
								</div>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $member->designation ) ) : ?>
							<div class="dnt-ss-info-box">
								<div class="dnt-ss-info-icon">
									<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
								</div>
								<div class="dnt-ss-info-text">
									<span><?php echo esc_html( $t( 'পদবি', 'Designation' ) ); ?></span>
									<strong><?php echo esc_html( $member->designation ); ?></strong>
								</div>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $member->subject_expert ) ) : ?>
							<div class="dnt-ss-info-box">
								<div class="dnt-ss-info-icon">
									<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
								</div>
								<div class="dnt-ss-info-text">
									<span><?php echo esc_html( $t( 'বিভাগ / বিষয়', 'Department / Subject' ) ); ?></span>
									<strong><?php echo esc_html( $member->subject_expert ); ?></strong>
								</div>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $member->highest_degree ) ) : ?>
							<div class="dnt-ss-info-box">
								<div class="dnt-ss-info-icon">
									<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
								</div>
								<div class="dnt-ss-info-text">
									<span><?php echo esc_html( $t( 'শিক্ষাগত যোগ্যতা', 'Academic Qualification' ) ); ?></span>
									<strong><?php echo esc_html( $member->highest_degree ); ?></strong>
								</div>
							</div>
						<?php endif; ?>

						<?php if ( '' !== $joining_display ) : ?>
							<div class="dnt-ss-info-box">
								<div class="dnt-ss-info-icon">
									<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
								</div>
								<div class="dnt-ss-info-text">
									<span><?php echo esc_html( $t( 'যোগদানের তারিখ', 'Joining Date' ) ); ?></span>
									<strong><?php echo esc_html( $joining_display ); ?></strong>
								</div>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $member->blood_group ) ) : ?>
							<div class="dnt-ss-info-box">
								<div class="dnt-ss-info-icon">
									<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>
								</div>
								<div class="dnt-ss-info-text">
									<span><?php echo esc_html( $t( 'রক্তের গ্রুপ', 'Blood Group' ) ); ?></span>
									<strong><?php echo esc_html( $member->blood_group ); ?></strong>
								</div>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $member->phone ) ) : ?>
							<div class="dnt-ss-info-box">
								<div class="dnt-ss-info-icon">
									<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
								</div>
								<div class="dnt-ss-info-text">
									<span><?php echo esc_html( $t( 'মোবাইল নম্বর', 'Phone Number' ) ); ?></span>
									<strong>
										<?php if ( '' !== $phone_raw ) : ?>
											<a href="tel:<?php echo esc_attr( $phone_raw ); ?>"><?php echo esc_html( $is_en ? $member->phone : devnahian_convert_to_bangla_nums( $member->phone ) ); ?></a>
										<?php else : ?>
											<?php echo esc_html( $is_en ? $member->phone : devnahian_convert_to_bangla_nums( $member->phone ) ); ?>
										<?php endif; ?>
									</strong>
								</div>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $member->email ) ) : ?>
							<div class="dnt-ss-info-box">
								<div class="dnt-ss-info-icon">
									<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
								</div>
								<div class="dnt-ss-info-text">
									<span><?php echo esc_html( $t( 'ইমেইল ঠিকানা', 'Email Address' ) ); ?></span>
									<strong><a href="mailto:<?php echo esc_attr( sanitize_email( $member->email ) ); ?>"><?php echo esc_html( $member->email ); ?></a></strong>
								</div>
							</div>
						<?php endif; ?>
					</div>

					<div class="dnt-ss-footer">
						<a href="<?php echo esc_url( $back_url ); ?>" class="dnt-ss-back-btn">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
								<line x1="19" y1="12" x2="5" y2="12"></line>
								<polyline points="12 19 5 12 12 5"></polyline>
							</svg>
							<span><?php echo esc_html( $t( 'তালিকায় ফিরে যান', 'Back to Directory' ) ); ?></span>
						</a>
					</div>
				</div>

			<?php else : ?>
				<div class="dnt-ss-empty">
					<h2><?php echo esc_html( $t( 'দুঃখিত! প্রোফাইল তথ্য পাওয়া যায়নি।', 'Sorry! Profile not found.' ) ); ?></h2>
					<p><?php echo esc_html( $t( 'আপনার কাঙ্ক্ষিত শিক্ষক বা কর্মকর্তার তথ্যটি বর্তমানে সচল নেই।', 'The requested staff or teacher profile is not available.' ) ); ?></p>
					<a href="<?php echo esc_url( $back_url ); ?>" class="dnt-ss-back-btn">
						<span aria-hidden="true">←</span>
						<span><?php echo esc_html( $t( 'ফিরে যান', 'Go Back' ) ); ?></span>
					</a>
				</div>
			<?php endif; ?>
		</main>

		<?php get_sidebar(); ?>

	</div>
</section>

<?php get_footer(); ?>