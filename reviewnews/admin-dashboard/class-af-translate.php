<?php
if (!class_exists('AFtranslate')) {
  class AFtranslate
  {
    private $theme_name;

    private $current_user_name;
    private $theme_version;
    private $menu_name;
    private $page_name;
    private $page_slug;

    /**
     * Theme slug.
     *
     * @var string $theme_slug Theme slug.
     *
     * @since 1.0.0
     */
    private $theme_slug;
    private $config;
    const templatespare_old_version = '2.0.0';
    public function __construct()
    {
      $theme = wp_get_theme();
      $this->theme_name = $theme->get('Name');
      $this->theme_version = $theme->get('Version');
      $this->theme_slug = $theme->get_template();
      $this->menu_name = isset($this->config['menu_name']) ? $this->config['menu_name'] : $this->theme_name;
      $this->page_name = isset($this->config['page_name']) ? $this->config['page_name'] : $this->theme_name;
      $this->page_slug = $this->theme_slug;
      add_action('admin_menu', array($this, 'reviewnews_translate_admin_menu'));
      add_action('init', array($this, 'reviewnews_translate_dashboard_function'));
    }
    public function reviewnews_translate_admin_menu()
    {


      $badge_count = __('New', 'reviewnews'); // Dynamic count variable
      add_submenu_page(
        $this->page_slug,
        __('AI Translate', 'reviewnews'), // Page title.
        sprintf(
          __('AI Translate %s', 'reviewnews'),
          '<span class="update-plugins count-' . esc_attr($badge_count) . '"><span class="plugin-count">' . esc_html($badge_count) . '</span></span>'
        ),
        'manage_options', // Capability.
        'af-translate', // Menu slug.
        array($this, 'reviewnews_translate_dashboard_function'), // Callback function.
        5
      );
    }

    public function reviewnews_translate_dashboard_function()
    {

      $current_page = isset($_GET['page']) ? $_GET['page'] : 'af-translate';

      $reviewnews_translate_installed = reviewnews_get_plugin_file('af-translate');
      $reviewnews_translate_verison = '';

      if (!empty($reviewnews_translate_installed)) {
        $reviewnews_translate_info = get_plugin_data(WP_PLUGIN_DIR . '/' . $reviewnews_translate_installed);
        $reviewnews_translate_verison = $reviewnews_translate_info['Version'];
      }

      $reviewnews_translate_active = is_plugin_active('af-translate/af-translate.php');
      $install = [];
      $activate = [];
      if ($reviewnews_translate_installed == null) {
        $install = ['af-translate'];
      }

      if ($reviewnews_translate_active == false && $reviewnews_translate_installed != null) {
        $activate = ['af-translate'];
      }
      $plugin_update = 'false';
      if (!empty($reviewnews_translate_verison) && $reviewnews_translate_verison < self::templatespare_old_version) {
        $plugin_update = 'true';
      }

      if (($reviewnews_translate_installed && $reviewnews_translate_active) && $plugin_update == 'false') { ?>

        <div id="reviewnews-af-translate"></div>
      <?php
      } else {
        wp_enqueue_style('templatespare');
        $message = '';


        if (!empty($reviewnews_translate_verison) && $reviewnews_translate_active && $reviewnews_translate_verison < self::templatespare_old_version) {
          $class = admin_url('plugins.php');

          $message = __('The AF Translate plugin should be updated to the latest version', 'reviewnews');
        } else {

          $class = 'false';
          $message = __('Bulk AI translation, PO editor and POT generator and Language progress tracking!', 'reviewnews');
        }

      ?>
        <div id="templatespare-plugin-install-activate" data-class=<?php echo $class; ?> current-theme='af-translate' install=<?php echo json_encode($install); ?> activate=<?php echo json_encode($activate); ?> data-plugin-page="<?php echo esc_attr($current_page); ?>" message='<?php echo $message; ?>' ispro=''></div>
<?php
      }
    }
  }

  $aft_dashboard = new AFtranslate;
}
