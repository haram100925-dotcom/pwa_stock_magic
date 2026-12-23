<?php
// 전종목 검색 시 html 떨굴 데이터 (레거시 출력 — 우측 검색 패널은 stockSearchApi.php JSON 을 사용)
// - 출력 구조(li > table)는 기존 그대로 유지
// - 시장구분: STK = 코스피, KSQ = 코스닥, 그 외 = 코넥스
// - ?q= 검색어 가 있으면 해당 종목만 내려준다 (schema.org SearchAction target 호환)
header('Content-Type: text/html; charset=utf-8');
include("./accsesDB.php");

if (!function_exists('stockTotalRow')) {
	function stockTotalRow($market, $isuCd, $isuNm) {
		$mk = strtoupper(trim((string)$market));
		if ($mk === 'STK') {
			$color = '#1d4ed8';
			$label = '코스피';
		} else if ($mk === 'KSQ') {
			$color = '#059669';
			$label = '코스닥';
		} else {
			$color = '#64748b';
			$label = '코넥스';
		}
		$codeAttr = htmlspecialchars((string)$isuCd, ENT_QUOTES, 'UTF-8');
		$nameHtml = htmlspecialchars((string)$isuNm, ENT_QUOTES, 'UTF-8');
		?>
                  <li onclick="parent.stockDitalMove('<?php echo $codeAttr ?>' ,'<?php echo rawurlencode($isuNm) ?>')" style="cursor:pointer">
                     <table width="100%"  >
                   
                      <tbody>
        
                  <tr> 
                  <td   ><b style='color:<?php echo $color ?>'><?php echo $label ?></b></td>
                  <td   width="70%" ><?php echo $nameHtml ?></td> 
                  </tr>
        
                  		</tbody>
                     </table>	 
                 </li>
<?php
	}
}

$q = isset($_REQUEST['q']) ? trim((string)$_REQUEST['q']) : '';

if ($q !== '') {
	if (function_exists('mb_substr')) {
		$q = mb_substr($q, 0, 40, 'UTF-8');
	}
	// LIKE 와일드카드 이스케이프
	$esc = str_replace(array('!', '%', '_'), array('!!', '!%', '!_'), $q);
	$like = '%' . $esc . '%';
	$prefix = $esc . '%';

	$sql = "SELECT market_gubun, isu_cd, isu_nm
	FROM stock_valuations
	WHERE isu_nm LIKE ? ESCAPE '!'
	   OR isu_cd LIKE ? ESCAPE '!'
	ORDER BY CASE
			WHEN isu_cd = ? THEN 0
			WHEN isu_cd LIKE ? ESCAPE '!' THEN 1
			WHEN isu_nm = ? THEN 2
			WHEN isu_nm LIKE ? ESCAPE '!' THEN 3
			ELSE 4
		END,
		CHAR_LENGTH(isu_nm) ASC,
		isu_nm ASC";
	$stmt = mysqli_prepare($conn, $sql);
	if ($stmt) {
		mysqli_stmt_bind_param($stmt, 'ssssss', $like, $like, $q, $prefix, $q, $prefix);
		if (mysqli_stmt_execute($stmt)) {
			mysqli_stmt_bind_result($stmt, $market, $isuCd, $isuNm);
			while (mysqli_stmt_fetch($stmt)) {
				stockTotalRow($market, $isuCd, $isuNm);
			}
		}
		mysqli_stmt_close($stmt);
	}
} else {
	$query = "select market_gubun, isu_cd ,isu_nm  from stock_valuations"  ;
	$res = mysql_query($query, $conn);

	if($res){
		while ($row = mysqli_fetch_array($res, MYSQLI_BOTH)) {
			stockTotalRow($row[0], $row[1], $row[2]);
		}
	}
}
?>
