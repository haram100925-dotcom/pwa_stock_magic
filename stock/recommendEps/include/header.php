<?php 
include("/hosting/windmoter/html/stock/include/common.php");
include($mainRoot  ."/stock/include/accsesDB.php");
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); 
header("Last-Modified: ".gmdate("D, d M Y H:i:s")." GMT"); 
header("Cache-Control: no-store, no-cache, must-revalidate"); 
header("Cache-Control: post-check=0, pre-check=0", false); 
header("Pragma: no-cache");


$query = "select  key_date  from stock_Insert_history order by  key_date  desc limit 1";

$res = mysql_query($query, $conn);
$updateDay =  date("Ymd");
if($res){
	$row = mysqli_fetch_assoc($res);
	$updateDay = $row["key_date"];
 
}
$updateViewDay =date( "Y-m-d", strtotime( $updateDay ) );

// ── 페이지별 SEO 메타 ───────────────────────────────────────────────
// canonical / og:url 은 현재 페이지 자신의 경로를 기본값으로 하고,
// 각 페이지가 $pageTitle / $pageDescription / $canonicalUrl 을 설정하면 그 값을 우선한다.
$reBase = isset($hostUrl) ? rtrim($hostUrl, '/') : '';
if ($reBase === '') { $reBase = 'https://cronya.pe.kr'; }

$reSelfPath = parse_url($_SERVER['SCRIPT_NAME'] ?? '', PHP_URL_PATH);
if (!is_string($reSelfPath) || preg_match('#^/stock/[A-Za-z0-9_\-/]+\.php$#', $reSelfPath) !== 1) {
	$reSelfPath = '/stock/recommendEps/main.php';
}
$reCanonical = (isset($canonicalUrl) && $canonicalUrl !== '') ? $canonicalUrl : $reBase . $reSelfPath;
$reTitle = (isset($pageTitle) && $pageTitle !== '') ? $pageTitle : '종목 발굴';
$reDescription = (isset($pageDescription) && $pageDescription !== '') ? $pageDescription : '신마법공식·가치투자 전략별 종목 발굴 목록을 무료로 확인하세요.';

?>
<!DOCTYPE html>
<html>
<head>
       
         <meta http-equiv="content-type" content="text/html; charset=UTF-8" /> 
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="naver-site-verification" content="5b2aef2d1ca41fd28a5b624046cbb2d2cf4b8c03"/>
        <title><?php echo htmlspecialchars($reTitle, ENT_QUOTES, 'UTF-8'); ?></title>
        <meta name="description" content="<?php echo htmlspecialchars($reDescription, ENT_QUOTES, 'UTF-8'); ?>">
        <meta name="robots" content="index,follow">
        <meta property="og:title" content="<?php echo htmlspecialchars($reTitle, ENT_QUOTES, 'UTF-8'); ?>">
		<meta property="og:description" content="<?php echo htmlspecialchars($reDescription, ENT_QUOTES, 'UTF-8'); ?>">
		<meta property="og:image" content="<?php echo htmlspecialchars($reBase, ENT_QUOTES, 'UTF-8'); ?>/img/2_322x75.png">
		<meta property="og:url" content="<?php echo htmlspecialchars($reCanonical, ENT_QUOTES, 'UTF-8'); ?>">
        <link rel="canonical" href="<?php echo htmlspecialchars($reCanonical, ENT_QUOTES, 'UTF-8'); ?>">
        
        <link rel="stylesheet" href="https://demos.jquerymobile.com/1.4.5/css/themes/default/jquery.mobile-1.4.5.min.css">
        <link rel="stylesheet" href="https://cronya.pe.kr/css/jqm-demos1_4_5.css">
        <link rel="shortcut icon" href="https://cronya.pe.kr/img/ic_launcher.png">
  <link rel="stylesheet" href="http://fonts.googleapis.com/css?family=Open+Sans:300,400,700">
        <script src="https://demos.jquerymobile.com/1.4.5/js/jquery.js"></script>
        <script src="https://demos.jquerymobile.com/1.4.5/_assets/js/index.js"></script>
        <script src="https://demos.jquerymobile.com/1.4.5/js/jquery.mobile-1.4.5.min.js"></script>         
        <script type="text/javascript" src="//t1.daumcdn.net/adfit/static/ad.min.js"></script>  
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2281115817010682"
     crossorigin="anonymous"></script>
</head>
<body>
<div data-role="page" class="jqm-demos" data-quicklinks="true">
    <div data-role="header" class="jqm-header"  style="background-color:#f9f7f8 "><!-- 1_336x75.png , 2_322x75.png-->
    
                <h2><a href="https://cronya.pe.kr/stock/recommendEps/main.php" title="stock magic" data-ajax="false"><img src="/img/2_322x75.png" alt="stock"></a></h2>
                <p>UPDATE DAY : <?php echo $updateViewDay?> 일 </p>
        <a href="#" class="jqm-navmenu-link ui-btn ui-btn-icon-notext ui-corner-all ui-icon-bars ui-nodisc-icon ui-alt-icon ui-btn-left">Menu</a> 
<!--         <a href= "javascript:window.location.reload(true);" class="ui-btn ui-btn-icon-notext ui-corner-all ui-icon-refresh ui-nodisc-icon ui-alt-icon ui-btn-right">Search</a>  
        <a href= "javascript:window.history.back();" class="ui-btn ui-btn-icon-notext ui-corner-all ui-icon-back ui-nodisc-icon ui-alt-icon ui-btn-right">Search</a>-->
           <a href="#" class="jqm-search-link ui-nodisc-icon ui-alt-icon ui-btn-right ui-btn ui-icon-search ui-btn-icon-notext ui-corner-all" data-role="button" role="button">Search</a> 
    </div><!-- /header -->