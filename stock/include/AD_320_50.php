<div class="ad-320-50" style="clear:both; margin:12px 0; text-align:center;">
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-2281115817010682"
     data-ad-slot="2118625088"
     data-ad-format="auto"
     data-full-width-responsive="true"></ins>
<script>
/* jQuery Mobile 페이지는 초기화 전까지 display:none 이라 파싱 중 바로 push 하면
   "No slot size for availableWidth=0" 오류로 광고가 채워지지 않는다.
   페이지가 화면에 표시되어 폭이 확보된 뒤에 push 하고,
   광고가 채워지지 않으면(unfilled) 빈 영역이 남지 않게 감싼 div를 숨긴다. */
(function () {
  var s = document.currentScript;
  var prev = s && s.previousElementSibling;
  var ins = (prev && prev.tagName === 'INS' && prev.className.indexOf('adsbygoogle') >= 0) ? prev : null;
  var tries = 0;
  function watch(el) {
    var n = 0;
    var t = setInterval(function () {
      var st = el.getAttribute('data-ad-status');
      if (st === 'unfilled') {
        if (el.parentNode) { el.parentNode.style.display = 'none'; }
        clearInterval(t);
      } else if (st === 'filled' || n++ > 40) {
        clearInterval(t);
      }
    }, 300);
  }
  function adPush() {
    var el = ins || document.querySelector('ins.adsbygoogle[data-ad-slot="2118625088"]');
    if (el && el.getBoundingClientRect().width > 0) {
      (adsbygoogle = window.adsbygoogle || []).push({});
      watch(el);
    } else if (tries++ < 100) {
      setTimeout(adPush, 100);
    }
  }
  if (document.readyState === 'complete') { adPush(); }
  else { window.addEventListener('load', adPush); }
})();
</script>
</div>
