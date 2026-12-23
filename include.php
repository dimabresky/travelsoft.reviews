<?php

\Bitrix\Main\Loader::includeModule("iblock");

$classes = array(
    
    "travelsoft\\reviews\\Statistics" => "lib/Statistics.php",
    "travelsoft\\reviews\\Reviews" => "lib/Reviews.php",
    "travelsoft\\reviews\\Cache" => "lib/Cache.php"
);
CModule::AddAutoloadClasses("travelsoft.reviews", $classes);

if (!function_exists("dm")) {
    /**
     * Debug helper: prints only when BX_DEBUG is enabled.
     *
     * @param mixed $var
     * @return void
     */
    function dm($var) {
        if (!(defined("BX_DEBUG") && BX_DEBUG)) {
            return;
        }
        echo "<pre>";
        print_r($var);
        echo "</pre>";
    }
}
