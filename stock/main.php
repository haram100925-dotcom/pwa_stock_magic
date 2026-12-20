<?php
header('Content-Type: text/html;charset=utf-8'); //header() 
//DB접속


include("./include/header.php");
?>
<!-- content -->

<div class="ui-content jqm-content">


	<?php   	//다음 광고
	//include($mainRoot  ."/stock/include/AD_320_50.php"); ?>



	<div class="ui-grid-a ui-responsive" role="region" aria-label="메인 콘텐츠 그리드">
		<div class="ui-block-a">
			<div class="jqm-block-content">
				<h3><b style='color:red'>신</B>마법공식top 100 <a href="#popupCloseRight" data-rel="popup"
						class="ui-btn ui-corner-all ui-shadow ui-btn-inline">!</a></h3>

				<div data-role="popup" id="popupCloseRight" class="ui-content" style="max-width:380px">
					<a href="#" data-rel="back"
						class="ui-btn ui-corner-all ui-shadow ui-btn-a ui-icon-delete ui-btn-icon-notext ui-btn-right">Close</a>
					<p>
					<h3>※ <b style='color:red'>신</B> 마법공식 ※</h3> <br>
					- 시가총액 500억 이상 종목 <br>
					- 상장 주식수 1500 만개 이상<br>
					- 배당수익률 0% 이상 종목<br>
					- PBR 100배 이하 종목<br>
					- 금용 보험 업종 제외 <br>
					- 관심종목 제외 <br>
					- GP/A= 영업이익/자산총계<br>
					- 영업이익 = 매출 총이익 -(판매비+ 관리비)<br>
					- PBR 낮은 순 GP/A 높은 순 합산 100위 선정
				</div>

				<p><a href="/stock/magicNewList.php" data-ajax="false" class="ui-link">전 종목</a></p>
				<p><a href="/stock/magicNewList.php?type=1" data-ajax="false" class="ui-link"><span
							style="color:red">코스피</span> (PBR↓,GP/A↑)</a></p>
				<p><a href="/stock/magicNewList.php?type=2" data-ajax="false" class="ui-link"><span
							style="color:blue">코스닥</span> (PBR↓,GP/A↑)</a></p>
				<p><a href="https://now24.tistory.com/126" target="_blank" rel="noopener" data-ajax="false"
						class="ui-link"><img src="/school/img/new.png" width="35" height="25"> 📈 신 마법공식 TOP 10 종목분석 12월
					</a></p>
				<p><a href="https://now24.tistory.com/110" target="_blank" rel="noopener" data-ajax="false"
						class="ui-link"><img src="/school/img/new.png" width="35" height="25"> 신 마법공식 추천종목 년도별 수익률
						2023년~ 2026년 </a></p>


			</div>
		</div>
		<div class="ui-block-b">
			<div class="jqm-block-content">

				<h3>벤저민 그레이엄(가치투자)<a href="#popupCloseRight3" data-rel="popup"
						class="ui-btn ui-corner-all ui-shadow ui-btn-inline">!</a></h3>

				<div
					style="background:linear-gradient(90deg,#fff3c4,#ffe082);border:1px solid #f5c26b;border-radius:8px;padding:8px 12px;margin:6px 0 10px;display:flex;align-items:center;gap:8px;">
					<img src="/stock/include/one2.png" alt="No.1 아이콘" style="height:20px;">
					<div>
						<div style="font-weight:700;color:#8a5300;">앱추천공식 중 최고수익</div>
						<div style="font-size:12px;color:#6b4f1d;">벤저민 그레이엄(가치투자) 추천 종목 수익률분석 (2019–2025)</div>
					</div>
					<a href="https://now24.tistory.com/112" data-ajax="false" target="_blank" rel="noopener"
						class="ui-btn ui-mini ui-corner-all ui-shadow"
						style="margin-left:auto;background:#ffca28;color:#000;border:none;">성과 보기</a>
				</div>

				<div data-role="popup" id="popupCloseRight3" class="ui-content" style="max-width:380px">
					<a href="#" data-rel="back"
						class="ui-btn ui-corner-all ui-shadow ui-btn-a ui-icon-delete ui-btn-icon-notext ui-btn-right">Close</a>
					<p>
					<h3>※ 벤저민 그레이엄(가치투자) ※</h3> <br>
					- 주당 순 자산 170억 이상<br>
					- 시가총액 500억 이상 종목 <br>
					- 상장 주식수 1000 만개 이상<br>
					- PER는 15 이하<br>
					- PBR는 1.5 미만<br>
					- PBR×PER가 22를 넘지 않을 것<br>
					<!-- - 배당률 3% 초과 <br> -->
					- PBR, PER 낮은 순 배당수익률 높은 순 정렬 </p>
					<!-- 				- 장기 주당순이익(EPS) 성장이 과거 10년간 30% 이상이고, 지난 5년간 평균 EPS가 마이너스가 아닐 것  <br> -->
				</div>

				<p><a href="/stock/contrarianList.php" data-ajax="false" class="ui-link">전 종목</a></p>
				<p><a href="/stock/contrarianList.php?type=1" data-ajax="false" class="ui-link"><span
							style="color:red">코스피</span> (PER↓,ROA↑)</a></p>
				<p><a href="/stock/contrarianList.php?type=2" data-ajax="false" class="ui-link"><span
							style="color:blue">코스닥</span> (PER↓,ROA↑)</a></p>



			</div>
		</div>
		<?php   	//다음 광고
		//include($mainRoot  ."/stock/include/AD_320_50_list40.php");
		include($mainRoot . "/stock/include/AD_320_100.php");
		?>
		<div class="ui-block-a">
			<div class="jqm-block-content">
				<h3>건강 · 어르신 필수 앱 <a href="#popupEyeHealth" data-rel="popup"
						class="ui-btn ui-corner-all ui-shadow ui-btn-inline">!</a></h3>

				<div data-role="popup" id="popupEyeHealth" class="ui-content" style="max-width:380px">
					<a href="#" data-rel="back"
						class="ui-btn ui-corner-all ui-shadow ui-btn-a ui-icon-delete ui-btn-icon-notext ui-btn-right">Close</a>
					<p>
					<h3>※ 추천 건강·생활 필수 앱 ※</h3> <br>
					<b>1. 노안방지 - 눈건강 3분</b><br>
					- 가보르 패치 훈련으로 침침한 눈 초점 조절력 관리<br>
					- 란돌트 고리 시력 자가측정 &amp; 20-20-20 휴식 루틴<br><br>
					<b>2. 노인필수 - 어르신필수 돋보기 큰글씨 전화</b><br>
					- 큰 글씨 홈 화면, 카메라 돋보기·손전등<br>
					- 가족 원터치 전화, 119 긴급 호출, 보이스피싱 예방 안내
					</p>
				</div>

				<div id="promoAppSlider" style="position:relative;overflow:hidden;border-radius:12px;margin:6px 0 8px;">
					<div id="promoAppTrack" style="display:flex;transition:transform 0.45s cubic-bezier(0.22,1,0.36,1);will-change:transform;">

						<!-- 슬라이드 1: 노안방지 - 눈건강 3분 -->
						<div style="min-width:100%;box-sizing:border-box;background:linear-gradient(135deg,#f0fdfa 0%,#ccfbf1 100%);border:1px solid #5eead4;border-radius:12px;padding:15px;box-shadow:0 2px 8px rgba(13,148,136,0.08);">
							<div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:10px;">
								<span
									style="display:inline-block;background:#0f766e;color:#ffffff;font-size:11px;font-weight:700;padding:3px 9px;border-radius:999px;">
									하루 3분 · 눈·뇌 훈련
								</span>
								<span style="font-size:11px;font-weight:700;color:#0f766e;">무료 · 노안방지</span>
							</div>

							<div style="font-size:17px;font-weight:800;color:#134e4a;line-height:1.35;margin-bottom:12px;">
								침침한 눈, <span style="color:#0d9488;text-decoration:underline;text-underline-offset:3px;">초점이 맞춰집니다!</span><br>
								눈 훈련 + 뇌 운동으로 노안 예방
							</div>

							<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:6px;margin-bottom:12px;text-align:center;">
								<div style="background:rgba(255,255,255,0.9);border:1px solid #99f6e4;border-radius:8px;padding:8px 4px;">
									<div style="font-size:16px;margin-bottom:2px;">🎯</div>
									<div style="font-size:11.5px;font-weight:800;color:#0f766e;">초점 훈련</div>
									<div style="font-size:10.5px;color:#475569;">가보르 자극</div>
								</div>
								<div style="background:rgba(255,255,255,0.9);border:1px solid #99f6e4;border-radius:8px;padding:8px 4px;">
									<div style="font-size:16px;margin-bottom:2px;">🧠</div>
									<div style="font-size:11.5px;font-weight:800;color:#0f766e;">뇌 운동</div>
									<div style="font-size:10.5px;color:#475569;">시각피질 케어</div>
								</div>
								<div style="background:rgba(255,255,255,0.9);border:1px solid #99f6e4;border-radius:8px;padding:8px 4px;">
									<div style="font-size:16px;margin-bottom:2px;">⏱️</div>
									<div style="font-size:11.5px;font-weight:800;color:#0f766e;">하루 3분</div>
									<div style="font-size:10.5px;color:#475569;">바로 시작</div>
								</div>
							</div>

							<a href="https://play.google.com/store/apps/details?id=kr.pe.cronya.twa&hl=ko"
								target="_blank" rel="noopener noreferrer" data-ajax="false"
								class="ui-btn ui-corner-all ui-shadow"
								style="margin:0;background:linear-gradient(90deg,#0f766e,#0d9488);color:#ffffff !important;text-shadow:none;border:none;font-size:13.5px;font-weight:700;padding:10px 14px;border-radius:8px;">
								👁️ 지금 3분 눈 훈련 시작하기 (Google Play)
							</a>
						</div>

						<!-- 슬라이드 2: 노인필수 - 어르신필수 돋보기 큰글씨 전화 -->
						<div style="min-width:100%;box-sizing:border-box;background:linear-gradient(135deg,#fffbeb 0%,#fde68a 100%);border:1px solid #f59e0b;border-radius:12px;padding:15px;box-shadow:0 2px 8px rgba(217,119,6,0.08);">
							<div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:10px;">
								<span
									style="display:inline-block;background:#b45309;color:#ffffff;font-size:11px;font-weight:700;padding:3px 9px;border-radius:999px;">
									부모님·어르신 필수앱
								</span>
								<span style="font-size:11px;font-weight:700;color:#b45309;">큰글씨 · 간편사용</span>
							</div>

							<div style="font-size:17px;font-weight:800;color:#78350f;line-height:1.35;margin-bottom:12px;">
								부모님 스마트폰, <span style="color:#b45309;text-decoration:underline;text-underline-offset:3px;">딱 이것만 있으면 끝!</span><br>
								돋보기·큰글씨·원터치 전화 한 번에
							</div>

							<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:6px;margin-bottom:12px;text-align:center;">
								<div style="background:rgba(255,255,255,0.92);border:1px solid #fcd34d;border-radius:8px;padding:8px 4px;">
									<div style="font-size:16px;margin-bottom:2px;">🔍</div>
									<div style="font-size:11.5px;font-weight:800;color:#b45309;">큰 돋보기</div>
									<div style="font-size:10.5px;color:#475569;">약봉투·글씨 확대</div>
								</div>
								<div style="background:rgba(255,255,255,0.92);border:1px solid #fcd34d;border-radius:8px;padding:8px 4px;">
									<div style="font-size:16px;margin-bottom:2px;">📞</div>
									<div style="font-size:11.5px;font-weight:800;color:#b45309;">원터치 전화</div>
									<div style="font-size:10.5px;color:#475569;">가족·119 바로연결</div>
								</div>
								<div style="background:rgba(255,255,255,0.92);border:1px solid #fcd34d;border-radius:8px;padding:8px 4px;">
									<div style="font-size:16px;margin-bottom:2px;">🛡️</div>
									<div style="font-size:11.5px;font-weight:800;color:#b45309;">안심 예방</div>
									<div style="font-size:10.5px;color:#475569;">보이스피싱 차단</div>
								</div>
							</div>

							<a href="https://play.google.com/store/search?q=%EB%85%B8%EC%9D%B8%ED%95%84%EC%88%98&c=apps&hl=ko"
								target="_blank" rel="noopener noreferrer" data-ajax="false"
								class="ui-btn ui-corner-all ui-shadow"
								style="margin:0;background:linear-gradient(90deg,#d97706,#b45309);color:#ffffff !important;text-shadow:none;border:none;font-size:13.5px;font-weight:700;padding:10px 14px;border-radius:8px;">
								📱 부모님 폰에 무료 설치하기 (Google Play)
							</a>
						</div>

					</div>

					<!-- 슬라이드 컨트롤 (이전 / 인디케이터 / 다음) -->
					<div style="display:flex;align-items:center;justify-content:center;gap:10px;margin-top:8px;">
						<button type="button" id="promoPrevBtn" data-role="none" aria-label="이전 앱 보기"
							style="background:#ffffff;border:1px solid #cbd5e1;border-radius:999px;width:26px;height:26px;line-height:22px;font-size:14px;font-weight:700;color:#334155;cursor:pointer;padding:0;">‹</button>
						<div id="promoDots" style="display:flex;align-items:center;gap:6px;">
							<button type="button" data-role="none" data-slide="0" aria-label="노안방지 앱 보기"
								style="width:18px;height:7px;border-radius:999px;border:none;background:#0f766e;cursor:pointer;padding:0;transition:all 0.25s;"></button>
							<button type="button" data-role="none" data-slide="1" aria-label="어르신 필수 앱 보기"
								style="width:7px;height:7px;border-radius:999px;border:none;background:#cbd5e1;cursor:pointer;padding:0;transition:all 0.25s;"></button>
						</div>
						<button type="button" id="promoNextBtn" data-role="none" aria-label="다음 앱 보기"
							style="background:#ffffff;border:1px solid #cbd5e1;border-radius:999px;width:26px;height:26px;line-height:22px;font-size:14px;font-weight:700;color:#334155;cursor:pointer;padding:0;">›</button>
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
			</div>
		</div>

		<div class="ui-block-b">
			<div class="jqm-block-content">

				<h3>마법공식top 100 <a href="#popupCloseRight5" data-rel="popup"
						class="ui-btn ui-corner-all ui-shadow ui-btn-inline">!</a></h3>

				<div data-role="popup" id="popupCloseRight5" class="ui-content" style="max-width:380px">
					<a href="#" data-rel="back"
						class="ui-btn ui-corner-all ui-shadow ui-btn-a ui-icon-delete ui-btn-icon-notext ui-btn-right">Close</a>
					<p>
					<h3>※ 마법공식 투자 적략 ※</h3> <br>
					<b>1단계:</b> 1년 동안 투자할 금액을 설정한다.<Br>
					<b>2단계:</b>마법공식에 의해 순위가 매겨진 기업의 리스트를 얻는다 .<Br>
					<b>3단계:</b> 설정자금의 20~33%로 최상위 등수의 5~7개 기업의 주식을 구매한다.<Br>
					<b>4단계:</b> 설정자금이 소진될 때까지 2~3개월마다 2,3단계를 반복한다.<Br>
					(9~10개월 후면 20~30개 기업으로 구성된 마법공식 포트폴리오가 완성될 것이다)<Br>
					<b>5단계:</b> 각각의 개별주식은 1년 동안 보유한 후에 매도한다.<Br>
					<b>6단계:</b> 매도한 자금으로 다시 같은 수의 새로운 기업을 구매한다.<Br>
					<b>7단계:</b> 이 과정을 수년 동안 반복한다.
				</div>

				<p><a href="/stock/magicList.php" data-ajax="false" class="ui-link">전 종목</a></p>
				<p><a href="/stock/magicList.php?type=1" data-ajax="false" class="ui-link"><span
							style="color:red">코스피</span> (PER↓,ROA↑)</a></p>
				<p><a href="/stock/magicList.php?type=2" data-ajax="false" class="ui-link"><span
							style="color:blue">코스닥</span> (PER↓,ROA↑)</a></p>
			</div>
		</div>

		<iframe frameBorder='0' scrolling='no' src='./include/amcharts.html'
			style='width:100%; height:100%; min-height:300px;'></iframe>

		<div class="ui-block-a">
			<div class="jqm-block-content">
				<h3> 피터 린치 (이기는 투자) <a href="#popupCloseRight4" data-rel="popup"
						class="ui-btn ui-corner-all ui-shadow ui-btn-inline">!</a></h3>

				<div data-role="popup" id="popupCloseRight4" class="ui-content" style="max-width:380px">
					<a href="#" data-rel="back"
						class="ui-btn ui-corner-all ui-shadow ui-btn-a ui-icon-delete ui-btn-icon-notext ui-btn-right">Close</a>
					<p>
					<h3>※ 피터 린치 (이기는 투자) ※</h3> <br>
					- 주당 순 자산 170억 이상<br>
					- 상장 주식수 1500 만개 이상<br>
					- 배당수익률 0% 이상 종목<br>
					- PER/EPS(주당순이익) 증가율 〈 1<br>
					- PER/배당수익률 〈 4<br>
					- EPS 증가율 〈 50%<br>
					- 금용 보험 업종 제외 <br>
					- ROE 높은 순 ROA 높은 순 정렬 100 위 <br>
				</div>

				<p><a href="/stock/winList.php" data-ajax="false" class="ui-link">전 종목</a></p>
				<p><a href="/stock/winList.php?type=1" data-ajax="false" class="ui-link"><span
							style="color:red">코스피</span> (PBR↓,GP/A↑)</a></p>
				<p><a href="/stock/winList.php?type=2" data-ajax="false" class="ui-link"><span
							style="color:blue">코스닥</span> (PBR↓,GP/A↑)</a></p>
				<p><a href="https://now24.tistory.com/111" target="_blank" rel="noopener" data-ajax="false"
						class="ui-link"><img src="/school/img/new.png" width="35" height="25"> 피터린치 이기는투자 3년 실전 누적 성과
						분석</a></p>

			</div>
		</div>

		<div class="ui-block-b">
			<div class="jqm-block-content">
				<h3>종목발굴 투자 <a href="#popupCloseRight2" data-rel="popup"
						class="ui-btn ui-corner-all ui-shadow ui-btn-inline">!</a></h3>

				<div data-role="popup" id="popupCloseRight2" class="ui-content" style="max-width:380px">
					<a href="#" data-rel="back"
						class="ui-btn ui-corner-all ui-shadow ui-btn-a ui-icon-delete ui-btn-icon-notext ui-btn-right">Close</a>
					<p>
					<h3>※ 종목발굴 투자방식 ※</h3> <br>
					<b>1단계:</b> 투자전략에 맞는 발굴 항목을 정한다.<Br>
					<b>2단계:</b> 이전 상위 종목에 현재 추가 확인 <Br>
					<b>예)</b> 1/1일 외국인 지분증가 상위 1위종목(삼성전자) 3/1일 현재 시세확인 <Br>
					<b>3단계:</b> 이전 패턴을 통해 현재 투자종목을 선정 한다<Br>
				</div>
				<p><a style="background-color: #fdf7fa; " href="/stock/resultStock/samForeignerResult.php"
						data-ajax="false">외국인5일 순매수</a></p>

				<p><a style="background-color: #fdf7fa; " href="/stock/recommendEps/allocationList.php"
						data-ajax="false"> 외국인 지분증가 상위 Top 15</a></p>
				<p><a style="background-color: #fdf7fa; " href="/stock/recommendEps/roeTopList.php"
						data-ajax="false">자기자본이익률(ROE) 상위</a></p>
				<p><a style="background-color: #fdf7fa; " href="/stock/contrarianList.php" data-ajax="false">그레이엄 가치투자
						(PER↓,PBR↓,배당↑)</a></p>

			</div>
		</div>

		<?php if (false): // 기존 비트코인(가상자산) 영역 비활성화 ?>
		<div class="ui-block-b">
			<div class="jqm-block-content">
				<h3>비트코인(가상자산)</h3>
				<?php


				function protocalHttpWeb($urlDomain, $urlStk)
				{
					$curl_handle = curl_init();
					curl_setopt($curl_handle, CURLOPT_URL, $urlStk);
					curl_setopt($curl_handle, CURLOPT_HEADER, 0);
					curl_setopt($curl_handle, CURLOPT_CONNECTTIMEOUT, 2);
					curl_setopt($curl_handle, CURLOPT_RETURNTRANSFER, 1);
					curl_setopt($curl_handle, CURLOPT_USERAGENT, $urlDomain);

					$json = curl_exec($curl_handle);
					return $json;
				}
				function tagListData($strTag, $content)
				{
					$reg = sprintf("/\<%s[^>]*\>(.*?)\<\/%s\>/is", $strTag, $strTag);
					preg_match_all($reg, $content, $matches, PREG_PATTERN_ORDER);
					return $matches[1];
				}


				$urlDomain = "https://now24.tistory.com";
				$urlStk = "https://now24.tistory.com/category/%ED%95%B4%EC%99%B8%20%EA%B8%88%EC%9A%A9%20%EA%B2%BD%EC%A0%9C";
				$json = protocalHttpWeb($urlDomain, $urlStk);
				//echo 	$json;
				// $script_List = tagListData('table', $json);
				// $html = $script_List[0];
				// $html = preg_replace('/(<a)/', '<br>$1', $html);    
				// $html = preg_replace('/<a href="([^"]*)"/', '<a href="'.$urlDomain.'$1" data-ajax="false"', $html); 
				

				$dom = new DOMDocument();
				libxml_use_internal_errors(true); // HTML 파싱 오류를 무시합니다.
				
				$dom->loadHTML(mb_convert_encoding($json, 'HTML-ENTITIES', 'UTF-8')); // UTF-8로 인코딩
				libxml_clear_errors();
				// XPath를 사용하여 <li> 요소를 선택합니다.
				$xpath = new DOMXPath($dom);
				$listItems = $xpath->query('//div[@id="body" and @class="list"]//li');

				foreach ($listItems as $item) {
					$links = $item->getElementsByTagName('a');

					foreach ($links as $link) {
						// 링크의 href 속성과 텍스트 내용을 출력합니다.
						echo '<a href="' . $urlDomain . $link->getAttribute('href') . '">' . $link->nodeValue . '</a><br><br>';
					}
				}
				?>
			</div>
		</div>
		<?php endif; ?>

	</div>


</div>
<!-- menu_left -->
<?php
include($mainRoot . "/stock/include/menu_left.php"); ?>
<!-- footer -->
<?php
include($mainRoot . "/stock/include/footer.php"); ?>

<!-- search panel -->
<?php
include($mainRoot . "/stock/include/menu_search.php"); ?>


<?php
//공지사항
//include($mainRoot  ."/stock/include/notic.php"); 

?>
</div>




<!--   <iframe src="http://m.sej.woobi.co.kr/stock/sej_epsInsert/epsInsert.php" style="visibility:hidden;display:none"></iframe>  -->
</body>

</html>