<?php
/**
 * Plugin Name: JAY-WP-TRVW-BTC
 * Plugin URI: https://github.com/yourname/jay-wp-trvw-btc
 * Description: TradingView 비트코인 시세, 거래량, 지표 화면을 워드프레스 포스트에 삽입할 수 있는 WP-TRVW-BTC 숏코드를 제공합니다.
 * Version: 1.0.0
 * Author: JAY
 * Author URI: https://yourwebsite.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: jay-wp-trvw-btc
 * Domain Path: /languages
 */

// 직접 접근 방지
if (!defined('ABSPATH')) {
    exit;
}

// 플러그인 상수 정의
define('JAY_WP_TRVW_BTC_VERSION', '1.0.0');
define('JAY_WP_TRVW_BTC_PLUGIN_URL', plugin_dir_url(__FILE__));
define('JAY_WP_TRVW_BTC_PLUGIN_PATH', plugin_dir_path(__FILE__));

/**
 * 메인 플러그인 클래스
 */
class JAY_WP_TRVW_BTC {
    
    /**
     * 생성자
     */
    public function __construct() {
        add_action('init', array($this, 'init'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'admin_init'));
        
        // 플러그인 활성화/비활성화 훅
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
    }
    
    /**
     * 플러그인 초기화
     */
    public function init() {
        // 숏코드 등록
        add_shortcode('WP-TRVW-BTC', array($this, 'tradingview_shortcode'));
        
        // 텍스트 도메인 로드
        load_plugin_textdomain('jay-wp-trvw-btc', false, dirname(plugin_basename(__FILE__)) . '/languages/');
    }
    
    /**
     * 스크립트 및 스타일 큐에 추가
     */
    public function enqueue_scripts() {
        wp_enqueue_script('jay-wp-trvw-btc-js', JAY_WP_TRVW_BTC_PLUGIN_URL . 'assets/js/tradingview-widget.js', array('jquery'), JAY_WP_TRVW_BTC_VERSION, true);
        wp_enqueue_style('jay-wp-trvw-btc-css', JAY_WP_TRVW_BTC_PLUGIN_URL . 'assets/css/tradingview-widget.css', array(), JAY_WP_TRVW_BTC_VERSION);
    }
    
    /**
     * TradingView 숏코드 핸들러
     */
    public function tradingview_shortcode($atts) {
        // 기본 속성
        $default_atts = array(
            'width' => '100%',
            'height' => '400',
            'symbol' => 'BINANCE:BTCUSDT',
            'interval' => 'D',
            'timezone' => 'Asia/Seoul',
            'theme' => 'light',
            'style' => '1',
            'locale' => 'kr',
            'toolbar_bg' => '#f1f3f6',
            'enable_publishing' => 'false',
            'allow_symbol_change' => 'true',
            'container_id' => 'tradingview_' . uniqid(),
            'show_popup_button' => 'true',
            'popup_width' => '1000',
            'popup_height' => '650',
            'hide_top_toolbar' => 'false',
            'hide_legend' => 'false',
            'save_image' => 'true',
            'studies' => 'BB@tv-basicstudies,RSI@tv-basicstudies,MACD@tv-basicstudies'
        );
        
        // 사용자 속성과 기본 속성 병합
        $atts = shortcode_atts($default_atts, $atts, 'WP-TRVW-BTC');
        
        // 고유한 컨테이너 ID 생성
        $container_id = 'tradingview_' . uniqid();
        
        // 위젯 설정 배열
        $widget_config = array(
            'width' => $atts['width'],
            'height' => intval($atts['height']),
            'symbol' => $atts['symbol'],
            'interval' => $atts['interval'],
            'timezone' => $atts['timezone'],
            'theme' => $atts['theme'],
            'style' => $atts['style'],
            'locale' => $atts['locale'],
            'toolbar_bg' => $atts['toolbar_bg'],
            'enable_publishing' => filter_var($atts['enable_publishing'], FILTER_VALIDATE_BOOLEAN),
            'allow_symbol_change' => filter_var($atts['allow_symbol_change'], FILTER_VALIDATE_BOOLEAN),
            'container_id' => $container_id,
            'show_popup_button' => filter_var($atts['show_popup_button'], FILTER_VALIDATE_BOOLEAN),
            'popup_width' => $atts['popup_width'],
            'popup_height' => $atts['popup_height'],
            'hide_top_toolbar' => filter_var($atts['hide_top_toolbar'], FILTER_VALIDATE_BOOLEAN),
            'hide_legend' => filter_var($atts['hide_legend'], FILTER_VALIDATE_BOOLEAN),
            'save_image' => filter_var($atts['save_image'], FILTER_VALIDATE_BOOLEAN),
            'studies' => explode(',', $atts['studies'])
        );
        
        // HTML 출력
        ob_start();
        ?>
        <div class="jay-wp-trvw-btc-container">
            <div id="<?php echo esc_attr($container_id); ?>" class="tradingview-widget-container">
                <div class="tradingview-widget-container__widget"></div>
            </div>
            <script type="text/javascript">
                (function() {
                    var script = document.createElement('script');
                    script.src = 'https://s3.tradingview.com/external-embedding/embed-widget-advanced-chart.js';
                    script.async = true;
                    script.innerHTML = JSON.stringify(<?php echo json_encode($widget_config); ?>);
                    document.getElementById('<?php echo esc_js($container_id); ?>').appendChild(script);
                })();
            </script>
        </div>
        <?php
        return ob_get_clean();
    }
    
    /**
     * 관리자 메뉴 추가
     */
    public function add_admin_menu() {
        add_options_page(
            'JAY-WP-TRVW-BTC 설정',
            'TradingView BTC',
            'manage_options',
            'jay-wp-trvw-btc',
            array($this, 'admin_page')
        );
    }
    
    /**
     * 관리자 설정 초기화
     */
    public function admin_init() {
        register_setting('jay_wp_trvw_btc_settings', 'jay_wp_trvw_btc_options');
        
        add_settings_section(
            'jay_wp_trvw_btc_general',
            '일반 설정',
            array($this, 'settings_section_callback'),
            'jay-wp-trvw-btc'
        );
        
        add_settings_field(
            'default_symbol',
            '기본 심볼',
            array($this, 'default_symbol_callback'),
            'jay-wp-trvw-btc',
            'jay_wp_trvw_btc_general'
        );
        
        add_settings_field(
            'default_theme',
            '기본 테마',
            array($this, 'default_theme_callback'),
            'jay-wp-trvw-btc',
            'jay_wp_trvw_btc_general'
        );
    }
    
    /**
     * 관리자 페이지
     */
    public function admin_page() {
        ?>
        <div class="wrap">
            <h1>JAY-WP-TRVW-BTC 설정</h1>
            <form method="post" action="options.php">
                <?php
                settings_fields('jay_wp_trvw_btc_settings');
                do_settings_sections('jay-wp-trvw-btc');
                submit_button();
                ?>
            </form>
            
            <div class="card">
                <h2>숏코드 사용법</h2>
                <p>다음 숏코드를 사용하여 TradingView 비트코인 차트를 포스트에 삽입할 수 있습니다:</p>
                <code>[WP-TRVW-BTC]</code>
                
                <h3>사용 가능한 속성:</h3>
                <ul>
                    <li><strong>width</strong>: 차트 너비 (기본값: 100%)</li>
                    <li><strong>height</strong>: 차트 높이 (기본값: 400)</li>
                    <li><strong>symbol</strong>: 거래 심볼 (기본값: BINANCE:BTCUSDT)</li>
                    <li><strong>interval</strong>: 시간 간격 (기본값: D)</li>
                    <li><strong>theme</strong>: 테마 (light/dark, 기본값: light)</li>
                    <li><strong>locale</strong>: 언어 (기본값: kr)</li>
                </ul>
                
                <h3>예시:</h3>
                <code>[WP-TRVW-BTC width="800" height="500" theme="dark" symbol="BINANCE:BTCUSDT"]</code>
            </div>
        </div>
        <?php
    }
    
    /**
     * 설정 섹션 콜백
     */
    public function settings_section_callback() {
        echo '<p>TradingView 위젯의 기본 설정을 구성하세요.</p>';
    }
    
    /**
     * 기본 심볼 필드 콜백
     */
    public function default_symbol_callback() {
        $options = get_option('jay_wp_trvw_btc_options');
        $value = isset($options['default_symbol']) ? $options['default_symbol'] : 'BINANCE:BTCUSDT';
        echo '<input type="text" name="jay_wp_trvw_btc_options[default_symbol]" value="' . esc_attr($value) . '" class="regular-text" />';
        echo '<p class="description">기본 거래 심볼을 설정하세요. (예: BINANCE:BTCUSDT)</p>';
    }
    
    /**
     * 기본 테마 필드 콜백
     */
    public function default_theme_callback() {
        $options = get_option('jay_wp_trvw_btc_options');
        $value = isset($options['default_theme']) ? $options['default_theme'] : 'light';
        ?>
        <select name="jay_wp_trvw_btc_options[default_theme]">
            <option value="light" <?php selected($value, 'light'); ?>>Light</option>
            <option value="dark" <?php selected($value, 'dark'); ?>>Dark</option>
        </select>
        <p class="description">기본 테마를 선택하세요.</p>
        <?php
    }
    
    /**
     * 플러그인 활성화
     */
    public function activate() {
        // 기본 옵션 설정
        $default_options = array(
            'default_symbol' => 'BINANCE:BTCUSDT',
            'default_theme' => 'light'
        );
        add_option('jay_wp_trvw_btc_options', $default_options);
    }
    
    /**
     * 플러그인 비활성화
     */
    public function deactivate() {
        // 필요시 정리 작업
    }
}

// 플러그인 인스턴스 생성
new JAY_WP_TRVW_BTC();