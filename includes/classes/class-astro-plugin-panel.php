<?php
/**
 * Astro Plugins Plugin Panel Class.
 *
 * @class   Astro_Plugin_Panel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if (!class_exists('Astro_Plugin_Panel')) {

	class Astro_Plugin_Panel {
		public function __construct() {
			add_action('admin_menu', array($this, 'astro_plugin_panel_pages'));
		}

		public function astro_plugin_panel_pages() {
			$page_title = 'Astro Plugins';
			$menu_title = 'Astro Plugins';
			$capability = 'manage_options';
			$slug = 'astro-plugin-panel';
			$callback = array( $this, 'astro_plugin_panel_page' );
			$icon = plugin_dir_url( __FILE__ ) . '../../images/astrothemes-icon.png';
			$position = 80;
			$hook = add_menu_page($page_title, $menu_title, $capability, $slug, $callback, $icon, $position);

			// The parent page is also listed in the command palette (WordPress 6.9+): opening it
			// leads to the first Astro plugin page instead of an empty screen.
			if ( $hook ) {
				add_action( 'load-' . $hook, array( $this, 'redirect_to_first_page' ) );
			}

			do_action( 'astro_plugin_panel_pages' );

			$this->remove_duplicate_submenu_page();
		}

		public function remove_duplicate_submenu_page() {
			remove_submenu_page( 'astro-plugin-panel', 'astro-plugin-panel' );
		}

		/**
		 * Returns the Astro plugin pages the current user can open, as slug => title.
		 */
		private function get_panel_pages() {
			global $submenu;

			$pages = array();
			if ( empty( $submenu['astro-plugin-panel'] ) || ! is_array( $submenu['astro-plugin-panel'] ) ) {
				return $pages;
			}

			foreach ( $submenu['astro-plugin-panel'] as $item ) {
				if ( empty( $item[2] ) || 'astro-plugin-panel' === $item[2] ) {
					continue;
				}
				if ( ! empty( $item[1] ) && ! current_user_can( $item[1] ) ) {
					continue;
				}
				$pages[ $item[2] ] = isset( $item[0] ) ? wp_strip_all_tags( $item[0] ) : $item[2];
			}

			return $pages;
		}

		public function redirect_to_first_page() {
			$pages = $this->get_panel_pages();
			if ( empty( $pages ) ) {
				return;
			}

			$first = array_keys( $pages );
			wp_safe_redirect( add_query_arg( 'page', rawurlencode( $first[0] ), admin_url( 'admin.php' ) ) );
			exit;
		}

		/**
		 * Fallback for the parent page, shown only when no Astro plugin page is available.
		 */
		public function astro_plugin_panel_page() {
			echo '<div class="wrap"><h1>' . esc_html( 'Astro Plugins' ) . '</h1><ul>';
			foreach ( $this->get_panel_pages() as $page_slug => $page_title ) {
				echo '<li><a href="' . esc_url( add_query_arg( 'page', rawurlencode( $page_slug ), admin_url( 'admin.php' ) ) ) . '">' . esc_html( $page_title ) . '</a></li>';
			}
			echo '</ul></div>';
		}

	}

	new Astro_Plugin_Panel();

}

