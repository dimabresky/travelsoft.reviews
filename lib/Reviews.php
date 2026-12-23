<?php

namespace travelsoft\reviews;

/**
 * Класс для работы с отзывами
 *
 * @author dimabresky
 * @copyright (c) 2018, travelsoft
 */
class Reviews {

    const DEFAULT_AVATAR = "/local/modules/travelsoft.reviews/img/no_user_photo.png";

    protected $_filter = array("ACTIVE" => "Y");
    protected $_pageSize = null;
    protected $_stars = null;
    protected $_order = null;
    protected $_page = null;

    public function __construct() {

        $this->_filter["IBLOCK_ID"] = \Bitrix\Main\Config\Option::get("travelsoft.reviews", "REVIEWS_IBLOCK_ID");
        $this->_setDefault();
    }

    public function getCount() {

        $arFilter = $this->_filter;

        if ($this->_stars !== null) {
            $arFilter["PROPERTY_RATING"] = $this->_stars > 0 ? $this->_stars : false;
        }

        return \CIBlockElement::GetList(array(), $arFilter, array(), false);
    }

    public function get() {

        $arFilter = $this->_filter;

        if ($this->_stars !== null) {
            $arFilter["PROPERTY_RATING"] = $this->_stars > 0 ? $this->_stars : false;
        }

        $arNav["nPageSize"] = $this->_pageSize;
        $arNav["iNumPage"] = 1;
        if ($this->_page > 1) {
            $arNav["iNumPage"] = $this->_page;
        }

        $arResult["dbList"] = \CIBlockElement::GetList($this->_order, $arFilter, false, $arNav);

        $arUsers = array();
        while ($element = $arResult["dbList"]->GetNextElement()) {

            $arFields = $element->GetFields();
            $arProperties = $element->GetProperties();

            $arUser = array(
                "ID" => null,
                "PERSONAL_PHOTO" => null,
                "AVATAR" => self::DEFAULT_AVATAR,
                "NAME" => null
            );
            if ($arProperties["USER_ID"]["VALUE"] > 0) {
                if (isset($arUsers[$arProperties["USER_ID"]["VALUE"]])) {
                    $arUser = $arUsers[$arProperties["USER_ID"]["VALUE"]];
                } else {
                    $arr = \CUser::GetByID($arProperties["USER_ID"]["VALUE"])->Fetch();
                    if (is_array($arr) && $arr["ID"] > 0) {
                        $arUser["ID"] = $arr["ID"];
                        $arUser["NAME"] = $this->_formatUserDisplayName($arr);
                        if ($arr["PERSONAL_PHOTO"] > 0) {
                            $arUser["PERSONAL_PHOTO"] = $arr["PERSONAL_PHOTO"];
                            $img = \CFile::ResizeImageGet($arr["PERSONAL_PHOTO"], array('width' => 40, 'height' => 40), BX_RESIZE_IMAGE_PROPORTIONAL, true);
                            if ($img) {
                                $arUser["AVATAR"] = $this->_sanitizeAvatarSrc($img["src"]);
                            }
                        }
                        $arUsers[$arUser["ID"]] = $arUser;
                    }
                }
            }

            $arPictures = array();
            if (!empty($arProperties["PICTURES"]["VALUE"])) {

                if (is_array($arProperties["PICTURES"]["VALUE"])) {
                    foreach ($arProperties["PICTURES"]["VALUE"] as $id) {

                        $img = \CFile::ResizeImageGet($id, array('width' => 600, 'height' => 500), BX_RESIZE_IMAGE_PROPORTIONAL_ALT, true);
                        $src = is_array($img) ? $this->_sanitizeUploadSrc($img["src"]) : "";
                        if ($src !== "") {
                            $arPictures[] = array("ID" => $id, "SRC" => $src);
                        }
                    }
                } else {
                    $img = \CFile::ResizeImageGet($arProperties["PICTURES"]["VALUE"], array('width' => 600, 'height' => 500), BX_RESIZE_IMAGE_PROPORTIONAL_ALT, true);
                    $src = is_array($img) ? $this->_sanitizeUploadSrc($img["src"]) : "";
                    if ($src !== "") {
                        $arPictures[] = array("ID" => $arProperties["PICTURES"]["VALUE"], "SRC" => $src);
                    }
                }
            }

            // Prefer review property USER_NAME, then profile display name; never expose email.
            $userName = "";
            if (!empty($arProperties["USER_NAME"]["VALUE"])) {
                $userName = trim((string) $arProperties["USER_NAME"]["VALUE"]);
            }
            if ($userName === "" && !empty($arUser["NAME"])) {
                $userName = $arUser["NAME"];
            }
            if ($userName === "") {
                $userName = "Пользователь";
            }
            $arUser["NAME"] = $userName;

            $userCompany = "";
            if (!empty($arProperties["USER_COMPANY"]["VALUE"])) {
                $userCompany = $arProperties["USER_COMPANY"]["VALUE"];
            }

            $arResult["ITEMS"][] = array(
                "ID" => $arFields["ID"],
                "DATE_CREATE" => $arFields["DATE_CREATE"],
                "RATING" => intVal($arProperties["RATING"]["VALUE"]),
                "REVIEW_TEXT" => $arFields["DETAIL_TEXT"],
                "~REVIEW_TEXT" => $arFields["~DETAIL_TEXT"],
                "USER" => $arUser,
                "PICTURES" => $arPictures,
                "USER_NAME" => $userName,
                "USER_COMPANY" => $userCompany
            );
        }

        return $arResult;
    }

    public function elementId(int $element_id) {
        $this->_filter["PROPERTY_LINK_ELEMENT_ID"] = $element_id;
        return $this;
    }

    public function stars(int $stars) {
        $this->_stars = $stars;
        return $this;
    }

    public function page(int $page) {
        $this->_page = $page;
        return $this;
    }

    public function pageSize(int $pageSize) {
        $this->_pageSize = $pageSize;
        return $this;
    }

    public function reset() {
        $this->_setDefault();
        return $this;
    }

    public function order(string $by, string $direct) {
        $allowedFields = array(
            "ID",
            "DATE_CREATE",
            "TIMESTAMP_X",
            "SORT",
            "NAME",
            "ACTIVE_FROM",
            "ACTIVE_TO",
        );
        $allowedDirections = array("ASC", "DESC");

        if (!in_array($by, $allowedFields, true)) {
            $by = "ID";
        }

        $direct = strtoupper($direct);
        if (!in_array($direct, $allowedDirections, true)) {
            $direct = "DESC";
        }

        $this->_order = array($by => $direct);
    }

    protected function _setDefault() {
        $this->_page = 1;
        $this->_pageSize = 10;
        $this->_order = array("ID" => "DESC");
        $this->_stars = null;
    }

    /**
     * Public display name from user profile fields. Does not use LOGIN/EMAIL.
     *
     * @param array $userRow
     * @return string
     */
    protected function _formatUserDisplayName(array $userRow) {
        $parts = array();
        foreach (array("NAME", "LAST_NAME") as $field) {
            $value = trim((string) $userRow[$field]);
            if ($value !== "") {
                $parts[] = $value;
            }
        }
        return trim(implode(" ", $parts));
    }

    /**
     * Allow only local avatar paths (upload resize cache or module default).
     *
     * @param mixed $src
     * @return string
     */
    protected function _sanitizeAvatarSrc($src) {
        $src = $this->_sanitizeLocalSrc($src);
        if ($src === "") {
            return self::DEFAULT_AVATAR;
        }
        if ($src === self::DEFAULT_AVATAR || strpos($src, "/upload/") === 0) {
            return $src;
        }
        return self::DEFAULT_AVATAR;
    }

    /**
     * Allow only local /upload/ paths for gallery images.
     *
     * @param mixed $src
     * @return string
     */
    protected function _sanitizeUploadSrc($src) {
        $src = $this->_sanitizeLocalSrc($src);
        if ($src !== "" && strpos($src, "/upload/") === 0) {
            return $src;
        }
        return "";
    }

    /**
     * Reject absolute/protocol-relative URLs and path traversal.
     *
     * @param mixed $src
     * @return string
     */
    protected function _sanitizeLocalSrc($src) {
        if (!is_string($src)) {
            return "";
        }
        $src = trim($src);
        if ($src === "" || strpos($src, "..") !== false) {
            return "";
        }
        if (preg_match('#^(?:[a-z][a-z0-9+.-]*:)?//#i', $src)) {
            return "";
        }
        if ($src[0] !== "/") {
            return "";
        }
        return $src;
    }

}
