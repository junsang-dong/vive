/**
 * JAY-WP-TRVW-BTC Plugin JavaScript
 * TradingView Widget Handler
 */

(function($) {
    'use strict';

    // 플러그인 네임스페이스
    window.JAY_WP_TRVW_BTC = window.JAY_WP_TRVW_BTC || {};

    /**
     * TradingView 위젯 클래스
     */
    JAY_WP_TRVW_BTC.Widget = function(options) {
        this.options = $.extend({
            container_id: 'tradingview_widget',
            width: '100%',
            height: 400,
            symbol: 'BINANCE:BTCUSDT',
            interval: 'D',
            timezone: 'Asia/Seoul',
            theme: 'light',
            style: '1',
            locale: 'kr',
            toolbar_bg: '#f1f3f6',
            enable_publishing: false,
            allow_symbol_change: true,
            show_popup_button: true,
            popup_width: '1000',
            popup_height: '650',
            hide_top_toolbar: false,
            hide_legend: false,
            save_image: true,
            studies: ['BB@tv-basicstudies', 'RSI@tv-basicstudies', 'MACD@tv-basicstudies']
        }, options);

        this.init();
    };

    JAY_WP_TRVW_BTC.Widget.prototype = {
        /**
         * 위젯 초기화
         */
        init: function() {
            this.container = $('#' + this.options.container_id);
            if (this.container.length === 0) {
                console.error('TradingView container not found: ' + this.options.container_id);
                return;
            }

            this.loadWidget();
            this.bindEvents();
        },

        /**
         * TradingView 위젯 로드
         */
        loadWidget: function() {
            var self = this;
            var container = this.container;

            // 로딩 상태 추가
            container.addClass('loading');

            // TradingView 스크립트 동적 로드
            var script = document.createElement('script');
            script.src = 'https://s3.tradingview.com/external-embedding/embed-widget-advanced-chart.js';
            script.async = true;
            
            // 위젯 설정
            var widgetConfig = {
                width: this.options.width,
                height: parseInt(this.options.height),
                symbol: this.options.symbol,
                interval: this.options.interval,
                timezone: this.options.timezone,
                theme: this.options.theme,
                style: this.options.style,
                locale: this.options.locale,
                toolbar_bg: this.options.toolbar_bg,
                enable_publishing: this.options.enable_publishing,
                allow_symbol_change: this.options.allow_symbol_change,
                container_id: this.options.container_id,
                show_popup_button: this.options.show_popup_button,
                popup_width: this.options.popup_width,
                popup_height: this.options.popup_height,
                hide_top_toolbar: this.options.hide_top_toolbar,
                hide_legend: this.options.hide_legend,
                save_image: this.options.save_image,
                studies: this.options.studies
            };

            script.innerHTML = JSON.stringify(widgetConfig);

            // 스크립트 로드 완료 이벤트
            script.onload = function() {
                container.removeClass('loading');
                self.onWidgetLoaded();
            };

            // 에러 처리
            script.onerror = function() {
                container.removeClass('loading');
                self.onWidgetError();
            };

            // DOM에 스크립트 추가
            container[0].appendChild(script);
        },

        /**
         * 위젯 로드 완료 콜백
         */
        onWidgetLoaded: function() {
            console.log('TradingView widget loaded successfully');
            this.container.trigger('tradingview:loaded');
        },

        /**
         * 위젯 로드 에러 콜백
         */
        onWidgetError: function() {
            console.error('Failed to load TradingView widget');
            this.showError('TradingView 차트를 로드할 수 없습니다. 네트워크 연결을 확인해주세요.');
            this.container.trigger('tradingview:error');
        },

        /**
         * 에러 메시지 표시
         */
        showError: function(message) {
            var errorHtml = '<div class="jay-wp-trvw-btc-error' + 
                           (this.options.theme === 'dark' ? ' dark-theme' : '') + '">' +
                           '<p>' + message + '</p>' +
                           '</div>';
            this.container.html(errorHtml);
        },

        /**
         * 이벤트 바인딩
         */
        bindEvents: function() {
            var self = this;

            // 반응형 처리
            $(window).on('resize', function() {
                self.handleResize();
            });

            // 테마 변경 감지
            $(document).on('tradingview:theme-change', function(e, theme) {
                self.changeTheme(theme);
            });
        },

        /**
         * 반응형 처리
         */
        handleResize: function() {
            // 모바일 환경에서 차트 높이 조정
            if ($(window).width() < 768) {
                var mobileHeight = Math.min(300, parseInt(this.options.height));
                this.container.find('iframe').css('height', mobileHeight + 'px');
            }
        },

        /**
         * 테마 변경
         */
        changeTheme: function(theme) {
            if (theme !== this.options.theme) {
                this.options.theme = theme;
                this.loadWidget(); // 위젯 재로드
            }
        },

        /**
         * 심볼 변경
         */
        changeSymbol: function(symbol) {
            if (symbol !== this.options.symbol) {
                this.options.symbol = symbol;
                this.loadWidget(); // 위젯 재로드
            }
        },

        /**
         * 위젯 제거
         */
        destroy: function() {
            this.container.empty().removeClass('loading');
            $(window).off('resize');
        }
    };

    /**
     * jQuery 플러그인으로 등록
     */
    $.fn.jayTradingViewWidget = function(options) {
        return this.each(function() {
            var $this = $(this);
            var widget = $this.data('jay-tradingview-widget');

            if (!widget) {
                widget = new JAY_WP_TRVW_BTC.Widget($.extend({
                    container_id: this.id
                }, options));
                $this.data('jay-tradingview-widget', widget);
            }
        });
    };

    /**
     * 문서 준비 완료 시 초기화
     */
    $(document).ready(function() {
        // 모든 TradingView 위젯 컨테이너 자동 초기화
        $('.tradingview-widget-container').each(function() {
            var $container = $(this);
            var containerId = $container.attr('id');
            
            if (containerId && containerId.startsWith('tradingview_')) {
                // 데이터 속성에서 설정 읽기
                var options = {
                    container_id: containerId,
                    width: $container.data('width') || '100%',
                    height: $container.data('height') || 400,
                    symbol: $container.data('symbol') || 'BINANCE:BTCUSDT',
                    theme: $container.data('theme') || 'light',
                    interval: $container.data('interval') || 'D'
                };

                $container.jayTradingViewWidget(options);
            }
        });

        // 관리자 페이지 기능
        if ($('.jay-wp-trvw-btc-admin').length > 0) {
            JAY_WP_TRVW_BTC.initAdmin();
        }
    });

    /**
     * 관리자 페이지 초기화
     */
    JAY_WP_TRVW_BTC.initAdmin = function() {
        // 미리보기 기능
        $('#jay-wp-trvw-btc-preview-btn').on('click', function(e) {
            e.preventDefault();
            JAY_WP_TRVW_BTC.showPreview();
        });

        // 설정 변경 시 미리보기 업데이트
        $('input[name^="jay_wp_trvw_btc_options"], select[name^="jay_wp_trvw_btc_options"]').on('change', function() {
            JAY_WP_TRVW_BTC.updatePreview();
        });
    };

    /**
     * 미리보기 표시
     */
    JAY_WP_TRVW_BTC.showPreview = function() {
        var symbol = $('input[name="jay_wp_trvw_btc_options[default_symbol]"]').val() || 'BINANCE:BTCUSDT';
        var theme = $('select[name="jay_wp_trvw_btc_options[default_theme]"]').val() || 'light';
        
        var shortcode = '[WP-TRVW-BTC symbol="' + symbol + '" theme="' + theme + '"]';
        
        if ($('#jay-wp-trvw-btc-preview').length === 0) {
            $('.wrap').append('<div id="jay-wp-trvw-btc-preview" class="jay-wp-trvw-btc-preview"></div>');
        }
        
        $('#jay-wp-trvw-btc-preview').html('<strong>생성된 숏코드:</strong><br>' + shortcode);
    };

    /**
     * 미리보기 업데이트
     */
    JAY_WP_TRVW_BTC.updatePreview = function() {
        if ($('#jay-wp-trvw-btc-preview').length > 0) {
            JAY_WP_TRVW_BTC.showPreview();
        }
    };

})(jQuery);