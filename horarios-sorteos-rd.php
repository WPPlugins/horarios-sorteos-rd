<?php
/**
 * Plugin Name:       Horarios de Sorteos y Loterias RD
 * Description:       Shows a responsive, informational table with the draw times of Dominican Republic lotteries through a simple shortcode.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            LoteriasInfoDev
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       horarios-sorteos-rd
 *
 * Horarios de Sorteos y Loterias RD is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by the Free Software
 * Foundation, either version 2 of the License, or any later version.
 *
 * It is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without
 * even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * @package Horarios_Sorteos_RD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HSRD_VERSION', '1.0.0' );
define( 'HSRD_OPTION', 'hsrd_settings' );

/**
 * Default settings. The attribution link is OFF unless the site admin turns it on.
 *
 * @return array
 */
function hsrd_default_settings() {
	return array(
		'theme'       => 'light',
		'attribution' => 0,
	);
}

/**
 * Saved settings merged with defaults and validated.
 *
 * @return array
 */
function hsrd_get_settings() {
	$saved = get_option( HSRD_OPTION, array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$settings                = wp_parse_args( $saved, hsrd_default_settings() );
	$settings['theme']       = ( 'dark' === $settings['theme'] ) ? 'dark' : 'light';
	$settings['attribution'] = empty( $settings['attribution'] ) ? 0 : 1;
	return $settings;
}

/**
 * Draw schedule, stored locally in the plugin. No remote requests are made.
 * Times are Dominican Republic local time (UTC-4).
 *
 * @return array
 */
function hsrd_get_schedule() {
	$schedule = array(
		'loteria-nacional' => array(
			'name'  => __( 'Lotería Nacional', 'horarios-sorteos-rd' ),
			'draws' => array(
				array( __( 'Gana Más y Juega Más Pega Más', 'horarios-sorteos-rd' ), __( 'Todos los días', 'horarios-sorteos-rd' ), '2:30 p. m.' ),
				array( __( 'Quiniela de la noche', 'horarios-sorteos-rd' ), __( 'Lunes a sábado', 'horarios-sorteos-rd' ), '9:00 p. m.' ),
				array( __( 'Quiniela de la noche', 'horarios-sorteos-rd' ), __( 'Domingo', 'horarios-sorteos-rd' ), '6:00 p. m.' ),
			),
		),
		'leidsa'           => array(
			'name'  => __( 'Leidsa', 'horarios-sorteos-rd' ),
			'draws' => array(
				array( __( 'Quiniela Palé, Loto Pool y Super Kino TV', 'horarios-sorteos-rd' ), __( 'Lunes a sábado', 'horarios-sorteos-rd' ), '8:55 p. m.' ),
				array( __( 'Quiniela Palé, Loto Pool y Super Kino TV', 'horarios-sorteos-rd' ), __( 'Domingo', 'horarios-sorteos-rd' ), '3:55 p. m.' ),
				array( __( 'Loto Más', 'horarios-sorteos-rd' ), __( 'Miércoles y sábado', 'horarios-sorteos-rd' ), '8:55 p. m.' ),
			),
		),
		'loteka'           => array(
			'name'  => __( 'Loteka', 'horarios-sorteos-rd' ),
			'draws' => array(
				array( __( 'Quiniela Loteka Día', 'horarios-sorteos-rd' ), __( 'Todos los días', 'horarios-sorteos-rd' ), '1:30 p. m.' ),
				array( __( 'Quiniela Mega Decenas, Mega Chances y Toca 3', 'horarios-sorteos-rd' ), __( 'Todos los días', 'horarios-sorteos-rd' ), '7:55 p. m.' ),
				array( __( 'MegaLotto', 'horarios-sorteos-rd' ), __( 'Lunes y jueves', 'horarios-sorteos-rd' ), '7:55 p. m.' ),
			),
		),
		'loto-real'        => array(
			'name'  => __( 'Lotería Real', 'horarios-sorteos-rd' ),
			'draws' => array(
				array( __( 'Quiniela, Loto Pool y Nueva Yol Real', 'horarios-sorteos-rd' ), __( 'Todos los días', 'horarios-sorteos-rd' ), '12:55 p. m.' ),
				array( __( 'Lotería Real Noche y Loto Pool Noche', 'horarios-sorteos-rd' ), __( 'Todos los días', 'horarios-sorteos-rd' ), '8:00 p. m.' ),
				array( __( 'Loto', 'horarios-sorteos-rd' ), __( 'Martes y viernes', 'horarios-sorteos-rd' ), '8:00 p. m.' ),
			),
		),
		'la-primera'       => array(
			'name'  => __( 'La Primera', 'horarios-sorteos-rd' ),
			'draws' => array(
				array( __( 'Quiniela Medio Día y El Quinielón Día', 'horarios-sorteos-rd' ), __( 'Todos los días', 'horarios-sorteos-rd' ), '12:00 p. m.' ),
				array( __( 'Quiniela Noche, El Quinielón Noche y Loto 5', 'horarios-sorteos-rd' ), __( 'Todos los días', 'horarios-sorteos-rd' ), '7:00 p. m.' ),
			),
		),
		'lotedom'          => array(
			'name'  => __( 'LoteDom', 'horarios-sorteos-rd' ),
			'draws' => array(
				array( __( 'Quiniela, El Quemaito Mayor y Agarra 4', 'horarios-sorteos-rd' ), __( 'Todos los días', 'horarios-sorteos-rd' ), '12:00 p. m.' ),
				array( __( 'Quiniela Noche y Agarra 4 Noche', 'horarios-sorteos-rd' ), __( 'Todos los días', 'horarios-sorteos-rd' ), '10:00 p. m.' ),
			),
		),
	);

	/**
	 * Filters the schedule so a site can correct or extend it without editing the plugin.
	 *
	 * @param array $schedule Lotteries keyed by slug, each with 'name' and 'draws'.
	 */
	$filtered = apply_filters( 'hsrd_schedule', $schedule );
	return is_array( $filtered ) ? $filtered : $schedule;
}

/**
 * Registers the (file-less) style handle and attaches the table CSS inline.
 */
function hsrd_register_assets() {
	wp_register_style( 'hsrd-horarios', false, array(), HSRD_VERSION );
	$css = '.hsrd-wrap{margin:1.5em 0;overflow-x:auto;-webkit-overflow-scrolling:touch}'
		. '.hsrd-table{width:100%;border-collapse:collapse;font-size:.95em;line-height:1.4}'
		. '.hsrd-table caption{caption-side:top;text-align:left;font-weight:700;padding:0 0 .5em}'
		. '.hsrd-table th,.hsrd-table td{padding:.55em .7em;text-align:left;vertical-align:top;border:1px solid #d7dde5}'
		. '.hsrd-table thead th{background:#eef2f7;color:#16263a}'
		. '.hsrd-table tbody th{font-weight:700;white-space:nowrap}'
		. '.hsrd-table td.hsrd-hora{white-space:nowrap;font-variant-numeric:tabular-nums}'
		. '.hsrd-light{background:#fff;color:#16263a}'
		. '.hsrd-dark{background:#15202b;color:#e7edf3}'
		. '.hsrd-dark th,.hsrd-dark td{border-color:#2f3e4e}'
		. '.hsrd-dark thead th{background:#0f1820;color:#e7edf3}'
		. '.hsrd-nota{margin:.5em 0 0;font-size:.82em;opacity:.8}'
		. '.hsrd-dark-nota{color:inherit}';
	wp_add_inline_style( 'hsrd-horarios', $css );
}
add_action( 'wp_enqueue_scripts', 'hsrd_register_assets' );

/**
 * Shortcode [horarios_loterias_rd]. Optional attribute: loteria="leidsa" (slug) to show one lottery.
 *
 * @param array|string $atts Shortcode attributes.
 * @return string
 */
function hsrd_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'loteria' => '',
			'tema'    => '',
		),
		$atts,
		'horarios_loterias_rd'
	);

	$settings = hsrd_get_settings();
	$theme    = $settings['theme'];
	$tema     = sanitize_key( $atts['tema'] );
	if ( 'oscuro' === $tema || 'dark' === $tema ) {
		$theme = 'dark';
	} elseif ( 'claro' === $tema || 'light' === $tema ) {
		$theme = 'light';
	}

	$schedule = hsrd_get_schedule();
	$only     = sanitize_title( $atts['loteria'] );
	if ( '' !== $only && isset( $schedule[ $only ] ) ) {
		$schedule = array( $only => $schedule[ $only ] );
	}

	if ( ! wp_style_is( 'hsrd-horarios', 'registered' ) ) {
		hsrd_register_assets();
	}
	wp_enqueue_style( 'hsrd-horarios' );

	$out  = '<div class="hsrd-wrap">';
	$out .= '<table class="' . esc_attr( 'hsrd-table hsrd-' . $theme ) . '">';
	$out .= '<caption>' . esc_html__( 'Horarios de los sorteos de loterías dominicanas', 'horarios-sorteos-rd' ) . '</caption>';
	$out .= '<thead><tr>';
	$out .= '<th scope="col">' . esc_html__( 'Lotería', 'horarios-sorteos-rd' ) . '</th>';
	$out .= '<th scope="col">' . esc_html__( 'Sorteo', 'horarios-sorteos-rd' ) . '</th>';
	$out .= '<th scope="col">' . esc_html__( 'Días', 'horarios-sorteos-rd' ) . '</th>';
	$out .= '<th scope="col">' . esc_html__( 'Hora (RD)', 'horarios-sorteos-rd' ) . '</th>';
	$out .= '</tr></thead><tbody>';

	foreach ( $schedule as $lottery ) {
		if ( empty( $lottery['draws'] ) || ! is_array( $lottery['draws'] ) ) {
			continue;
		}
		$name  = isset( $lottery['name'] ) ? (string) $lottery['name'] : '';
		$count = count( $lottery['draws'] );
		$first = true;
		foreach ( $lottery['draws'] as $draw ) {
			$draw = array_pad( array_values( (array) $draw ), 3, '' );
			$out .= '<tr>';
			if ( $first ) {
				$out  .= '<th scope="rowgroup" rowspan="' . esc_attr( (string) $count ) . '">' . esc_html( $name ) . '</th>';
				$first = false;
			}
			$out .= '<td>' . esc_html( (string) $draw[0] ) . '</td>';
			$out .= '<td>' . esc_html( (string) $draw[1] ) . '</td>';
			$out .= '<td class="hsrd-hora">' . esc_html( (string) $draw[2] ) . '</td>';
			$out .= '</tr>';
		}
	}

	$out .= '</tbody></table>';
	$out .= '<p class="hsrd-nota">' . esc_html__( 'Hora de República Dominicana. Horarios de referencia: pueden cambiar en feriados y sorteos especiales.', 'horarios-sorteos-rd' );

	if ( $settings['attribution'] ) {
		$out .= ' ' . sprintf(
			/* translators: %s: link to the data source website. */
			esc_html__( 'Datos informativos por %s.', 'horarios-sorteos-rd' ),
			'<a href="' . esc_url( 'https://loteriasdominiicanas.com/' ) . '" target="_blank" rel="noopener">' . esc_html( 'LoteriasDominiicanas.com' ) . '</a>'
		);
	}

	$out .= '</p></div>';

	return wp_kses_post( $out );
}
add_shortcode( 'horarios_loterias_rd', 'hsrd_shortcode' );

/**
 * Adds Settings > Horarios Loterias.
 */
function hsrd_admin_menu() {
	add_options_page(
		__( 'Horarios de Sorteos y Loterias RD', 'horarios-sorteos-rd' ),
		__( 'Horarios Loterias', 'horarios-sorteos-rd' ),
		'manage_options',
		'hsrd-settings',
		'hsrd_render_settings_page'
	);
}
add_action( 'admin_menu', 'hsrd_admin_menu' );

/**
 * Handles the settings form: capability check, nonce verification, sanitization.
 */
function hsrd_handle_settings_save() {
	if ( ! isset( $_POST['hsrd_save'] ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	check_admin_referer( 'hsrd_save_settings', 'hsrd_nonce' );

	$theme = isset( $_POST['hsrd_theme'] ) ? sanitize_text_field( wp_unslash( $_POST['hsrd_theme'] ) ) : 'light';
	$theme = ( 'dark' === $theme ) ? 'dark' : 'light';

	$attribution = isset( $_POST['hsrd_attribution'] ) ? absint( wp_unslash( $_POST['hsrd_attribution'] ) ) : 0;
	$attribution = $attribution ? 1 : 0;

	update_option(
		HSRD_OPTION,
		array(
			'theme'       => $theme,
			'attribution' => $attribution,
		)
	);

	wp_safe_redirect(
		add_query_arg(
			array(
				'page'         => 'hsrd-settings',
				'hsrd-updated' => '1',
			),
			admin_url( 'options-general.php' )
		)
	);
	exit;
}
add_action( 'admin_init', 'hsrd_handle_settings_save' );

/**
 * Renders the settings page.
 */
function hsrd_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$settings = hsrd_get_settings();
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only flag used to show a notice after the redirect.
	$updated = isset( $_GET['hsrd-updated'] ) ? sanitize_text_field( wp_unslash( $_GET['hsrd-updated'] ) ) : '';
	?>
	<div class="wrap">
		<h1><?php echo esc_html__( 'Horarios de Sorteos y Loterias RD', 'horarios-sorteos-rd' ); ?></h1>
		<?php if ( '1' === $updated ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html__( 'Ajustes guardados.', 'horarios-sorteos-rd' ); ?></p></div>
		<?php endif; ?>
		<p>
			<?php echo esc_html__( 'Inserta la tabla en cualquier entrada o página con este shortcode:', 'horarios-sorteos-rd' ); ?>
			<code>[horarios_loterias_rd]</code>
		</p>
		<p>
			<?php echo esc_html__( 'Para mostrar una sola lotería:', 'horarios-sorteos-rd' ); ?>
			<code>[horarios_loterias_rd loteria="leidsa"]</code>
		</p>
		<form method="post" action="<?php echo esc_url( admin_url( 'options-general.php?page=hsrd-settings' ) ); ?>">
			<?php wp_nonce_field( 'hsrd_save_settings', 'hsrd_nonce' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="hsrd_theme"><?php echo esc_html__( 'Tema de la tabla', 'horarios-sorteos-rd' ); ?></label></th>
					<td>
						<select name="hsrd_theme" id="hsrd_theme">
							<option value="light" <?php selected( $settings['theme'], 'light' ); ?>><?php echo esc_html__( 'Claro', 'horarios-sorteos-rd' ); ?></option>
							<option value="dark" <?php selected( $settings['theme'], 'dark' ); ?>><?php echo esc_html__( 'Oscuro', 'horarios-sorteos-rd' ); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php echo esc_html__( 'Enlace de atribución', 'horarios-sorteos-rd' ); ?></th>
					<td>
						<label for="hsrd_attribution">
							<input type="checkbox" name="hsrd_attribution" id="hsrd_attribution" value="1" <?php checked( $settings['attribution'], 1 ); ?>>
							<?php echo esc_html__( 'Mostrar bajo la tabla «Datos informativos por LoteriasDominiicanas.com».', 'horarios-sorteos-rd' ); ?>
						</label>
						<p class="description"><?php echo esc_html__( 'Opcional y desactivado por defecto. El plugin no añade ningún enlace si no marcas esta casilla.', 'horarios-sorteos-rd' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button( __( 'Guardar cambios', 'horarios-sorteos-rd' ), 'primary', 'hsrd_save' ); ?>
		</form>
		<p class="description"><?php echo esc_html__( 'Este plugin solo muestra horarios informativos. No vende jugadas, no acepta apuestas y no se conecta a servicios externos.', 'horarios-sorteos-rd' ); ?></p>
	</div>
	<?php
}

/**
 * Adds a "Settings" link on the Plugins screen.
 *
 * @param array $links Existing action links.
 * @return array
 */
function hsrd_action_links( $links ) {
	$url = admin_url( 'options-general.php?page=hsrd-settings' );
	array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Ajustes', 'horarios-sorteos-rd' ) . '</a>' );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'hsrd_action_links' );
