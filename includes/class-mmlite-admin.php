<?php
/**
 * Admin UI: settings page, admin bar toggle, notices.
 *
 * @package Maintenance_Mode_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin-side functionality.
 */
class MMLITE_Admin {

	const SLUG = 'maintenance-mode-lite';

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public function init() {
		add_action( 'admin_menu', array( $this, 'add_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_post_mmlite_toggle', array( $this, 'handle_toggle' ) );
		add_action( 'admin_bar_menu', array( $this, 'admin_bar' ), 100 );
		add_action( 'admin_notices', array( $this, 'notice' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'assets' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'assets' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( MMLITE_FILE ), array( $this, 'action_links' ) );
	}

	/**
	 * Settings page URL.
	 *
	 * @return string
	 */
	private function page_url() {
		return admin_url( 'options-general.php?page=' . self::SLUG );
	}

	/**
	 * Nonce-protected toggle URL.
	 *
	 * @return string
	 */
	private function toggle_url() {
		return wp_nonce_url( admin_url( 'admin-post.php?action=mmlite_toggle' ), 'mmlite_toggle' );
	}

	/**
	 * Add a Settings link on the plugins screen.
	 *
	 * @param array $links Existing links.
	 * @return array
	 */
	public function action_links( $links ) {
		array_unshift( $links, '<a href="' . esc_url( $this->page_url() ) . '">' . esc_html__( 'Settings', 'maintenance-mode-lite' ) . '</a>' );
		return $links;
	}

	/**
	 * Register the settings page.
	 *
	 * @return void
	 */
	public function add_menu() {
		add_options_page(
			__( 'Maintenance Mode', 'maintenance-mode-lite' ),
			__( 'Maintenance Mode', 'maintenance-mode-lite' ),
			'manage_options',
			self::SLUG,
			array( $this, 'render_page' )
		);
	}

	/**
	 * Register the option.
	 *
	 * @return void
	 */
	public function register_settings() {
		register_setting(
			'mmlite_settings_group',
			MMLITE_Settings::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( 'MMLITE_Settings', 'sanitize' ),
				'default'           => MMLITE_Settings::defaults(),
			)
		);
	}

	/**
	 * Load the small stylesheet where it is needed.
	 *
	 * @param string $hook Current admin page hook (admin only).
	 * @return void
	 */
	public function assets( $hook = '' ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		if ( 'settings_page_' . self::SLUG === $hook ) {
			wp_enqueue_style( 'mmlite-admin', MMLITE_URL . 'assets/css/admin.css', array(), MMLITE_VERSION );
		}
		wp_add_inline_style(
			'admin-bar',
			'#wp-admin-bar-mmlite-toggle .mmlite-dot{display:inline-block;width:8px;height:8px;margin-right:6px;border-radius:50%;background:#8c8f94}#wp-admin-bar-mmlite-toggle.mmlite-on .mmlite-dot{background:#d63638}#wp-admin-bar-mmlite-toggle.mmlite-on>.ab-item{background:#8a2424!important;color:#fff!important}'
		);
	}

	/**
	 * Toggle handler (admin bar and settings page button).
	 *
	 * @return void
	 */
	public function handle_toggle() {
		check_admin_referer( 'mmlite_toggle' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to do this.', 'maintenance-mode-lite' ), 403 );
		}
		MMLITE_Settings::set_enabled( ! MMLITE_Settings::is_enabled() );
		$back = wp_get_referer();
		wp_safe_redirect( $back ? $back : $this->page_url() );
		exit;
	}

	/**
	 * Admin bar status/toggle node.
	 *
	 * @param WP_Admin_Bar $bar Admin bar.
	 * @return void
	 */
	public function admin_bar( $bar ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$on = MMLITE_Settings::is_enabled();
		$bar->add_node(
			array(
				'id'    => 'mmlite-toggle',
				'title' => '<span class="mmlite-dot" aria-hidden="true"></span>' . esc_html( $on ? __( 'Maintenance: On', 'maintenance-mode-lite' ) : __( 'Maintenance: Off', 'maintenance-mode-lite' ) ),
				'href'  => $this->toggle_url(),
				'meta'  => array(
					'class' => $on ? 'mmlite-on' : '',
					'title' => $on ? __( 'Click to turn maintenance mode off', 'maintenance-mode-lite' ) : __( 'Click to turn maintenance mode on', 'maintenance-mode-lite' ),
				),
			)
		);
		$bar->add_node(
			array(
				'parent' => 'mmlite-toggle',
				'id'     => 'mmlite-settings',
				'title'  => esc_html__( 'Settings', 'maintenance-mode-lite' ),
				'href'   => $this->page_url(),
			)
		);
	}

	/**
	 * Warning while the site is hidden from visitors.
	 *
	 * @return void
	 */
	public function notice() {
		if ( ! MMLITE_Settings::is_enabled() || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$screen = get_current_screen();
		if ( $screen && 'settings_page_' . self::SLUG === $screen->id ) {
			return;
		}
		printf(
			'<div class="notice notice-warning"><p><strong>%1$s</strong> %2$s <a href="%3$s">%4$s</a></p></div>',
			esc_html__( 'Maintenance mode is on.', 'maintenance-mode-lite' ),
			esc_html__( 'Visitors see the maintenance page; you can still browse the site.', 'maintenance-mode-lite' ),
			esc_url( $this->toggle_url() ),
			esc_html__( 'Turn it off', 'maintenance-mode-lite' )
		);
	}

	/**
	 * Render the settings page.
	 *
	 * @return void
	 */
	public function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$s    = MMLITE_Settings::all();
		$on   = MMLITE_Settings::is_enabled();
		$name = MMLITE_Settings::OPTION;
		?>
		<div class="wrap mmlite-wrap">
			<h1><?php esc_html_e( 'Maintenance Mode', 'maintenance-mode-lite' ); ?></h1>
			<?php settings_errors(); ?>

			<div class="mmlite-status <?php echo $on ? 'is-on' : 'is-off'; ?>">
				<div>
					<span class="mmlite-pill"><?php echo $on ? esc_html__( 'Active', 'maintenance-mode-lite' ) : esc_html__( 'Inactive', 'maintenance-mode-lite' ); ?></span>
					<h2><?php echo $on ? esc_html__( 'Visitors see the maintenance page', 'maintenance-mode-lite' ) : esc_html__( 'Your site is live', 'maintenance-mode-lite' ); ?></h2>
					<p><?php esc_html_e( 'Logged-in users allowed by the bypass setting below always see the real site.', 'maintenance-mode-lite' ); ?></p>
				</div>
				<div class="mmlite-status-actions">
					<a class="button button-primary button-hero" href="<?php echo esc_url( $this->toggle_url() ); ?>">
						<?php echo $on ? esc_html__( 'Turn off', 'maintenance-mode-lite' ) : esc_html__( 'Turn on', 'maintenance-mode-lite' ); ?>
					</a>
					<a class="button" href="<?php echo esc_url( add_query_arg( 'mmlite_preview', '1', home_url( '/' ) ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Preview page', 'maintenance-mode-lite' ); ?></a>
				</div>
			</div>

			<form method="post" action="options.php" class="mmlite-card">
				<?php settings_fields( 'mmlite_settings_group' ); ?>
				<input type="hidden" name="<?php echo esc_attr( $name ); ?>[enabled]" value="<?php echo esc_attr( (string) $s['enabled'] ); ?>">
				<h2><?php esc_html_e( 'Page content', 'maintenance-mode-lite' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Mode', 'maintenance-mode-lite' ); ?></th>
						<td>
							<fieldset>
								<label><input type="radio" name="<?php echo esc_attr( $name ); ?>[mode]" value="maintenance" <?php checked( $s['mode'], 'maintenance' ); ?>> <strong><?php esc_html_e( 'Maintenance', 'maintenance-mode-lite' ); ?></strong> — <?php esc_html_e( 'sends a 503 status so search engines know it is temporary.', 'maintenance-mode-lite' ); ?></label><br>
								<label><input type="radio" name="<?php echo esc_attr( $name ); ?>[mode]" value="coming_soon" <?php checked( $s['mode'], 'coming_soon' ); ?>> <strong><?php esc_html_e( 'Coming soon', 'maintenance-mode-lite' ); ?></strong> — <?php esc_html_e( 'sends a normal 200 status (still hidden from search results).', 'maintenance-mode-lite' ); ?></label>
							</fieldset>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="mmlite-title"><?php esc_html_e( 'Headline', 'maintenance-mode-lite' ); ?></label></th>
						<td><input type="text" id="mmlite-title" class="regular-text" name="<?php echo esc_attr( $name ); ?>[title]" value="<?php echo esc_attr( $s['title'] ); ?>"></td>
					</tr>
					<tr>
						<th scope="row"><label for="mmlite-message"><?php esc_html_e( 'Message', 'maintenance-mode-lite' ); ?></label></th>
						<td>
							<textarea id="mmlite-message" class="large-text" rows="5" name="<?php echo esc_attr( $name ); ?>[message]"><?php echo esc_textarea( $s['message'] ); ?></textarea>
							<p class="description"><?php esc_html_e( 'Basic HTML such as links and bold text is allowed.', 'maintenance-mode-lite' ); ?></p>
						</td>
					</tr>
				</table>

				<h2><?php esc_html_e( 'Appearance', 'maintenance-mode-lite' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Colors', 'maintenance-mode-lite' ); ?></th>
						<td class="mmlite-colors">
							<label><input type="color" name="<?php echo esc_attr( $name ); ?>[bg_color]" value="<?php echo esc_attr( $s['bg_color'] ); ?>"> <?php esc_html_e( 'Background', 'maintenance-mode-lite' ); ?></label>
							<label><input type="color" name="<?php echo esc_attr( $name ); ?>[text_color]" value="<?php echo esc_attr( $s['text_color'] ); ?>"> <?php esc_html_e( 'Text', 'maintenance-mode-lite' ); ?></label>
							<label><input type="color" name="<?php echo esc_attr( $name ); ?>[accent]" value="<?php echo esc_attr( $s['accent'] ); ?>"> <?php esc_html_e( 'Accent', 'maintenance-mode-lite' ); ?></label>
						</td>
					</tr>
				</table>

				<h2><?php esc_html_e( 'Access', 'maintenance-mode-lite' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="mmlite-bypass"><?php esc_html_e( 'Who can bypass', 'maintenance-mode-lite' ); ?></label></th>
						<td>
							<select id="mmlite-bypass" name="<?php echo esc_attr( $name ); ?>[bypass]">
								<option value="admins" <?php selected( $s['bypass'], 'admins' ); ?>><?php esc_html_e( 'Administrators only', 'maintenance-mode-lite' ); ?></option>
								<option value="editors" <?php selected( $s['bypass'], 'editors' ); ?>><?php esc_html_e( 'Editors and above', 'maintenance-mode-lite' ); ?></option>
								<option value="logged_in" <?php selected( $s['bypass'], 'logged_in' ); ?>><?php esc_html_e( 'Any logged-in user', 'maintenance-mode-lite' ); ?></option>
							</select>
							<p class="description"><?php esc_html_e( 'The login page and the admin area always stay reachable.', 'maintenance-mode-lite' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="mmlite-retry"><?php esc_html_e( 'Retry-After (hours)', 'maintenance-mode-lite' ); ?></label></th>
						<td>
							<input type="number" id="mmlite-retry" class="small-text" min="1" max="720" name="<?php echo esc_attr( $name ); ?>[retry_after]" value="<?php echo esc_attr( (string) $s['retry_after'] ); ?>">
							<p class="description"><?php esc_html_e( 'Tells crawlers when to come back. Used in Maintenance mode only.', 'maintenance-mode-lite' ); ?></p>
						</td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}
}
