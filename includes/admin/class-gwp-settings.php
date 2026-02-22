<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GWP_Page_URL_Exporter_Settings {

	public function __construct() {
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_menu', array( $this, 'add_settings_submenu' ) );
	}

	public function register_settings() {
		register_setting( 'gwp_pue_settings', 'gwp_pue_options', array( $this, 'sanitize_options' ) );

		add_settings_section(
			'gwp_pue_main',
			__( 'Exporter Settings', 'gwp-page-url-exporter' ),
			'__return_false',
			'gwp_pue_settings'
		);

		add_settings_field(
			'include_home_url',
			__( 'Include Home URL snippet', 'gwp-page-url-exporter' ),
			array( $this, 'field_include_home_url' ),
			'gwp_pue_settings',
			'gwp_pue_main'
		);

		add_settings_field(
			'posts_per_page',
			__( 'Items per page', 'gwp-page-url-exporter' ),
			array( $this, 'field_posts_per_page' ),
			'gwp_pue_settings',
			'gwp_pue_main'
		);

		add_settings_field(
			'include_parent_slugs',
			__( 'Include Parent Slug in URL', 'gwp-page-url-exporter' ),
			array( $this, 'field_include_parent_slugs' ),
			'gwp_pue_settings',
			'gwp_pue_main'
		);
	}

	public function add_settings_submenu() {
		add_submenu_page(
			'gwp-page-exporter',
			__( 'Settings', 'gwp-page-url-exporter' ),
			__( 'Settings', 'gwp-page-url-exporter' ),
			'manage_options',
			'gwp-page-exporter-settings',
			array( $this, 'render_settings_page' )
		);
	}

	public function sanitize_options( $opts ) {
		$out                          = array();
		$out['include_home_url']      = isset( $opts['include_home_url'] ) ? 1 : 0;
		$out['posts_per_page']        = isset( $opts['posts_per_page'] ) ? absint( $opts['posts_per_page'] ) : 20;
		$out['include_parent_slugs']  = isset( $opts['include_parent_slugs'] ) ? 1 : 0;
		if ( $out['posts_per_page'] < 1 ) {
			$out['posts_per_page'] = 20;
		}
		return $out;
	}

	protected function get_option( $key, $default = null ) {
		$opts = get_option( 'gwp_pue_options', array() );
		return isset( $opts[ $key ] ) ? $opts[ $key ] : $default;
	}

	public function field_include_home_url() {
		$checked = $this->get_option( 'include_home_url', 1 ) ? 'checked' : '';
		echo '<label><input type="checkbox" name="gwp_pue_options[include_home_url]" value="1" ' . $checked . ' /> ' . esc_html__( 'Add <?php echo esc_url( home_url(\'/\') ); ?> at top', 'gwp-page-url-exporter' ) . '</label>';
	}

	public function field_posts_per_page() {
		$value = (int) $this->get_option( 'posts_per_page', 20 );
		echo '<input type="number" min="1" class="small-text" name="gwp_pue_options[posts_per_page]" value="' . esc_attr( $value ) . '" /> ';
		echo '<p class="description">' . esc_html__( 'Controls pagination size in the exporter list.', 'gwp-page-url-exporter' ) . '</p>';
	}

	public function field_include_parent_slugs() {
		$checked = $this->get_option( 'include_parent_slugs', 1 ) ? 'checked' : '';
		echo '<label><input type="checkbox" name="gwp_pue_options[include_parent_slugs]" value="1" ' . $checked . ' /> ' . esc_html__( 'Use complete page path (include parent slug)', 'gwp-page-url-exporter' ) . '</label>';
		echo '<p class="description">' . esc_html__( 'ON: full path (/infitech/about-us-one). OFF: only child slug (/about-us-one).', 'gwp-page-url-exporter' ) . '</p>';
	}

	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		echo '<div class="wrap gwp-wrap">';
		echo '<h1>' . esc_html__( 'GWP Page Exporter Settings', 'gwp-page-url-exporter' ) . '</h1>';
		echo '<form method="post" action="options.php">';
		settings_fields( 'gwp_pue_settings' );
		do_settings_sections( 'gwp_pue_settings' );
		submit_button();
		echo '</form>';
		echo '</div>';
	}
}
