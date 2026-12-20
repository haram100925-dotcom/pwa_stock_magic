<?php
header('Content-Type: text/html;charset=utf-8'); //header() 
$market_gubun_type = rawurldecode($_REQUEST['type'] ?? '');

ob_start();
include("./include/header.php");
$ftHeader = ob_get_clean();
// 리스트 페이지에서만: 혼합콘텐츠(http://) 주소를 https로 바꾸고, 핀테크 리스트 CSS를 head에 넣고, body에 스코프 클래스를 붙인다. (header.php 파일 자체는 수정하지 않음)
$ftHeader = str_replace('http://fonts.googleapis.com', 'https://fonts.googleapis.com', $ftHeader);
$ftHeader = str_replace('http://https://cronya.pe.kr', 'https://cronya.pe.kr', $ftHeader);
$ftHeader = str_replace('content="https://cronya.pe.kr/img/2_322x75.png>', 'content="https://cronya.pe.kr/img/2_322x75.png">', $ftHeader);
$ftHeader = str_replace('</head>', '<link rel="stylesheet" href="/stock/css/fintech_list.css?v=20261221c" />' . "\n" . '</head>', $ftHeader);
$ftHeader = str_replace('<body>', '<body class="ft-list-page">', $ftHeader);
echo $ftHeader;

// 자기자본이익률(ROE) 상위 Top 15 (최신 저장일 기준)
$query_roa = "select  		key_date,				rank1_cd, rank1_nm,	rank1_end_pr
	,rank2_cd, rank2_nm,	rank2_end_pr
	,rank3_cd, rank3_nm,	rank3_end_pr
	,rank4_cd, rank4_nm,	rank4_end_pr
	,rank5_cd, rank5_nm,	rank5_end_pr
	,rank6_cd, rank6_nm,	rank6_end_pr
	,rank7_cd, rank7_nm,	rank7_end_pr
	,rank8_cd, rank8_nm,	rank8_end_pr
	,rank9_cd, rank9_nm,	rank9_end_pr
	,rank10_cd, rank10_nm,	rank10_end_pr
	,rank11_cd, rank11_nm,	rank11_end_pr
	,rank12_cd, rank12_nm,	rank12_end_pr
	,rank13_cd, rank13_nm,	rank13_end_pr
	,rank14_cd, rank14_nm,	rank14_end_pr
	,rank15_cd, rank15_nm,	rank15_end_pr		
	  from stock_roeTop_top  order by  key_date  desc limit 1";
$res_roa = mysql_query($query_roa, $conn);

$row = $res_roa ? mysqli_fetch_assoc($res_roa) : null;
$rows = array();
$ft_key_date = ($row && isset($row['key_date'])) ? (string)$row['key_date'] : '';
if($row){
	for($i=1; $i<16; $i++){
		$cd = isset($row["rank".$i."_cd"]) ? trim((string)$row["rank".$i."_cd"]) : '';
		$rawNm = isset($row["rank".$i."_nm"]) ? trim((string)$row["rank".$i."_nm"]) : '';
		if($cd === '' && $rawNm === ''){ continue; }
		$cleanNm = $rawNm;
		$roe = '';
		// 저장 형식: "종목명(95.59 %)" → 종목명과 ROE 값을 분리
		if(preg_match('/^(.*?)\s*\(([-+]?[0-9]*\.?[0-9]+)\s*%?\)\s*$/u', $rawNm, $m)){
			$cleanNm = trim($m[1]);
			$roe = $m[2];
		}else{
			$pos = strrpos($rawNm, '(');
			if($pos !== false){ $cleanNm = trim(substr($rawNm, 0, $pos)); }
		}
		if($cleanNm === ''){ $cleanNm = $rawNm; }
		$rows[] = array(
			'cd' => $cd,
			'nm' => $cleanNm,
			'roe' => $roe,
			'pr' => isset($row["rank".$i."_end_pr"]) ? $row["rank".$i."_end_pr"] : ''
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

	location.href="<?php echo $hostUrl ?>/stock/resultStock/roeTopReuslt.php?nowDate="+nowDate;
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
<section class="ft-hero">
	<div class="ft-hero-top">
		<div class="ft-kicker"><span class="ft-dot"></span>종목 발굴</div>
		<a href="#popupCloseRight" data-rel="popup" class="ft-info-btn" aria-label="자기자본이익률(ROE) 상위 안내">i</a>
	</div>
	<h1 class="ft-title">자기자본이익률(ROE) <span class="ft-title-blue">Top 15</span></h1>
	<p class="ft-desc">3개월 단위 검색 · ROE 높은 순 상위 15종목<?php if(strlen($ft_key_date) == 8){ ?> <span class="ft-desc-market"><?php echo substr($ft_key_date,0,4).'-'.substr($ft_key_date,4,2).'-'.substr($ft_key_date,6,2); ?> 기준</span><?php } ?></p>
	<div class="ft-toolbar">
		<?php
		ob_start();
		include($mainRoot  ."/calendar_op/recommendEps_calendar_date.html");
		$ftCalendar = ob_get_clean();
		$ftCalendar = str_replace('http://code.jquery.com', 'https://code.jquery.com', $ftCalendar);
		echo $ftCalendar;
		?>
	</div>
</section>

<!--  안내표시 -->
<div data-role="popup" id="popupCloseRight" class="ui-content ft-popup" style="max-width:380px">
	<a href="#" data-rel="back" class="ui-btn ui-corner-all ui-shadow ui-btn-a ui-icon-delete ui-btn-icon-notext ui-btn-right">Close</a>
	<h3 class="ft-popup-title">※ 자기자본이익률(ROE) 상위 ※</h3>
	<ul class="ft-popup-list">
		<li>3개월 단위 검색</li>
		<li>상위 15개</li>
		<li>자기자본이익률(ROE) = 당기순이익 / 평균 자기자본 × 100</li>
		<li>투입한 자기자본이 얼마만큼의 이익을 냈는지를 나타내는 지표</li>
		<li>이 수치가 높은 종목일수록 주식투자자의 투자수익률을 높여준다고 볼 수 있어 투자자 측면에선 이익의 척도가 됩니다.</li>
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
	if($rowCount == 13){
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
				<?php if($row['roe'] !== ''){ ?><span class="ft-metric">ROE<b><?php echo htmlspecialchars($row['roe'], ENT_QUOTES, 'UTF-8'); ?>%</b></span><?php } ?>
				<?php if($ft_pr_text !== ''){ if($row['roe'] !== ''){ ?><span class="ft-sep"></span><?php } ?><span class="ft-metric">종가<b><?php echo $ft_pr_text; ?></b></span><?php } ?>
			</span>
		</span>
		<svg class="ft-chev" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg>
	</a>
<?php
	$rowCount++;
}
?>
<?php if(count($rows) === 0){ ?>
	<div class="ft-empty">데이터가 없습니다.</div>
<?php }else{ ?>
	<div class="ft-empty" id="ftEmpty" style="display:none;">검색 결과가 없습니다.</div>
<?php } ?>
</div>

</div>       

<!-- menu_left -->
<?php 
include("./include/menu_left.php");?>
<!-- footer -->
<?php 
ob_start();
include("../include/footer.php");
$ftFooter = ob_get_clean();
$ftFooter = str_replace('http://wcs.naver.net/wcslog.js', 'https://wcs.naver.net/wcslog.js', $ftFooter);
echo $ftFooter;?>

<!-- search panel -->   
<?php 
include("../include/menu_search.php");?>
</div> 
</body>
</html>
