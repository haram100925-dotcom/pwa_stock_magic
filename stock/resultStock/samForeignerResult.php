<?php
header('Content-Type: text/html;charset=utf-8'); //header() 
$nowDate = preg_replace('/[^0-9]/', '', (string)($_REQUEST['nowDate'] ?? ''));

ob_start();
include("/hosting/windmoter/html/stock/recommendEps/include/header.php");
$ftHeader = ob_get_clean();
// 리스트 페이지에서만: 혼합콘텐츠(http://) 주소를 https로 바꾸고, 핀테크 리스트 CSS를 head에 넣고, body에 스코프 클래스를 붙인다. (header.php 파일 자체는 수정하지 않음)
$ftHeader = str_replace('http://fonts.googleapis.com', 'https://fonts.googleapis.com', $ftHeader);
$ftHeader = str_replace('http://https://cronya.pe.kr', 'https://cronya.pe.kr', $ftHeader);
$ftHeader = str_replace('content="https://cronya.pe.kr/img/2_322x75.png>', 'content="https://cronya.pe.kr/img/2_322x75.png">', $ftHeader);
$ftHeader = str_replace('</head>', '<link rel="stylesheet" href="/stock/css/fintech_list.css?v=20261221c" />' . "\n" . '</head>', $ftHeader);
$ftHeader = str_replace('<body>', '<body class="ft-list-page">', $ftHeader);
echo $ftHeader;

// 외국인5일 순매수 Top 15 (nowDate가 있으면 해당일 결과 + 수익률 표시)
$query_roa = "select  		a.key_date					
	,a.rank1_cd, a.rank1_nm,	a.rank1_end_pr 			,(SELECT b.end_pr  FROM stock_valuations b WHERE  b.isu_cd = a.rank1_cd ) as rank1_now_per
	,a.rank2_cd, a.rank2_nm,	a.rank2_end_pr			,(SELECT b.end_pr  FROM stock_valuations b WHERE  b.isu_cd = a.rank2_cd ) as rank2_now_per
	,a.rank3_cd, a.rank3_nm,	a.rank3_end_pr     		,(SELECT b.end_pr  FROM stock_valuations b WHERE  b.isu_cd = a.rank3_cd ) as rank3_now_per
	,a.rank4_cd, a.rank4_nm,	a.rank4_end_pr     		,(SELECT b.end_pr  FROM stock_valuations b WHERE  b.isu_cd = a.rank4_cd ) as rank4_now_per
	,a.rank5_cd, a.rank5_nm,	a.rank5_end_pr      		,(SELECT b.end_pr  FROM stock_valuations b WHERE  b.isu_cd = a.rank5_cd ) as rank5_now_per
	,a.rank6_cd, a.rank6_nm,	a.rank6_end_pr      		,(SELECT b.end_pr  FROM stock_valuations b WHERE  b.isu_cd = a.rank6_cd ) as rank6_now_per
	,a.rank7_cd, a.rank7_nm,	a.rank7_end_pr      		,(SELECT b.end_pr  FROM stock_valuations b WHERE  b.isu_cd = a.rank7_cd ) as rank7_now_per
	,a.rank8_cd, a.rank8_nm,	a.rank8_end_pr      		,(SELECT b.end_pr  FROM stock_valuations b WHERE  b.isu_cd = a.rank8_cd ) as rank8_now_per
	,a.rank9_cd, a.rank9_nm,	a.rank9_end_pr     	 	,(SELECT b.end_pr  FROM stock_valuations b WHERE  b.isu_cd = a.rank9_cd ) as rank9_now_per
	,a.rank10_cd, a.rank10_nm,	a.rank10_end_pr     	,(SELECT b.end_pr  FROM stock_valuations b WHERE  b.isu_cd = a.rank10_cd ) as rank10_now_per
	,a.rank11_cd, a.rank11_nm,	a.rank11_end_pr     	,(SELECT b.end_pr  FROM stock_valuations b WHERE  b.isu_cd = a.rank11_cd ) as rank11_now_per
	,a.rank12_cd, a.rank12_nm,	a.rank12_end_pr     	,(SELECT b.end_pr  FROM stock_valuations b WHERE  b.isu_cd = a.rank12_cd ) as rank12_now_per
	,a.rank13_cd, a.rank13_nm,	a.rank13_end_pr     	,(SELECT b.end_pr  FROM stock_valuations b WHERE  b.isu_cd = a.rank13_cd ) as rank13_now_per
	,a.rank14_cd, a.rank14_nm,	a.rank14_end_pr     	,(SELECT b.end_pr  FROM stock_valuations b WHERE  b.isu_cd = a.rank14_cd ) as rank14_now_per
	,a.rank15_cd, a.rank15_nm,	a.rank15_end_pr	   	,(SELECT b.end_pr  FROM stock_valuations b WHERE  b.isu_cd = a.rank15_cd ) as rank15_now_per
	 from samsung_foreigner_top a ";
if($nowDate != ""){
	$query_roa = $query_roa . " where a.key_date= " . $nowDate;
}
$query_roa = $query_roa . " order by  a.key_date  desc limit 1";
$res_roa = mysql_query($query_roa, $conn);

$rowcount = $res_roa ? mysqli_num_rows($res_roa) : 0;
$row = ($rowcount > 0) ? mysqli_fetch_assoc($res_roa) : null;
$rows = array();
$ft_key_date = ($row && isset($row['key_date'])) ? (string)$row['key_date'] : '';
if($row){
	for($i=1; $i<16; $i++){
		$cd = isset($row["rank".$i."_cd"]) ? trim((string)$row["rank".$i."_cd"]) : '';
		$rawNm = isset($row["rank".$i."_nm"]) ? trim((string)$row["rank".$i."_nm"]) : '';
		if($cd === '' && $rawNm === ''){ continue; }
		$cleanNm = $rawNm;
		$pos = strrpos($rawNm, '(');
		if($pos !== false){ $cleanNm = trim(substr($rawNm, 0, $pos)); }
		if($cleanNm === ''){ $cleanNm = $rawNm; }
		$endPr = isset($row["rank".$i."_end_pr"]) ? $row["rank".$i."_end_pr"] : '';
		$nowPer = isset($row["rank".$i."_now_per"]) ? $row["rank".$i."_now_per"] : '';
		$super = null;
		$super_cls = 'ft-up';
		if($nowDate != ""){
			$super = 0;
			if((float)$nowPer > 0 && (float)$endPr > 0){
				$super = (((float)$nowPer / (float)$endPr) - 1) * 100;
			}
			if($super < 0){ $super_cls = 'ft-down'; }
		}
		$rows[] = array(
			'cd' => $cd,
			'nm' => $cleanNm,
			'pr' => $endPr,
			'super' => $super,
			'super_cls' => $super_cls
		);
	}
}
?>
<script> 
//상세
function stockDitalMove(isNo , isNm) { 

	location.href="https://cronya.pe.kr/stock/stockDetail.php?siteType=C&isNo="+isNo+"&isNm="+isNm;
}

//결과이동
function stockResultMove(nowDate) { 

	location.href="<?php echo $hostUrl ?>/stock/resultStock/samForeignerResult.php?nowDate="+nowDate;
}   

// 종목명 검색 필터 (JQM listview 대신 카드 목록을 직접 필터링)
document.addEventListener('DOMContentLoaded', function(){
	var input = document.getElementById('ftSearch');
	var list = document.getElementById('ftList');
	if(!input || !list) return;
	var clearBtn = document.getElementById('ftSearchClear');
	var empty = document.getElementById('ftEmpty');
	var cards = Array.prototype.slice.call(list.querySelectorAll('.ft-card'));
	var ads = [];
	for(var i=0; i<list.children.length; i++){
		var ch = list.children[i];
		if(ch.tagName === 'DIV' && ch.getAttribute('align')) ads.push(ch);
	}
	function applyFilter(){
		var q = (input.value || '').trim().toLowerCase();
		var shown = 0;
		for(var j=0; j<cards.length; j++){
			var nm = (cards[j].getAttribute('data-name') || '').toLowerCase();
			var hit = !q || nm.indexOf(q) !== -1;
			cards[j].style.display = hit ? '' : 'none';
			if(hit) shown++;
		}
		for(var k=0; k<ads.length; k++){ ads[k].style.display = q ? 'none' : ''; }
		if(clearBtn) clearBtn.hidden = !q;
		if(empty) empty.style.display = (q && shown === 0) ? '' : 'none';
	}
	input.addEventListener('input', applyFilter);
	if(clearBtn) clearBtn.addEventListener('click', function(){ input.value=''; applyFilter(); input.focus(); });
	applyFilter();
});
</script>  

<!-- content -->
<div role="main" class="ui-content jqm-content ft-content">
<?php if($rowcount < 1){ ?>
	<?php $ft_empty_msg = ($nowDate !== '') ? $nowDate . ' 일 데이터가 없습니다.' : '데이터가 없습니다.'; ?>
	<div class="ft-empty"><?php echo htmlspecialchars($ft_empty_msg, ENT_QUOTES, 'UTF-8'); ?></div>
	<?php if($nowDate !== ''){ ?>
	<script>
		alert("<?php echo $nowDate; ?> 일 데이터가 없습니다.");
		history.back();
	</script>
	<?php } ?>
<?php }else{ ?>
<section class="ft-hero">
	<div class="ft-hero-top">
		<div class="ft-kicker"><span class="ft-dot"></span>종목 발굴</div>
		<a href="#popupCloseRight" data-rel="popup" class="ft-info-btn" aria-label="외국인5일 순매수 안내">i</a>
	</div>
	<h1 class="ft-title">외국인 5일 순매수 <span class="ft-title-blue">Top 15</span></h1>
	<p class="ft-desc">최근 5일간 평균 순매수량 200% 이상 종목 · 상위 15종목<?php if($nowDate !== ''){ ?> <span class="ft-desc-market"><?php echo htmlspecialchars($nowDate, ENT_QUOTES, 'UTF-8'); ?> 기준</span><?php }else if(strlen($ft_key_date) == 8){ ?> <span class="ft-desc-market"><?php echo substr($ft_key_date,0,4).'-'.substr($ft_key_date,4,2).'-'.substr($ft_key_date,6,2); ?> 기준</span><?php } ?></p>
	<div class="ft-toolbar">
		<?php
		ob_start();
		include($mainRoot  ."/calendar_op/samEps_calendar_date.html");
		$ftCalendar = ob_get_clean();
		$ftCalendar = str_replace('http://code.jquery.com', 'https://code.jquery.com', $ftCalendar);
		echo $ftCalendar;
		?>
	</div>
</section>

<!--  안내표시 -->
<div data-role="popup" id="popupCloseRight" class="ui-content ft-popup" style="max-width:380px">
	<a href="#" data-rel="back" class="ui-btn ui-corner-all ui-shadow ui-btn-a ui-icon-delete ui-btn-icon-notext ui-btn-right">Close</a>
	<h3 class="ft-popup-title">※ 외국인5일 순매수 ※</h3>
	<ul class="ft-popup-list">
		<li>외국인 순매수강도 종목</li>
		<li>최근 5일간 평균 순매수량이 200% 이상 (수량 기준)</li>
	</ul>
</div>

<div class="ft-search">
	<svg class="ft-search-ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M16.5 16.5 21 21"/></svg>
	<input type="search" id="ftSearch" class="ft-search-input" placeholder="종목명으로 검색" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" aria-label="종목명으로 검색">
	<button type="button" id="ftSearchClear" class="ft-search-clear" aria-label="검색어 지우기" hidden>×</button>
</div>

<div class="ft-list" id="ftList">
<?php
$rowCount = 1;
foreach ($rows as $row) {
	if($rowCount == 3){
		//다음 광고 
		include($mainRoot  ."/stock/include/AD_320_50.php"); 	
	}
	if($rowCount == 10){
		//다음 광고
		include($mainRoot  ."/stock/include/AD_320_100.php"); 
	}
	$ft_rank_cls = ($rowCount == 1) ? ' is-r1' : (($rowCount == 2) ? ' is-r2' : (($rowCount == 3) ? ' is-r3' : ''));
	$ft_nm_html = htmlspecialchars($row['nm'], ENT_QUOTES, 'UTF-8');
	$ft_cd_js = htmlspecialchars($row['cd'], ENT_QUOTES, 'UTF-8');
	$ft_pr = $row['pr'];
	$ft_pr_text = ($ft_pr !== '' && is_numeric($ft_pr)) ? number_format((float)$ft_pr) . '원' : '';
?>
	<a class="ft-card<?php echo ($rowCount == 1) ? ' is-top1' : ''; ?>" data-name="<?php echo $ft_nm_html; ?>" href="javascript:stockDitalMove('<?php echo $ft_cd_js; ?>' ,'<?php echo rawurlencode($row['nm']); ?>')">
		<span class="ft-rank<?php echo $ft_rank_cls; ?>"><?php echo $rowCount; ?></span>
		<span class="ft-main">
			<span class="ft-name"><?php echo $ft_nm_html; ?></span>
			<span class="ft-metrics">
				<?php if($row['super'] !== null){ ?><span class="ft-metric">수익<b class="<?php echo $row['super_cls']; ?>"><?php echo sprintf("%2.2f", $row['super']); ?>%</b></span><span class="ft-sep"></span><?php } ?>
				<?php if($ft_pr_text !== ''){ ?><span class="ft-metric">종가<b><?php echo $ft_pr_text; ?></b></span><?php } ?>
			</span>
		</span>
		<svg class="ft-chev" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg>
	</a>
<?php
	$rowCount++;
}
?>
	<div class="ft-empty" id="ftEmpty" style="display:none;">검색 결과가 없습니다.</div>
</div>
<?php } ?>
</div>       

<!-- menu_left --> 
<?php 
include($mainRoot  ."/stock/recommendEps/include/menu_left.php");?>
<!-- footer -->
<?php 
ob_start();
include($mainRoot  ."/stock/include/footer.php");
$ftFooter = ob_get_clean();
$ftFooter = str_replace('http://wcs.naver.net/wcslog.js', 'https://wcs.naver.net/wcslog.js', $ftFooter);
echo $ftFooter;?>

<!-- search panel -->    
<?php 
include($mainRoot  ."/stock/include/menu_search.php");?>
                
</div> 
</body>
</html>
