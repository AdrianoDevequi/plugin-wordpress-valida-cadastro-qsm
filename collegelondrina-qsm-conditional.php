<?php
/**
 * Plugin Name: College Londrina QSM Conditional Display
 * Description: Oculta as perguntas do Quiz and Survey Master até que o usuário preencha os dados de contato.
 * Version: 1.0
 * Author: Antigravity
 */

if (!defined('ABSPATH')) {
    exit;
}

class CL_QSM_Conditional {

    private $option_name = 'cl_qsm_target_urls';

    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
    }

    public function add_admin_menu() {
        add_submenu_page(
            'options-general.php',
            'QSM Conditional Display',
            'QSM Conditional',
            'manage_options',
            'cl-qsm-conditional',
            array($this, 'settings_page_html')
        );
    }

    public function register_settings() {
        register_setting('cl_qsm_conditional_group', $this->option_name);
    }

    public function settings_page_html() {
        ?>
        <div class="wrap">
            <h1>Configurações do QSM Conditional Display</h1>
            <form method="post" action="options.php">
                <?php settings_fields('cl_qsm_conditional_group'); ?>
                <table class="form-table">
                    <tr valign="top">
                        <th scope="row">URLs Alvo (uma por linha)</th>
                        <td>
                            <textarea name="<?php echo esc_attr($this->option_name); ?>" rows="10" cols="50" class="large-text code"><?php echo esc_textarea(get_option($this->option_name)); ?></textarea>
                            <p class="description">Insira as URLs exatas onde o script deve ser carregado. Ex: https://collegelondrina.com.br/teste-online-portugues/</p>
                        </td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }

    public function enqueue_assets() {
        $target_urls_raw = get_option($this->option_name);
        if (empty($target_urls_raw)) {
            return;
        }

        $target_urls = array_map('trim', explode("\n", $target_urls_raw));
        $current_url = $this->get_current_url();

        // Check if current URL matches any target URL logic (ignoring query strings if strict match fails)
        $match = false;
        foreach ($target_urls as $url) {
            if (empty($url)) continue;
            if (strpos($current_url, $url) !== false) {
                $match = true;
                break;
            }
        }

        if ($match) {
            wp_enqueue_style(
                'cl-qsm-style',
                plugin_dir_url(__FILE__) . 'assets/style.css',
                array(),
                '1.0'
            );

            wp_enqueue_script(
                'cl-qsm-script',
                plugin_dir_url(__FILE__) . 'assets/script.js',
                array('jquery'), // Dependent on jQuery if useful, but we use Vanilla JS mainly
                '1.0',
                true
            );
        }
    }

    private function get_current_url() {
        global $wp;
        return home_url(add_query_arg(array(), $wp->request)) . '/';
    }
}

new CL_QSM_Conditional();
