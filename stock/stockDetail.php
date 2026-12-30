<?php
$siteType = $_REQUEST['siteType'] ?? '';
$isNo = $_REQUEST['isNo'] ?? '';
$market_gubun_type = rawurldecode($_REQUEST['type'] ?? '');

/* ── 상세 페이지 전용 SEO 메타(공용 header.php 기본값을 override) ──
   파라미터 없는 기본 진입은 stockDetail.php 자체,
   종목 파라미터(isNo)가 있으면 해당 종목 URL·제목을 canonical/og:url/og:title로 쓴다. */
$detailCode = preg_replace('/[^0-9A-Za-z]/', '', (string)$isNo);
$detailNameParam = trim(rawurldecode((string)($_REQUEST['isNm'] ?? '')));
if ($detailCode !== '') {
	$canonicalPath = '/stock/stockDetail.php?isNo=' . rawurlencode($detailCode);
	if ($detailNameParam !== '') {
		$canonicalPath .= '&isNm=' . rawurlencode($detailNameParam);
	}
	$detailLabel = ($detailNameParam !== '' ? $detailNameParam . '(' . $detailCode . ')' : $detailCode);
	$pageTitle = $detailLabel . ' 주가·재무·투자 신호등 | 크로냐';
	$pageDescription = $detailLabel . '의 PER·PBR·ROE 등 재무지표와 신 마법공식 투자 신호등을 한눈에 확인하세요.';
} else {
	$canonicalPath = '/stock/stockDetail.php';
	$pageTitle = '종목 상세 분석 | 신 마법공식 | 크로냐';
	$pageDescription = '종목별 재무지표와 신 마법공식 투자 신호등을 확인하는 종목 상세 분석 페이지입니다.';
}

/* ── header.php (공용 헤더) 출력 버퍼링 ──────────────────────────────
   header.php 파일 자체는 수정하지 않고, 상세 화면에서만
   - https 폰트(혼합콘텐츠 제거)
   - 상세 전용 CSS(fintech_detail.css)
   - body 클래스(ft-detail-page)
   를 head/body에 주입한다. */
ob_start();
include("/hosting/windmoter/html/stock/include/header.php");
$ftHeader = ob_get_clean();
$ftHeader = str_replace('http://fonts.googleapis.com', 'https://fonts.googleapis.com', $ftHeader);
$ftHeader = str_replace('</head>', '<link rel="stylesheet" href="/stock/css/fintech_detail.css?v=20261225a" />' . "\n" . '</head>', $ftHeader);
$ftHeader = str_replace('<body>', '<body class="ft-detail-page">', $ftHeader);
echo $ftHeader;

$_TOKEN = $_REQUEST["token"] ?? '';
$_TOKEN_FCM_ID = ""; // 토큰 키 값
$rowcount = 0;
$fcm_id = "";
$isInsertDate = "N";
if (strlen($_TOKEN) > 0) { // 앱 인경우만

	// 1. 데이터베이스에서 계정 알리미 설정 정보가져오기
	$query = " SELECT  a.fcm_id   ,b.isu_cd
	FROM  stock_fcm_users a LEFT JOIN stock_fcm_push  b 	ON  a.fcm_id =  b.fcm_id
	WHERE   a.use_yn ='Y' AND Token ='" . $_TOKEN . "'";

	$res = mysql_query($query, $conn);
	if ($res) {
		$rowcount = mysqli_num_rows($res);
		if ($rowcount > 0) {
			while ($row = mysqli_fetch_array($res, MYSQLI_BOTH)) {
				if ($isNo == $row["isu_cd"]) $isInsertDate = "Y";
				$fcm_id = $row["fcm_id"];
			}
		}
	}
}

/* ── 현재가 (네이버 실시간) ─────────────────────────────────────── */
$priceStock = null;
$isNm = '';
$isNoClean = preg_replace('/[^0-9A-Za-z]/', '', (string)$isNo);
if ($isNoClean !== '') {
	$urlStk = "https://polling.finance.naver.com/api/realtime?query=SERVICE_ITEM:" . $isNoClean . "|SERVICE_RECENT_ITEM:" . $isNoClean . "&_callback=window.__jindo2_callback._3868";
	$curl_handle = curl_init();
	curl_setopt($curl_handle, CURLOPT_URL, $urlStk);
	curl_setopt($curl_handle, CURLOPT_HEADER, 0);
	curl_setopt($curl_handle, CURLOPT_CONNECTTIMEOUT, 2);
	curl_setopt($curl_handle, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($curl_handle, CURLOPT_USERAGENT, "https://polling.finance.naver.com");
	$json = curl_exec($curl_handle);
	curl_close($curl_handle);
	if (is_string($json) && $json !== '') {
		$startNum = strrpos($json, "(");
		if ($startNum !== false) {
			$json = substr($json, $startNum + 1);
			$json = preg_replace('/\)\s*;?\s*$/', '', $json);
			$converted = @iconv("EUC-KR", "UTF-8//IGNORE", $json);
			if ($converted !== false && $converted !== '') {
				$json = $converted;
			}
			$result_array = json_decode($json);
			if (isset($result_array->result->areas[0]->datas[0]->nv)) {
				$priceStock = $result_array->result->areas[0]->datas[0]->nv;
			}
			if (!empty($result_array->result->areas[0]->datas[0]->nm)) {
				$isNm = $result_array->result->areas[0]->datas[0]->nm;
			}
		}
	}
}
if ($isNm === '' && !empty($_REQUEST['isNm'])) {
	$isNm = rawurldecode($_REQUEST['isNm']);
}

/* ── 기업 정보 (FnGuide Business Summary) ───────────────────────── */
// https://wcomp.fnguide.com/CompanyInfo/Snapshot?c_id=AA&menu_type=01&cmp_cd=000270
$cmpCd = str_pad(preg_replace('/\D/', '', $isNo), 6, '0', STR_PAD_LEFT);
$stockInfo = '';
$html = '';
if (trim($cmpCd) !== '' && $cmpCd !== '000000') {
	$urlStk = "https://wcomp.fnguide.com/CompanyInfo/Snapshot?c_id=AA&menu_type=01&cmp_cd=" . $cmpCd;
	$curl_handle = curl_init();
	curl_setopt($curl_handle, CURLOPT_URL, $urlStk);
	curl_setopt($curl_handle, CURLOPT_HEADER, 0);
	curl_setopt($curl_handle, CURLOPT_CONNECTTIMEOUT, 2);
	curl_setopt($curl_handle, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($curl_handle, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36");
	$html = curl_exec($curl_handle);
	curl_close($curl_handle);
}
if ($html) {
	$bizDate = '';
	$bizHeader = '';
	$bizItems = array();
	if (preg_match('/id="bizSummaryDate"[^>]*>\[([^\]]+)\]/', $html, $m)) {
		$bizDate = $m[1];
	}
	if (preg_match('/id="bizSummaryHeader"[^>]*>(.*?)<\/h3>/s', $html, $m)) {
		$bizHeader = trim(preg_replace("/\s+/", " ", str_replace('&nbsp;', ' ', strip_tags($m[1]))));
	}
	if (preg_match('/id="bizSummaryContent"[^>]*>(.*?)<\/ul>/s', $html, $m)) {
		preg_match_all('/<li[^>]*>(.*?)<\/li>/s', $m[1], $items);
		if (!empty($items[1])) {
			foreach ($items[1] as $li) {
				$line = trim(preg_replace("/\s+/", " ", str_replace('&nbsp;', ' ', strip_tags($li))));
				$line = str_replace("작성일:", "정보:", $line);
				if ($line !== '') {
					$bizItems[] = $line;
				}
			}
		}
	}
	// 리츠 등 FnGuide 요약이 비어 있는 종목("관련 데이터가 없습니다.")은 빈 박스 대신 한 줄 안내로 처리
	$bizHeaderClean = ($bizHeader !== '' && mb_strpos($bizHeader, '관련 데이터가 없습니다') === false) ? $bizHeader : '';
	$bizItemsClean = array();
	foreach ($bizItems as $it) {
		if ($it !== '' && mb_strpos($it, '관련 데이터가 없습니다') === false) {
			$bizItemsClean[] = $it;
		}
	}
	if ($bizHeaderClean !== '' || !empty($bizItemsClean)) {
		$stockInfo .= '<div class="fd-biz-meta">Business Summary' . ($bizDate !== '' ? ' [' . htmlspecialchars($bizDate, ENT_QUOTES, 'UTF-8') . ']' : '') . '</div>';
		if ($bizHeaderClean !== '') {
			$stockInfo .= '<div class="fd-biz-header">' . htmlspecialchars($bizHeaderClean, ENT_QUOTES, 'UTF-8') . '</div>';
		}
		foreach ($bizItemsClean as $it) {
			$stockInfo .= '<p class="fd-biz-item">' . htmlspecialchars($it, ENT_QUOTES, 'UTF-8') . '</p>';
		}
	}
}

/* ── 재무 데이터 (Daum/FnGuide 크롤러) ───────────────────────────── */
require_once './daumStock/daum_financial_crawler.php';
$crawler = new DaumFinancialCrawler($isNoClean);
$financialData = $crawler->crawlFinancialData();
$financialJson = json_encode($financialData ? $financialData : new stdClass(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
if ($financialJson === false) {
	$financialJson = '{}';
}

$isNmHtml = htmlspecialchars((string)$isNm, ENT_QUOTES, 'UTF-8');
$isNoHtml = htmlspecialchars((string)$isNo, ENT_QUOTES, 'UTF-8');
$hasPrice = is_numeric($priceStock) && $priceStock > 0;
$priceHtml = $hasPrice ? number_format($priceStock) : '—';
$todayText = date('Y.m.d');
?>
<div role="main" class="ui-content jqm-content ft-detail-main">

	<section class="fd-head">
		<div class="fd-head-left">
			<h1 class="fd-stock-name"><?php echo $isNmHtml; ?></h1>
			<div class="fd-stock-meta"><span class="fd-code">A<?php echo $isNoHtml; ?></span></div>
		</div>
		<div class="fd-price-box">
			<div class="fd-price-label">현재가</div>
			<div class="fd-price"><?php echo $priceHtml; ?><?php if ($hasPrice) { ?><small>원</small><?php } ?></div>
			<div class="fd-price-time"><?php echo $todayText; ?> 조회</div>
		</div>
	</section>

	<div class="fd-links">
		<a class="fd-link-chip" href="https://finance.daum.net/quotes/A<?php echo $isNoHtml; ?>" target="_blank" rel="noopener">카카오 증권시세 ↗</a>
		<a class="fd-link-chip" href="https://wisefn.stock.daum.net/v1/company/cF1001.aspx?cmp_cd=<?php echo $isNoHtml; ?>&amp;finGubun=MAIN" target="_blank" rel="noopener">Daum 재무정보 ↗</a>
	</div>

	<!-- 종합 투자 신호등 (JS 렌더) -->
	<section class="fd-card" id="fdSummaryCard" aria-live="polite"></section>
	<!-- 1. 기업가치 -->
	<section class="fd-card" id="fdCatValue"></section>
	<!-- 2. 배당 -->
	<section class="fd-card" id="fdCatDividend"></section>
	<!-- 3. 안정성 -->
	<section class="fd-card" id="fdCatStability"></section>
	<!-- 4. 수익성 -->
	<section class="fd-card" id="fdCatProfit"></section>

	<!-- 기업 정보 -->
	<section class="fd-card">
		<div class="fd-biz-head"><span class="fd-dot green"></span><h2 class="fd-biz-title">기업 정보</h2></div>
		<?php if ($stockInfo !== '') { echo $stockInfo; } else { ?>
			<div class="fd-biz-empty">기업 요약 정보가 제공되지 않는 종목이에요.</div>
		<?php } ?>
	</section>

	<!-- 1년 주가 현황 -->
	<section class="fd-card" id="fdStockChartCard">
		<div class="fd-biz-head"><span class="fd-dot"></span><h2 class="fd-biz-title">1년 주가 추이</h2></div>
		<div class="fd-stockchart-box">
			<img src="https://t1.daumcdn.net/media/finance/chart/kr/daumstock/y/A<?php echo $isNoHtml; ?>.png" alt="<?php echo $isNmHtml; ?> 1년 주가 차트" loading="lazy" onerror="var c=this.closest('.fd-card'); if(c) c.style.display='none';">
		</div>
	</section>

<?php // 다음 광고
ob_start();
include("./include/AD_320_100.php");
$adHtml = ob_get_clean();
?>
	<div class="fd-ad"><?php echo $adHtml; ?></div>

	<div class="fd-footnote" id="fdFootnote">재무 데이터 연간 · <?php echo $todayText; ?> 조회 · 투자 판단의 참고용</div>

	<form name="sendForm" action="./include/myInsert.php" method="post" style="display:none;">
		<input type="hidden" name="fcm_id" id="fcm_id" value="<?php echo htmlspecialchars((string)$fcm_id, ENT_QUOTES, 'UTF-8'); ?>">
		<input type="hidden" name="isu_cd" id="isu_cd" value="<?php echo $isNoHtml; ?>">
		<input type="hidden" name="isu_nm" id="isu_nm" value="<?php echo $isNmHtml; ?>">
		<input type="hidden" name="dataType" id="dataType" value="in">
	</form>
	<script>
	function mySend() {
		location.href = "<?php echo $hostUrl; ?>stock/myList.php";
	}
	function myInsertSend() {
		var sendForm = document.sendForm;
		if (parseInt(<?php echo (int)$rowcount; ?>) < 1) {
			alert("안드로이드 앱 접속시 이용가능합니다.");
			location.href = "<?php echo $hostUrl; ?>stock/myList.php";
		} else if (parseInt(<?php echo (int)$rowcount; ?>) > 9) {
			alert("최대 10개 관심종목 등록 가능합니다.");
			location.href = "<?php echo $hostUrl; ?>stock/myList.php";
		} else {
			sendForm.submit();
		}
	}
	</script>

	<script>
	var FD_FINANCIAL = <?php echo $financialJson; ?>;
	</script>

	<script>
	/* ============================================================
	   마법공식 종목 상세 · 핀테크 클린 화이트 + 신호등 한눈에 보기
	   - 모든 수치/차트는 서버가 넘긴 FD_FINANCIAL(연간/분기 합본)에서
	     클라이언트에서 연간 4개년만 추출해 렌더링한다.
	   - 2025.12 연간 + 2025.12 4분기 중복은 연도 기준으로 합쳐 제거.
	   - null/'-'/0 이하/결측 지표는 '데이터 없음'으로 표시하고
	     종합 신호등 분모에서 제외한다.
	   ============================================================ */
	(function () {
		'use strict';
		var RAW = (typeof FD_FINANCIAL !== 'undefined' && FD_FINANCIAL && typeof FD_FINANCIAL === 'object') ? FD_FINANCIAL : {};
		var TODAY = <?php echo json_encode($todayText); ?>;

		/* ───────── 기본 헬퍼 ───────── */
		function toNum(v) {
			if (v === null || v === undefined || v === '' || v === '-' || v === 'N/A') return NaN;
			var n = Number(v);
			return isFinite(n) ? n : NaN;
		}
		function validVal(v, allowNeg) {
			var n = toNum(v);
			if (!isFinite(n)) return null;
			if (!allowNeg && n <= 0) return null;   // PER/PBR/배당/매출/부채비율 ≤ 0 은 무의미 → 결측
			return n;
		}
		function fmt(n, d) { return (Math.round(n * Math.pow(10, d)) / Math.pow(10, d)).toFixed(d); }
		function signed(n, d) { return (n >= 0 ? '+' : '-') + fmt(Math.abs(n), d); }
		function esc(s) {
			return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
				return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
			});
		}
		function mean(arr) { var t = 0; for (var i = 0; i < arr.length; i++) t += arr[i]; return arr.length ? t / arr.length : null; }
		function $id(id) { return document.getElementById(id); }

		/* ───────── 연간 시리즈 추출 (중복 제거 포함) ─────────
		   크롤러는 dates = [연간 4개, 분기 4개] 로 합쳐 넘긴다.
		   - 짝수(≥8)면 앞 절반만 연간으로 본다.
		   - 같은 연도가 두 번 나오면(예: 2025.12 연간 + 2025.12 4분기)
		     뒤(더 최신 결산) 값으로 합쳐 중복을 제거한다.
		   - 최신 4개년만 남긴다. */
		function annualSeries(blockKey, field, allowNeg) {
			var block = RAW[blockKey] || {};
			var dates = Array.isArray(block.dates) ? block.dates : ((RAW.revenue && RAW.revenue.dates) || []);
			var vals = Array.isArray(block[field]) ? block[field] : [];
			var n = dates.length;
			if (!n) return [];
			var annualCount;
			if (n >= 8 && n % 2 === 0) annualCount = n / 2;
			else if (n > 4 && n % 2 === 0) annualCount = n / 2;
			else annualCount = n;
			var rows = [];
			for (var i = 0; i < annualCount; i++) {
				var d = String(dates[i] == null ? '' : dates[i]);
				var ym = d.match(/^(\d{4})(?:[.\-\/](\d{1,2}))?/);
				if (!ym) continue;
				rows.push({ year: ym[1], val: validVal(vals[i], allowNeg) });
			}
			var byYear = {}, order = [];
			for (var j = 0; j < rows.length; j++) {
				var r = rows[j];
				if (!Object.prototype.hasOwnProperty.call(byYear, r.year)) order.push(r.year);
				byYear[r.year] = r;   // 같은 연도면 뒤(최신 결산) 값이 우선
			}
			order.sort();
			var out = order.map(function (y) { return byYear[y]; });
			if (out.length > 4) out = out.slice(out.length - 4);
			return out;
		}

		var S = {
			roe: annualSeries('revenue', 'roe', true),
			per: annualSeries('enterprise_value', 'per', false),
			pbr: annualSeries('enterprise_value', 'pbr', false),
			divYield: annualSeries('dividend', 'cash_dividend_yield', false),
			payout: annualSeries('dividend', 'cash_dividend_payout_ratio', false),
			debt: annualSeries('stability', 'debt_ratio', false),
			netMargin: annualSeries('stability', 'net_profit_margin', true),
			opMargin: annualSeries('profitability', 'operating_profit_margin', true),
			revenue: annualSeries('revenue', 'revenue', false),
			opProfit: annualSeries('revenue', 'operating_profit_announced', true)
		};

		function nums(series) { var a = []; series.forEach(function (r) { if (r.val !== null) a.push(r.val); }); return a; }
		function lastRow(series) { return series.length ? series[series.length - 1] : null; }
		function latestVal(series) { var r = lastRow(series); return r && r.val !== null ? r.val : null; }
		function prevVal(series) { var r = series.length > 1 ? series[series.length - 2] : null; return r && r.val !== null ? r.val : null; }
		function lastYear(series) { var r = lastRow(series); return r ? r.year : null; }
		function prevYear(series) { var r = series.length > 1 ? series[series.length - 2] : null; return r ? r.year : null; }
		function byYearMap(series) { var m = {}; series.forEach(function (r) { m[r.year] = r.val; }); return m; }

		/* ───────── 연도 범위 · 핵심 수치 ───────── */
		var yearSet = {};
		['roe', 'per', 'pbr', 'divYield', 'payout', 'debt', 'opMargin', 'revenue', 'opProfit'].forEach(function (k) {
			S[k].forEach(function (r) { yearSet[r.year] = 1; });
		});
		var YEARS = Object.keys(yearSet).sort();
		var PERIOD = YEARS.length ? (YEARS.length > 1 ? YEARS[0] + '–' + YEARS[YEARS.length - 1] : YEARS[0]) : '';

		var roeVals = nums(S.roe), roeN = roeVals.length, roeAvg = roeN ? mean(roeVals) : null;
		var per = latestVal(S.per), perYear = lastYear(S.per);
		var pbr = latestVal(S.pbr);
		var divYield = latestVal(S.divYield), divYear = lastYear(S.divYield);
		var payout = latestVal(S.payout);
		var debt = latestVal(S.debt), debtYear = lastYear(S.debt);
		var opVals = nums(S.opMargin), opN = opVals.length, opAvg = opN ? mean(opVals) : null;
		var opMarginLatest = latestVal(S.opMargin), opMarginYear = lastYear(S.opMargin);
		var rev = latestVal(S.revenue), revPrev = prevVal(S.revenue), revYear = lastYear(S.revenue);
		var op = latestVal(S.opProfit), opPrev = prevVal(S.opProfit), opYear = lastYear(S.opProfit);
		var revYoY = (rev !== null && revPrev !== null && revPrev > 0) ? (rev - revPrev) / revPrev * 100 : null;
		var opYoY = null, opTurn = false;
		if (op !== null && opPrev !== null) {
			if (opPrev > 0) opYoY = (op - opPrev) / opPrev * 100;
			else if (op > 0 && opPrev <= 0) opTurn = true;
		}
		var opStreak = 0;
		for (var oi = S.opProfit.length - 1; oi >= 0; oi--) {
			if (S.opProfit[oi].val !== null && S.opProfit[oi].val > 0) opStreak++; else break;
		}
		var revMax = nums(S.revenue).length ? Math.max.apply(null, nums(S.revenue)) : null;
		var revIsHigh = rev !== null && revMax !== null && rev >= revMax;

		/* 금액 단위: 값마다 1조 이상이면 조, 아니면 억 (차트 막대는 차트 최대 매출 기준으로 단위 통일) */
		function moneyFull(v) { return Math.abs(v) >= 10000 ? fmt(v / 10000, 1) + '조' : Math.round(v).toLocaleString('ko-KR') + '억'; }
		function moneyStatHtml(v) {
			if (v === null) return '—';
			return Math.abs(v) >= 10000 ? fmt(v / 10000, 1) + '<small>조</small>' : Math.round(v).toLocaleString('ko-KR') + '<small>억</small>';
		}

		/* ───────── 체크리스트 구성 (총 9개 기준, 결측은 분모 제외) ───────── */
		var ICON = {
			ok: '<svg width="15" height="15" viewBox="0 0 15 15" aria-hidden="true"><circle cx="7.5" cy="7.5" r="7.5" fill="#16A34A"/><path d="M4.3 7.7 6.5 9.9 10.7 5.4" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
			warn: '<svg width="15" height="15" viewBox="0 0 15 15" aria-hidden="true"><circle cx="7.5" cy="7.5" r="7.5" fill="#F59E0B"/><path d="M7.5 4v4.1" stroke="#fff" stroke-width="1.8" stroke-linecap="round"/><circle cx="7.5" cy="10.7" r="1" fill="#fff"/></svg>',
			bad: '<svg width="15" height="15" viewBox="0 0 15 15" aria-hidden="true"><circle cx="7.5" cy="7.5" r="7.5" fill="#DC2626"/><path d="M5 5l5 5M10 5l-5 5" stroke="#fff" stroke-width="1.8" stroke-linecap="round"/></svg>',
			na: '<svg width="15" height="15" viewBox="0 0 15 15" aria-hidden="true"><circle cx="7.5" cy="7.5" r="7.5" fill="#CBD5E1"/><path d="M4.6 7.5h5.8" stroke="#fff" stroke-width="1.8" stroke-linecap="round"/></svg>'
		};
		var cats = { value: [], dividend: [], stability: [], profit: [] };
		var allChecks = [];
		function addCheck(cat, id, shortName, pass, sev, html) {
			var c = { cat: cat, id: id, short: shortName, pass: pass, sev: pass === false ? (sev || 'warn') : null, html: html };
			cats[cat].push(c); allChecks.push(c);
		}
		function failSevMax(v, limit) { return v <= limit * 1.3 ? 'warn' : 'bad'; }   // 기준 이하가 좋을 때
		function failSevMin(v, limit) { return v >= limit * 0.7 ? 'warn' : 'bad'; }   // 기준 이상이 좋을 때

		/* 1. 기업가치 */
		if (roeAvg !== null) {
			addCheck('value', 'roe', 'ROE', roeAvg >= 10, roeAvg >= 10 ? null : failSevMin(roeAvg, 10),
				'<span>' + (roeN >= 4 ? '4년 평균' : roeN + '년 평균') + ' ROE <b>' + fmt(roeAvg, 2) + '%</b> <em>(기준 ≥ 10%)</em></span>');
		} else {
			addCheck('value', 'roe', 'ROE', null, null, '<span>4년 평균 ROE <b>—</b> <em>(데이터 없음)</em></span>');
		}
		if (per !== null) {
			addCheck('value', 'per', 'PER', per <= 20, per <= 20 ? null : failSevMax(per, 20),
				'<span>최근 PER <b>' + fmt(per, 2) + '배</b> <em>(기준 0 ~ 20배)</em></span>');
		} else {
			addCheck('value', 'per', 'PER', null, null, '<span>최근 PER <b>—</b> <em>(데이터 없음)</em></span>');
		}
		if (pbr !== null) {
			addCheck('value', 'pbr', 'PBR', pbr <= 1.5, pbr <= 1.5 ? null : failSevMax(pbr, 1.5),
				'<span>최근 PBR <b>' + fmt(pbr, 2) + '배</b> <em>(기준 ≤ 1.5배)</em></span>');
		} else {
			addCheck('value', 'pbr', 'PBR', null, null, '<span>최근 PBR <b>—</b> <em>(데이터 없음)</em></span>');
		}

		/* 2. 배당 */
		if (divYield !== null) {
			addCheck('dividend', 'divYield', '배당', divYield >= 3.5, divYield >= 3.5 ? null : failSevMin(divYield, 3.5),
				'<span>최근 배당수익률 <b>' + fmt(divYield, 2) + '%</b> <em>(기준 ≥ 3.5%)</em></span>');
		} else {
			addCheck('dividend', 'divYield', '배당', null, null, '<span>최근 배당수익률 <b>—</b> <em>(데이터 없음)</em></span>');
		}
		if (payout !== null) {
			var payoutPass = payout >= 20 && payout <= 60;
			var payoutSev = payoutPass ? null : (payout < 20 ? failSevMin(payout, 20) : failSevMax(payout, 60));
			addCheck('dividend', 'payout', '배당성향', payoutPass, payoutSev,
				'<span>최근 배당성향 <b>' + fmt(payout, 2) + '%</b> <em>(기준 20 ~ 60%)</em></span>');
		} else {
			addCheck('dividend', 'payout', '배당성향', null, null, '<span>최근 배당성향 <b>—</b> <em>(데이터 없음)</em></span>');
		}

		/* 3. 안정성 */
		if (debt !== null) {
			var debtPass = debt <= 150;
			var debtQual = debtPass ? (debt <= 50 ? ' · 매우 양호' : (debt <= 100 ? ' · 양호' : ' · 기준 충족')) : (debt <= 200 ? ' · 기준 초과' : ' · 주의');
			addCheck('stability', 'debt', '부채비율', debtPass, debtPass ? null : failSevMax(debt, 150),
				'<span>최근 부채비율 <b>' + fmt(debt, 2) + '%</b> <em>(기준 ≤ 150%)' + debtQual + '</em></span>');
		} else {
			addCheck('stability', 'debt', '부채비율', null, null, '<span>최근 부채비율 <b>—</b> <em>(데이터 없음)</em></span>');
		}
		if (opAvg !== null) {
			addCheck('stability', 'opAvg', '영업이익률', opAvg >= 8, opAvg >= 8 ? null : failSevMin(opAvg, 8),
				'<span>' + (opN >= 4 ? '4년 평균' : opN + '년 평균') + ' 영업이익률 <b>' + fmt(opAvg, 2) + '%</b> <em>(기준 ≥ 8%)</em></span>');
		} else {
			addCheck('stability', 'opAvg', '영업이익률', null, null, '<span>4년 평균 영업이익률 <b>—</b> <em>(데이터 없음)</em></span>');
		}

		/* 4. 수익성 */
		if (rev !== null) {
			var revPass = revPrev !== null ? rev >= revPrev : true;
			var revSev = revPass ? null : ((revPrev > 0 && rev / revPrev >= 0.9) ? 'warn' : 'bad');
			var revHtml;
			if (revPass) {
				if (revIsHigh) revHtml = '<span>매출액 ' + (nums(S.revenue).length >= 2 ? nums(S.revenue).length + '개년 최고' : '최근 매출') + ' <b>' + moneyFull(rev) + '</b> <em>(' + esc(revYear) + ')</em></span>';
				else revHtml = '<span>매출액 성장 <b>' + signed(revYoY !== null ? revYoY : 0, 1) + '%</b> <em>(YoY · ' + moneyFull(rev) + ')</em></span>';
			} else {
				revHtml = '<span>매출액 감소 <b>' + moneyFull(rev) + '</b> <em>(전년 대비 ' + signed(revYoY !== null ? revYoY : 0, 1) + '%)</em></span>';
			}
			addCheck('profit', 'rev', '매출', revPass, revSev, revHtml);
		} else {
			addCheck('profit', 'rev', '매출', null, null, '<span>매출액 <b>—</b> <em>(데이터 없음)</em></span>');
		}
		if (op !== null) {
			var opPass = op > 0 && (opPrev === null ? true : op >= opPrev);
			var opSev = null, opHtml;
			if (opPass) {
				if (opPrev !== null && opPrev <= 0) {
					opHtml = '<span>영업이익 <b>' + moneyFull(op) + '</b> <em>흑자 전환</em></span>';
				} else if (opPrev !== null && opYoY !== null) {
					opHtml = '<span>영업이익 <b>' + moneyFull(op) + '</b> <em>' + (opStreak > 1 ? opStreak + '년 연속 흑자 · ' : '') + '전년 대비 ' + signed(opYoY, 1) + '%</em></span>';
				} else {
					opHtml = '<span>영업이익 <b>' + moneyFull(op) + '</b> <em>최근 흑자</em></span>';
				}
			} else if (op <= 0) {
				opHtml = '<span>영업이익 <b>' + moneyFull(op) + '</b> <em>영업손실 (기준: 최근 흑자·성장)</em></span>';
				opSev = 'bad';
			} else {
				opHtml = '<span>영업이익 <b>' + moneyFull(op) + '</b> <em>전년 대비 ' + signed(opYoY !== null ? opYoY : 0, 1) + '% 감소</em></span>';
				opSev = (opPrev > 0 && op / opPrev >= 0.9) ? 'warn' : 'bad';
			}
			addCheck('profit', 'op', '영업이익', opPass, opSev, opHtml);
		} else {
			addCheck('profit', 'op', '영업이익', null, null, '<span>영업이익 <b>—</b> <em>(데이터 없음)</em></span>');
		}

		/* ───────── 상태 · 표시 헬퍼 ───────── */
		function catStatus(list) {
			var valid = list.filter(function (c) { return c.pass !== null; });
			if (!valid.length) return 'none';
			var p = valid.filter(function (c) { return c.pass === true; }).length;
			if (p === valid.length) return 'good';
			if (p === 0) return 'bad';
			return 'mid';
		}
		var STATUS_LABEL = { good: '좋음', mid: '보통', bad: '주의', none: '—' };
		var BADGE_HTML = { good: '🟢 좋음', mid: '🟡 보통', bad: '🔴 주의', none: '— 데이터 없음' };
		function hasBad(list) { return list.some(function (c) { return c.pass === false && c.sev === 'bad'; }); }
		function checkRowHtml(c) {
			var cls, icon;
			if (c.pass === true) { cls = 'ok'; icon = ICON.ok; }
			else if (c.pass === false) { cls = c.sev === 'bad' ? 'bad' : 'warn'; icon = c.sev === 'bad' ? ICON.bad : ICON.warn; }
			else { cls = 'na'; icon = ICON.na; }
			return '<div class="fd-check ' + cls + '">' + icon + c.html + '</div>';
		}
		function checksHtml(list) {
			return '<div class="fd-checks">' + list.map(checkRowHtml).join('') + '</div>';
		}
		function periodSuffix() { return PERIOD ? ' ' + esc(PERIOD) : ''; }

		/* ───────── 미니 게이지 (PER / PBR) ───────── */
		function gaugeHtml(label, val, max, limit, unit, midLabel, maxLabel) {
			var has = val !== null;
			var cls = !has ? ' hidden' : (val <= limit ? '' : (val <= limit * 1.3 ? ' amber' : ' bad'));
			var pos = has ? Math.max(1.5, Math.min(98.5, val / max * 100)) : 0;
			var valTxt = has ? fmt(val, 2) : '—';
			var fs = valTxt.length >= 8 ? 11.5 : (valTxt.length >= 6 ? 13 : 15.5);
			return '<div class="fd-gauge">' +
				'<div class="fd-g-top"><span class="fd-g-label">' + label + '</span><span class="fd-g-val' + (has ? '' : ' empty') + '" style="font-size:' + fs + 'px">' + valTxt + (has ? '<small>' + unit + '</small>' : '') + '</span></div>' +
				'<div class="fd-g-track"><div class="fd-g-zone" style="width:' + (limit / max * 100) + '%"></div><div class="fd-g-marker' + cls + '" style="left:' + pos.toFixed(1) + '%"></div></div>' +
				'<div class="fd-g-scale"><span class="s0">0</span><span class="sm pass">' + midLabel + '</span><span class="s1">' + maxLabel + '</span></div>' +
				(has ? '' : '<div class="fd-g-empty">데이터 없음</div>') +
				'</div>';
		}

		/* ───────── 세로 막대 차트 (SVG) ───────── */
		var GRAD_N = 0;
		function barChart(cfg) {
			var series = cfg.series || [];
			var vs = series.map(function (r) { return r.val; }).filter(function (v) { return v !== null; });
			if (!vs.length) return '<div class="fd-empty-chart">' + (cfg.emptyText || '데이터 없음') + '</div>';
			var H = 118, top = 16, base = 92, yearY = 112;
			var minV = Math.min.apply(null, [0].concat(vs));
			var maxV = Math.max.apply(null, [0].concat(vs));
			var refs = [maxV];
			if (cfg.threshold) refs.push(cfg.threshold.value);
			if (cfg.band) { refs.push(cfg.band.lo); refs.push(cfg.band.hi); }
			var topVal = Math.max.apply(null, refs.concat([1]));
			var hasNeg = minV < 0;
			var zeroY = hasNeg ? 70 : base;
			var posRoom = zeroY - top;
			var scalePos = posRoom / (topVal * 1.12);
			var scaleNeg = hasNeg ? (base - zeroY) / Math.max(0.001, -minV) : 0;
			function y(v) { return v >= 0 ? zeroY - v * scalePos : zeroY + (-v) * scaleNeg; }
			var plotL = 12, plotR = 314, slot = (plotR - plotL) / Math.max(1, series.length);
			var bw = Math.min(38, slot * 0.54);
			var gid = 'fdg' + (++GRAD_N);
			var gm = cfg.gradMain || ['#3B82F6', '#2563EB'];
			var fillMap = { main: 'url(#' + gid + 'M)', warn: 'url(#' + gid + 'W)', muted: '#C7D9FB', neg: '#FCA5A5' };
			var svg = '<svg class="fd-chart" viewBox="0 0 326 ' + H + '" role="img" aria-label="' + esc(cfg.aria || '차트') + '">';
			svg += '<defs><linearGradient id="' + gid + 'M" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="' + gm[0] + '"/><stop offset="1" stop-color="' + gm[1] + '"/></linearGradient>';
			svg += '<linearGradient id="' + gid + 'W" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#FBBF24"/><stop offset="1" stop-color="#F59E0B"/></linearGradient></defs>';
			for (var g = 1; g <= 2; g++) {
				var gy = zeroY - posRoom * g / 3;
				svg += '<line x1="12" y1="' + gy.toFixed(1) + '" x2="314" y2="' + gy.toFixed(1) + '" stroke="#F1F5F9" stroke-width="1"/>';
			}
			svg += '<line x1="12" y1="' + zeroY + '" x2="314" y2="' + zeroY + '" stroke="#E2E8F0" stroke-width="1"/>';
			if (cfg.band) {
				var yHi = y(cfg.band.hi), yLo = y(cfg.band.lo);
				svg += '<rect x="12" y="' + yHi.toFixed(1) + '" width="302" height="' + Math.max(1, yLo - yHi).toFixed(1) + '" rx="4" fill="rgba(22,163,74,.09)"/>';
				svg += '<line x1="12" y1="' + yHi.toFixed(1) + '" x2="314" y2="' + yHi.toFixed(1) + '" stroke="#86EFAC" stroke-width="1.2" stroke-dasharray="4 3"/>';
				svg += '<line x1="12" y1="' + yLo.toFixed(1) + '" x2="314" y2="' + yLo.toFixed(1) + '" stroke="#86EFAC" stroke-width="1.2" stroke-dasharray="4 3"/>';
			}
			if (cfg.threshold) {
				var th = cfg.threshold, ty = y(th.value);
				svg += '<line x1="12" y1="' + ty.toFixed(1) + '" x2="314" y2="' + ty.toFixed(1) + '" stroke="' + th.color + '" stroke-opacity=".65" stroke-width="1.4" stroke-dasharray="4 4"/>';
				if (th.label && th.labelPos !== 'none') {
					var lc = th.labelColor || th.color;
					if (th.labelPos === 'left') {
						svg += '<text x="12" y="' + (ty - 4).toFixed(1) + '" font-size="9" font-weight="700" fill="' + lc + '">' + esc(th.label) + '</text>';
					} else {
						svg += '<text x="314" y="' + (ty - 4).toFixed(1) + '" text-anchor="end" font-size="9" font-weight="700" fill="' + lc + '">' + esc(th.label) + '</text>';
					}
				}
			}
			series.forEach(function (r, i) {
				var cx = plotL + slot * (i + 0.5);
				var isLast = i === series.length - 1;
				var v = r.val;
				if (v === null) {
					svg += '<text x="' + cx.toFixed(1) + '" y="' + (zeroY - 5) + '" text-anchor="middle" font-size="11" font-weight="700" fill="#9AA3AF">—</text>';
				} else {
					var x = cx - bw / 2, yb = y(v);
					if (Math.abs(yb - zeroY) < 1) yb = zeroY - 1;
					var rr = Math.min(6, bw / 2, Math.abs(yb - zeroY) / 2);
					var token = cfg.barFill ? cfg.barFill(v, isLast) : (isLast ? 'main' : 'muted');
					var fill = fillMap[token] || fillMap.muted;
					if (v >= 0) {
						svg += '<path d="M' + x.toFixed(1) + ',' + zeroY + ' V' + (yb + rr).toFixed(1) + ' Q' + x.toFixed(1) + ',' + yb.toFixed(1) + ' ' + (x + rr).toFixed(1) + ',' + yb.toFixed(1) + ' H' + (x + bw - rr).toFixed(1) + ' Q' + (x + bw).toFixed(1) + ',' + yb.toFixed(1) + ' ' + (x + bw).toFixed(1) + ',' + (yb + rr).toFixed(1) + ' V' + zeroY + ' Z" fill="' + fill + '"/>';
					} else {
						svg += '<path d="M' + x.toFixed(1) + ',' + zeroY + ' V' + (yb - rr).toFixed(1) + ' Q' + x.toFixed(1) + ',' + yb.toFixed(1) + ' ' + (x + rr).toFixed(1) + ',' + yb.toFixed(1) + ' H' + (x + bw - rr).toFixed(1) + ' Q' + (x + bw).toFixed(1) + ',' + yb.toFixed(1) + ' ' + (x + bw).toFixed(1) + ',' + (yb - rr).toFixed(1) + ' V' + zeroY + ' Z" fill="' + fill + '"/>';
					}
					var ly = v >= 0 ? (yb - 6) : (zeroY - 5);
					var lfill = cfg.labelFill ? cfg.labelFill(v, isLast) : (isLast ? '#1D4ED8' : '#334155');
					var lcls = (v >= 0 && cfg.halo && Math.abs(yb - (cfg.threshold ? y(cfg.threshold.value) : -999)) < 14) ? ' class="fd-halo"' : '';
					svg += '<text x="' + cx.toFixed(1) + '" y="' + ly.toFixed(1) + '" text-anchor="middle" font-size="' + (isLast ? 11.5 : 11) + '" font-weight="800" fill="' + lfill + '"' + lcls + '>' + esc(cfg.labelFmt(v)) + '</text>';
				}
				svg += '<text x="' + cx.toFixed(1) + '" y="' + yearY + '" text-anchor="middle" font-size="11" font-weight="' + (isLast ? 800 : 600) + '" fill="' + (isLast ? '#2563EB' : '#6B7684') + '">' + esc(r.year) + '</text>';
			});
			svg += '</svg>';
			return svg;
		}

		function roeChartHtml() {
			var passAvg = roeAvg !== null && roeAvg >= 10;
			return barChart({
				series: S.roe, aria: '연도별 ROE 막대 차트', emptyText: 'ROE 데이터가 없어요',
				threshold: { value: 10, label: '기준 10%', labelPos: 'none', color: '#2563EB' },
				gradMain: ['#3B82F6', '#2563EB'],
				labelFmt: function (v) { return fmt(v, 2) + '%'; },
				barFill: function (v, isLast) { if (v < 0) return 'neg'; return isLast ? (passAvg ? 'main' : 'warn') : 'muted'; },
				labelFill: function (v, isLast) { if (v < 0) return '#B91C1C'; if (!isLast) return '#334155'; return passAvg ? '#1D4ED8' : '#B45309'; }
			});
		}
		function divYieldChartHtml() {
			var passY = divYield !== null && divYield >= 3.5;
			return barChart({
				series: S.divYield, aria: '연도별 배당수익률 막대 차트', emptyText: '배당수익률 데이터가 없어요',
				threshold: { value: 3.5, label: '기준 3.5%', labelPos: 'left', color: '#DC2626' },
				gradMain: ['#3B82F6', '#2563EB'],
				labelFmt: function (v) { return fmt(v, 2) + '%'; },
				barFill: function (v, isLast) { return isLast ? (passY ? 'main' : 'warn') : 'muted'; },
				labelFill: function (v, isLast) { if (!isLast) return '#1E3A8A'; return passY ? '#1D4ED8' : '#B45309'; }
			});
		}
		function payoutChartHtml() {
			return barChart({
				series: S.payout, aria: '연도별 배당성향 막대 차트', emptyText: '배당성향 데이터가 없어요',
				band: { lo: 20, hi: 60 },
				gradMain: ['#3B82F6', '#2563EB'],
				labelFmt: function (v) { return fmt(v, 2) + '%'; },
				barFill: function (v, isLast) { var inB = v >= 20 && v <= 60; if (!inB) return 'warn'; return isLast ? 'main' : 'muted'; },
				labelFill: function (v, isLast) { var inB = v >= 20 && v <= 60; if (!inB) return '#B45309'; return isLast ? '#1D4ED8' : '#191F28'; }
			});
		}
		function opMarginChartHtml() {
			var passAvg = opAvg !== null && opAvg >= 8;
			return barChart({
				series: S.opMargin, aria: '연도별 영업이익률 막대 차트', emptyText: '영업이익률 데이터가 없어요',
				threshold: { value: 8, label: '기준 8%', labelPos: 'right', color: '#F59E0B', labelColor: '#B45309' },
				gradMain: ['#3B82F6', '#2563EB'],
				labelFmt: function (v) { return fmt(v, 2) + '%'; },
				barFill: function (v, isLast) { if (v < 0) return 'neg'; return isLast ? (passAvg ? 'main' : 'warn') : 'muted'; },
				labelFill: function (v, isLast) { if (v < 0) return '#B91C1C'; if (!isLast) return '#334155'; return passAvg ? '#1D4ED8' : '#B45309'; }
			});
		}

		/* ───────── 부채비율 수평 막대 차트 (SVG) ───────── */
		function debtChartHtml() {
			var series = S.debt;
			var vs = nums(series);
			if (!vs.length) return '<div class="fd-empty-chart">부채비율 데이터가 없어요</div>';
			var xs = 44, xe = 316, H = 100;
			var maxV = Math.max.apply(null, vs.concat([150]));
			var xMax = Math.max(150, maxV) * 1.07;
			function X(v) { return xs + Math.min(v, xMax) / xMax * (xe - xs); }
			var thX = X(150);
			var svg = '<svg class="fd-chart" viewBox="0 0 326 ' + H + '" role="img" aria-label="연도별 부채비율 수평 막대 차트">';
			svg += '<rect x="' + xs + '" y="8" width="' + (thX - xs).toFixed(1) + '" height="86" rx="7" fill="rgba(22,163,74,.07)"/>';
			svg += '<rect x="' + thX.toFixed(1) + '" y="8" width="' + (xe - thX).toFixed(1) + '" height="86" rx="7" fill="rgba(220,38,38,.06)"/>';
			svg += '<line x1="' + thX.toFixed(1) + '" y1="6" x2="' + thX.toFixed(1) + '" y2="94" stroke="#16A34A" stroke-opacity=".55" stroke-width="1.3" stroke-dasharray="4 4"/>';
			svg += '<text x="' + (thX - 4).toFixed(1) + '" y="6.5" text-anchor="end" font-size="9" font-weight="700" fill="#16A34A">기준 150%</text>';
			series.forEach(function (r, i) {
				var by = 12 + i * 22;
				var isLast = i === series.length - 1;
				svg += '<text x="0" y="' + (by + 10.8).toFixed(1) + '" font-size="11" font-weight="' + (isLast ? 800 : 600) + '" fill="' + (isLast ? '#2563EB' : '#6B7684') + '">' + esc(r.year) + '</text>';
				if (r.val === null) {
					svg += '<text x="' + (xs + 4) + '" y="' + (by + 10.8).toFixed(1) + '" font-size="11" font-weight="700" fill="#9AA3AF">—</text>';
					return;
				}
				var w = Math.max(2, X(r.val) - xs);
				var over = r.val > 150;
				var fill = isLast ? (over ? '#DC2626' : '#2563EB') : (over ? '#FCA5A5' : '#BFD4FA');
				svg += '<rect x="' + xs + '" y="' + by + '" width="' + w.toFixed(1) + '" height="14" rx="7" fill="' + fill + '"/>';
				var lx = xs + w + 6, anchor = 'start';
				var lfill = over ? '#B91C1C' : (isLast ? '#1D4ED8' : '#334155');
				if (lx > 270) {
					lx = Math.min(xe - 4, xs + w - 4); anchor = 'end';
					lfill = isLast ? '#FFFFFF' : (over ? '#7F1D1D' : '#334155');
				}
				svg += '<text x="' + lx.toFixed(1) + '" y="' + (by + 10.9).toFixed(1) + '"' + (anchor === 'end' ? ' text-anchor="end"' : '') + ' font-size="11" font-weight="800" fill="' + lfill + '">' + fmt(r.val, 2) + '%</text>';
			});
			svg += '</svg>';
			return svg;
		}

		/* ───────── 수익성 콤보 차트 (매출 막대 + 영업이익 선) ───────── */
		function comboChartHtml() {
			var rmap = byYearMap(S.revenue), omap = byYearMap(S.opProfit);
			var years = YEARS.filter(function (y) { return rmap[y] !== undefined || omap[y] !== undefined; });
			if (!years.length) return '<div class="fd-empty-chart">실적 데이터가 없어요</div>';
			var revs = years.map(function (y) { return rmap[y] === undefined ? null : rmap[y]; });
			var ops = years.map(function (y) { return omap[y] === undefined ? null : omap[y]; });
			var rv = revs.filter(function (v) { return v !== null; });
			var ov = ops.filter(function (v) { return v !== null; });
			if (!rv.length && !ov.length) return '<div class="fd-empty-chart">실적 데이터가 없어요</div>';
			var maxRev = rv.length ? Math.max.apply(null, rv) : 0;
			var opMax = ov.length ? Math.max.apply(null, [0].concat(ov)) : 0;
			var opMin = ov.length ? Math.min.apply(null, [0].concat(ov)) : 0;
			var hasNeg = opMin < 0;
			var plotTop = 20, zeroY = hasNeg ? 96 : 118, negBottom = hasNeg ? 122 : 118;
			var yearY = hasNeg ? 141 : 136, opLabelY = hasNeg ? 155 : 150, H = hasNeg ? 161 : 156;
			var scaleRev = maxRev > 0 ? (zeroY - plotTop) / (maxRev * 1.07) : 0.0001;
			var scaleOpPos = opMax > 0 ? (zeroY - plotTop - 2) / (opMax * 1.1) : 0.0001;
			var scaleOpNeg = opMin < 0 ? (negBottom - zeroY) / Math.abs(opMin) : 0.0001;
			function yRev(v) { return zeroY - v * scaleRev; }
			function yOp(v) { return v >= 0 ? zeroY - v * scaleOpPos : zeroY + (-v) * scaleOpNeg; }
			var plotL = 12, plotR = 314, slot = (plotR - plotL) / Math.max(1, years.length);
			var bw = Math.min(34, slot * 0.46);
			var barJo = maxRev >= 50000;   // 5조 이상 큰 기업만 차트 막대를 조 단위로 (중소형은 억 단위 유지)
			function moneyBar(v) { return barJo ? fmt(v / 10000, 1) : Math.round(v).toLocaleString('ko-KR'); }
			var gid = 'fdg' + (++GRAD_N);
			var svg = '<svg class="fd-chart" viewBox="0 0 326 ' + H + '" role="img" aria-label="연도별 매출액 막대와 영업이익 선 차트">';
			svg += '<defs><linearGradient id="' + gid + 'R" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#7FAEF8"/><stop offset="1" stop-color="#4C8DF3"/></linearGradient></defs>';
			for (var g = 1; g <= 4; g++) {
				var gy = zeroY - (zeroY - plotTop) * g / 4.4;
				svg += '<line x1="12" y1="' + gy.toFixed(1) + '" x2="314" y2="' + gy.toFixed(1) + '" stroke="#F1F5F9" stroke-width="1"/>';
			}
			svg += '<line x1="12" y1="' + zeroY + '" x2="314" y2="' + zeroY + '" stroke="#E2E8F0" stroke-width="1"/>';
			years.forEach(function (yr, i) {
				var cx = plotL + slot * (i + 0.5), isLast = i === years.length - 1;
				var v = revs[i];
				if (v !== null) {
					var x = cx - bw / 2, yt = yRev(v), rr = Math.min(6, bw / 2, Math.max(0.5, (zeroY - yt) / 2));
					svg += '<path d="M' + x.toFixed(1) + ',' + zeroY + ' V' + (yt + rr).toFixed(1) + ' Q' + x.toFixed(1) + ',' + yt.toFixed(1) + ' ' + (x + rr).toFixed(1) + ',' + yt.toFixed(1) + ' H' + (x + bw - rr).toFixed(1) + ' Q' + (x + bw).toFixed(1) + ',' + yt.toFixed(1) + ' ' + (x + bw).toFixed(1) + ',' + (yt + rr).toFixed(1) + ' V' + zeroY + ' Z" fill="' + (isLast ? 'url(#' + gid + 'R)' : '#C7D9FB') + '"/>';
					svg += '<text x="' + cx.toFixed(1) + '" y="' + (yt - 7).toFixed(1) + '" text-anchor="middle" font-size="' + (isLast ? 11.5 : 11) + '" font-weight="800" fill="' + (isLast ? '#1D4ED8' : '#334155') + '">' + esc(moneyBar(v)) + '</text>';
				} else {
					svg += '<text x="' + cx.toFixed(1) + '" y="' + (zeroY - 6) + '" text-anchor="middle" font-size="11" font-weight="700" fill="#9AA3AF">—</text>';
				}
			});
			var pts = [];
			years.forEach(function (yr, i) {
				var v = ops[i];
				if (v !== null) pts.push({ x: plotL + slot * (i + 0.5), y: yOp(v), v: v, i: i });
			});
			if (pts.length > 1) {
				svg += '<polyline points="' + pts.map(function (p) { return p.x.toFixed(1) + ',' + p.y.toFixed(1); }).join(' ') + '" fill="none" stroke="#1D4ED8" stroke-width="2.4" stroke-linejoin="round" stroke-linecap="round"/>';
			}
			pts.forEach(function (p) {
				var isLast = p.i === years.length - 1;
				svg += '<circle cx="' + p.x.toFixed(1) + '" cy="' + p.y.toFixed(1) + '" r="4.5" fill="' + (isLast ? '#1D4ED8' : '#FFFFFF') + '" stroke="#1D4ED8" stroke-width="2.4"/>';
			});
			years.forEach(function (yr, i) {
				var cx = plotL + slot * (i + 0.5), isLast = i === years.length - 1, v = ops[i];
				svg += '<text x="' + cx.toFixed(1) + '" y="' + yearY + '" text-anchor="middle" font-size="11" font-weight="' + (isLast ? 800 : 600) + '" fill="' + (isLast ? '#2563EB' : '#6B7684') + '">' + esc(yr) + '</text>';
				if (v !== null) {
					svg += '<text x="' + cx.toFixed(1) + '" y="' + opLabelY + '" text-anchor="middle" font-size="10" font-weight="800" fill="' + (v < 0 ? '#B91C1C' : '#1D4ED8') + '">' + esc(moneyFull(v)) + '</text>';
				} else {
					svg += '<text x="' + cx.toFixed(1) + '" y="' + opLabelY + '" text-anchor="middle" font-size="10" font-weight="700" fill="#9AA3AF">—</text>';
				}
			});
			svg += '</svg>';
			return svg;
		}

		/* ───────── 카테고리별 한 줄 요약 (a-line) ───────── */
		function fracWord(ratio) {
			if (ratio <= 0.22) return '1/5';
			if (ratio <= 0.4) return '1/3';
			if (ratio <= 0.6) return '1/2';
			if (ratio <= 0.8) return '2/3';
			return '1';
		}
		function lineValue() {
			var st = catStatus(cats.value);
			if (st === 'none') return '기업가치 지표가 아직 없어요';
			var passNames = [], failTxt = [];
			if (roeAvg !== null) { if (roeAvg >= 10) passNames.push('ROE'); else failTxt.push('평균 ROE ' + fmt(roeAvg, 2) + '%'); }
			if (per !== null) { if (per <= 20) passNames.push('PER'); else failTxt.push('PER ' + fmt(per, 2) + '배'); }
			if (pbr !== null) { if (pbr <= 1.5) passNames.push('PBR'); else failTxt.push('PBR ' + fmt(pbr, 2) + '배'); }
			if (!failTxt.length) return 'ROE·PER·PBR 모두 기준 통과, 가치 매력이 있어요';
			if (passNames.length) return passNames.join('·') + ' 기준 통과 · ' + failTxt.join('·') + '만 아쉬워요';
			return failTxt.join('·') + ' 모두 기준에 못 미쳐요';
		}
		function lineDividend() {
			var st = catStatus(cats.dividend);
			if (st === 'none') return '배당 지표가 없어요 (무배당 또는 데이터 없음)';
			var yOk = divYield !== null ? divYield >= 3.5 : null;
			var pOk = payout !== null ? (payout >= 20 && payout <= 60) : null;
			if (yOk === true && pOk === true) return '배당수익률·배당성향 모두 기준 통과, 배당 매력이 있어요';
			if (yOk === false && pOk === true) return '배당성향은 안정적, 배당수익률은 기준 미달';
			if (yOk === true && pOk === false) return '배당수익률은 준수, 배당성향은 기준 밖이에요';
			if (yOk === false && pOk === false) return '배당수익률·배당성향 모두 기준 미달이에요';
			if (yOk === null && pOk === true) return '배당성향은 기준 통과, 배당수익률 데이터는 없어요';
			if (yOk === true && pOk === null) return '배당수익률은 기준 통과, 배당성향 데이터는 없어요';
			return '배당 지표 일부만 확인돼요';
		}
		function lineStability() {
			var st = catStatus(cats.stability);
			if (st === 'none') return '안정성 지표가 아직 없어요';
			var dOk = debt !== null ? debt <= 150 : null;
			var oOk = opAvg !== null ? opAvg >= 8 : null;
			if (dOk === true && oOk === true) return '부채비율 ' + fmt(debt, 1) + '%, 기준 150%의 ' + fracWord(debt / 150) + ' 수준으로 매우 안전!';
			if (dOk === true && oOk === false) return '부채비율 ' + fmt(debt, 1) + '%로 안정적, 영업이익률이 기준(8%) 아래예요';
			if (dOk === false && oOk === true) return '영업이익률은 준수, 부채비율 ' + fmt(debt, 1) + '%는 기준을 넘어요';
			if (dOk === false && oOk === false) return '부채비율·영업이익률 모두 주의가 필요해요';
			if (dOk === true) return '부채비율 ' + fmt(debt, 1) + '%로 안정적이에요';
			if (oOk === true) return '영업이익률은 기준을 충족해요';
			return '안정성 지표 일부만 확인돼요';
		}
		function lineProfit() {
			var st = catStatus(cats.profit);
			if (st === 'none') return '실적 데이터가 아직 없어요';
			var rOk = rev !== null ? (revPrev !== null ? rev >= revPrev : true) : null;
			var oOk = op !== null ? (op > 0 && (opPrev === null ? true : op >= opPrev)) : null;
			if (rOk === true && oOk === true) {
				if (opTurn) return '영업이익 흑자 전환, 매출 ' + moneyFull(rev) + '!';
				if (opYoY !== null) return '영업이익 작년보다 ' + signed(opYoY, 1) + '% ' + (opYoY >= 5 ? '반등' : '유지') + ', 매출 ' + moneyFull(rev) + '!';
				return '매출 ' + moneyFull(rev) + '·영업이익 ' + moneyFull(op) + ' 기록!';
			}
			if (rOk === true && oOk === false) return '매출 ' + moneyFull(rev) + '로 성장, 영업이익은 ' + (op !== null && op <= 0 ? '영업손실' : '전년 대비 ' + signed(opYoY !== null ? opYoY : 0, 1) + '% 감소');
			if (rOk === false && oOk === true) return '영업이익은 성장, 매출은 전년 대비 ' + signed(revYoY !== null ? revYoY : 0, 1) + '% 감소';
			if (rOk === false && oOk === false) return '매출·영업이익 모두 둔화 신호가 보여요';
			return '실적 지표 일부만 확인돼요';
		}

		/* ───────── 카테고리 카드 렌더 ───────── */
		function renderCategory(cardId, num, title, key, lineText, bodyHtml) {
			var el = $id(cardId);
			if (!el) return;
			var st = catStatus(cats[key]);
			el.innerHTML = '<div class="fd-a-head"><div class="fd-num-tile">' + num + '</div><h2 class="fd-a-title">' + title + '</h2><span class="fd-badge ' + st + '">' + BADGE_HTML[st] + '</span></div>' +
				'<div class="fd-a-line' + (hasBad(cats[key]) ? ' warn' : '') + '">' + esc(lineText) + '</div>' +
				bodyHtml + checksHtml(cats[key]);
		}

		function renderValueCard() {
			var crCls = roeAvg === null ? ' gray' : (roeAvg >= 10 ? '' : ' amber');
			var crTxt = roeAvg === null ? '데이터 없음' : (roeN >= 4 ? '4년 평균 ' : roeN + '년 평균 ') + fmt(roeAvg, 2) + '% (기준 10%)';
			var body = '<div class="fd-gauges">' +
					gaugeHtml('최근 PER', per, 40, 20, '배', '기준 20배', '40배') +
					gaugeHtml('최근 PBR', pbr, 3, 1.5, '배', '기준 1.5배', '3.0배') +
				'</div>' +
				'<div class="fd-chart-cap"><span class="cl">ROE (%) · 연간' + periodSuffix() + '</span><span class="cr' + crCls + '">' + crTxt + '</span></div>' +
				roeChartHtml();
			renderCategory('fdCatValue', '1', '기업가치', 'value', lineValue(), body);
		}
		function renderDividendCard() {
			var body;
			if (!nums(S.divYield).length && !nums(S.payout).length) {
				body = '<div class="fd-empty-chart">배당 데이터가 없어요 (무배당 또는 데이터 없음)</div>';
			} else {
				var yCls = divYield === null ? ' gray' : (divYield >= 3.5 ? ' green' : ' amber');
				var pOkCls = payout === null ? ' gray' : ((payout >= 20 && payout <= 60) ? ' green' : ' amber');
				body = '<div class="fd-chart-cap"><span class="cl">배당수익률 (%) · 연간</span><span class="cr' + yCls + '">기준 3.5% 이상</span></div>' +
					divYieldChartHtml() +
					'<div class="fd-chart-cap" style="margin-top:9px"><span class="cl">배당성향 (%) · 연간</span><span class="cr' + pOkCls + '">기준 20 ~ 60%</span></div>' +
					payoutChartHtml();
			}
			renderCategory('fdCatDividend', '2', '배당', 'dividend', lineDividend(), body);
		}
		function netMarginStripHtml() {
			var cells = S.netMargin.length ? S.netMargin.map(function (r) { return '<b>' + (r.val === null ? '—' : fmt(r.val, 2)) + '</b>'; }) : ['<b>—</b>'];
			return '<div class="fd-strip"><span>순이익률 (%)</span><span class="vals">' + cells.join(' → ') + '</span></div>';
		}
		function renderStabilityCard() {
			var dCls = debt === null ? ' gray' : (debt <= 150 ? ' green' : ' amber');
			var oCls = opAvg === null ? ' gray' : (opAvg >= 8 ? '' : ' amber');
			var oTxt = opAvg === null ? '데이터 없음' : (opN >= 4 ? '4년 평균 ' : opN + '년 평균 ') + fmt(opAvg, 2) + '% (기준 8%)';
			var body = '<div class="fd-chart-cap"><span class="cl">부채비율 (%) · 연간</span><span class="cr' + dCls + '">기준 ≤ 150%</span></div>' +
				debtChartHtml() +
				'<div class="fd-chart-cap" style="margin-top:9px"><span class="cl">영업이익률 (%) · 연간</span><span class="cr' + oCls + '">' + oTxt + '</span></div>' +
				opMarginChartHtml() +
				netMarginStripHtml();
			renderCategory('fdCatStability', '3', '안정성', 'stability', lineStability(), body);
		}
		function yoySub(yoy) {
			if (yoy === null) return { html: '—', cls: 'gray' };
			var up = yoy >= 0;
			return { html: (up ? '▲ ' : '▼ ') + fmt(Math.abs(yoy), 1) + '% YoY', cls: up ? '' : 'down' };
		}
		function statTileHtml(label, valueHtml, subHtml, subCls) {
			return '<div class="fd-stat"><div class="lb">' + label + '</div><div class="vl">' + valueHtml + '</div><div class="sb' + (subCls ? ' ' + subCls : '') + '">' + subHtml + '</div></div>';
		}
		function renderProfitCard() {
			var body;
			if (!nums(S.revenue).length && !nums(S.opProfit).length) {
				body = '<div class="fd-empty-chart">실적 데이터가 없어요</div>';
			} else {
				var rSub = yoySub(revYoY);
				var opSubHtml, opSubCls = '';
				if (op === null) { opSubHtml = '—'; opSubCls = 'gray'; }
				else if (op <= 0) { opSubHtml = '영업손실'; opSubCls = 'down'; }
				else if (opTurn) { opSubHtml = '흑자 전환'; }
				else if (opYoY !== null) { var os = yoySub(opYoY); opSubHtml = os.html; opSubCls = os.cls; }
				else { opSubHtml = '최근 흑자'; }
				var statRow = '<div class="fd-stat-row">' +
					statTileHtml('매출액 (' + (revYear || '—') + ')', moneyStatHtml(rev), rSub.html, rSub.cls) +
					statTileHtml('영업이익 (' + (opYear || '—') + ')', moneyStatHtml(op), opSubHtml, opSubCls) +
					statTileHtml('영업이익률 (' + (opMarginYear || '—') + ')', opMarginLatest !== null ? fmt(opMarginLatest, 2) + '<small>%</small>' : '—', opAvg !== null ? (opN >= 4 ? '4년 평균 ' : opN + '년 평균 ') + fmt(opAvg, 2) + '%' : '—', 'gray') +
				'</div>';
				var unitTxt = (nums(S.revenue).length && Math.max.apply(null, nums(S.revenue)) >= 50000) ? '조원' : '억원';
				var legend = '<span class="cl"><span style="display:inline-block;width:8px;height:8px;border-radius:2px;background:#AFC8F8;margin-right:3px;vertical-align:-0.5px"></span>매출액(' + unitTxt + ')<span style="display:inline-block;width:11px;height:2.5px;border-radius:2px;background:#1D4ED8;margin:0 3px 0 8px;vertical-align:2px"></span>영업이익</span>';
				var crTxt, crCls;
				if (opTurn) { crTxt = '영업이익 흑자 전환'; crCls = 'green'; }
				else if (opYoY !== null) { crTxt = (prevYear(S.opProfit) || '') + '→' + (opYear || '') + ' 영업이익 ' + signed(opYoY, 1) + '%'; crCls = opYoY >= 0 ? 'green' : 'amber'; }
				else { crTxt = '전년 비교 데이터 없음'; crCls = 'gray'; }
				body = statRow +
					'<div class="fd-chart-cap">' + legend + '<span class="cr ' + crCls + '">' + esc(crTxt) + '</span></div>' +
					comboChartHtml();
			}
			renderCategory('fdCatProfit', '4', '수익성', 'profit', lineProfit(), body);
		}

		/* ───────── 종합 신호등 요약 카드 ───────── */
		function conclusionText(total, passed) {
			if (!total) return '재무 지표가 부족해 신호등을 계산할 수 없어요';
			if (passed === total) return '모든 기준 통과, 신호등이 전부 초록불이에요';
			var weak = [];
			allChecks.forEach(function (c) { if (c.pass === false && weak.indexOf(c.short) < 0) weak.push(c.short); });
			var weakText = weak.slice(0, 3).join('·');
			var strong = [];
			if (catStatus(cats.stability) === 'good') strong.push('재무 탄탄');
			if (catStatus(cats.profit) === 'good') strong.push(opTurn ? '흑자 전환' : (opYoY !== null && opYoY >= 20 ? '실적 반등 중' : '실적 호조'));
			if (catStatus(cats.value) === 'good') strong.push('가치 매력');
			if (catStatus(cats.dividend) === 'good') strong.push('배당 넉넉');
			var rate = passed / total;
			if (rate >= 0.7) {
				return strong.length ? strong.slice(0, 2).join('·') + ', ' + weakText + '만 아쉽네요' : '대체로 양호, ' + weakText + '만 아쉽네요';
			}
			if (rate >= 0.4) return '기본기는 괜찮지만 ' + weakText + ' 신호가 아쉬워요';
			return '주의 신호가 많아요. ' + weakText + '부터 확인하세요';
		}
		function renderSummary() {
			var el = $id('fdSummaryCard');
			if (!el) return;
			var validChecks = allChecks.filter(function (c) { return c.pass !== null; });
			var total = validChecks.length;
			var passed = validChecks.filter(function (c) { return c.pass === true; }).length;
			var chips = ['value', 'dividend', 'stability', 'profit'].map(function (k) {
				var st = catStatus(cats[k]);
				var name = { value: '기업가치', dividend: '배당', stability: '안정성', profit: '수익성' }[k];
				return '<div class="fd-sig ' + st + '"><span class="name">' + name + '</span><span class="st"><i></i>' + STATUS_LABEL[st] + '</span></div>';
			}).join('');
			var html = '<div class="fd-sum-top"><div class="fd-sum-title"><span class="fd-dot"></span>종합 투자 신호등</div><div class="fd-sum-period">' + (PERIOD ? esc(PERIOD) + ' 연간 기준' : '연간 기준') + '</div></div>';
			if (!total) {
				html += '<div class="fd-empty-score">재무 지표가 없어 신호등을 켤 수 없어요</div>';
			} else {
				var w = Math.round(passed / total * 1000) / 10;
				html += '<div class="fd-sum-score"><div class="fd-score-num"><span class="big">' + passed + '</span><span class="of">/ ' + total + '</span><span class="fd-pass-pill">통과</span></div>' +
					'<div class="fd-score-bar-wrap"><div class="fd-score-track"><div class="fd-score-fill" style="width:' + w + '%"></div></div><div class="fd-score-cap">' + total + '개 기준 중 ' + passed + '개 충족</div></div></div>';
			}
			html += '<div class="fd-signals">' + chips + '</div><div class="fd-conclusion">' + esc(conclusionText(total, passed)) + '</div>';
			el.innerHTML = html;
		}

		function renderAll() {
			renderSummary();
			renderValueCard();
			renderDividendCard();
			renderStabilityCard();
			renderProfitCard();
			var fn = $id('fdFootnote');
			if (fn) fn.textContent = '재무 데이터 ' + (PERIOD ? PERIOD + ' 연간' : '연간') + ' · ' + TODAY + ' 조회 · 투자 판단의 참고용';
		}
		try {
			renderAll();
		} catch (e) {
			if (window.console && console.error) console.error('FD render error', e);
		}
	})();
	</script>
</div>

<!-- menu_left -->
<?php
if ("C" == $siteType) {
	include("./recommendEps/include/menu_left.php");
} else {
	include("./include/menu_left.php");
}
?>
<!-- footer -->
<?php
ob_start();
include("./include/footer.php");
$ftFooter = ob_get_clean();
$ftFooter = str_replace('http://wcs.naver.net/wcslog.js', 'https://wcs.naver.net/wcslog.js', $ftFooter);
echo $ftFooter;
?>
<!-- search panel -->
<?php
include("./include/menu_search.php");
?>
</div>
</body>
</html>
