<!--이용약관 및 개인정보를 수집하는 사이트라면 개인정보취급방침에 -->
<BR><BR><BR><BR>
<div data-role="footer" data-position="fixed" data-tap-toggle="false" class="jqm-footer ui-footer ui-bar-inherit ui-footer-fixed slideup" role="contentinfo">
		<p><a target="_top"  href="https://cronya.pe.kr/stock/privacy.php">이용약관</a> | <a  target="_top"  href="/stock/privacy.php">개인정보취급방침</a> <span  >< magic Ten Ten ></span></p> 
	</div>
	<BR><BR><BR><BR>
<style>
        @media only screen and (min-width: 310px) and (max-width:2800px) {
           #adBottom {
              left:0;
              position: fixed;
              text-align:center;
              bottom: 0px;
              width:100%;
              z-index:999;
           }
        }
</style>
        <div data-role="footer" id="adBottom" data-position="fixed" data-tap-toggle="false" class="jqm-footer">
<!-- 내 앱 3종 순환 띠배너: 4.5초마다 페이드 전환, 탭하면 Play 스토어를 새 창으로 연다 -->
<a id="adBottomLink" class="appb-link" href="https://play.google.com/store/apps/details?id=web.stock.com.housRental&amp;hl=ko" target="_blank" rel="noopener noreferrer" data-ajax="false" aria-label="임대사업자 - 주택임대사업자 5% 인상·의무·계산 한 번에 (Google Play 스토어)">
  <span class="appb-badge is-rent" id="adBottomBadge">임대사업자</span>
  <span class="appb-text" id="adBottomText">주택임대사업자 5% 인상·의무·계산 한 번에</span>
  <span class="appb-arrow" aria-hidden="true">→</span>
</a>
<script>
(function () {
  var APPS = [
    { name: '임대사업자', msg: '주택임대사업자 5% 인상·의무·계산 한 번에', url: 'https://play.google.com/store/apps/details?id=web.stock.com.housRental&hl=ko', tone: 'rent' },
    { name: '노인필수', msg: '부모님 폰, 앱 설치 없이 웹 원격지원', url: 'https://play.google.com/store/apps/details?id=kr.pe.cronya.silver&hl=ko', tone: 'silver' },
    { name: '노안방지', msg: '하루 3분 눈 피로 푸는 습관', url: 'https://play.google.com/store/apps/details?id=kr.pe.cronya.twa&hl=ko', tone: 'eye' }
  ];
  var link = document.getElementById('adBottomLink');
  var badge = document.getElementById('adBottomBadge');
  var text = document.getElementById('adBottomText');
  if (!link || !badge || !text) { return; }
  var idx = 0, FADE = 450, EVERY = 4500;
  function paint(i) {
    var a = APPS[i];
    link.setAttribute('href', a.url);
    link.setAttribute('aria-label', a.name + ' - ' + a.msg + ' (Google Play 스토어)');
    badge.textContent = a.name;
    badge.className = 'appb-badge is-' + a.tone;
    text.textContent = a.msg;
  }
  paint(0);
  if (window.setInterval) {
    window.setInterval(function () {
      link.classList.add('is-fading');
      window.setTimeout(function () {
        idx = (idx + 1) % APPS.length;
        paint(idx);
        link.classList.remove('is-fading');
      }, FADE);
    }, EVERY);
  }
})();
</script>
<style>
/* 하단 고정 띠배너(내 앱 3종 순환). jQuery Mobile이 링크를 ui-btn으로 바꾸므로 두 경우 모두 초기화한다. */
body #adBottom {
  position: fixed !important;
  left: 0 !important; right: 0 !important; bottom: 0 !important;
  width: auto !important;
  z-index: 999;
  margin: 0 !important;
  padding: 4px 8px !important;
  min-height: 0 !important;
  box-sizing: border-box !important;
  background: rgba(255, 255, 255, .97) !important;
  border: none !important;
  border-top: 1px solid #E5E8EC !important;
  box-shadow: 0 -2px 10px rgba(15, 23, 42, .08) !important;
  text-align: center !important;
  overflow: visible !important;
}
body #adBottom a.appb-link,
body #adBottom a.ui-btn {
  display: flex !important;
  align-items: center;
  justify-content: center;
  gap: 7px;
  width: 100% !important;
  max-width: 374px !important;
  height: 26px !important;
  min-height: 0 !important;
  line-height: 1 !important;
  margin: 0 auto !important;
  padding: 0 4px !important;
  position: static !important;
  box-sizing: border-box !important;
  border: none !important;
  border-radius: 0 !important;
  background: transparent !important;
  color: #191F28 !important;
  font-size: 13px !important;
  font-weight: 700 !important;
  text-align: center !important;
  text-decoration: none !important;
  text-shadow: none !important;
  box-shadow: none !important;
  white-space: nowrap !important;
  overflow: hidden !important;
  text-indent: 0 !important;
  opacity: 1 !important;
  transition: opacity .45s ease !important;
  -webkit-tap-highlight-color: transparent;
}
body #adBottom a.appb-link.is-fading { opacity: 0 !important; }
body #adBottom .appb-badge {
  flex: 0 0 auto;
  display: inline-flex;
  align-items: center;
  height: 20px;
  padding: 0 7px;
  border-radius: 6px;
  color: #FFFFFF !important;
  font-size: 11px;
  font-weight: 800;
  letter-spacing: -.01em;
  line-height: 20px;
  white-space: nowrap;
}
body #adBottom .appb-badge.is-rent   { background: #4AAB33; }
body #adBottom .appb-badge.is-silver { background: #0D9488; }
body #adBottom .appb-badge.is-eye    { background: #7C3AED; }
body #adBottom .appb-text {
  min-width: 0;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
  font-size: 12.5px;
  font-weight: 800;
  letter-spacing: -.02em;
  color: #334155 !important;
}
body #adBottom .appb-arrow {
  flex: 0 0 auto;
  color: #2563EB !important;
  font-size: 13px;
  font-weight: 800;
}
</style>
        </div>
 <!--광고를 보여줄 영역 -->
<!-- 광고 스크립트 설정 영역 --> 

 <!--  네이버 웹로그 -->
<script type="text/javascript" src="http://wcs.naver.net/wcslog.js"></script> <script type="text/javascript"> if(!wcs_add) var wcs_add = {}; wcs_add["wa"] = "3ceb9f489b2a84"; wcs_do(); </script>
      
<script> 
// left 메뉴 view 
/*
$( document ).on( "pagecreate", ".jqm-demos", function( event ) {
	var page = $( this );  
		page.find( ".jqm-navmenu-panel" ).panel( "open" );
	    setTimeout(function() {
	    	page.find( ".jqm-navmenu-panel" ).panel( "close" );
	    }, 2000);  //  2초 후 함수가 실행됨 
});
*/		
	</script> 
<!-- /footer --> 