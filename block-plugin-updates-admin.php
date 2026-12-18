<?php
/**
 * Plugin Name:       Bloqueador de Atualizações de Plugins com Interface
 * Plugin URI:        https://github.com/salexcarvalho/Bloqueador-de-Atualiza-es-de-Plugins-com-Interface
 * Description:       Lets administrators block updates of selected plugins through an admin screen.
 * Version:           1.0
 * Requires at least: 5.0
 * Requires PHP:      7.2
 * Author:            Sergio Alexandre de Carvalho
 * Author URI:        https://github.com/salexcarvalho
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       block-plugin-updates-admin
 *
 * @package Block_Plugin_Updates_Admin
 */

// Evita acesso direto aos arquivos
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Registra a página de opções no menu "Configurações".
 */
function bap_add_admin_menu() {
    add_menu_page(
        __( 'Bloquear Atualizações de Plugins', 'block-plugin-updates-admin' ),
        __( 'Bloquear Atualizações', 'block-plugin-updates-admin' ),
        'manage_options',
        'block-plugin-updates',
        'bap_options_page',
        'dashicons-update',
        84
    );
}
add_action( 'admin_menu', 'bap_add_admin_menu' );

/**
 * Registra a opção para armazenar os plugins bloqueados.
 */
function bap_settings_init() {
    register_setting(
        'bap_options',
        'bap_blocked_plugins',
        array(
            'type'              => 'array',
            'sanitize_callback' => 'bap_sanitize_blocked_plugins',
            'default'           => array(),
        )
    );
}
add_action( 'admin_init', 'bap_settings_init' );

/**
 * Sanitiza a lista de plugins bloqueados, mantendo apenas plugins instalados.
 *
 * @param mixed $input Valor enviado pelo formulário.
 * @return array
 */
function bap_sanitize_blocked_plugins( $input ) {
    if ( ! is_array( $input ) ) {
        return array();
    }

    if ( ! function_exists( 'get_plugins' ) ) {
        require_once ABSPATH . 'wp-admin/includes/plugin.php';
    }
    $installed = array_keys( get_plugins() );
    $clean     = array();

    foreach ( $input as $plugin_file ) {
        $plugin_file = sanitize_text_field( $plugin_file );
        if ( in_array( $plugin_file, $installed, true ) ) {
            $clean[] = $plugin_file;
        }
    }

    return array_values( array_unique( $clean ) );
}

/**
 * Exibe a página de opções para escolha dos plugins a bloquear.
 */
function bap_options_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    // Necessário para listar os plugins
    if ( ! function_exists( 'get_plugins' ) ) {
        require_once ABSPATH . 'wp-admin/includes/plugin.php';
    }
    $all_plugins = get_plugins();
    $blocked    = (array) get_option( 'bap_blocked_plugins', array() );
    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'Bloquear Atualizações de Plugins', 'block-plugin-updates-admin' ); ?></h1>
        <form method="post" action="options.php">
            <?php settings_fields( 'bap_options' ); ?>
            <table class="widefat fixed striped">
                <thead>
                    <tr>
                        <th scope="col"><?php esc_html_e( 'Plugin', 'block-plugin-updates-admin' ); ?></th>
                        <th scope="col"><?php esc_html_e( 'Bloquear Atualizações?', 'block-plugin-updates-admin' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $all_plugins as $plugin_file => $plugin_data ) :
                    ?>
                    <tr>
                        <td><?php echo esc_html( $plugin_data['Name'] ); ?></td>
                        <td>
                            <input type="checkbox" name="bap_blocked_plugins[]" value="<?php echo esc_attr( $plugin_file ); ?>" <?php checked( in_array( $plugin_file, $blocked, true ) ); ?>>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

/**
 * Filtra as atualizações disponíveis para remover os plugins bloqueados.
 */
function bap_block_plugin_updates( $value ) {
    if ( ! is_object( $value ) || empty( $value->response ) ) {
        return $value;
    }

    $blocked_plugins = (array) get_option( 'bap_blocked_plugins', array() );
    foreach ( $blocked_plugins as $plugin ) {
        if ( isset( $value->response[ $plugin ] ) ) {
            unset( $value->response[ $plugin ] );
        }
    }
    return $value;
}
add_filter( 'site_transient_update_plugins', 'bap_block_plugin_updates' );
