<?php

/**
 * Компонет списка отзывов
 * 
 * @author dimabresky
 * @copyright (c) 2017, travelsoft
 */
class TravelsoftReviewsList extends CBitrixComponent {

    public function executeComponent() {

        global $APPLICATION, $USER;
        
        $this->_savaParametersInSession();
        
        try {
  
            if ($this->arParams["LINK_ELEMENT_ID"] <= 0) {
                throw new Exception("Не указан id привязки элемента");
            }
            
            $this->_savaParametersInSession();
            
            \Bitrix\Main\Loader::includeModule("travelsoft.reviews");
            
            $element_id = intVal($this->arParams["LINK_ELEMENT_ID"]);
            
            $page = 1;
            if (isset($_REQUEST["PAGEN_1"])) {
                $requestedPage = intVal($_REQUEST["PAGEN_1"]);
                if ($requestedPage > 1) {
                    $page = $requestedPage;
                }
            }
            // Guard against abusive page numbers in public load-more requests.
            if ($page > 10000) {
                $page = 10000;
            }
            
            $pageSize = intVal($this->arParams["PAGE_SIZE"]);
            if ($pageSize <= 0) {
                $pageSize = 10;
            }
            if ($pageSize > 100) {
                $pageSize = 100;
            }
            
            // v2: invalidate caches that previously stored author EMAIL
            $cacheId = "travelsoft_reviews_v2_" . $element_id . $pageSize . $page;
            
            $cache = new \travelsoft\reviews\Cache($cacheId);
            
            if (empty($this->arResult = $cache->get())) {
                
                $this->arResult = $cache->caching(function () use ($element_id, $pageSize, $page, $cache) {
                    
                    $reviews = new travelsoft\reviews\Reviews;
                    
                    if(defined('BX_COMP_MANAGED_CACHE')) {
                        global $CACHE_MANAGER;
                        $CACHE_MANAGER->StartTagCache($cache->getCacheDir());
                        $CACHE_MANAGER->RegisterTag("iblock_id_" . \Bitrix\Main\Config\Option::get("travelsoft.reviews", "REVIEWS_IBLOCK_ID"));
                        $CACHE_MANAGER->EndTagCache();
                    }
                    
                    return $reviews->elementId($element_id)->pageSize($pageSize)
                            ->page($page)->get();
                    
                });
                
            }
            
            $this->IncludeComponentTemplate();
        } catch (Exception $ex) {
            ShowError($ex->getMessage());
        }
    }
    
    /**
     * Persist only the params needed by the public load-more AJAX endpoint.
     *
     * @return void
     */
    protected function _savaParametersInSession () {
        unset($_SESSION["__rwcp"]);
        $allowed = array("LINK_ELEMENT_ID", "PAGE_SIZE");
        foreach ($allowed as $key) {
            if (isset($this->arParams[$key])) {
                $_SESSION["__rwcp"][$key] = $this->arParams[$key];
            }
        }
    }

}
