<?php
header('Content-Type: text/html;charset=utf-8'); //header() 
 //https://ppss.kr/archives/182133
 
$market_gubun_type = rawurldecode($_REQUEST['type'] ?? '' ?? ''); 
ob_start();
include("/hosting/windmoter/html/stock/include/header.php");
$ftHeader = ob_get_clean();
// 리스트 페이지에서만: 혼합콘텐츠(http://) 폰트 주소를 https로 바꾸고, 핀테크 리스트 CSS를 head에 넣고, body에 스코프 클래스를 붙인다. (header.php 파일 자체는 수정하지 않음)
$ftHeader = str_replace('http://fonts.googleapis.com', 'https://fonts.googleapis.com', $ftHeader);
$ftHeader = str_replace('</head>', '<link rel="stylesheet" href="/stock/css/fintech_list.css?v=20261225a" />' . "\n" . '</head>', $ftHeader);
$ftHeader = str_replace('<body>', '<body class="ft-list-page">', $ftHeader);
echo $ftHeader;
if($market_gubun_type ==1 ){
	$market_gubun_nm = "<b style='color:red'>코스피</B>";
  $marketQueryPu = 	" and market_gubun = 'STK' ";
}else if($market_gubun_type ==2){
	$market_gubun_nm = "<b style='color:blue'>코스닥</B>";
  $marketQueryPu = 	" and market_gubun = 'KSQ' ";
}else {	
  	$market_gubun_nm = "전 종목";
  $marketQueryPu = 	"  ";
}
//roa높은순 per낮은순 
/*
$query_roa = " SELECT SUM(roaCnt ) AS roaCnt ,isu_cd ,isu_nm  ,per , roa , roe ,end_pr FROM  (
		SELECT * FROM  (
		SELECT @rowroa := @rowroa + 1 AS roaCnt ,   a.per , a.roa , a.roe  ,a.isu_cd ,a.isu_nm  ,a.end_pr  FROM stock_valuations a
		,(SELECT @rowroa:=0) TMP  , stock_daum_roe of  WHERE  a.isu_cd = of.isu_cd 
 
		AND (of.shares_cnt  * a.end_pr )  >57050000000  AND of.shares_cnt > 15000000 AND  a.dvd_yld > 0  AND   a.per < 100  AND
		magic_no ='Y' AND iisu_code ='-' AND a.roa > 0  AND per !=100000 AND per > 0  ".$marketQueryPu." ORDER BY  a.roe DESC, per ASC  LIMIT 100 
		) ta
		UNION ALL  
		SELECT * FROM  ( 
		SELECT @rownum := @rownum + 1 AS roaCnt  ,a.per , a.roa , a.roe  ,a.isu_cd ,a.isu_nm ,a.end_pr  FROM stock_valuations a
		,(SELECT @rownum:=0) TMP  , stock_daum_roe of  WHERE  a.isu_cd = of.isu_cd
 
		AND (of.shares_cnt  * a.end_pr )  >57050000000   AND of.shares_cnt > 15000000 AND  a.dvd_yld > 0  AND   a.per < 100  AND
		magic_no ='Y' AND iisu_code ='-' AND per !=100000 AND per > 0  AND a.roa > 0 	 ".$marketQueryPu." ORDER BY a.roa DESC, per ASC   LIMIT 100 
		) tb
	) m   GROUP BY isu_cd ORDER BY roaCnt ASC LIMIT 100 ";
	
	*/
$query_roa = "
SELECT SUM(gpaCnt ) AS gpaCnt ,isu_cd ,isu_nm  ,pbr , gpa , roe ,end_pr  FROM  (		
		SELECT  @rownum := @rownum + 1 AS gpaCnt ,sub.* FROM
		(
		SELECT  a.pbr , a.gpa , a.roe  ,a.isu_cd ,a.isu_nm ,a.end_pr  FROM stock_valuations a,
		  stock_daum_roe sdr  WHERE  a.isu_cd = sdr.isu_cd
 
		AND (sdr.shares_cnt  * a.end_pr )  >57050000000  and sdr.finance_cnt < 6 AND sdr.shares_cnt > 15000000 AND  a.dvd_yld > 0  AND   a.pbr < 100  AND
		magic_no ='Y' AND iisu_code ='-' AND a.pbr !=100000 AND a.pbr > 0  AND a.end_pr > 0 AND a.gpa >0   ".$marketQueryPu." 	 and a.finance_cnt < 5  ORDER BY   a.pbr ASC  
		) sub,(SELECT @rownum:=0) TMP  
				UNION ALL  
		SELECT   @rownum3 := @rownum3 + 1 AS gpaCnt ,sub.* FROM
		(
		SELECT  a.pbr , a.gpa , a.roe  ,a.isu_cd ,a.isu_nm ,a.end_pr  FROM stock_valuations a,
		  stock_daum_roe sdr  WHERE  a.isu_cd = sdr.isu_cd
 
		AND (sdr.shares_cnt  * a.end_pr )  >57050000000  and sdr.finance_cnt < 6  AND sdr.shares_cnt > 15000000 AND  a.dvd_yld > 0  AND   a.pbr < 100  AND
		magic_no ='Y' AND iisu_code ='-' AND a.pbr !=100000 AND a.pbr > 0  AND a.end_pr > 0 AND a.gpa >0 ".$marketQueryPu."   and a.finance_cnt < 5  ORDER BY   a.gpa DESC  
		) sub,(SELECT @rownum3:=0) TMP 
	)  m  GROUP BY isu_cd, isu_nm, pbr, gpa, roe, end_pr ORDER BY gpaCnt ASC LIMIT 100  ";

$res_roa = mysql_query($query_roa, $conn);

//하루에 한번 순위 저장 (여부체크)
//$query = "select  key_date  from stock_Insert_history order by  key_date  desc limit 1";
$today = date("Ymd"); 
$todayTime = date("H");
$todayWa = date("w"); // 요일
$is_Insert = true;
//-------------------------------------- 
//1. 공휴일은 데이터 저장 안함
//--------------------------------------
if($todayWa == "6" ||  $todayWa == "7" ){
	$is_Insert = false; 
	//$resultMsg = "토,일 요일 제외";
}
if($is_Insert){
	$query = "select  key_date  from stock_magic_New_top where   key_date  =". $today;
	$res = mysql_query($query, $conn);
	
	if($res){
		$rowcount=mysqli_num_rows ($res); 
		if($rowcount  > 0){
			$is_Insert = false; 
		}
	}
}

?>   
<?php 
    function GenerateString($length)  
    {  
        $characters  = "0123456789";  
        $characters .= "abcdefghijklmnopqrstuvwxyz";  
        $characters .= "ABCDEFGHIJKLMNOPQRSTUVWXYZ";  
          
        $string_generated = "";  
          
        $nmr_loops = $length;  
        while ($nmr_loops--)  
        {  
            $string_generated .= $characters[mt_rand(0, strlen($characters))];  
        }  
          
        return $string_generated;  
    }  
?> 
<script> 
//상세
function stockDitalMove(isNo , isNm) { 

	location.href="<?php echo $hostUrl ?>/stock/stockDetail.php?isNo="+isNo+"&isNm="+isNm;
}
//결과이동
function stockResultMove(nowDate) { 

	location.href="<?php echo $hostUrl ?>/stock/resultStock/magicNewResult.php?nowDate="+nowDate;
}  


function exportExcel(){
  // step 1. workbook 생성
  var wb = XLSX.utils.book_new();

  // step 2. 시트 만들기 
  var newWorksheet = excelHandler.getWorksheet();

  // step 3. workbook에 새로만든 워크시트에 이름을 주고 붙인다.  
  XLSX.utils.book_append_sheet(wb, newWorksheet, excelHandler.getSheetName());

  // step 4. 엑셀 파일 만들기 
  var wbout = XLSX.write(wb, {bookType:'xlsx',  type: 'binary'});

  // step 5. 엑셀 파일 내보내기 
  saveAs(new Blob([s2ab(wbout)],{type:"application/octet-stream"}), excelHandler.getExcelFileName());
}

var excelHandler = {
    getExcelFileName : function(){
        return 'magicNewData.xlsx';	//파일명
    },
    getSheetName : function(){
        return 'list';	//시트명
    },
    getExcelData : function(){
        return document.getElementById('tableData'); 	//TABLE id
    },
    getWorksheet : function(){
        return XLSX.utils.table_to_sheet(this.getExcelData());
    }
}

function s2ab(s) { 
  var buf = new ArrayBuffer(s.length); //convert s to arrayBuffer
  var view = new Uint8Array(buf);  //create uint8array as viewer
  for (var i=0; i<s.length; i++) view[i] = s.charCodeAt(i) & 0xFF; //convert to octet
  return buf;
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
<?php
// Read all rows into an array so we can render the card list and the hidden table for Excel export
$rows = array();
while ($row = mysqli_fetch_array($res_roa, MYSQLI_BOTH)) {
	$rows[] = $row;
}
// 20종목이 채워지지 않으면(데이터 적재 중 부분 조회 등) 일별 저장을 하지 않는다. (빈 순위가 0원으로 저장되는 것 방지)
$canSaveTop = ($is_Insert && $market_gubun_nm == "전 종목" && (int)$todayTime > 11 && count($rows) >= 20);
$ft_market = ($market_gubun_type == 1) ? '코스피' : (($market_gubun_type == 2) ? '코스닥' : '전체');
$ft_is_kospi = ($market_gubun_type == 1);
$ft_is_kosdaq = ($market_gubun_type == 2);
?>
<section class="ft-hero">
	<div class="ft-hero-top">
		<div class="ft-kicker"><span class="ft-dot"></span>신 마법공식</div>
		<a href="#popupCloseRight" data-rel="popup" class="ft-info-btn" aria-label="신 마법공식 안내">i</a>
	</div>
	<h1 class="ft-title">신 마법공식 <span class="ft-title-blue">Top 100</span></h1>
	<p class="ft-desc">PBR 낮은 순 · GP/A 높은 순 합산 100위<span class="ft-desc-market<?php echo $ft_is_kospi ? ' is-kospi' : ($ft_is_kosdaq ? ' is-kosdaq' : ''); ?>"><?php echo $ft_market; ?></span></p>
	<nav class="ft-seg" aria-label="시장 선택">
		<a class="ft-seg-item<?php echo (!$ft_is_kospi && !$ft_is_kosdaq) ? ' is-active' : ''; ?>" href="/stock/magicNewList.php">전체</a>
		<a class="ft-seg-item<?php echo $ft_is_kospi ? ' is-active' : ''; ?>" href="/stock/magicNewList.php?type=1">코스피</a>
		<a class="ft-seg-item<?php echo $ft_is_kosdaq ? ' is-active' : ''; ?>" href="/stock/magicNewList.php?type=2">코스닥</a>
	</nav>
	<div class="ft-toolbar">
		<?php
		$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
		// 브라우저 User-Agent 체크 (Chrome, Firefox, Safari, Edge 등)
		$is_browser = preg_match('/(Chrome|Firefox|Safari|Edge|Opera|MSIE|Trident)/i', $user_agent);
		if($is_browser){ // 브라우저인 경우만
		?>
		<button type="button" id="excelDownload" onclick="exportExcel()" class="ft-btn ft-btn-blue">
			<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12"/><path d="m7 10 5 5 5-5"/><path d="M5 21h14"/></svg>엑셀 다운로드
		</button>
		<?php
		}
		$calendar_year="2019";
		$calendar_morth = "02";
		$calendar_day = "20";
		include($mainRoot  ."/calendar_op/calendar_date.php");
		?>
	</div>
</section>

<!--  안내표시 -->
<div data-role="popup" id="popupCloseRight" class="ui-content ft-popup" style="max-width:380px">
	<a href="#" data-rel="back" class="ui-btn ui-corner-all ui-shadow ui-btn-a ui-icon-delete ui-btn-icon-notext ui-btn-right">Close</a>
	<h3 class="ft-popup-title">※ 신 마법공식 ※</h3>
	<ul class="ft-popup-list">
		<li>시가총액 500억 이상 종목</li>
		<li>상장 주식수 1500만 개 이상</li>
		<li>배당수익률 0% 이상 종목</li>
		<li>PBR 100배 이하 종목</li>
		<li>금융 보험 업종 제외</li>
		<li>관심종목 제외</li>
		<li>GP/A = 영업이익 / 자산총계</li>
		<li>영업이익 = 매출총이익 - (판매비 + 관리비)</li>
		<li>PBR 낮은 순 + GP/A 높은 순 합산 100위 선정</li>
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
	if($rowCount == 33){
		//다음 광고
		//	include($mainRoot  ."/stock/include/AD_320_50_list30.php");
	}
	$ft_rank_cls = ($rowCount == 1) ? ' is-r1' : (($rowCount == 2) ? ' is-r2' : (($rowCount == 3) ? ' is-r3' : ''));
	?>
	<a class="ft-card<?php echo ($rowCount == 1) ? ' is-top1' : ''; ?>" data-name="<?php echo htmlspecialchars($row[2], ENT_QUOTES, 'UTF-8'); ?>" href="javascript:stockDitalMove('<?php echo $row[1]; ?>' ,'<?php echo rawurlencode($row[2]); ?>')">
		<span class="ft-rank<?php echo $ft_rank_cls; ?>"><?php echo $rowCount; ?></span>
		<span class="ft-main">
			<span class="ft-name"><?php echo htmlspecialchars($row[2], ENT_QUOTES, 'UTF-8'); ?></span>
			<span class="ft-metrics">
				<span class="ft-metric">PBR<b><?php echo $row[3]; ?>배</b></span>
				<span class="ft-sep"></span>
				<span class="ft-metric">GP/A<b><?php echo sprintf("%2.2f", $row[4]); ?></b></span>
				<span class="ft-sep"></span>
				<span class="ft-metric">ROE<b><?php echo $row[5]; ?>%</b></span>
			</span>
		</span>
		<svg class="ft-chev" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg>
	</a>
<?php
	//magic 통계를 위해 insert 한다
	if($canSaveTop){
		if($rowCount == 1){
			$sql_magic = "insert into stock_magic_New_top
			(
			key_date,
		  rank1_cd,
		  rank1_nm,
		  rank1_end_pr
			)
			values( '$today'
			, '$row[1]'
			, '$row[2]'
			, '$row[6]'
			)";
		}else if ($rowCount >  1 && $rowCount < 21){
			$sql_magic = "UPDATE stock_magic_New_top 
			SET
			rank" . $rowCount . "_cd =  '$row[1]' ,rank" . $rowCount . "_nm ='$row[2]' ,rank" . $rowCount . "_end_pr = '$row[6]' 
			WHERE  key_date  =". $today;
		}
		//echo $sql_magic;
		$res_magic = mysql_query($sql_magic, $conn);
		if($res_magic){
		 // 	성공
		} 
	}
	$rowCount++;
}
?>
	<div class="ft-empty" id="ftEmpty" style="display:none;">검색 결과가 없습니다.</div>
</div>

<!-- Hidden table used by Excel export (keeps existing JS export working) -->
<table id="tableData" style="display:none;">
	<thead>
		<tr>
			<th>랭킹</th>
			<th>종목명</th>
			<th>PBR</th>
			<th>GP/A</th>
			<th>ROE</th>
		</tr>
	</thead>
	<tbody>
<?php
$rowCount = 1;
foreach ($rows as $row) {
	echo "<tr>\n";
	echo "<td>". $rowCount ."</td>\n";
	echo "<td>".htmlspecialchars($row[2])."</td>\n";
	echo "<td>". $row[3] ."</td>\n";
	echo "<td>". sprintf("%2.2f", $row[4])."</td>\n";
	echo "<td>". $row[5] ."</td>\n";
	echo "</tr>\n";
	$rowCount++;
}
?>
	</tbody>
</table>


</div>       
 
 <!-- menu_left --> 
<?php 
include($mainRoot  ."/stock/include/menu_left.php");?>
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

