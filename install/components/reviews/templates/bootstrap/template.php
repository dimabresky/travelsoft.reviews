<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
    die();

$this->setFrameMode(true);

Bitrix\Main\Page\Asset::getInstance()->addCss("/local/modules/travelsoft.reviews/plugins/fancybox/jquery.fancybox.min.css", true);
Bitrix\Main\Page\Asset::getInstance()->addCss("/local/modules/travelsoft.reviews/plugins/bootstrap/css/bootstrap.min.css", true);
Bitrix\Main\Page\Asset::getInstance()->addCss("/local/modules/travelsoft.reviews/plugins/bootstrap/css/bootstrap-theme.min.css", true);
// Skip the bundled copy only if Bitrix already loaded jquery3/jquery3_src
// AND the registered file is jQuery 3.5.0+ (CVE-2020-11022/11023, CVE-2019-11358).
// jquery3 on main < 22.100 is 3.3.1 and is still vulnerable, so the official
// unmodified jquery-3.7.1.min.js is loaded in that case.
$loadBundledJquery = true;
if (class_exists("CJSCore") && method_exists("CJSCore", "getExtInfo")) {
    foreach (array("jquery3", "jquery3_src") as $jqueryExt) {
        $jqueryLoaded = false;
        if (method_exists("CJSCore", "IsExtensionLoaded")) {
            $jqueryLoaded = CJSCore::IsExtensionLoaded($jqueryExt);
        } elseif (method_exists("CJSCore", "isExtensionLoaded")) {
            $jqueryLoaded = CJSCore::isExtensionLoaded($jqueryExt);
        }
        if (!$jqueryLoaded) {
            continue;
        }

        $jqueryInfo = CJSCore::getExtInfo($jqueryExt);
        if (!is_array($jqueryInfo) || empty($jqueryInfo["js"])) {
            continue;
        }

        $jqueryFiles = is_array($jqueryInfo["js"]) ? $jqueryInfo["js"] : array($jqueryInfo["js"]);
        foreach ($jqueryFiles as $jqueryPath) {
            if (!is_string($jqueryPath) || $jqueryPath === "" || preg_match('#^https?://#i', $jqueryPath)) {
                continue;
            }
            $jqueryFullPath = rtrim($_SERVER["DOCUMENT_ROOT"], "/") . "/" . ltrim($jqueryPath, "/");
            if (!is_readable($jqueryFullPath)) {
                continue;
            }
            $jqueryHeader = (string) file_get_contents($jqueryFullPath, false, null, 0, 256);
            if (preg_match('/jQuery v(\d+\.\d+\.\d+)/', $jqueryHeader, $jqueryMatch)
                && version_compare($jqueryMatch[1], "3.5.0", ">=")) {
                $loadBundledJquery = false;
                break 2;
            }
        }
    }
}
if ($loadBundledJquery) {
    Bitrix\Main\Page\Asset::getInstance()->addJs("/local/modules/travelsoft.reviews/plugins/jquery-3.7.1.min.js", true);
}
Bitrix\Main\Page\Asset::getInstance()->addJs("/local/modules/travelsoft.reviews/plugins/bootstrap/js/bootstrap.min.js", true);
Bitrix\Main\Page\Asset::getInstance()->addJs("/local/modules/travelsoft.reviews/plugins/raty/jquery.raty.min.js", true);
Bitrix\Main\Page\Asset::getInstance()->addJs("/local/modules/travelsoft.reviews/plugins/fancybox/jquery.fancybox.min.js", true);
Bitrix\Main\Page\Asset::getInstance()->addJs("/local/modules/travelsoft.reviews/plugins/readmore.min.js", true);
?>

<?php if ($arParams["SHOW_STATISTICS"] === "Y"): ?>

    <?php

    $APPLICATION->IncludeComponent(
            "travelsoft:reviews.statistics", "bootstrap", Array(
        "LINK_ELEMENT_ID" => $arParams["LINK_ELEMENT_ID"]
            ), false
    );
    ?>

<?php endif ?>

<?php

$APPLICATION->IncludeComponent(
        "travelsoft:reviews.add", "bootstrap", array(
    "LINK_ELEMENT_ID" => $arParams["LINK_ELEMENT_ID"],
    "NEED_PREMODERATION" => $arParams["NEED_PREMODERATION"],
    "SHOW_RATING_FIELD" => $arParams["SHOW_RATING_FIELD"],
    "SHOW_ADD_IMAGE_FIELD" => $arParams["SHOW_ADD_IMAGE_FIELD"]
        ), false
);
?>


<?php

$APPLICATION->IncludeComponent(
        "travelsoft:reviews.list", "bootstrap", array(
    "LINK_ELEMENT_ID" => $arParams["LINK_ELEMENT_ID"],
    "PAGE_SIZE" => $arParams["PAGE_SIZE"]
        ), false
);
?>