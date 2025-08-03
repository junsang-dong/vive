# JAY-WP-TRVW-BTC

![WordPress Plugin](https://img.shields.io/badge/WordPress-Plugin-blue.svg)
![Version](https://img.shields.io/badge/version-1.0.0-green.svg)
![License](https://img.shields.io/badge/license-GPL--2.0-red.svg)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-purple.svg)

TradingView 비트코인 시세, 거래량, 지표 화면을 워드프레스 포스트에 삽입할 수 있는 **WP-TRVW-BTC** 숏코드를 제공하는 워드프레스 플러그인입니다.

## ✨ 주요 기능

- 🚀 **간단한 숏코드**: `[WP-TRVW-BTC]` 한 줄로 차트 삽입
- 🎨 **다양한 커스터마이징**: 크기, 테마, 심볼, 시간 간격 등 자유롭게 설정
- 📱 **반응형 디자인**: 모바일, 태블릿, 데스크톱 모든 기기에서 완벽 작동
- 🌙 **라이트/다크 테마**: 사이트 디자인에 맞는 테마 선택
- 📊 **기술적 지표**: BB, RSI, MACD 등 다양한 지표 지원
- ⚙️ **관리자 설정**: 워드프레스 관리자에서 쉽게 설정 관리
- 🌐 **다국어 지원**: 한국어 포함 다양한 언어 지원

## 🚀 빠른 시작

### 설치

1. 워드프레스 관리자 > **플러그인 > 새로 추가**
2. "JAY-WP-TRVW-BTC" 검색
3. **설치** 후 **활성화**

### 사용법

포스트나 페이지에 다음 숏코드를 삽입하세요:

```
[WP-TRVW-BTC]
```

## 📖 사용 예시

### 기본 비트코인 차트
```
[WP-TRVW-BTC]
```

### 이더리움 다크 테마 차트
```
[WP-TRVW-BTC symbol="BINANCE:ETHUSDT" theme="dark"]
```

### 커스텀 크기 4시간 간격 차트
```
[WP-TRVW-BTC width="800" height="500" interval="4H"]
```

### 고급 설정 차트
```
[WP-TRVW-BTC 
    symbol="BINANCE:BTCUSDT" 
    theme="dark" 
    width="100%" 
    height="600" 
    interval="1H" 
    hide_top_toolbar="false" 
    allow_symbol_change="true"
    studies="BB@tv-basicstudies,RSI@tv-basicstudies,MACD@tv-basicstudies"
]
```

## ⚙️ 숏코드 속성

| 속성 | 설명 | 기본값 | 예시 |
|------|------|--------|------|
| `width` | 차트 너비 | `100%` | `width="800"` |
| `height` | 차트 높이 | `400` | `height="500"` |
| `symbol` | 거래 심볼 | `BINANCE:BTCUSDT` | `symbol="BINANCE:ETHUSDT"` |
| `interval` | 시간 간격 | `D` | `interval="4H"` |
| `theme` | 테마 | `light` | `theme="dark"` |
| `timezone` | 시간대 | `Asia/Seoul` | `timezone="UTC"` |
| `locale` | 언어 | `kr` | `locale="en"` |
| `allow_symbol_change` | 심볼 변경 허용 | `true` | `allow_symbol_change="false"` |
| `hide_top_toolbar` | 상단 툴바 숨기기 | `false` | `hide_top_toolbar="true"` |
| `hide_legend` | 범례 숨기기 | `false` | `hide_legend="true"` |
| `save_image` | 이미지 저장 허용 | `true` | `save_image="false"` |
| `studies` | 기술적 지표 | `BB@tv-basicstudies,RSI@tv-basicstudies,MACD@tv-basicstudies` | `studies="RSI@tv-basicstudies"` |

## 🏢 지원하는 거래소

- **Binance** (`BINANCE:BTCUSDT`)
- **Coinbase Pro** (`COINBASE:BTCUSD`)
- **Kraken** (`KRAKEN:XBTUSD`)
- **Bitfinex** (`BITFINEX:BTCUSD`)
- **Huobi** (`HUOBI:BTCUSDT`)
- **기타 TradingView 지원 거래소**

## 📊 지원하는 시간 간격

- **분**: `1`, `3`, `5`, `15`, `30`
- **시간**: `1H`, `2H`, `4H`, `6H`, `8H`, `12H`
- **일/주/월**: `D`, `W`, `M`

## 🛠️ 개발자 정보

### 파일 구조

```
jay-wp-trvw-btc/
├── jay-wp-trvw-btc.php     # 메인 플러그인 파일
├── assets/
│   ├── css/
│   │   └── tradingview-widget.css
│   └── js/
│       └── tradingview-widget.js
├── readme.txt              # 워드프레스 플러그인 디렉토리용
├── README.md              # 이 파일
└── INSTALL.md             # 설치 가이드
```

### 시스템 요구사항

- **WordPress**: 5.0 이상
- **PHP**: 7.4 이상
- **JavaScript**: 활성화 필요

### 개발 환경 설정

```bash
# 저장소 클론
git clone https://github.com/yourname/jay-wp-trvw-btc.git

# 워드프레스 플러그인 디렉토리로 이동
cd /path/to/wordpress/wp-content/plugins/

# 심볼릭 링크 생성 (개발용)
ln -s /path/to/jay-wp-trvw-btc jay-wp-trvw-btc
```

## 🔧 커스터마이징

### CSS 커스터마이징

```css
/* 차트 컨테이너 스타일 변경 */
.jay-wp-trvw-btc-container {
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

/* 다크 테마 커스터마이징 */
.jay-wp-trvw-btc-container.dark-theme {
    background: #1a1a1a;
}
```

### JavaScript 이벤트

```javascript
// 차트 로드 완료 이벤트
$(document).on('tradingview:loaded', function(e) {
    console.log('TradingView 차트가 로드되었습니다.');
});

// 차트 로드 에러 이벤트
$(document).on('tradingview:error', function(e) {
    console.log('TradingView 차트 로드 중 오류가 발생했습니다.');
});
```

## 🐛 문제 해결

### 차트가 표시되지 않는 경우

1. **JavaScript 콘솔 확인**: 브라우저 개발자 도구에서 에러 확인
2. **외부 스크립트 차단**: 보안 플러그인에서 TradingView 스크립트 허용
3. **테마 호환성**: 현재 테마와의 충돌 확인

### 성능 최적화

1. **캐싱 설정**: 캐싱 플러그인에서 JavaScript 파일 제외
2. **CDN 설정**: 외부 스크립트 로딩 허용

## 🤝 기여하기

1. Fork the Project
2. Create your Feature Branch (`git checkout -b feature/AmazingFeature`)
3. Commit your Changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the Branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📝 라이선스

이 프로젝트는 GPL-2.0 라이선스 하에 배포됩니다. 자세한 내용은 [LICENSE](LICENSE) 파일을 참조하세요.

## 📞 지원

- **이메일**: support@yourwebsite.com
- **웹사이트**: https://yourwebsite.com/support
- **GitHub Issues**: https://github.com/yourname/jay-wp-trvw-btc/issues
- **WordPress 지원 포럼**: https://wordpress.org/support/plugin/jay-wp-trvw-btc/

## 🙏 감사의 말

- [TradingView](https://www.tradingview.com/) - 훌륭한 차트 위젯 제공
- [WordPress](https://wordpress.org/) - 최고의 CMS 플랫폼

---

**⭐ 이 플러그인이 도움이 되셨다면 GitHub에서 별표를 눌러주세요!**
