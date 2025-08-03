# JAY-WP-TRVW-BTC 설치 가이드

## 시스템 요구사항

- WordPress 5.0 이상
- PHP 7.4 이상
- 활성화된 JavaScript (프론트엔드)

## 설치 방법

### 방법 1: WordPress 관리자를 통한 설치

1. WordPress 관리자 패널에 로그인합니다.
2. **플러그인 > 새로 추가**로 이동합니다.
3. 검색창에 "JAY-WP-TRVW-BTC"를 입력합니다.
4. **지금 설치** 버튼을 클릭합니다.
5. 설치가 완료되면 **활성화** 버튼을 클릭합니다.

### 방법 2: 수동 설치

1. 플러그인 파일을 다운로드합니다.
2. FTP 클라이언트나 파일 매니저를 사용하여 `/wp-content/plugins/` 디렉토리에 업로드합니다.
3. WordPress 관리자에서 **플러그인** 페이지로 이동합니다.
4. JAY-WP-TRVW-BTC 플러그인을 찾아 **활성화**를 클릭합니다.

### 방법 3: GitHub에서 설치

```bash
cd /path/to/wordpress/wp-content/plugins/
git clone https://github.com/yourname/jay-wp-trvw-btc.git
```

## 초기 설정

### 1. 기본 설정

1. WordPress 관리자에서 **설정 > TradingView BTC**로 이동합니다.
2. 다음 설정을 구성합니다:
   - **기본 심볼**: 기본적으로 표시할 거래 심볼 (예: BINANCE:BTCUSDT)
   - **기본 테마**: Light 또는 Dark 테마 선택
3. **변경사항 저장**을 클릭합니다.

### 2. 첫 번째 차트 삽입

1. 새 포스트나 페이지를 생성합니다.
2. 다음 숏코드를 삽입합니다:
   ```
   [WP-TRVW-BTC]
   ```
3. 포스트를 저장하고 미리보기로 차트가 정상적으로 표시되는지 확인합니다.

## 설정 옵션

### 숏코드 속성

| 속성 | 설명 | 기본값 | 예시 |
|------|------|--------|------|
| `width` | 차트 너비 | 100% | `width="800"` |
| `height` | 차트 높이 | 400 | `height="500"` |
| `symbol` | 거래 심볼 | BINANCE:BTCUSDT | `symbol="BINANCE:ETHUSDT"` |
| `interval` | 시간 간격 | D | `interval="4H"` |
| `theme` | 테마 | light | `theme="dark"` |
| `timezone` | 시간대 | Asia/Seoul | `timezone="UTC"` |
| `locale` | 언어 | kr | `locale="en"` |

### 고급 설정

| 속성 | 설명 | 기본값 |
|------|------|--------|
| `allow_symbol_change` | 심볼 변경 허용 | true |
| `hide_top_toolbar` | 상단 툴바 숨기기 | false |
| `hide_legend` | 범례 숨기기 | false |
| `save_image` | 이미지 저장 허용 | true |
| `studies` | 기술적 지표 | BB@tv-basicstudies,RSI@tv-basicstudies,MACD@tv-basicstudies |

## 사용 예시

### 기본 비트코인 차트
```
[WP-TRVW-BTC]
```

### 이더리움 다크 테마 차트
```
[WP-TRVW-BTC symbol="BINANCE:ETHUSDT" theme="dark"]
```

### 커스텀 크기 4시간 차트
```
[WP-TRVW-BTC width="800" height="500" interval="4H"]
```

### 도구 모음 숨김 차트
```
[WP-TRVW-BTC hide_top_toolbar="true" hide_legend="true"]
```

## 문제 해결

### 차트가 표시되지 않는 경우

1. **JavaScript 확인**: 브라우저의 개발자 도구에서 JavaScript 에러가 있는지 확인합니다.
2. **외부 스크립트 차단**: 보안 플러그인이나 방화벽에서 TradingView 스크립트를 차단하지 않는지 확인합니다.
3. **테마 호환성**: 현재 사용 중인 테마와의 호환성을 확인합니다.

### 성능 최적화

1. **캐싱**: 캐싱 플러그인을 사용하는 경우 JavaScript 파일이 제외되었는지 확인합니다.
2. **CDN**: CDN을 사용하는 경우 외부 스크립트 로딩이 허용되었는지 확인합니다.

### 지원되는 심볼 형식

- `EXCHANGE:SYMBOL` (예: BINANCE:BTCUSDT)
- 주요 거래소: BINANCE, COINBASE, KRAKEN, BITFINEX, HUOBI

### 지원되는 시간 간격

- 분: 1, 3, 5, 15, 30
- 시간: 1H, 2H, 4H, 6H, 8H, 12H
- 일/주/월: D, W, M

## 업데이트

플러그인 업데이트는 WordPress 관리자의 플러그인 페이지에서 자동으로 알림을 받을 수 있습니다.

### 수동 업데이트

1. 기존 플러그인 폴더를 백업합니다.
2. 새 버전을 다운로드하여 교체합니다.
3. WordPress 관리자에서 플러그인을 다시 활성화합니다.

## 제거

플러그인을 완전히 제거하려면:

1. WordPress 관리자에서 플러그인을 비활성화합니다.
2. **삭제**를 클릭하여 플러그인 파일을 제거합니다.
3. 필요한 경우 데이터베이스에서 관련 옵션을 수동으로 제거합니다:
   ```sql
   DELETE FROM wp_options WHERE option_name LIKE 'jay_wp_trvw_btc_%';
   ```

## 지원

추가 도움이 필요하시면:
- 이메일: support@yourwebsite.com
- 웹사이트: https://yourwebsite.com/support
- GitHub: https://github.com/yourname/jay-wp-trvw-btc/issues