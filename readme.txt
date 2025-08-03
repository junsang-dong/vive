=== JAY-WP-TRVW-BTC ===
Contributors: jay
Donate link: https://yourwebsite.com/donate
Tags: tradingview, bitcoin, cryptocurrency, chart, trading, btc, shortcode
Requires at least: 5.0
Tested up to: 6.4
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

TradingView 비트코인 시세, 거래량, 지표 화면을 워드프레스 포스트에 삽입할 수 있는 WP-TRVW-BTC 숏코드를 제공합니다.

== Description ==

JAY-WP-TRVW-BTC는 TradingView의 고급 차트 위젯을 워드프레스 사이트에 쉽게 삽입할 수 있게 해주는 플러그인입니다. 
비트코인과 다른 암호화폐의 실시간 시세, 거래량, 기술적 지표를 아름다운 차트로 표시할 수 있습니다.

= 주요 기능 =

* **간단한 숏코드**: `[WP-TRVW-BTC]` 숏코드로 쉽게 차트 삽입
* **다양한 커스터마이징**: 크기, 테마, 심볼, 시간 간격 등 설정 가능
* **반응형 디자인**: 모바일과 데스크톱에서 완벽하게 작동
* **라이트/다크 테마**: 사이트 디자인에 맞는 테마 선택
* **기술적 지표**: BB, RSI, MACD 등 다양한 지표 지원
* **관리자 설정 페이지**: 워드프레스 관리자에서 쉽게 설정 관리

= 지원하는 거래소 =

* Binance
* Coinbase Pro
* Kraken
* Bitfinex
* Huobi
* 기타 TradingView에서 지원하는 모든 거래소

= 사용법 =

1. 플러그인을 설치하고 활성화합니다.
2. 워드프레스 관리자 > 설정 > TradingView BTC에서 기본 설정을 구성합니다.
3. 포스트나 페이지에 `[WP-TRVW-BTC]` 숏코드를 삽입합니다.

= 숏코드 예시 =

`[WP-TRVW-BTC]` - 기본 설정으로 비트코인 차트 표시

`[WP-TRVW-BTC symbol="BINANCE:ETHUSDT" theme="dark"]` - 이더리움 다크 테마 차트

`[WP-TRVW-BTC width="800" height="500" interval="4H"]` - 커스텀 크기와 4시간 간격

= 숏코드 속성 =

* `width` - 차트 너비 (기본값: 100%)
* `height` - 차트 높이 (기본값: 400)
* `symbol` - 거래 심볼 (기본값: BINANCE:BTCUSDT)
* `interval` - 시간 간격 (1, 3, 5, 15, 30, 60, 120, 240, D, W, M)
* `theme` - 테마 (light 또는 dark)
* `timezone` - 시간대 (기본값: Asia/Seoul)
* `locale` - 언어 (기본값: kr)
* `allow_symbol_change` - 심볼 변경 허용 (true/false)
* `hide_top_toolbar` - 상단 툴바 숨기기 (true/false)
* `hide_legend` - 범례 숨기기 (true/false)
* `save_image` - 이미지 저장 허용 (true/false)
* `studies` - 기술적 지표 (쉼표로 구분)

== Installation ==

= 자동 설치 =

1. 워드프레스 관리자 > 플러그인 > 새로 추가로 이동합니다.
2. "JAY-WP-TRVW-BTC"를 검색합니다.
3. "지금 설치"를 클릭하고 활성화합니다.

= 수동 설치 =

1. 플러그인 파일을 다운로드합니다.
2. `/wp-content/plugins/jay-wp-trvw-btc/` 디렉토리에 업로드합니다.
3. 워드프레스 관리자에서 플러그인을 활성화합니다.

== Frequently Asked Questions ==

= 어떤 거래소를 지원하나요? =

TradingView에서 지원하는 모든 거래소를 지원합니다. 주요 거래소로는 Binance, Coinbase Pro, Kraken, Bitfinex, Huobi 등이 있습니다.

= 차트가 로드되지 않아요. =

1. 인터넷 연결을 확인하세요.
2. 사이트에서 외부 스크립트 로딩이 차단되지 않았는지 확인하세요.
3. 콘솔 에러가 있는지 확인하세요.

= 모바일에서도 잘 작동하나요? =

네, 반응형 디자인으로 모바일과 태블릿에서도 완벽하게 작동합니다.

= 여러 개의 차트를 한 페이지에 넣을 수 있나요? =

네, 한 페이지에 여러 개의 차트를 삽입할 수 있습니다. 각 차트는 독립적으로 작동합니다.

= 차트 데이터는 실시간인가요? =

네, TradingView에서 제공하는 실시간 데이터를 사용합니다.

== Screenshots ==

1. 기본 비트코인 차트 표시
2. 다크 테마 차트
3. 관리자 설정 페이지
4. 숏코드 사용 예시
5. 모바일 반응형 차트

== Changelog ==

= 1.0.0 =
* 초기 릴리스
* TradingView 고급 차트 위젯 통합
* WP-TRVW-BTC 숏코드 구현
* 관리자 설정 페이지 추가
* 반응형 디자인 지원
* 라이트/다크 테마 지원
* 다양한 기술적 지표 지원
* 한국어 지원

== Upgrade Notice ==

= 1.0.0 =
초기 릴리스입니다. TradingView 차트를 워드프레스에 쉽게 삽입할 수 있습니다.

== Support ==

플러그인 사용에 문제가 있으시면 다음 방법으로 지원을 받으실 수 있습니다:

* 워드프레스 플러그인 지원 포럼
* 이메일: support@yourwebsite.com
* 웹사이트: https://yourwebsite.com/support

== Privacy Policy ==

이 플러그인은 TradingView의 외부 서비스를 사용합니다:
* TradingView 차트 위젯: https://www.tradingview.com/
* 개인정보는 수집하지 않으며, 차트 데이터만 TradingView에서 로드됩니다.

== Credits ==

* TradingView - 차트 위젯 제공
* WordPress - 훌륭한 CMS 플랫폼