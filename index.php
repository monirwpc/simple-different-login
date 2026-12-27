<?php
/**
 * Plugin Name:       Simple Different Login
 * Description:       Customize the WordPress login page background color and background image.
 * Version:           1.0.0
 * Requires at least: 5.0
 * Requires PHP:      7.0
 * Author:            Monir
 * Author URI:        https://www.linkedin.com/in/monirwpc/
 * License:           GPL-2.0-or-later
 * Text Domain:       mmisdl
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'MMISDL_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'MMISDL_VERSION', '1.0.0' );

/**
 * Main plugin class.
 */
final class Simple_Different_Login {

	const OPTION_KEY = 'mmisdl_options';

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_settings_page' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'admin_scripts' ) );
		add_action( 'login_head', array( $this, 'login_styles' ) );
	}

	/**
	 * Register the settings page under Settings.
	 */
	public function add_settings_page() {
		add_options_page(
			__( 'Login Customizer', 'mmisdl' ),
			__( 'Login Customizer', 'mmisdl' ),
			'manage_options',
			'mmisdl',
			array( $this, 'render_settings_page' )
		);
	}

	/**
	 * Render the settings page.
	 */
	public function render_settings_page() {
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Login Customizer', 'mmisdl' ); ?></h1>
			<p><?php esc_html_e( 'Customize the background color and background image of the WordPress login page.', 'mmisdl' ); ?></p>
			<form action="options.php" method="post">
				<?php
				settings_fields( 'mmisdl_settings_group' );
				do_settings_sections( 'mmisdl' );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}

	/**
	 * Register settings and fields.
	 */
	public function register_settings() {
		register_setting( 'mmisdl_settings_group', self::OPTION_KEY, array( $this, 'sanitize_options' ) );

		add_settings_section(
			'mmisdl_background_section',
			__( 'Background', 'mmisdl' ),
			array( $this, 'render_section_intro' ),
			'mmisdl'
		);

		add_settings_field(
			'mmisdl_bg_color',
			__( 'Background Color', 'mmisdl' ),
			array( $this, 'render_color_field' ),
			'mmisdl',
			'mmisdl_background_section'
		);

		add_settings_field(
			'mmisdl_bg_image',
			__( 'Background Image', 'mmisdl' ),
			array( $this, 'render_image_field' ),
			'mmisdl',
			'mmisdl_background_section'
		);
	}

	public function render_section_intro() {
		echo '<p>' . esc_html__( 'If you set both, the image is displayed on top of the color.', 'mmisdl' ) . '</p>';
	}

	/**
	 * Color picker field.
	 */
	public function render_color_field() {
		$options = get_option( self::OPTION_KEY, array() );
		$value   = isset( $options['bg_color'] ) ? $options['bg_color'] : '';
		echo '<input type="text" class="mmisdl-color-field" name="' . esc_attr( self::OPTION_KEY ) . '[bg_color]" value="' . esc_attr( $value ) . '" data-default-color="#f1f1f1" />';
	}

	/**
	 * Image uploader field.
	 */
	public function render_image_field() {
		$options = get_option( self::OPTION_KEY, array() );
		$value   = isset( $options['bg_image'] ) ? $options['bg_image'] : '';
		?>
		<input type="hidden" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[bg_image]" id="mmisdl-bg-image" value="<?php echo esc_attr( $value ); ?>" />
		<img id="mmisdl-image-preview" src="<?php echo esc_url( $value ); ?>" style="display:<?php echo $value ? 'block' : 'none'; ?>;max-width:400px;height:auto;margin-bottom:10px;" alt="" />
		<br />
		<button type="button" class="button" id="mmisdl-upload-image"><?php esc_html_e( 'Upload Image', 'mmisdl' ); ?></button>
		<button type="button" class="button" id="mmisdl-remove-image" style="display:<?php echo $value ? 'inline-block' : 'none'; ?>;"><?php esc_html_e( 'Remove', 'mmisdl' ); ?></button>
		<?php
	}

	/**
	 * Sanitize the saved options.
	 *
	 * @param array $input Raw input.
	 * @return array
	 */
	public function sanitize_options( $input ) {
		$output = array();

		$output['bg_color'] = isset( $input['bg_color'] ) ? sanitize_hex_color( $input['bg_color'] ) : '';
		$output['bg_image'] = isset( $input['bg_image'] ) ? esc_url_raw( $input['bg_image'] ) : '';

		return $output;
	}

	/**
	 * Output inline CSS on the login page.
	 */
	public function login_styles() {
		$options = get_option( self::OPTION_KEY, array() );

		$color = isset( $options['bg_color'] ) ? $options['bg_color'] : '';
		$image = isset( $options['bg_image'] ) ? $options['bg_image'] : '';

		if ( empty( $color ) && empty( $image ) ) {
			return;
		}

		$css = 'body.login{';

		if ( $color ) {
			$css .= 'background-color:' . sanitize_hex_color( $color ) . ';';
		}

		if ( $image ) {
			$css .= sprintf(
				'background-image:url("%s");background-size:cover;background-position:center;background-repeat:no-repeat;',
				esc_url( $image )
			);
		}

		$css .= '}';

		wp_register_style( 'mmisdl-login-style', false, array(), MMISDL_VERSION );
		wp_enqueue_style( 'mmisdl-login-style' );
		wp_add_inline_style( 'mmisdl-login-style', $css );
	}

	/**
	 * Enqueue admin assets on the settings page only.
	 *
	 * @param string $hook Current admin page hook.
	 */
	public function admin_scripts( $hook ) {
		if ( 'settings_page_mmisdl' !== $hook ) {
			return;
		}

		wp_enqueue_media();
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_script(
			'mmisdl-admin',
			MMISDL_PLUGIN_URL . 'assets/admin.js',
			array( 'jquery', 'wp-color-picker' ),
			MMISDL_VERSION,
			true
		);
	}
}

new Simple_Different_Login();
