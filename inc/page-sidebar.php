<?php
/**
 * Register Dynamic Bilingual Sidebar & Custom Widgets matching DNT Sidebar Design.
 * File: inc/page-sidebar.php
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_get_sidebar_bilingual_val' ) ) {
	/**
	 * Pick value based on active language (Bangla primary, English secondary).
	 *
	 * @param string $bn_val Bangla value.
	 * @param string $en_val English value.
	 * @return string
	 */
	function devnahian_get_sidebar_bilingual_val( $bn_val, $en_val ) {
		if ( function_exists( 'devnahian_t' ) ) {
			return devnahian_t( $bn_val, $en_val );
		}
		$is_en = function_exists( 'devnahian_get_current_lang' )
			? ( 'en' === devnahian_get_current_lang() )
			: ( 0 === strpos( strtolower( (string) ( function_exists( 'determine_locale' ) ? determine_locale() : get_locale() ) ), 'en' ) );

		if ( $is_en && '' !== $en_val ) {
			return $en_val;
		}
		return '' !== $bn_val ? $bn_val : $en_val;
	}
}

if ( ! class_exists( 'DNT_Sidebar_Menu_Widget' ) ) {
	/**
	 * Custom Widget: Bilingual DNT Navigation Menu Widget using default theme styles.
	 */
	class DNT_Sidebar_Menu_Widget extends WP_Widget {

		/**
		 * Constructor.
		 */
		public function __construct() {
			parent::__construct(
				'dnt_sidebar_menu_widget',
				esc_html__( 'DNT: Sidebar Menu Widget (BN / EN)', 'devnahian-school-website' ),
				array(
					'description' => esc_html__( 'Displays a bilingual navigation menu using default DNT sidebar design.', 'devnahian-school-website' ),
				)
			);
		}

		/**
		 * Front-end display of widget.
		 *
		 * @param array<string, mixed> $args     Widget arguments.
		 * @param array<string, mixed> $instance Saved values from database.
		 */
		public function widget( $args, $instance ) {
			$title_bn    = isset( $instance['title_bn'] ) ? (string) $instance['title_bn'] : '';
			$title_en    = isset( $instance['title_en'] ) ? (string) $instance['title_en'] : '';
			$nav_menu_bn = isset( $instance['nav_menu_bn'] ) ? absint( $instance['nav_menu_bn'] ) : 0;
			$nav_menu_en = isset( $instance['nav_menu_en'] ) ? absint( $instance['nav_menu_en'] ) : 0;
			$header_icon = ! empty( $instance['header_icon'] ) ? (string) $instance['header_icon'] : 'menu';
			$item_icon   = ! empty( $instance['item_icon'] ) ? (string) $instance['item_icon'] : 'arrow';

			$title = devnahian_get_sidebar_bilingual_val( $title_bn, $title_en );

			$is_en = function_exists( 'devnahian_get_current_lang' )
				? ( 'en' === devnahian_get_current_lang() )
				: ( 0 === strpos( strtolower( (string) ( function_exists( 'determine_locale' ) ? determine_locale() : get_locale() ) ), 'en' ) );

			$nav_menu_id = ( $is_en && $nav_menu_en > 0 ) ? $nav_menu_en : ( $nav_menu_bn > 0 ? $nav_menu_bn : $nav_menu_en );

			echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

			if ( '' !== $title ) {
				echo '<div class="dnt-widget-header">';
				echo $this->get_header_svg( $header_icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo '<span>' . esc_html( apply_filters( 'widget_title', $title, $instance, $this->id_base ) ) . '</span>';
				echo '</div>';
			}

			if ( $nav_menu_id > 0 ) {
				$menu_items = wp_get_nav_menu_items( $nav_menu_id );
				if ( ! empty( $menu_items ) && ! is_wp_error( $menu_items ) ) {
					echo '<ul class="dnt-widget-menu">';
					foreach ( $menu_items as $item ) {
						if ( 0 !== (int) $item->menu_item_parent ) {
							continue;
						}
						$target     = ! empty( $item->target ) ? ' target="' . esc_attr( $item->target ) . '"' : '';
						$rel        = ( '_blank' === $item->target ) ? ' rel="noopener noreferrer"' : ( ! empty( $item->xfn ) ? ' rel="' . esc_attr( $item->xfn ) . '"' : '' );
						$item_title = apply_filters( 'nav_menu_item_title', $item->title, $item, null, 0 );

						echo '<li>';
						echo '<a href="' . esc_url( $item->url ) . '"' . $target . $rel . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						echo $this->get_item_svg( $item_icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						echo '<span>' . esc_html( wp_strip_all_tags( (string) $item_title ) ) . '</span>';
						echo '</a>';
						echo '</li>';
					}
					echo '</ul>';
				}
			}

			echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		/**
		 * Back-end widget form.
		 *
		 * @param array<string, mixed> $instance Previously saved values from database.
		 */
		public function form( $instance ) {
			$title_bn    = isset( $instance['title_bn'] ) ? (string) $instance['title_bn'] : '';
			$title_en    = isset( $instance['title_en'] ) ? (string) $instance['title_en'] : '';
			$nav_menu_bn = isset( $instance['nav_menu_bn'] ) ? absint( $instance['nav_menu_bn'] ) : 0;
			$nav_menu_en = isset( $instance['nav_menu_en'] ) ? absint( $instance['nav_menu_en'] ) : 0;
			$header_icon = isset( $instance['header_icon'] ) ? (string) $instance['header_icon'] : 'menu';
			$item_icon   = isset( $instance['item_icon'] ) ? (string) $instance['item_icon'] : 'arrow';
			$menus       = wp_get_nav_menus();
			?>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'title_bn' ) ); ?>"><strong><?php esc_html_e( 'শিরোনাম (বাংলা - Primary):', 'devnahian-school-website' ); ?></strong></label>
				<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title_bn' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title_bn' ) ); ?>" type="text" value="<?php echo esc_attr( $title_bn ); ?>">
			</p>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'title_en' ) ); ?>"><strong><?php esc_html_e( 'Title (English - Secondary):', 'devnahian-school-website' ); ?></strong></label>
				<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title_en' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title_en' ) ); ?>" type="text" value="<?php echo esc_attr( $title_en ); ?>">
			</p>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'nav_menu_bn' ) ); ?>"><strong><?php esc_html_e( 'মেনু নির্বাচন করুন (বাংলা):', 'devnahian-school-website' ); ?></strong></label>
				<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'nav_menu_bn' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'nav_menu_bn' ) ); ?>">
					<option value="0"><?php esc_html_e( '-- মেনু নির্বাচন করুন --', 'devnahian-school-website' ); ?></option>
					<?php foreach ( $menus as $menu ) : ?>
						<option value="<?php echo esc_attr( $menu->term_id ); ?>" <?php selected( $nav_menu_bn, $menu->term_id ); ?>>
							<?php echo esc_html( $menu->name ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</p>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'nav_menu_en' ) ); ?>"><strong><?php esc_html_e( 'Select Menu (English - Optional):', 'devnahian-school-website' ); ?></strong></label>
				<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'nav_menu_en' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'nav_menu_en' ) ); ?>">
					<option value="0"><?php esc_html_e( '-- Same as Bangla / Select Menu --', 'devnahian-school-website' ); ?></option>
					<?php foreach ( $menus as $menu ) : ?>
						<option value="<?php echo esc_attr( $menu->term_id ); ?>" <?php selected( $nav_menu_en, $menu->term_id ); ?>>
							<?php echo esc_html( $menu->name ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</p>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'header_icon' ) ); ?>"><?php esc_html_e( 'Header Icon:', 'devnahian-school-website' ); ?></label>
				<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'header_icon' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'header_icon' ) ); ?>">
					<option value="menu" <?php selected( $header_icon, 'menu' ); ?>><?php esc_html_e( 'Menu Bars', 'devnahian-school-website' ); ?></option>
					<option value="academic" <?php selected( $header_icon, 'academic' ); ?>><?php esc_html_e( 'Academic Building', 'devnahian-school-website' ); ?></option>
					<option value="link" <?php selected( $header_icon, 'link' ); ?>><?php esc_html_e( 'Link Chain', 'devnahian-school-website' ); ?></option>
				</select>
			</p>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'item_icon' ) ); ?>"><?php esc_html_e( 'List Item Icon:', 'devnahian-school-website' ); ?></label>
				<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'item_icon' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'item_icon' ) ); ?>">
					<option value="arrow" <?php selected( $item_icon, 'arrow' ); ?>><?php esc_html_e( 'Chevron Arrow', 'devnahian-school-website' ); ?></option>
					<option value="globe" <?php selected( $item_icon, 'globe' ); ?>><?php esc_html_e( 'Globe / External Link', 'devnahian-school-website' ); ?></option>
					<option value="doc" <?php selected( $item_icon, 'doc' ); ?>><?php esc_html_e( 'Document / Page', 'devnahian-school-website' ); ?></option>
				</select>
			</p>
			<?php
		}

		/**
		 * Sanitize widget form values as they are saved.
		 *
		 * @param array<string, mixed> $new_instance Values just sent to be saved.
		 * @param array<string, mixed> $old_instance Previously saved values from database.
		 * @return array<string, mixed>
		 */
		public function update( $new_instance, $old_instance ) {
			$allowed_header_icons = array( 'menu', 'academic', 'link' );
			$allowed_item_icons   = array( 'arrow', 'globe', 'doc' );

			$raw_header_icon = isset( $new_instance['header_icon'] ) ? sanitize_key( $new_instance['header_icon'] ) : 'menu';
			$raw_item_icon   = isset( $new_instance['item_icon'] ) ? sanitize_key( $new_instance['item_icon'] ) : 'arrow';

			$instance                = array();
			$instance['title_bn']    = isset( $new_instance['title_bn'] ) ? sanitize_text_field( $new_instance['title_bn'] ) : '';
			$instance['title_en']    = isset( $new_instance['title_en'] ) ? sanitize_text_field( $new_instance['title_en'] ) : '';
			$instance['nav_menu_bn'] = isset( $new_instance['nav_menu_bn'] ) ? absint( $new_instance['nav_menu_bn'] ) : 0;
			$instance['nav_menu_en'] = isset( $new_instance['nav_menu_en'] ) ? absint( $new_instance['nav_menu_en'] ) : 0;
			$instance['header_icon'] = in_array( $raw_header_icon, $allowed_header_icons, true ) ? $raw_header_icon : 'menu';
			$instance['item_icon']   = in_array( $raw_item_icon, $allowed_item_icons, true ) ? $raw_item_icon : 'arrow';

			return $instance;
		}

		/**
		 * Get header icon SVG markup.
		 *
		 * @param string $type Icon key.
		 * @return string
		 */
		private function get_header_svg( $type ) {
			if ( 'academic' === $type ) {
				return '<svg class="dnt-svg-icon dnt-icon-sm dnt-widget-header-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l-7 7v11c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V9l-7-7zM7 19v-1h10v1H7zm14.53-6.46l-6.02-8.59c-.43-.61-1.12-.95-1.85-.95h-3.32c-.73 0-1.42.34-1.85.95l-6.02 8.59c-.48.69-.5 1.6-.05 2.31.45.71 1.23 1.15 2.07 1.15h15.02c.84 0 1.62-.44 2.07-1.15.45-.71.43-1.62-.05-2.31zM12 5.5l5.25 7.5H6.75L12 5.5z"/></svg>';
			}
			if ( 'link' === $type ) {
				return '<svg class="dnt-svg-icon dnt-icon-sm dnt-widget-header-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3.9 12c0-1.71 1.39-3.1 3.1-3.1h4V7H7c-2.76 0-5 2.24-5 5s2.24 5 5 5h4v-1.9H7c-1.71 0-3.1-1.39-3.1-3.1zM8 13h8v-2H8v2zm9-6h-4v1.9h4c1.71 0 3.1 1.39 3.1 3.1s-1.39 3.1-3.1 3.1h-4V17h4c2.76 0 5-2.24 5-5s-2.24-5-5-5z"/></svg>';
			}
			return '<svg class="dnt-svg-icon dnt-icon-sm dnt-widget-header-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"/></svg>';
		}

		/**
		 * Get menu item icon SVG markup.
		 *
		 * @param string $type Icon key.
		 * @return string
		 */
		private function get_item_svg( $type ) {
			if ( 'globe' === $type ) {
				return '<svg class="dnt-svg-icon dnt-icon-xs dnt-widget-item-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>';
			}
			if ( 'doc' === $type ) {
				return '<svg class="dnt-svg-icon dnt-icon-xs dnt-widget-item-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>';
			}
			return '<svg class="dnt-svg-icon dnt-icon-xs dnt-widget-item-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>';
		}
	}
}

if ( ! class_exists( 'DNT_Emergency_Contact_Widget' ) ) {
	/**
	 * Custom Widget: Bilingual DNT Emergency Contact Info Box Widget using default theme styles.
	 */
	class DNT_Emergency_Contact_Widget extends WP_Widget {

		/**
		 * Constructor.
		 */
		public function __construct() {
			parent::__construct(
				'dnt_emergency_contact_widget',
				esc_html__( 'DNT: Emergency Contact Widget (BN / EN)', 'devnahian-school-website' ),
				array(
					'description' => esc_html__( 'Displays bilingual emergency contact address, phone, and email in default DNT sidebar box style.', 'devnahian-school-website' ),
				)
			);
		}

		/**
		 * Front-end display of widget.
		 *
		 * @param array<string, mixed> $args     Widget arguments.
		 * @param array<string, mixed> $instance Saved values from database.
		 */
		public function widget( $args, $instance ) {
			$title_bn   = isset( $instance['title_bn'] ) ? (string) $instance['title_bn'] : '';
			$title_en   = isset( $instance['title_en'] ) ? (string) $instance['title_en'] : '';
			$address_bn = isset( $instance['address_bn'] ) ? (string) $instance['address_bn'] : '';
			$address_en = isset( $instance['address_en'] ) ? (string) $instance['address_en'] : '';
			$phone_bn   = isset( $instance['phone_bn'] ) ? (string) $instance['phone_bn'] : '';
			$phone_en   = isset( $instance['phone_en'] ) ? (string) $instance['phone_en'] : '';
			$phone_raw  = isset( $instance['phone_raw'] ) ? (string) $instance['phone_raw'] : '';
			$email      = isset( $instance['email'] ) ? (string) $instance['email'] : '';

			$title   = devnahian_get_sidebar_bilingual_val( $title_bn, $title_en );
			$address = devnahian_get_sidebar_bilingual_val( $address_bn, $address_en );
			$phone   = devnahian_get_sidebar_bilingual_val( $phone_bn, $phone_en );

			echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

			if ( '' !== $title ) {
				echo '<div class="dnt-widget-header dnt-widget-header-accent">';
				echo '<svg class="dnt-svg-icon dnt-icon-sm dnt-widget-header-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 16.42V19c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h2.58c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2c2.83 2.83 5.14 5.16 6.59 6.59l2.2-2.2c.28-.28.67-.36 1.02-.25.12.04.24.08.36.11.45.16.89.26 1.34.31.35.04.66.3.74.65l.65 2.82c.08.35-.11.72-.45.86z"/></svg>';
				echo '<span>' . esc_html( apply_filters( 'widget_title', $title, $instance, $this->id_base ) ) . '</span>';
				echo '</div>';
			}

			if ( '' !== $address || '' !== $phone || '' !== $email ) {
				echo '<div class="dnt-info-box dnt-emergency-box">';

				if ( '' !== $address ) {
					echo '<p class="dnt-emergency-row">';
					echo '<svg class="dnt-svg-icon dnt-icon-sm dnt-emergency-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>';
					echo '<span>' . wp_kses_post( nl2br( esc_html( $address ) ) ) . '</span>';
					echo '</p>';
				}

				if ( '' !== $phone ) {
					$tel_num = '' !== $phone_raw ? preg_replace( '/[^0-9+]/', '', $phone_raw ) : preg_replace( '/[^0-9+]/', '', $phone );
					echo '<p class="dnt-emergency-row">';
					echo '<svg class="dnt-svg-icon dnt-icon-sm dnt-emergency-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.01 15.38c-1.23 0-2.42-.2-3.53-.56-.35-.12-.74-.03-1.01.24l-1.57 1.97c-2.83-1.35-5.48-3.9-6.89-6.83l1.95-1.66c.27-.28.35-.67.24-1.02-.37-1.11-.56-2.3-.56-3.53 0-.54-.45-.99-1-.99H4c-.55 0-1 .45-1 1 0 9.39 7.61 17 17 17 .55 0 1-.45 1-1v-3.49c0-.55-.45-.99-1-.99z"/></svg>';
					if ( '' !== $tel_num ) {
						echo '<a href="tel:' . esc_attr( $tel_num ) . '" class="dnt-emergency-link">' . esc_html( $phone ) . '</a>';
					} else {
						echo '<span>' . esc_html( $phone ) . '</span>';
					}
					echo '</p>';
				}

				if ( '' !== $email ) {
					echo '<p class="dnt-emergency-row">';
					echo '<svg class="dnt-svg-icon dnt-icon-sm dnt-emergency-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>';
					echo '<a href="mailto:' . esc_attr( sanitize_email( $email ) ) . '" class="dnt-emergency-link">' . esc_html( $email ) . '</a>';
					echo '</p>';
				}

				echo '</div>';
			}

			echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		/**
		 * Back-end widget form.
		 *
		 * @param array<string, mixed> $instance Previously saved values from database.
		 */
		public function form( $instance ) {
			$title_bn   = isset( $instance['title_bn'] ) ? (string) $instance['title_bn'] : '';
			$title_en   = isset( $instance['title_en'] ) ? (string) $instance['title_en'] : '';
			$address_bn = isset( $instance['address_bn'] ) ? (string) $instance['address_bn'] : '';
			$address_en = isset( $instance['address_en'] ) ? (string) $instance['address_en'] : '';
			$phone_bn   = isset( $instance['phone_bn'] ) ? (string) $instance['phone_bn'] : '';
			$phone_en   = isset( $instance['phone_en'] ) ? (string) $instance['phone_en'] : '';
			$phone_raw  = isset( $instance['phone_raw'] ) ? (string) $instance['phone_raw'] : '';
			$email      = isset( $instance['email'] ) ? (string) $instance['email'] : '';
			?>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'title_bn' ) ); ?>"><strong><?php esc_html_e( 'শিরোনাম (বাংলা - Primary):', 'devnahian-school-website' ); ?></strong></label>
				<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title_bn' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title_bn' ) ); ?>" type="text" value="<?php echo esc_attr( $title_bn ); ?>">
			</p>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'title_en' ) ); ?>"><strong><?php esc_html_e( 'Title (English - Secondary):', 'devnahian-school-website' ); ?></strong></label>
				<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title_en' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title_en' ) ); ?>" type="text" value="<?php echo esc_attr( $title_en ); ?>">
			</p>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'address_bn' ) ); ?>"><strong><?php esc_html_e( 'ঠিকানা (বাংলা):', 'devnahian-school-website' ); ?></strong></label>
				<textarea class="widefat" rows="2" id="<?php echo esc_attr( $this->get_field_id( 'address_bn' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'address_bn' ) ); ?>"><?php echo esc_textarea( $address_bn ); ?></textarea>
			</p>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'address_en' ) ); ?>"><strong><?php esc_html_e( 'Address (English):', 'devnahian-school-website' ); ?></strong></label>
				<textarea class="widefat" rows="2" id="<?php echo esc_attr( $this->get_field_id( 'address_en' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'address_en' ) ); ?>"><?php echo esc_textarea( $address_en ); ?></textarea>
			</p>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'phone_bn' ) ); ?>"><strong><?php esc_html_e( 'প্রদর্শিত ফোন নম্বর (বাংলা):', 'devnahian-school-website' ); ?></strong></label>
				<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'phone_bn' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'phone_bn' ) ); ?>" type="text" value="<?php echo esc_attr( $phone_bn ); ?>">
			</p>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'phone_en' ) ); ?>"><strong><?php esc_html_e( 'Displayed Phone Number (English):', 'devnahian-school-website' ); ?></strong></label>
				<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'phone_en' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'phone_en' ) ); ?>" type="text" value="<?php echo esc_attr( $phone_en ); ?>">
			</p>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'phone_raw' ) ); ?>"><strong><?php esc_html_e( 'ডায়াল ফোন নম্বর (Tel Link, e.g. +8801755592295):', 'devnahian-school-website' ); ?></strong></label>
				<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'phone_raw' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'phone_raw' ) ); ?>" type="text" value="<?php echo esc_attr( $phone_raw ); ?>">
			</p>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'email' ) ); ?>"><strong><?php esc_html_e( 'Email Address:', 'devnahian-school-website' ); ?></strong></label>
				<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'email' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'email' ) ); ?>" type="email" value="<?php echo esc_attr( $email ); ?>">
			</p>
			<?php
		}

		/**
		 * Sanitize widget form values as they are saved.
		 *
		 * @param array<string, mixed> $new_instance Values just sent to be saved.
		 * @param array<string, mixed> $old_instance Previously saved values from database.
		 * @return array<string, mixed>
		 */
		public function update( $new_instance, $old_instance ) {
			$instance               = array();
			$instance['title_bn']   = isset( $new_instance['title_bn'] ) ? sanitize_text_field( $new_instance['title_bn'] ) : '';
			$instance['title_en']   = isset( $new_instance['title_en'] ) ? sanitize_text_field( $new_instance['title_en'] ) : '';
			$instance['address_bn'] = isset( $new_instance['address_bn'] ) ? sanitize_textarea_field( $new_instance['address_bn'] ) : '';
			$instance['address_en'] = isset( $new_instance['address_en'] ) ? sanitize_textarea_field( $new_instance['address_en'] ) : '';
			$instance['phone_bn']   = isset( $new_instance['phone_bn'] ) ? sanitize_text_field( $new_instance['phone_bn'] ) : '';
			$instance['phone_en']   = isset( $new_instance['phone_en'] ) ? sanitize_text_field( $new_instance['phone_en'] ) : '';
			$instance['phone_raw']  = isset( $new_instance['phone_raw'] ) ? sanitize_text_field( $new_instance['phone_raw'] ) : '';
			$instance['email']      = isset( $new_instance['email'] ) ? sanitize_email( $new_instance['email'] ) : '';
			return $instance;
		}
	}
}

if ( ! function_exists( 'devnahian_widgets_init' ) ) {
	/**
	 * Register main sidebar widget area and custom DNT sidebar widgets.
	 */
	function devnahian_widgets_init() {
		register_sidebar(
			array(
				'name'          => esc_html__( 'Main Sidebar', 'devnahian-school-website' ),
				'id'            => 'dnt-main-sidebar',
				'description'   => esc_html__( 'Add widgets here to appear in the page sidebar.', 'devnahian-school-website' ),
				'before_widget' => '<div id="%1$s" class="dnt-widget %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<div class="dnt-widget-header">',
				'after_title'   => '</div>',
			)
		);

		register_widget( 'DNT_Sidebar_Menu_Widget' );
		register_widget( 'DNT_Emergency_Contact_Widget' );
	}
	add_action( 'widgets_init', 'devnahian_widgets_init' );
}