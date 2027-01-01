<?php
header('Content-Type: text/html;charset=utf-8'); //header() 
 
// nowDate 파라미터가 없거나 YYYYMMDD 형식이 아니면 PHP Warning·SQL 오류 대신 가장 최근 저장일을 사용한다.
$nowDate = isset($_REQUEST['nowDate']) ? trim((string)$_REQUEST['nowDate']) : '';
if(!preg_match('/^\d{8}$/', $nowDate) || !checkdate((int)substr($nowDate,4,2), (int)substr($nowDate,6,2), (int)substr($nowDate,0,4))){
	$nowDate = '';
}
 

include("/hosting/windmoter/html/stock/include/header.php");
 
if($nowDate === ''){
	$queryLast = "SELECT MAX(key_date) AS last_date FROM stock_magic_New_top";
	$resLast = mysql_query($queryLast, $conn);
	if($resLast){
		$rowLast = mysqli_fetch_assoc($resLast);
		if($rowLast && !empty($rowLast['last_date'])){
			$nowDate = $rowLast['last_date'];
		}
	}
}
if($nowDate === ''){
	echo '<script>alert("저장된 신 마법공식 데이터가 없습니다.");history.back();</script>';
	echo '저장된 신 마법공식 데이터가 없습니다.';
	exit;
}
//roa높은순 per낮은순 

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
	,a.rank10_cd, a.rank10_nm,	a.rank10_end_pr     ,(SELECT b.end_pr  FROM stock_valuations b WHERE  b.isu_cd = a.rank10_cd ) as rank10_now_per
	,a.rank11_cd, a.rank11_nm,	a.rank11_end_pr     ,(SELECT b.end_pr  FROM stock_valuations b WHERE  b.isu_cd = a.rank11_cd ) as rank11_now_per
	,a.rank12_cd, a.rank12_nm,	a.rank12_end_pr     ,(SELECT b.end_pr  FROM stock_valuations b WHERE  b.isu_cd = a.rank12_cd ) as rank12_now_per
	,a.rank13_cd, a.rank13_nm,	a.rank13_end_pr     ,(SELECT b.end_pr  FROM stock_valuations b WHERE  b.isu_cd = a.rank13_cd ) as rank13_now_per
	,a.rank14_cd, a.rank14_nm,	a.rank14_end_pr     ,(SELECT b.end_pr  FROM stock_valuations b WHERE  b.isu_cd = a.rank14_cd ) as rank14_now_per
	,a.rank15_cd, a.rank15_nm,	a.rank15_end_pr	   ,(SELECT b.end_pr  FROM stock_valuations b WHERE  b.isu_cd = a.rank15_cd ) as rank15_now_per
	,a.rank16_cd, a.rank16_nm,	a.rank16_end_pr	   ,(SELECT b.end_pr  FROM stock_valuations b WHERE  b.isu_cd = a.rank16_cd ) as rank16_now_per	
	,a.rank17_cd, a.rank17_nm,	a.rank17_end_pr	   ,(SELECT b.end_pr  FROM stock_valuations b WHERE  b.isu_cd = a.rank17_cd ) as rank17_now_per	
	,a.rank18_cd, a.rank18_nm,	a.rank18_end_pr	   ,(SELECT b.end_pr  FROM stock_valuations b WHERE  b.isu_cd = a.rank18_cd ) as rank18_now_per	
	,a.rank19_cd, a.rank19_nm,	a.rank19_end_pr	   ,(SELECT b.end_pr  FROM stock_valuations b WHERE  b.isu_cd = a.rank19_cd ) as rank19_now_per
	,a.rank20_cd, a.rank20_nm,	a.rank20_end_pr	   ,(SELECT b.end_pr  FROM stock_valuations b WHERE  b.isu_cd = a.rank20_cd ) as rank20_now_per		
	 from stock_magic_New_top a   where a.key_date = '".$nowDate."' 
	order by  a.key_date  desc limit 1";
  $res_roa = mysql_query($query_roa, $conn);

?>  
 
<script> 
<?php
$rowcount = $res_roa ? mysqli_num_rows($res_roa) : 0;
if($rowcount  <1){
?>
alert( "<?php echo $nowDate?> 일 데이터가 없습니다.");
history.back();
</script> <bR><bR> <bR>
<?php echo $nowDate?> 일 데이터가 없습니다.
<?php 
}else{?>

//상세
function stockDitalMove(isNo , isNm) { 

	location.href="https://cronya.pe.kr/stock/stockDetail.php?siteType=C&isNo="+isNo+"&isNm="+isNm;
}

 
</script>  

<!-- content -->
<div role="main" class="ui-content jqm-content">
                <h3><?php echo htmlspecialchars($nowDate, ENT_QUOTES, 'UTF-8')?> <b style='color:red'>신</B>마법공식 결과<a href="#popupCloseRight" data-rel="popup" class="ui-btn ui-corner-all ui-shadow ui-btn-inline">!</a></h3>
             
				 <!--  안내표시 -->
				<div data-role="popup" id="popupCloseRight" class="ui-content" style="max-width:380px">
		 <a href="#" data-rel="back" class="ui-btn ui-corner-all ui-shadow ui-btn-a ui-icon-delete ui-btn-icon-notext ui-btn-right">Close</a>
				<p><h3>※신 마법공식 투자결과 ※</h3> <br> 
 
  -  선택한 날짜의 마법공식 순위 15위 노출<br>
  -  코스피,코스닥 통합 <br>
  -  선택날짜 종가 기준 현재 종가 결과 % 노출<br>
				</div>                 
<ul data-role="listview"> 
   <li ><table width="100%"  >
 
    <tbody>
<tr> 
 <td width="5%" >N</td>
<td data-priority="2" width="40%" >종목명</td> 
<td width="20%" >수익</td> 
</tr>
		</tbody> 
   </table>	 </li>   
<?php
$rowCount = 1;
//while ($row = mysqli_fetch_array($res_roa, MYSQLI_BOTH)) {
	$row = mysqli_fetch_assoc($res_roa); 

for($i=1;$i<21;$i++){   
	$super = 0;
	if($row["rank".$i."_now_per"] > 0 && $row["rank".$i."_end_pr"] > 0 ){
		$super = (($row["rank".$i."_now_per"] /$row["rank".$i."_end_pr"] )-1) * 100;
	}
	$superColor = "red";
	if($super <0 ){
		$superColor = "blue";
	}
if($rowCount == 3){
	//다음 광고 
		include($mainRoot  ."/stock/include/AD_320_50.php"); 	
}
if($rowCount == 13){
	//다음 광고
	include($mainRoot  ."/stock/include/AD_320_100.php"); 
}
 
if($rowCount == 33){
	//다음 광고 
		include($mainRoot  ."/stock/include/AD_320_50_list30.php"); 	
}
 
?>
    <li><a href="javascript:stockDitalMove('<?echo $row["rank".$i."_cd"] ?>' ,'<?echo substr($row["rank".$i."_nm"],0, strrpos($row["rank".$i."_nm"], '(') );    ?>')">
    
        <table width="100%" >
 
 
<tr> 
 <td width="5%" ><b style='color:red'> <?echo $rowCount ?></b> </td>
<td width="40%" > <?echo $row["rank".$i."_nm"] ?> </td> 
<!-- td width="20%" ><?echo number_format(  $row["rank".$i."_end_pr"]);	 ?>원                             </td -->  
<td width="20%"  ><b style='color:<?php echo$superColor?>'><?echo   sprintf("%2.2f" , $super );  ?>%   </B>                        </td> 
</tr> 
    </table> </a></li> 
<?php 
$rowCount++;
}?> 



</ul>
</div>       

   
 <!-- menu_left -->
<?php 
include("/hosting/windmoter/html/stock/include/menu_left.php");?>
 <!-- footer -->
<?php 
include("/hosting/windmoter/html/stock/include/footer.php");?>

<!-- search panel -->    
<?php 
include("/hosting/windmoter/html/stock/include/menu_search.php");?> 
                
</div> 
</body>
</html> 

<?php 
} ?>

