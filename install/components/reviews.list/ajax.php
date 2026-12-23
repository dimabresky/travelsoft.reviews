<?php
define("NO_KEEP_STATISTIC", true);
define("NOT_CHECK_PERMISSIONS", true);
define("NO_AGENT_STATISTIC", true);
define('NO_AGENT_CHECK', true);
define("TRAVELSOFT_REVIEWS_AJAX_CALL", true);

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

/**
 * Load-more endpoint for the public reviews list.
 * Accepts only PAGEN_1; component params come from the session snapshot.
 */
if (!isset($_SESSION["__rwcp"]) || !is_array($_SESSION["__rwcp"])) {
    die;
}

$page = isset($_REQUEST["PAGEN_1"]) ? (int)$_REQUEST["PAGEN_1"] : 0;
if ($page < 1) {
    die;
}
$_REQUEST["PAGEN_1"] = $page;
$_GET["PAGEN_1"] = $page;

$linkElementId = isset($_SESSION["__rwcp"]["LINK_ELEMENT_ID"])
    ? (int)$_SESSION["__rwcp"]["LINK_ELEMENT_ID"]
    : 0;
if ($linkElementId <= 0) {
    die;
}

$pageSize = isset($_SESSION["__rwcp"]["PAGE_SIZE"])
    ? (int)$_SESSION["__rwcp"]["PAGE_SIZE"]
    : 10;
if ($pageSize <= 0) {
    $pageSize = 10;
}
if ($pageSize > 100) {
    $pageSize = 100;
}

$APPLICATION->IncludeComponent(
    "travelsoft:reviews.list",
    "bootstrap",
    array(
        "LINK_ELEMENT_ID" => $linkElementId,
        "PAGE_SIZE" => $pageSize,
    ),
    false
);
