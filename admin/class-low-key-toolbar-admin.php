<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Low_Key_Toolbar
 * @subpackage Low_Key_Toolbar/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Low_Key_Toolbar
 * @subpackage Low_Key_Toolbar/admin
 * @author     Makoto Nakao<info@free-leaf.com>
 */
class Low_Key_Toolbar_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string $plugin_name       The name of this plugin.
	 * @param      string $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version     = $version;
	}

	/**
	 * ユーザーごとの設定を保存する user meta のキー
	 *
	 * マルチサイトでサイトごとに設定を分けるため、接頭辞を付ける
	 *
	 * @since 1.2.0
	 * @return string
	 */
	private function get_meta_key() {
		global $wpdb;
		return $wpdb->get_blog_prefix() . 'low_key_toolbar_settings';
	}

	/**
	 * Register user meta to save settings for each user.
	 *
	 * @since 1.2.0
	 */
	public function register_user_settings() {
		register_meta(
			'user',
			$this->get_meta_key(),
			array(
				'type'              => 'object',
				'single'            => true,
				'sanitize_callback' => array( $this, 'sanitize_settings' ),
				'show_in_rest'      => array(
					'name'   => 'low_key_toolbar_settings',
					'type'   => 'object',
					'schema' => array(
						'type'                 => 'object',
						// 公開されているユーザー情報には含めない.
						'context'              => array( 'edit' ),
						'properties'           => array(
							'opacity' => array( 'type' => 'number' ),
							'scale'   => array( 'type' => 'number' ),
							'margin'  => array( 'type' => 'integer' ),
							'on_flg'  => array( 'type' => 'boolean' ),
						),
						'additionalProperties' => false,
					),
				),
			)
		);
	}

	/**
	 * Get default settings.
	 *
	 * 1.1.x までのサイト共通の設定があれば、それを初期値として引き継ぐ
	 *
	 * @since 1.2.0
	 * @return array
	 */
	private function get_default_settings() {
		return array(
			'opacity' => get_option( 'low_key_toolbar_opacity', LOW_KEY_TOOLBAR_OPACITY ),
			'scale'   => get_option( 'low_key_toolbar_scale', LOW_KEY_TOOLBAR_SCALE ),
			'margin'  => get_option( 'low_key_toolbar_margin', LOW_KEY_TOOLBAR_MARGIN ),
			'on_flg'  => get_option( 'low_key_toolbar_on_flg', LOW_KEY_TOOLBAR_ON_FLG ),
		);
	}

	/**
	 * Sanitize settings.
	 *
	 * @since 1.2.0
	 * @param mixed $settings 設定値.
	 * @return array
	 */
	public function sanitize_settings( $settings ) {
		$settings = wp_parse_args( is_array( $settings ) ? $settings : array(), $this->get_default_settings() );

		return array(
			'opacity' => $this->check_number( $settings['opacity'] ),
			'scale'   => $this->check_number( $settings['scale'] ),
			'margin'  => $this->check_margin( $settings['margin'], LOW_KEY_TOOLBAR_MARGIN_MAX ),
			'on_flg'  => (bool) $settings['on_flg'],
		);
	}

	/**
	 * Get settings of the current user.
	 *
	 * @since 1.2.0
	 * @return array
	 */
	public function get_settings() {
		return $this->sanitize_settings( get_user_meta( get_current_user_id(), $this->get_meta_key(), true ) );
	}

	/**
	 * 投稿の編集画面またはサイトエディターかどうか
	 *
	 * @since 1.2.0
	 * @return bool
	 */
	private function is_target_screen() {
		$screen = get_current_screen();

		return $screen && $screen->is_block_editor() && in_array( $screen->base, array( 'post', 'site-editor' ), true );
	}

	/**
	 * 入力値を0〜1の間にサニタイズする
	 * もし不正な値の場合は最大値・最小値に設定し直す
	 *
	 * @param float $value 設定値
	 * @return float
	 */
	public function check_number( $value ) {
		$value = (float) $value;

		if ( $value <= 0 ) {
			$value = 0.1;
		} elseif ( $value > 1 ) {
			$value = 1;
		}
		return $value;
	}

	/**
	 * 入力値をサニタイズする
	 * もし不正な値の場合は最大値・最小値に設定し直す
	 *
	 * @param int $value 設定値
	 * @param int $max 最大値
	 * @return int
	 */
	public function check_margin( $value, $max ) {
		$value = (int) $value;

		if ( $value < 0 ) {
			$value = 0;
		} elseif ( $value > $max ) {
			$value = $max;
		}
		return $value;
	}

	/**
	 * Register the script for the block editor.
	 *
	 * 依存関係とバージョンはビルド時に生成される index.asset.php から取得する
	 */
	public function register_script() {
		$asset = require plugin_dir_path( __DIR__ ) . 'build/index.asset.php';

		wp_register_script(
			$this->plugin_name,
			plugins_url( '/build/index.js', __DIR__ ),
			$asset['dependencies'],
			$asset['version'],
			true
		);
	}

	/**
	 * Enqueue the script for the block editor.
	 *
	 * ウィジェット画面では wp-editor を読み込むと警告が出るため、対象の画面だけで読み込む
	 */
	public function enqueue_script() {
		if ( $this->is_target_screen() ) {
			wp_enqueue_script( $this->plugin_name );
		}
	}

	/**
	 * Add class to admin body
	 *
	 * @param string $classes admin body classes.
	 * @return string
	 */
	public function add_admin_body_class( $classes ) {
		if ( $this->is_target_screen() ) {
			$classes .= ' low_key_toolbar';

			if ( $this->get_settings()['on_flg'] ) {
				$classes .= ' is_hover_effect';
			}
		}
		return $classes;
	}

	/**
	 * Enqueue inline CSS for block editor
	 *
	 * @link https://rfs.jp/sb/wordpress/wp-lab/wp_add_inline_style.html
	 */
	public function enqueue_inline_style() {

		if ( ! $this->is_target_screen() ) {
			return;
		}

		$css = $this->inline_css();

		$depth = array();

		wp_register_style(
			$this->plugin_name . '-inline',
			false,
			$depth,
			$this->version
		);
		wp_enqueue_style( $this->plugin_name . '-inline' );
		wp_add_inline_style( $this->plugin_name . '-inline', $css );
	}

	/**
	 * Inline css for block editor
	 *
	 * @return string
	 */
	public function inline_css() {
		$settings = $this->get_settings();

		ob_start();
		?>
		<style>
			body {
				--toolbar_opacity: <?php echo esc_attr( $settings['opacity'] ); ?>;
				--toolbar_scale:<?php echo esc_attr( $settings['scale'] ); ?>;
				--toolbar_margin:<?php echo esc_attr( $settings['margin'] ); ?>;
			}
			.low_key_toolbar .block-editor-block-list__block-popover .block-editor-block-contextual-toolbar {
				opacity : var(--toolbar_opacity);
				transform: scale(var(--toolbar_scale));
				transform-origin: calc( -1 * var(--toolbar_offset, 0px) ) bottom;
				transition: all 0.2s;
				margin-bottom: calc( var(--toolbar_margin) * 1px )!important;
			}
			/* 親ブロックの選択ボタンが左に付く場合、コアが確保する余白の分だけ基準点をブロックの左端にずらす */
			.low_key_toolbar .block-editor-block-list__block-popover .block-editor-block-contextual-toolbar.has-parent {
				--toolbar_offset: 56px;
			}
			.low_key_toolbar .block-editor-block-list__block-popover .block-editor-block-contextual-toolbar.has-parent:has(.block-editor-block-parent-selector__inserter) {
				--toolbar_offset: 94px;
			}
			.show-icon-labels .block-editor-block-list__block-popover .block-editor-block-contextual-toolbar.has-parent {
				--toolbar_offset: 0px!important;
			}
			.rtl.low_key_toolbar .block-editor-block-list__block-popover .block-editor-block-contextual-toolbar {
				transform-origin: calc( 100% + var(--toolbar_offset, 0px) ) bottom;
			}
			.low_key_toolbar.is_hover_effect .block-editor-block-list__block-popover .block-editor-block-contextual-toolbar:hover {
				transform:scale(1);
			}
			.low_key_toolbar .block-editor-block-list__block-popover .block-editor-block-contextual-toolbar:hover {
				opacity: 1;
			}
		</style>
		<?php
		$inline_css = ob_get_clean();
		return $this->minify_css( $inline_css );
	}

	/**
	 * Minify CSS
	 *
	 * @link https://bluehacker.net/php%E3%81%A7css%E3%82%92%E5%9C%A7%E7%B8%AE%E3%81%99%E3%82%8B/
	 * @param string $data row css data
	 * @param string $debug Change minify mode
	 * @return string minified css
	 */
	public static function minify_css( $data, $debug = '' ) {
		if ( 'debug' !== $debug ) {
			// Delete comment.
			$data = preg_replace( '!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $data );

			// Delete space after ':'.
			$data = str_replace( ': ', ':', $data );

			// Delete tabs, spaces, line breaks etc
			$data = str_replace( array( "\r\n", "\r", "\n", "\t", '  ', '    ', '    ' ), '', $data );
		}

		// Delete <style> and </style>.
		$data = str_replace( array( '<style>', '</style>' ), '', $data );

		return $data;
	}

	/**
	 * Set option values to js value for block editor
	 *
	 * @return void
	 */
	public function option_to_js_variable() {
		wp_localize_script( $this->plugin_name, 'lktb_opt', $this->get_settings() );
	}
}
