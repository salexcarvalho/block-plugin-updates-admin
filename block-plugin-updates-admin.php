<?php
/*
Plugin Name: Bloqueador de Atualizações de Plugins com Interface
Description: Permite bloquear atualizações de plugins escolhidos através de uma interface administrativa.
Version: 1.0
Author: Sergio Alexandre de Carvalho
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
        'Bloquear Atualizações de Plugins',
        'Bloquear Atualizações',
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
    register_setting( 'bap_options', 'bap_blocked_plugins' );
}
add_action( 'admin_init', 'bap_settings_init' );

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
    $blocked    = get_option( 'bap_blocked_plugins', array() );
    ?>
    <div class="wrap">
        <h1>Bloquear Atualizações de Plugins</h1>
        <form method="post" action="options.php">
            <?php settings_fields( 'bap_options' ); ?>
            <table class="widefat fixed striped">
                <thead>
                    <tr>
                        <th scope="col">Plugin</th>
                        <th scope="col">Bloquear Atualizações?</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $all_plugins as $plugin_file => $plugin_data ) :
                        $checked = in_array( $plugin_file, $blocked ) ? 'checked="checked"' : '';
                    ?>
                    <tr>
                        <td><?php echo esc_html( $plugin_data['Name'] ); ?></td>
                        <td>
                            <input type="checkbox" name="bap_blocked_plugins[]" value="<?php echo esc_attr( $plugin_file ); ?>" <?php echo $checked; ?>>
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

    $blocked_plugins = get_option( 'bap_blocked_plugins', array() );
    foreach ( $blocked_plugins as $plugin ) {
        if ( isset( $value->response[ $plugin ] ) ) {
            unset( $value->response[ $plugin ] );
        }
    }
    return $value;
}
add_filter( 'site_transient_update_plugins', 'bap_block_plugin_updates' );
