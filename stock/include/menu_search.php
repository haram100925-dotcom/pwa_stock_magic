<style>
/* ============================================================
   마법공식 우측 종목 검색 패널 — 핀테크 클린 화이트
   - 4,342행(2.5MB) 일괄 AJAX 로드 제거. 입력 시 stockSearchApi.php(JSON) 조회
   - 모든 셀렉터는 #stockSearchPanel 아래로 스코프해 jQuery Mobile 스타일을 덮어쓴다
   ============================================================ */
#stockSearchPanel.jqm-search-panel {
  background: #ffffff;
  border-left: 1px solid #e5e8eb;
  box-shadow: -8px 0 24px rgba(15, 23, 42, .14);
}
#stockSearchPanel.ui-panel {
  position: fixed;
  top: 0;
  bottom: 0;
  height: auto;
  min-height: 0;
  max-height: none;
  overflow: hidden;
  z-index: 1003;
}
@media (max-width: 59.99em) {
  #stockSearchPanel.ui-panel { width: 88vw; max-width: 380px; right: -88vw; }
  #stockSearchPanel.ui-panel.ui-panel-animate { right: 0; }
  #stockSearchPanel.ui-panel-animate.ui-panel-position-right { transform: translate3d(88vw, 0, 0); }
  #stockSearchPanel.ui-panel-animate.ui-panel-position-right.ui-panel-open { transform: translate3d(0, 0, 0); }
}
#stockSearchPanel > .ui-panel-inner {
  position: absolute;
  left: 0; right: 0; top: 0; bottom: 0;
  padding: 0;
  margin: 0;
  display: flex;
  flex-direction: column;
  overflow: hidden;
  background: #f8fafc;
}
#stockSearchPanel,
#stockSearchPanel * { box-sizing: border-box; }
#stockSearchPanel {
  font-family: 'Pretendard Variable', Pretendard, -apple-system, BlinkMacSystemFont, 'Apple SD Gothic Neo', 'Noto Sans KR', 'Malgun Gothic', sans-serif;
  color: #0f172a;
  letter-spacing: -0.02em;
  text-shadow: none;
  -webkit-font-smoothing: antialiased;
  -webkit-text-size-adjust: 100%;
}
#stockSearchPanel [hidden] { display: none !important; }
#stockSearchPanel button { -webkit-tap-highlight-color: transparent; }

/* ── 헤더: 타이틀 + 닫기 + 검색창 ── */
#stockSearchPanel .ms-head {
  flex: 0 0 auto;
  padding: 18px 16px 12px;
  background: #ffffff;
  border-bottom: 1px solid #edf0f3;
}
#stockSearchPanel .ms-head-top {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 12px;
}
#stockSearchPanel .ms-title {
  margin: 0; padding: 0;
  font-size: 18px;
  line-height: 1.2;
  font-weight: 800;
  color: #0f172a;
  letter-spacing: -0.03em;
  text-shadow: none;
}
#stockSearchPanel .ms-close {
  flex: 0 0 auto;
  width: 34px; height: 34px;
  min-height: 0; margin: 0; padding: 0;
  border: none; border-radius: 50%;
  background: #f1f5f9;
  color: #475569;
  display: flex; align-items: center; justify-content: center;
  box-shadow: none; text-shadow: none;
  font: inherit; cursor: pointer;
}
#stockSearchPanel .ms-close:active { background: #e2e8f0; }
#stockSearchPanel .ms-close svg { display: block; }

#stockSearchPanel .ms-searchbox {
  display: flex;
  align-items: center;
  gap: 8px;
  height: 46px;
  padding: 0 12px;
  background: #f1f5f9;
  border: 1.5px solid #e2e8f0;
  border-radius: 14px;
  transition: border-color .15s ease, background-color .15s ease, box-shadow .15s ease;
}
#stockSearchPanel .ms-searchbox:focus-within {
  background: #ffffff;
  border-color: #1d4ed8;
  box-shadow: 0 0 0 3px rgba(29, 78, 216, .12);
}
#stockSearchPanel .ms-searchbox > svg { flex: 0 0 auto; color: #64748b; }
#stockSearchPanel .ms-input {
  flex: 1 1 auto;
  min-width: 0;
  width: 100%;
  height: 100%;
  margin: 0; padding: 0;
  border: none; border-radius: 0;
  background: transparent;
  box-shadow: none;
  font-family: inherit;
  font-size: 16px;
  font-weight: 600;
  color: #0f172a;
  letter-spacing: -0.02em;
  outline: none;
  text-shadow: none;
  -webkit-appearance: none;
  appearance: none;
}
#stockSearchPanel .ms-input::placeholder { color: #94a3b8; font-weight: 500; opacity: 1; }
#stockSearchPanel .ms-input::-webkit-search-cancel-button,
#stockSearchPanel .ms-input::-webkit-search-decoration { -webkit-appearance: none; display: none; }
#stockSearchPanel .ms-clear {
  flex: 0 0 auto;
  width: 24px; height: 24px;
  min-height: 0; margin: 0; padding: 0;
  border: none; border-radius: 50%;
  background: #cbd5e1;
  color: #ffffff;
  display: none;
  align-items: center; justify-content: center;
  box-shadow: none; text-shadow: none;
  cursor: pointer;
}
#stockSearchPanel .ms-clear.is-on { display: flex; }

/* ── 스크롤 본문 ── */
#stockSearchPanel .ms-body {
  flex: 1 1 auto;
  min-height: 0;
  overflow-y: auto;
  -webkit-overflow-scrolling: touch;
  overscroll-behavior: contain;
  padding: 16px 16px 18px;
  background: #f8fafc;
}
#stockSearchPanel .ms-section-title {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin: 0 0 10px;
  font-size: 12px;
  font-weight: 700;
  color: #64748b;
  letter-spacing: -0.01em;
}
#stockSearchPanel .ms-sec-link {
  min-height: 0; margin: 0; padding: 2px;
  border: none; background: none;
  font: inherit; font-size: 11.5px; font-weight: 600;
  color: #94a3b8;
  box-shadow: none; text-shadow: none;
  cursor: pointer;
}

/* ── 인기 종목 칩 ── */
#stockSearchPanel .ms-chips {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-bottom: 22px;
}
#stockSearchPanel .ms-chip {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  min-height: 0; margin: 0;
  padding: 9px 13px;
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 999px;
  box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
  font-family: inherit;
  font-size: 13px;
  line-height: 1.1;
  font-weight: 600;
  color: #0f172a !important;
  letter-spacing: -0.02em;
  text-decoration: none !important;
  text-shadow: none;
  cursor: pointer;
  -webkit-tap-highlight-color: transparent;
}
#stockSearchPanel .ms-chip:active { background: #eff6ff; border-color: #bfdbfe; }
#stockSearchPanel .ms-chip-dot {
  width: 6px; height: 6px; border-radius: 50%;
  background: #94a3b8; flex: 0 0 auto;
}
#stockSearchPanel .ms-chip-dot.kospi { background: #1d4ed8; }
#stockSearchPanel .ms-chip-dot.kosdaq { background: #059669; }
#stockSearchPanel .ms-chip-dot.konex { background: #64748b; }

/* ── 최근 검색 ── */
#stockSearchPanel .ms-recent { margin-bottom: 4px; }
#stockSearchPanel .ms-recent-list {
  list-style: none;
  margin: 0;
  padding: 0;
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 14px;
  box-shadow: 0 1px 2px rgba(15, 23, 42, .03);
  overflow: hidden;
}
#stockSearchPanel .ms-recent-list li {
  display: flex;
  align-items: center;
  margin: 0; padding: 0;
  border: none;
  border-bottom: 1px solid #f1f5f9;
  background: #ffffff;
  list-style: none;
}
#stockSearchPanel .ms-recent-list li:last-child { border-bottom: none; }
#stockSearchPanel .ms-recent-link {
  flex: 1 1 auto;
  min-width: 0;
  display: flex;
  align-items: center;
  gap: 8px;
  margin: 0;
  padding: 12px 4px 12px 14px;
  color: #0f172a !important;
  text-decoration: none !important;
  text-shadow: none;
  font-size: 14px;
  font-weight: 600;
  line-height: 1.3;
}
#stockSearchPanel .ms-recent-name { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
#stockSearchPanel .ms-recent-code {
  flex: 0 0 auto;
  font-size: 11.5px;
  font-weight: 600;
  color: #94a3b8;
  font-variant-numeric: tabular-nums;
  letter-spacing: 0.01em;
}
#stockSearchPanel .ms-recent-del {
  flex: 0 0 auto;
  width: 40px; height: 40px;
  min-height: 0; margin: 0; padding: 0;
  border: none; background: transparent;
  color: #94a3b8;
  display: flex; align-items: center; justify-content: center;
  box-shadow: none; text-shadow: none;
  cursor: pointer;
}
#stockSearchPanel .ms-recent-del:active { color: #475569; }

/* ── 검색 결과 카드 리스트 ── */
#stockSearchPanel .ms-meta {
  margin: 0 0 10px;
  font-size: 12px;
  font-weight: 600;
  color: #64748b;
}
#stockSearchPanel .ms-list {
  display: flex;
  flex-direction: column;
  gap: 8px;
}
#stockSearchPanel .ms-item {
  display: flex;
  align-items: center;
  gap: 10px;
  min-height: 0;
  margin: 0;
  padding: 12px;
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  box-shadow: 0 1px 2px rgba(15, 23, 42, .03);
  text-decoration: none !important;
  color: #0f172a !important;
  text-shadow: none;
  font-family: inherit;
  cursor: pointer;
  -webkit-tap-highlight-color: transparent;
}
#stockSearchPanel .ms-item:active { background: #f1f5f9; }
#stockSearchPanel .ms-badge {
  flex: 0 0 auto;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-width: 46px;
  padding: 4px 7px;
  border-radius: 7px;
  font-size: 10.5px;
  font-weight: 800;
  line-height: 1.15;
  letter-spacing: -0.01em;
  white-space: nowrap;
}
#stockSearchPanel .ms-badge.kospi { color: #1d4ed8; background: #eff6ff; border: 1px solid #dbeafe; }
#stockSearchPanel .ms-badge.kosdaq { color: #059669; background: #ecfdf5; border: 1px solid #d1fae5; }
#stockSearchPanel .ms-badge.konex { color: #64748b; background: #f1f5f9; border: 1px solid #e2e8f0; }
#stockSearchPanel .ms-item-main {
  flex: 1 1 auto;
  min-width: 0;
  display: flex;
  flex-direction: column;
  gap: 2px;
}
#stockSearchPanel .ms-name {
  font-size: 14.5px;
  font-weight: 700;
  color: #0f172a;
  line-height: 1.3;
  letter-spacing: -0.02em;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}
#stockSearchPanel .ms-name mark {
  background: #dbeafe;
  color: #1d4ed8;
  padding: 0 1px;
  border-radius: 3px;
}
#stockSearchPanel .ms-code {
  font-size: 12px;
  font-weight: 600;
  color: #64748b;
  line-height: 1.2;
  letter-spacing: 0.01em;
  font-variant-numeric: tabular-nums;
}
#stockSearchPanel .ms-arrow { flex: 0 0 auto; color: #cbd5e1; display: flex; }

/* ── 로딩 스켈레톤 ── */
#stockSearchPanel .ms-sk-list { display: flex; flex-direction: column; gap: 8px; }
#stockSearchPanel .ms-sk {
  height: 62px;
  border-radius: 12px;
  background: #ffffff;
  border: 1px solid #e2e8f0;
  position: relative;
  overflow: hidden;
}
#stockSearchPanel .ms-sk::after {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(90deg, transparent 0%, #f1f5f9 38%, #e8edf3 50%, #f1f5f9 62%, transparent 100%);
  background-size: 220% 100%;
  animation: msShimmer 1.15s linear infinite;
}
@keyframes msShimmer {
  0% { background-position: 120% 0; }
  100% { background-position: -120% 0; }
}

/* ── 빈 결과 / 오류 안내 ── */
#stockSearchPanel .ms-state {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 44px 12px 30px;
  text-align: center;
}
#stockSearchPanel .ms-state-icon {
  width: 46px; height: 46px;
  border-radius: 50%;
  background: #eef2f6;
  color: #94a3b8;
  display: flex; align-items: center; justify-content: center;
  margin-bottom: 12px;
}
#stockSearchPanel .ms-state-title {
  margin: 0 0 4px;
  font-size: 14px;
  font-weight: 700;
  color: #0f172a;
  letter-spacing: -0.02em;
}
#stockSearchPanel .ms-state-desc {
  margin: 0;
  font-size: 12.5px;
  font-weight: 500;
  color: #94a3b8;
  line-height: 1.5;
  word-break: keep-all;
}

/* ── 하단 고정(플렉스) 푸터 — 리스트를 가리지 않음 ── */
#stockSearchPanel .ms-foot {
  flex: 0 0 auto;
  padding: 11px 16px;
  background: #ffffff;
  border-top: 1px solid #edf0f3;
  /* 이메일 라틴 문자가 Pretendard 동적 서브셋에서 벌어져 보여 시스템 폰트로 렌더링 */
  font-family: -apple-system, BlinkMacSystemFont, 'Apple SD Gothic Neo', 'Noto Sans KR', Arial, sans-serif;
  font-size: 11.5px;
  font-weight: 500;
  color: #94a3b8;
  text-align: center;
  letter-spacing: -0.01em;
}
</style>

<div data-role="panel" id="stockSearchPanel" class="jqm-search-panel" data-position="right" data-display="overlay" data-theme="a" role="region" aria-label="종목 검색 패널">
  <div class="ui-panel-inner">
    <div class="ms-head">
      <div class="ms-head-top">
        <h2 class="ms-title">종목 검색</h2>
        <button type="button" class="ms-close" id="msClose" data-role="none" aria-label="검색 닫기">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
      </div>
      <div class="ms-searchbox" id="msSearchBox">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/></svg>
        <input type="search" id="msInput" class="ms-input" data-role="none" placeholder="종목명 또는 코드 검색" aria-label="종목명 또는 코드 검색" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" enterkeyhint="search">
        <button type="button" id="msClear" class="ms-clear" data-role="none" aria-label="검색어 지우기">
          <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.4" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
      </div>
    </div>

    <div class="ms-body" id="msBody">
      <section id="msDefault">
        <div class="ms-section-title"><span>인기 종목</span></div>
        <div class="ms-chips">
          <a class="ms-chip" href="https://cronya.pe.kr/stock/stockDetail.php?isNo=005930&amp;isNm=%EC%82%BC%EC%84%B1%EC%A0%84%EC%9E%90" data-role="none" data-ajax="false" data-code="005930" data-name="삼성전자" data-market="STK" data-label="코스피"><span class="ms-chip-dot kospi"></span>삼성전자</a>
          <a class="ms-chip" href="https://cronya.pe.kr/stock/stockDetail.php?isNo=000660&amp;isNm=SK%ED%95%98%EC%9D%B4%EB%8B%89%EC%8A%A4" data-role="none" data-ajax="false" data-code="000660" data-name="SK하이닉스" data-market="STK" data-label="코스피"><span class="ms-chip-dot kospi"></span>SK하이닉스</a>
          <a class="ms-chip" href="https://cronya.pe.kr/stock/stockDetail.php?isNo=035420&amp;isNm=NAVER" data-role="none" data-ajax="false" data-code="035420" data-name="NAVER" data-market="STK" data-label="코스피"><span class="ms-chip-dot kospi"></span>NAVER</a>
          <a class="ms-chip" href="https://cronya.pe.kr/stock/stockDetail.php?isNo=005380&amp;isNm=%ED%98%84%EB%8C%80%EC%B0%A8" data-role="none" data-ajax="false" data-code="005380" data-name="현대차" data-market="STK" data-label="코스피"><span class="ms-chip-dot kospi"></span>현대차</a>
          <a class="ms-chip" href="https://cronya.pe.kr/stock/stockDetail.php?isNo=373220&amp;isNm=LG%EC%97%90%EB%84%88%EC%A7%80%EC%86%94%EB%A3%A8%EC%85%98" data-role="none" data-ajax="false" data-code="373220" data-name="LG에너지솔루션" data-market="STK" data-label="코스피"><span class="ms-chip-dot kospi"></span>LG에너지솔루션</a>
          <a class="ms-chip" href="https://cronya.pe.kr/stock/stockDetail.php?isNo=035720&amp;isNm=%EC%B9%B4%EC%B9%B4%EC%98%A4" data-role="none" data-ajax="false" data-code="035720" data-name="카카오" data-market="STK" data-label="코스피"><span class="ms-chip-dot kospi"></span>카카오</a>
        </div>

        <div class="ms-recent" id="msRecentWrap" hidden>
          <div class="ms-section-title">
            <span>최근 검색</span>
            <button type="button" class="ms-sec-link" id="msRecentClear" data-role="none">전체 삭제</button>
          </div>
          <ul class="ms-recent-list" id="msRecentList"></ul>
        </div>
      </section>

      <div id="msResults" aria-live="polite" hidden></div>
    </div>

    <div class="ms-foot">광고문의: windmoter@gmail.com</div>
  </div>
</div>

<script>
(function () {
  'use strict';

  var panel = document.getElementById('stockSearchPanel');
  if (!panel) { return; }

  var API_URL = '/stock/include/stockSearchApi.php';
  var RECENT_KEY = 'magicStockRecentSearch_v1';
  var RECENT_MAX = 6;

  var input = document.getElementById('msInput');
  var clearBtn = document.getElementById('msClear');
  var closeBtn = document.getElementById('msClose');
  var defaultView = document.getElementById('msDefault');
  var resultsEl = document.getElementById('msResults');
  var recentWrap = document.getElementById('msRecentWrap');
  var recentList = document.getElementById('msRecentList');
  var recentClear = document.getElementById('msRecentClear');

  var debounceTimer = null;
  var currentCtrl = null;
  var seq = 0;

  var ICON_CHEVRON = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>';
  var ICON_X = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>';
  var ICON_SEARCH = '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/><path d="M8.5 11h5"/></svg>';

  /* ── 이동 URL ── */
  function detailUrl(code, name) {
    return 'https://cronya.pe.kr/stock/stockDetail.php?isNo=' + encodeURIComponent(code) + '&isNm=' + encodeURIComponent(name);
  }

  /* ── 최근 검색 (localStorage 최대 6개) ── */
  function loadRecent() {
    try {
      var raw = window.localStorage.getItem(RECENT_KEY);
      var arr = raw ? JSON.parse(raw) : [];
      if (!Array.isArray(arr)) { return []; }
      return arr.filter(function (x) { return x && x.code && x.name; }).slice(0, RECENT_MAX);
    } catch (e) {
      return [];
    }
  }
  function saveRecent(list) {
    try {
      window.localStorage.setItem(RECENT_KEY, JSON.stringify(list.slice(0, RECENT_MAX)));
    } catch (e) {}
  }
  function addRecent(item) {
    if (!item || !item.code || !item.name) { return; }
    var list = loadRecent().filter(function (x) { return x.code !== item.code; });
    list.unshift({
      code: String(item.code),
      name: String(item.name),
      market: item.market || '',
      market_label: item.market_label || ''
    });
    saveRecent(list);
    renderRecent();
  }
  function removeRecent(code) {
    saveRecent(loadRecent().filter(function (x) { return String(x.code) !== String(code); }));
    renderRecent();
  }

  function el(tag, cls, text) {
    var e = document.createElement(tag);
    if (cls) { e.className = cls; }
    if (text !== undefined && text !== null) { e.textContent = text; }
    return e;
  }

  function marketKey(market) {
    if (market === 'STK') { return 'kospi'; }
    if (market === 'KSQ') { return 'kosdaq'; }
    return 'konex';
  }
  function marketLabel(item) {
    if (item.market_label) { return item.market_label; }
    if (item.market === 'STK') { return '코스피'; }
    if (item.market === 'KSQ') { return '코스닥'; }
    return '코넥스';
  }

  function badgeEl(item) {
    return el('span', 'ms-badge ' + marketKey(item.market), marketLabel(item));
  }

  function highlight(name, q) {
    var frag = document.createDocumentFragment();
    if (!q) { frag.appendChild(document.createTextNode(name)); return frag; }
    var lower = name.toLowerCase();
    var ql = q.toLowerCase();
    var i = lower.indexOf(ql);
    var pos = 0;
    while (i !== -1 && ql.length > 0) {
      if (i > pos) { frag.appendChild(document.createTextNode(name.slice(pos, i))); }
      var m = document.createElement('mark');
      m.textContent = name.slice(i, i + q.length);
      frag.appendChild(m);
      pos = i + q.length;
      i = lower.indexOf(ql, pos);
    }
    if (pos < name.length) { frag.appendChild(document.createTextNode(name.slice(pos))); }
    return frag;
  }

  function resultAnchor(item, q) {
    var a = document.createElement('a');
    a.className = 'ms-item';
    a.setAttribute('data-role', 'none');
    a.setAttribute('data-ajax', 'false');
    a.href = detailUrl(item.code, item.name);
    a.appendChild(badgeEl(item));
    var main = el('span', 'ms-item-main');
    var nm = el('span', 'ms-name');
    nm.appendChild(highlight(String(item.name), q));
    main.appendChild(nm);
    main.appendChild(el('span', 'ms-code', String(item.code)));
    a.appendChild(main);
    var ar = el('span', 'ms-arrow');
    ar.innerHTML = ICON_CHEVRON;
    a.appendChild(ar);
    a.addEventListener('click', function () { addRecent(item); });
    return a;
  }

  function renderRecent() {
    var list = loadRecent();
    recentList.innerHTML = '';
    if (!list.length) { recentWrap.hidden = true; return; }
    recentWrap.hidden = false;
    list.forEach(function (item) {
      var li = document.createElement('li');
      var a = document.createElement('a');
      a.className = 'ms-recent-link';
      a.setAttribute('data-role', 'none');
      a.setAttribute('data-ajax', 'false');
      a.href = detailUrl(item.code, item.name);
      a.appendChild(el('span', 'ms-recent-name', item.name));
      a.appendChild(el('span', 'ms-recent-code', item.code));
      var del = document.createElement('button');
      del.type = 'button';
      del.className = 'ms-recent-del';
      del.setAttribute('data-role', 'none');
      del.setAttribute('aria-label', item.name + ' 최근 검색에서 삭제');
      del.innerHTML = ICON_X;
      del.addEventListener('click', function (ev) {
        ev.preventDefault();
        ev.stopPropagation();
        removeRecent(item.code);
      });
      li.appendChild(a);
      li.appendChild(del);
      recentList.appendChild(li);
    });
  }

  /* ── 화면 전환 ── */
  function setView(mode) {
    if (mode === 'default') {
      defaultView.hidden = false;
      resultsEl.hidden = true;
      resultsEl.innerHTML = '';
    } else {
      defaultView.hidden = true;
      resultsEl.hidden = false;
    }
  }

  function showSkeleton() {
    setView('results');
    resultsEl.innerHTML = '';
    resultsEl.appendChild(el('p', 'ms-meta', '검색 중…'));
    var wrap = el('div', 'ms-sk-list');
    for (var i = 0; i < 4; i++) { wrap.appendChild(el('div', 'ms-sk')); }
    resultsEl.appendChild(wrap);
  }

  function showEmpty(q) {
    setView('results');
    resultsEl.innerHTML = '';
    var st = el('div', 'ms-state');
    var ic = el('div', 'ms-state-icon');
    ic.innerHTML = ICON_SEARCH;
    st.appendChild(ic);
    st.appendChild(el('p', 'ms-state-title', '검색 결과가 없습니다'));
    st.appendChild(el('p', 'ms-state-desc', "'" + q + "'에 해당하는 종목이 없어요. 종목명 또는 6자리 종목코드로 다시 검색해 보세요."));
    resultsEl.appendChild(st);
  }

  function showError() {
    setView('results');
    resultsEl.innerHTML = '';
    var st = el('div', 'ms-state');
    var ic = el('div', 'ms-state-icon');
    ic.innerHTML = ICON_SEARCH;
    st.appendChild(ic);
    st.appendChild(el('p', 'ms-state-title', '검색 결과를 불러오지 못했습니다'));
    st.appendChild(el('p', 'ms-state-desc', '잠시 후 다시 입력해 주세요.'));
    resultsEl.appendChild(st);
  }

  function renderItems(items, q) {
    setView('results');
    resultsEl.innerHTML = '';
    resultsEl.appendChild(el('p', 'ms-meta', '검색 결과 ' + items.length + '건'));
    var list = el('div', 'ms-list');
    items.forEach(function (it) { list.appendChild(resultAnchor(it, q)); });
    resultsEl.appendChild(list);
  }

  /* ── 검색 API 호출 ── */
  function abortCurrent() {
    if (currentCtrl) {
      try { currentCtrl.abort(); } catch (e) {}
      currentCtrl = null;
    }
  }

  function doSearch(raw) {
    var query = String(raw || '').trim();
    if (!query) {
      abortCurrent();
      seq++;
      setView('default');
      renderRecent();
      return;
    }
    abortCurrent();
    showSkeleton();
    var mySeq = ++seq;
    var ctrl = null;
    if (typeof window.AbortController === 'function') {
      ctrl = new window.AbortController();
    }
    currentCtrl = ctrl;

    var url = API_URL + '?q=' + encodeURIComponent(query);
    var opts = {
      method: 'GET',
      headers: { 'Accept': 'application/json' },
      cache: 'no-store'
    };
    if (ctrl) { opts.signal = ctrl.signal; }

    fetch(url, opts)
      .then(function (res) {
        if (!res.ok) { throw new Error('HTTP ' + res.status); }
        return res.json();
      })
      .then(function (data) {
        if (mySeq !== seq) { return; }
        if (!data || data.ok !== true || !Array.isArray(data.items)) { throw new Error('bad response'); }
        if (!data.items.length) { showEmpty(query); return; }
        renderItems(data.items, query);
      })
      .catch(function (err) {
        if (err && err.name === 'AbortError') { return; }
        if (mySeq !== seq) { return; }
        showError();
      });
  }

  function toggleClear() {
    if (input.value.length > 0) { clearBtn.classList.add('is-on'); }
    else { clearBtn.classList.remove('is-on'); }
  }

  function scheduleSearch() {
    toggleClear();
    if (debounceTimer) { clearTimeout(debounceTimer); debounceTimer = null; }
    var raw = input.value;
    if (!raw.trim()) {
      doSearch('');
      return;
    }
    showSkeleton();
    debounceTimer = setTimeout(function () {
      debounceTimer = null;
      doSearch(input.value);
    }, 250);
  }

  input.addEventListener('input', function (e) {
    if (e && e.isComposing) { return; }
    scheduleSearch();
  });
  input.addEventListener('compositionend', function () {
    scheduleSearch();
  });
  input.addEventListener('keydown', function (e) {
    if (e.key === 'Enter') {
      e.preventDefault();
      if (debounceTimer) { clearTimeout(debounceTimer); debounceTimer = null; }
      doSearch(input.value);
    } else if (e.key === 'Escape') {
      if (input.value) {
        input.value = '';
        scheduleSearch();
      } else {
        closePanel();
      }
    }
  });

  clearBtn.addEventListener('click', function () {
    input.value = '';
    toggleClear();
    if (debounceTimer) { clearTimeout(debounceTimer); debounceTimer = null; }
    doSearch('');
    try { input.focus(); } catch (e) {}
  });

  /* ── 인기 종목 칩 클릭 → 최근 검색에 저장 후 이동 ── */
  var chips = panel.querySelectorAll('.ms-chip');
  for (var i = 0; i < chips.length; i++) {
    (function (chip) {
      chip.addEventListener('click', function () {
        addRecent({
          code: chip.getAttribute('data-code'),
          name: chip.getAttribute('data-name'),
          market: chip.getAttribute('data-market'),
          market_label: chip.getAttribute('data-label')
        });
      });
    })(chips[i]);
  }

  recentClear.addEventListener('click', function () {
    saveRecent([]);
    renderRecent();
  });

  /* ── 패널 열기/닫기 ── */
  function jq() { return window.jQuery; }

  function openPanel() {
    var $ = jq();
    if ($ && $.fn && $.fn.panel) {
      try { $(panel).panel('open'); } catch (e) {}
    } else {
      panel.classList.add('ui-panel-open');
    }
    setTimeout(function () {
      try { input.focus(); } catch (e) {}
    }, 60);
  }

  function closePanel() {
    var $ = jq();
    if ($ && $.fn && $.fn.panel) {
      try { $(panel).panel('close'); } catch (e) {}
    }
    if (document.activeElement === input) {
      try { input.blur(); } catch (e) {}
    }
  }

  closeBtn.addEventListener('click', function () { closePanel(); });

  // 기존 호환 함수: 헤더 돋보기(onclick="stockDateTotal()")에서 호출.
  // 이제 전체 목록을 불러오지 않고 우측 검색 패널만 연다.
  window.stockDateTotal = function () {
    openPanel();
    return false;
  };

  // 기존 종목 상세 이동 함수 (stockTotalList.php 레거시 출력과 호환)
  window.stockDitalMove = function (isNo, isNm) {
    window.location.href = 'https://cronya.pe.kr/stock/stockDetail.php?isNo=' + isNo + '&isNm=' + isNm;
  };

  // 검색 아이콘(.jqm-search-link)·메인 검색 알약 클릭 시에도 패널이 열리도록 보조
  document.addEventListener('click', function (e) {
    if (!e.target || !e.target.closest) { return; }
    var link = e.target.closest('a.jqm-search-link, a.search-pill');
    if (!link) { return; }
    openPanel();
  });

  renderRecent();
  toggleClear();
})();
</script>
