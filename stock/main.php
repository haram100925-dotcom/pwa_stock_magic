<?php
header('Content-Type: text/html;charset=utf-8'); //header() 

ob_start();
include("./include/header.php");
$ftHeader = ob_get_clean();
// 메인에서만: 혼합콘텐츠(http://) 폰트 주소를 https로 바꾸고, 핀테크 메인 CSS를 head에 넣고, body에 스코프 클래스를 붙인다. (header.php 파일 자체는 수정하지 않음)
$ftHeader = str_replace('http://fonts.googleapis.com', 'https://fonts.googleapis.com', $ftHeader);
$ftHeader = str_replace('</head>', '<link rel="stylesheet" href="/stock/css/fintech_main.css?v=20261225b" />' . "\n" . '</head>', $ftHeader);
$ftHeader = str_replace('<body>', '<body class="ft-main-page">', $ftHeader);
echo $ftHeader;
?>
<!-- content -->
<div class="ui-content jqm-content ft-content">

	<!-- ── 컴팩트 히어로 ── -->
	<section class="hero">
		<h1 class="hero-title"><em>신마법공식</em> · 가치투자 퀀트</h1>
		<p class="hero-sub">PBR·GP/A·PER·ROA로 찾는 저평가 우량주 — 4대 공식 한눈에</p>
		<a class="search-pill" href="#stockSearchPanel" data-rel="panel" data-ajax="false" onclick="stockDateTotal(); return false;">
			<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/></svg>
			<span>종목명 · 종목코드 검색</span>
		</a>
	</section>

	<!-- ── 4대 투자 공식 ── -->
	<div class="sec-head">
		<span class="sec-title">4대 투자 공식</span>
		<span class="sec-note">전 종목 · 코스피 · 코스닥</span>
	</div>

	<!-- 3-1. 신마법공식 TOP 100 -->
	<section class="card" id="formula-new">
		<div class="card-head">
			<span class="tile blue" aria-hidden="true">
				<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M5 19v-6M12 19V6M19 19v-9"/></svg>
			</span>
			<div class="head-txt">
				<div class="ttl">신마법공식 <span class="accent">TOP 100</span></div>
				<div class="sub"><b>PBR↓ · GP/A↑</b></div>
			</div>
			<a href="#popupCloseRight" data-rel="popup" class="info" role="button" aria-label="신마법공식 기준 보기">!</a>
		</div>

		<div class="seg" role="tablist" aria-label="신마법공식 시장 선택">
			<a class="on" href="/stock/magicNewList.php" data-ajax="false">전 종목</a>
			<a href="/stock/magicNewList.php?type=1" data-ajax="false">코스피</a>
			<a href="/stock/magicNewList.php?type=2" data-ajax="false">코스닥</a>
		</div>

		<div class="links">
			<a class="lbtn" href="https://now24.tistory.com/126" target="_blank" rel="noopener" data-ajax="false">
				<span class="new">NEW</span>
				<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 17l6-6 4 4 8-8"/><path d="M15 7h6v6"/></svg>
				12월 TOP 10 분석
			</a>
			<a class="lbtn" href="https://now24.tistory.com/110" target="_blank" rel="noopener" data-ajax="false">
				<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 17l6-6 4 4 8-8"/><path d="M15 7h6v6"/></svg>
				2023~2026 수익률
			</a>
		</div>
	</section>

	<div data-role="popup" id="popupCloseRight" class="ui-content ft-popup" style="max-width:340px">
		<a href="#" data-rel="back" class="ui-btn ui-corner-all ui-shadow ui-btn-a ui-icon-delete ui-btn-icon-notext ui-btn-right">Close</a>
		<h3 class="ft-popup-title">※ 신 마법공식 ※</h3>
		<ul class="ft-popup-list">
			<li>시가총액 500억 이상 종목</li>
			<li>상장 주식수 1,500만 개 이상</li>
			<li>배당수익률 0% 이상 종목</li>
			<li>PBR 100배 이하 종목</li>
			<li>금융·보험 업종 제외</li>
			<li>관심종목 제외</li>
			<li>GP/A = 영업이익 / 자산총계</li>
			<li>영업이익 = 매출총이익 − (판매비 + 관리비)</li>
			<li>PBR 낮은 순 · GP/A 높은 순 합산 100위 선정</li>
		</ul>
	</div>

	<!-- 3-2. 벤저민 그레이엄 (가치투자) -->
	<section class="card" id="formula-graham">
		<div class="card-head">
			<span class="tile gold" aria-hidden="true">
				<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7 3v5.2c0 4.4-2.9 7.6-7 9.8-4.1-2.2-7-5.4-7-9.8V6l7-3z"/><path d="m9 12 2.2 2.2L15.2 10"/></svg>
			</span>
			<div class="head-txt">
				<div class="ttl">벤저민 그레이엄 <span class="sub-inline">(가치투자)</span></div>
				<div class="sub"><b>PBR↓ · PER↓ · 배당↑</b></div>
			</div>
			<a href="#popupCloseRight3" data-rel="popup" class="info" role="button" aria-label="벤저민 그레이엄 기준 보기">!</a>
		</div>

		<a class="gold" href="https://now24.tistory.com/112" target="_blank" rel="noopener" data-ajax="false">
			<svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.5l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.1 1.2-6.5L2.5 9.4l6.6-.9 2.9-6z"/></svg>
			<b>앱추천공식 중 최고수익</b>
			<span class="dot">·</span>
			<span class="t">2019–2025 성과 보기</span>
			<span class="go">
				<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
			</span>
		</a>

		<div class="seg" role="tablist" aria-label="벤저민 그레이엄 시장 선택">
			<a class="on" href="/stock/contrarianList.php" data-ajax="false">전 종목</a>
			<a href="/stock/contrarianList.php?type=1" data-ajax="false">코스피</a>
			<a href="/stock/contrarianList.php?type=2" data-ajax="false">코스닥</a>
		</div>
	</section>

	<div data-role="popup" id="popupCloseRight3" class="ui-content ft-popup" style="max-width:340px">
		<a href="#" data-rel="back" class="ui-btn ui-corner-all ui-shadow ui-btn-a ui-icon-delete ui-btn-icon-notext ui-btn-right">Close</a>
		<h3 class="ft-popup-title">※ 벤저민 그레이엄(가치투자) ※</h3>
		<ul class="ft-popup-list">
			<li>주당 순자산 170억 이상</li>
			<li>시가총액 500억 이상 종목</li>
			<li>상장 주식수 1,000만 개 이상</li>
			<li>PER 15 이하</li>
			<li>PBR 1.5 미만</li>
			<li>PBR × PER 22를 넘지 않을 것</li>
			<li>PBR·PER 낮은 순, 배당수익률 높은 순 정렬</li>
		</ul>
	</div>

	<!-- 3-3. 마법공식 TOP 100 -->
	<section class="card" id="formula-magic">
		<div class="card-head">
			<span class="tile navy" aria-hidden="true">
				<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l2.2 5.6L20 11l-5.8 2.4L12 19l-2.2-5.6L4 11l5.8-2.4L12 3z"/></svg>
			</span>
			<div class="head-txt">
				<div class="ttl">마법공식 <span class="accent">TOP 100</span></div>
				<div class="sub"><b>PER↓ · ROA↑</b></div>
			</div>
			<a href="#popupCloseRight5" data-rel="popup" class="info" role="button" aria-label="마법공식 투자 전략 보기">!</a>
		</div>

		<div class="seg" role="tablist" aria-label="마법공식 시장 선택">
			<a class="on" href="/stock/magicList.php" data-ajax="false">전 종목</a>
			<a href="/stock/magicList.php?type=1" data-ajax="false">코스피</a>
			<a href="/stock/magicList.php?type=2" data-ajax="false">코스닥</a>
		</div>
	</section>

	<div data-role="popup" id="popupCloseRight5" class="ui-content ft-popup" style="max-width:340px">
		<a href="#" data-rel="back" class="ui-btn ui-corner-all ui-shadow ui-btn-a ui-icon-delete ui-btn-icon-notext ui-btn-right">Close</a>
		<h3 class="ft-popup-title">※ 마법공식 투자 전략 ※</h3>
		<ol class="ft-popup-steps">
			<li><b>1단계:</b> 1년 동안 투자할 금액을 설정한다.</li>
			<li><b>2단계:</b> 마법공식에 의해 순위가 매겨진 기업의 리스트를 얻는다.</li>
			<li><b>3단계:</b> 설정자금의 20~33%로 최상위 등수의 5~7개 기업의 주식을 구매한다.</li>
			<li><b>4단계:</b> 설정자금이 소진될 때까지 2~3개월마다 2·3단계를 반복한다. (9~10개월 후면 20~30개 기업으로 구성된 마법공식 포트폴리오가 완성된다)</li>
			<li><b>5단계:</b> 각각의 개별주식은 1년 동안 보유한 후에 매도한다.</li>
			<li><b>6단계:</b> 매도한 자금으로 다시 같은 수의 새로운 기업을 구매한다.</li>
			<li><b>7단계:</b> 이 과정을 수년 동안 반복한다.</li>
		</ol>
	</div>

	<!-- 3-4. 피터 린치 (이기는 투자) -->
	<section class="card" id="formula-lynch">
		<div class="card-head">
			<span class="tile green" aria-hidden="true">
				<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M3 17l6-6 4 4 8-8"/><path d="M15 7h6v6"/></svg>
			</span>
			<div class="head-txt">
				<div class="ttl">피터 린치 <span class="sub-inline">(이기는 투자)</span></div>
				<div class="sub"><b>ROE↑ · ROA↑</b></div>
			</div>
			<a href="#popupCloseRight4" data-rel="popup" class="info" role="button" aria-label="피터 린치 기준 보기">!</a>
		</div>

		<div class="seg" role="tablist" aria-label="피터 린치 시장 선택">
			<a class="on" href="/stock/winList.php" data-ajax="false">전 종목</a>
			<a href="/stock/winList.php?type=1" data-ajax="false">코스피</a>
			<a href="/stock/winList.php?type=2" data-ajax="false">코스닥</a>
		</div>

		<div class="links">
			<a class="lbtn single" href="https://now24.tistory.com/111" target="_blank" rel="noopener" data-ajax="false">
				<span class="new">NEW</span>
				<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 17l6-6 4 4 8-8"/><path d="M15 7h6v6"/></svg>
				3년 실전 누적 성과 분석
			</a>
		</div>
	</section>

	<div data-role="popup" id="popupCloseRight4" class="ui-content ft-popup" style="max-width:340px">
		<a href="#" data-rel="back" class="ui-btn ui-corner-all ui-shadow ui-btn-a ui-icon-delete ui-btn-icon-notext ui-btn-right">Close</a>
		<h3 class="ft-popup-title">※ 피터 린치 (이기는 투자) ※</h3>
		<ul class="ft-popup-list">
			<li>주당 순자산 170억 이상</li>
			<li>상장 주식수 1,500만 개 이상</li>
			<li>배당수익률 0% 이상 종목</li>
			<li>PER / EPS(주당순이익) 증가율 &lt; 1</li>
			<li>PER / 배당수익률 &lt; 4</li>
			<li>EPS 증가율 &lt; 50%</li>
			<li>금융·보험 업종 제외</li>
			<li>ROE 높은 순 · ROA 높은 순 정렬 100위</li>
		</ul>
	</div>

	<!-- ── 광고 슬롯: 기존 쿠팡 배너(AD_320_100) → 애드센스 배너(AD_320_50) ── -->
	<?php
	//다음 광고
	include($mainRoot . "/stock/include/AD_320_50.php");
	?>

	<!-- ── 종목 발굴 · 시장 현황 ── -->
	<div class="sec-head">
		<span class="sec-title">종목 발굴 · 시장 현황</span>
		<span class="sec-note">수급 · 수익성 · 심리 지표</span>
	</div>

	<section class="card" id="stock-pick">
		<div class="card-head">
			<span class="tile blue" aria-hidden="true">
				<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><circle cx="11" cy="11" r="2.4"/><path d="m16.2 16.2 4.3 4.3"/></svg>
			</span>
			<div class="head-txt">
				<div class="ttl">종목발굴 투자</div>
				<div class="sub">수급과 실적으로 오늘의 후보 찾기</div>
			</div>
			<a href="#popupCloseRight2" data-rel="popup" class="info" role="button" aria-label="종목발굴 투자방식 보기">!</a>
		</div>

		<div class="pick-grid">
			<a class="pick" href="/stock/resultStock/samForeignerResult.php" data-ajax="false">
				<span class="pick-ic blue" aria-hidden="true">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4v9"/><path d="m8.5 10 3.5 3.5L15.5 10"/><path d="M5 19h14"/></svg>
				</span>
				<span class="pick-tx">
					<span class="pick-nm">외국인 5일 순매수</span>
					<span class="pick-ds">최근 5일 수급 상위</span>
				</span>
				<svg class="chev" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
			</a>
			<a class="pick" href="/stock/recommendEps/roeTopList.php" data-ajax="false">
				<span class="pick-ic green" aria-hidden="true">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V5"/><path d="M4 19h16"/><path d="M7 15l4-4 3 3 5-6"/></svg>
				</span>
				<span class="pick-tx">
					<span class="pick-nm">ROE 상위</span>
					<span class="pick-ds">자기자본이익률 상위</span>
				</span>
				<svg class="chev" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
			</a>
		</div>
	</section>

	<div data-role="popup" id="popupCloseRight2" class="ui-content ft-popup" style="max-width:340px">
		<a href="#" data-rel="back" class="ui-btn ui-corner-all ui-shadow ui-btn-a ui-icon-delete ui-btn-icon-notext ui-btn-right">Close</a>
		<h3 class="ft-popup-title">※ 종목발굴 투자방식 ※</h3>
		<ol class="ft-popup-steps">
			<li><b>1단계:</b> 투자전략에 맞는 발굴 항목을 정한다.</li>
			<li><b>2단계:</b> 이전 상위 종목에 현재 추가 확인<br>예) 1/1일 외국인 지분증가 상위 1위 종목(삼성전자) 3/1일 현재 시세 확인</li>
			<li><b>3단계:</b> 이전 패턴을 통해 현재 투자종목을 선정한다.</li>
		</ol>
	</div>

	<section class="card" id="market-chart">
		<div class="card-head">
			<span class="tile navy" aria-hidden="true">
				<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 15a8 8 0 1 1 16 0"/><path d="M12 15l4-4.5"/><circle cx="12" cy="15" r="1.4" fill="currentColor" stroke="none"/></svg>
			</span>
			<div class="head-txt">
				<div class="ttl">시장 현황</div>
				<div class="sub">코스피 공포탐욕 지수</div>
			</div>
		</div>
		<div class="chart-frame">
			<iframe frameBorder="0" scrolling="no" src="./include/amcharts.html" title="코스피 공포탐욕 지수 차트" style="width:100%; height:356px; border:0;"></iframe>
		</div>
	</section>

	<!-- ── 건강 · 어르신 필수 앱 프로모션 슬라이더 ── -->
	<section class="card" id="promo-apps">
		<div class="card-head">
			<span class="tile teal" aria-hidden="true">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.8 5.6a5 5 0 0 0-7.1 0L12 7.3l-1.7-1.7a5 5 0 0 0-7.1 7.1L12 21l8.8-8.3a5 5 0 0 0 0-7.1z"/></svg>
			</span>
			<div class="head-txt">
				<div class="ttl">건강 · 어르신 필수 앱</div>
				<div class="sub">부모님께 권해드리는 무료 앱 2종</div>
			</div>
			<a href="#popupEyeHealth" data-rel="popup" class="info" role="button" aria-label="추천 건강·생활 필수 앱 보기">!</a>
		</div>

		<div class="promo" id="promoAppSlider">
			<div class="promo-track" id="promoAppTrack">

				<!-- 슬라이드 1: 노안방지 - 눈건강 3분 -->
				<div class="promo-slide">
					<div class="p-youth">
						<div class="p-top">
							<span class="p-pill">하루 3분 · 눈·뇌 훈련</span>
							<span class="p-free">무료 · 노안방지</span>
						</div>
						<div class="p-headline">침침한 눈, <u>초점이 맞춰집니다!</u></div>
						<div class="p-subline">눈 훈련 + 뇌 운동으로 노안 예방</div>

						<div class="p-feats">
							<div class="p-feat">
								<div class="ic"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="12" cy="12" r="7.5"/><circle cx="12" cy="12" r="3"/><circle cx="12" cy="12" r=".8" fill="currentColor" stroke="none"/></svg></div>
								<div class="nm">초점 훈련</div>
								<div class="ds">가보르 자극</div>
							</div>
							<div class="p-feat">
								<div class="ic"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9.2 18.5h5.6M10.2 21h3.6"/><path d="M12 3.2a6 6 0 0 0-3.7 10.7c.7.5 1.1 1.3 1.1 2.1h5.2c0-.8.4-1.6 1.1-2.1A6 6 0 0 0 12 3.2z"/></svg></div>
								<div class="nm">뇌 운동</div>
								<div class="ds">시각피질 케어</div>
							</div>
							<div class="p-feat">
								<div class="ic"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="13" r="7.5"/><path d="M12 9v4l2.6 1.6M9.5 3h5"/></svg></div>
								<div class="nm">하루 3분</div>
								<div class="ds">바로 시작</div>
							</div>
						</div>

						<a class="p-cta" href="https://play.google.com/store/apps/details?id=kr.pe.cronya.twa&amp;hl=ko" target="_blank" rel="noopener noreferrer" data-ajax="false">
							<svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6 4.5v15l12-7.5-12-7.5z"/></svg>
							지금 3분 눈 훈련 시작하기 (Google Play)
						</a>
					</div>
				</div>

				<!-- 슬라이드 2: 노인필수 - 어르신필수 효도폰 -->
				<div class="promo-slide">
					<div class="p-elder">
						<div class="p-top">
							<span class="p-pill">부모님·어르신 필수앱</span>
							<span class="p-free">큰글씨 · 간편사용</span>
						</div>
						<div class="p-headline">부모님 스마트폰, <u>딱 이것만 있으면 끝!</u></div>
						<div class="p-subline">돋보기·큰글씨·원터치 전화 한 번에</div>

						<div class="remote">
							<span class="remote-ic" aria-hidden="true">
								<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8"/><path d="M12 16v4"/></svg>
							</span>
							<span class="remote-tx">
								<b>앱 설치 없는 웹 원격지원</b>
								<span>자녀가 웹으로 부모님 폰 화면을 보고 도와줘요</span>
							</span>
							<span class="r-new">NEW</span>
						</div>

						<div class="p-feats">
							<div class="p-feat">
								<div class="ic"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/></svg></div>
								<div class="nm">큰 돋보기</div>
								<div class="ds">약봉투·글씨 확대</div>
							</div>
							<div class="p-feat">
								<div class="ic"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6.4 4h3l1.5 4-2 1.5a12.5 12.5 0 0 0 5.6 5.6l1.5-2 4 1.5v3a2 2 0 0 1-2.2 2A16 16 0 0 1 4.4 6.2 2 2 0 0 1 6.4 4z"/></svg></div>
								<div class="nm">원터치 전화</div>
								<div class="ds">가족·119 바로연결</div>
							</div>
							<div class="p-feat">
								<div class="ic"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l7 3v5.2c0 4.4-2.9 7.6-7 9.8-4.1-2.2-7-5.4-7-9.8V6l7-3z"/><path d="m9 12 2.2 2.2L15.2 10"/></svg></div>
								<div class="nm">안심 예방</div>
								<div class="ds">보이스피싱 차단</div>
							</div>
						</div>

						<a class="p-cta" href="https://play.google.com/store/search?q=%EB%85%B8%EC%9D%B8%ED%95%84%EC%88%98&amp;c=apps&amp;hl=ko" target="_blank" rel="noopener noreferrer" data-ajax="false">
							<svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6 4.5v15l12-7.5-12-7.5z"/></svg>
							부모님 폰에 무료 설치하기 (Google Play)
						</a>
					</div>
				</div>

			</div>

			<!-- 슬라이드 컨트롤 (이전 / 인디케이터 / 다음) -->
			<div class="p-ctrl">
				<button type="button" id="promoPrevBtn" data-role="none" class="p-arrow" aria-label="이전 앱 보기">
					<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m14.5 5.5-6.5 6.5 6.5 6.5"/></svg>
				</button>
				<div class="p-dots" id="promoDots">
					<button type="button" data-role="none" data-slide="0" class="p-dot on" aria-label="노안방지 앱 보기"></button>
					<button type="button" data-role="none" data-slide="1" class="p-dot" aria-label="어르신 필수 앱 보기"></button>
				</div>
				<button type="button" id="promoNextBtn" data-role="none" class="p-arrow" aria-label="다음 앱 보기">
					<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9.5 5.5 6.5 6.5-6.5 6.5"/></svg>
				</button>
			</div>
		</div>

		<script>
		(function () {
			var slider = document.getElementById('promoAppSlider');
			var track = document.getElementById('promoAppTrack');
			var prevBtn = document.getElementById('promoPrevBtn');
			var nextBtn = document.getElementById('promoNextBtn');
			var dots = document.querySelectorAll('#promoDots button');
			if (!slider || !track || !dots.length) return;

			var total = dots.length;
			var current = 0;
			var timer = null;
			var touchStartX = 0;

			function render(idx) {
				current = (idx + total) % total;
				track.style.transform = 'translateX(-' + (current * 100) + '%)';
				for (var i = 0; i < dots.length; i++) {
					var active = (i === current);
					dots[i].style.width = active ? '18px' : '7px';
					dots[i].style.background = active ? (current === 0 ? '#0f766e' : '#b45309') : '#cbd5e1';
				}
			}

			function startAuto() {
				stopAuto();
				timer = setInterval(function () { render(current + 1); }, 4500);
			}

			function stopAuto() {
				if (timer) {
					clearInterval(timer);
					timer = null;
				}
			}

			prevBtn.addEventListener('click', function () { render(current - 1); startAuto(); });
			nextBtn.addEventListener('click', function () { render(current + 1); startAuto(); });
			for (var i = 0; i < dots.length; i++) {
				dots[i].addEventListener('click', function () {
					render(parseInt(this.getAttribute('data-slide'), 10));
					startAuto();
				});
			}

			slider.addEventListener('mouseenter', stopAuto);
			slider.addEventListener('mouseleave', startAuto);
			slider.addEventListener('touchstart', function (e) {
				stopAuto();
				touchStartX = e.changedTouches[0].screenX;
			}, { passive: true });
			slider.addEventListener('touchend', function (e) {
				var diff = e.changedTouches[0].screenX - touchStartX;
				if (Math.abs(diff) > 40) {
					render(diff < 0 ? current + 1 : current - 1);
				}
				startAuto();
			}, { passive: true });

			render(0);
			startAuto();
		})();
		</script>
	</section>

	<div data-role="popup" id="popupEyeHealth" class="ui-content ft-popup" style="max-width:340px">
		<a href="#" data-rel="back" class="ui-btn ui-corner-all ui-shadow ui-btn-a ui-icon-delete ui-btn-icon-notext ui-btn-right">Close</a>
		<h3 class="ft-popup-title">※ 추천 건강·생활 필수 앱 ※</h3>
		<p><b>1. 노안방지 - 눈건강 3분</b><br>가보르 패치 훈련으로 침침한 눈 초점 조절력 관리 · 란돌트 고리 시력 자가측정 &amp; 20-20-20 휴식 루틴</p>
		<p><b>2. 노인필수 - 어르신필수 돋보기 큰글씨 전화</b><br>큰 글씨 홈 화면, 카메라 돋보기·손전등 · 가족 원터치 전화, 119 긴급 호출, 보이스피싱 예방 안내 · 앱 설치 없는 웹 원격지원</p>
	</div>

</div>
<!-- menu_left -->
<?php
include($mainRoot . "/stock/include/menu_left.php"); ?>
<!-- footer -->
<?php
ob_start();
include($mainRoot . "/stock/include/footer.php");
$ftFooter = ob_get_clean();
// 메인에서만: 혼합콘텐츠(http://) 네이버 로그 스크립트를 https로 바꾼다.
$ftFooter = str_replace('http://wcs.naver.net/wcslog.js', 'https://wcs.naver.net/wcslog.js', $ftFooter);
// 푸터·하단 배너는 jQuery Mobile 고정 툴바 변환을 끄고, 메인 전용 스타일(.site-foot / #adBottom)로 정돈한다. (링크·문구는 footer.php 그대로 보존)
$ftFooter = str_replace('<BR><BR><BR><BR>', '', $ftFooter);
$ftFooter = str_replace(
	'<div data-role="footer" data-position="fixed" data-tap-toggle="false" class="jqm-footer ui-footer ui-bar-inherit ui-footer-fixed slideup" role="contentinfo">',
	'<div class="site-foot" role="contentinfo">',
	$ftFooter
);
$ftFooter = str_replace(
	'<div data-role="footer" id="adBottom" data-position="fixed" data-tap-toggle="false" class="jqm-footer">',
	'<div id="adBottom" role="region" aria-label="하단 배너">',
	$ftFooter
);
echo $ftFooter;
?>

<!-- search panel -->
<?php
include($mainRoot . "/stock/include/menu_search.php");
?>

</div>
</body>
</html>
