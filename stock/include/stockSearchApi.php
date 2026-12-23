<?php
/**
 * 마법공식 종목 검색 JSON API
 *
 *   GET /stock/include/stockSearchApi.php?q=검색어&limit=30
 *
 * - 종목명(isu_nm) / 종목코드(isu_cd) LIKE 검색 (prepared statement)
 * - 빈 검색어는 전체 행을 내려주지 않고 빈 배열을 즉시 반환
 * - 시장구분: STK = 코스피, KSQ = 코스닥, 그 외 = 코넥스
 * - limit 은 1~30 (기본 30)
 */

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');

include(__DIR__ . '/accsesDB.php');

$jsonFlags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
if (defined('JSON_INVALID_UTF8_SUBSTITUTE')) {
	$jsonFlags |= JSON_INVALID_UTF8_SUBSTITUTE;
}

function stockSearchRespond($ok, $items, $extra = array()) {
	global $jsonFlags;
	$body = array_merge(array('ok' => $ok, 'items' => $items), $extra);
	echo json_encode($body, $jsonFlags);
	exit;
}

$q = isset($_GET['q']) ? trim((string)$_GET['q']) : '';

// 빈 검색어: 전체 4,342행을 내려주지 않고 즉시 빈 결과 반환
if ($q === '') {
	stockSearchRespond(true, array());
}

// 너무 긴 입력은 잘라서 처리 (최대 40자)
if (function_exists('mb_substr')) {
	$q = mb_substr($q, 0, 40, 'UTF-8');
} else {
	$q = substr($q, 0, 120);
}

$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 30;
if ($limit < 1) {
	$limit = 30;
}
if ($limit > 30) {
	$limit = 30;
}

// LIKE 와일드카드 이스케이프 (ESCAPE '!' 지정)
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
	isu_nm ASC
LIMIT ?";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
	http_response_code(500);
	stockSearchRespond(false, array(), array('error' => 'query prepare failed'));
}

mysqli_stmt_bind_param($stmt, 'ssssssi', $like, $like, $q, $prefix, $q, $prefix, $limit);

if (!mysqli_stmt_execute($stmt)) {
	mysqli_stmt_close($stmt);
	http_response_code(500);
	stockSearchRespond(false, array(), array('error' => 'query failed'));
}

mysqli_stmt_bind_result($stmt, $marketGubun, $isuCd, $isuNm);

$items = array();
while (mysqli_stmt_fetch($stmt)) {
	$mk = strtoupper(trim((string)$marketGubun));
	if ($mk === 'STK') {
		$market = 'STK';
		$marketLabel = '코스피';
	} else if ($mk === 'KSQ') {
		$market = 'KSQ';
		$marketLabel = '코스닥';
	} else {
		$market = 'KNX';
		$marketLabel = '코넥스';
	}

	$items[] = array(
		'market' => $market,
		'market_label' => $marketLabel,
		'code' => (string)$isuCd,
		'name' => (string)$isuNm,
	);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

stockSearchRespond(true, $items);
