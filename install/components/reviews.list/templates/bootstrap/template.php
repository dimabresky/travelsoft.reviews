<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
    die();

$this->setFrameMode(true);

if (!$arResult["ITEMS"]) {
    return;
}

$defaultAvatar = "/local/modules/travelsoft.reviews/img/no_user_photo.png";
?>
<div id="reviews-list">
    <?php
    if (defined("TRAVELSOFT_REVIEWS_AJAX_CALL") && TRAVELSOFT_REVIEWS_AJAX_CALL === TRUE) {
        $APPLICATION->RestartBuffer();
    }
    foreach ($arResult["ITEMS"] as $arItem):
        $h = md5("ts_" . $arItem["ID"]);
        $authorName = trim((string) ($arItem["USER"]["NAME"] ?: $arItem["USER_NAME"]));
        if ($authorName === "") {
            $authorName = "Пользователь";
        }
        $avatarSrc = (string) $arItem["USER"]["AVATAR"];
        if (
            $avatarSrc === ""
            || strpos($avatarSrc, "..") !== false
            || preg_match('#^(?:[a-z][a-z0-9+.-]*:)?//#i', $avatarSrc)
            || (
                $avatarSrc !== $defaultAvatar
                && strpos($avatarSrc, "/upload/") !== 0
            )
        ) {
            $avatarSrc = $defaultAvatar;
        }
        $reviewText = isset($arItem["~REVIEW_TEXT"]) ? $arItem["~REVIEW_TEXT"] : $arItem["REVIEW_TEXT"];
        ?>
        <div class="panel panel-default">
            <div class="row" itemprop="review" itemscope itemtype="http://schema.org/Review">
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3 text-center">
                    <div class="avatar"><img src="<?= htmlspecialcharsbx($avatarSrc) ?>" alt="<?= htmlspecialcharsbx($authorName) ?>"></div>
                    <div itemprop="author" itemscope itemtype="http://schema.org/Person" class="email">
                        <span itemprop="name"><?= htmlspecialcharsbx($authorName) ?></span>
                    </div>
                    <div itemprop="datePublished" class="date-create"><?= htmlspecialcharsbx($arItem["DATE_CREATE"]) ?></div>
                </div>
                <div class="col-lg-9 col-md-9 col-sm-9 col-xs-9">

                    <div class="user-toolbar">
                        <span class="hidden" itemprop="reviewRating"><?= (int) $arItem["RATING"] ?></span>
                        <span id="review-rating-<?= htmlspecialcharsbx($h) ?>" data-stars="<?= (int) $arItem["RATING"] ?>" class="review-rating"><?= (int) $arItem["RATING"] ?></span>
                        <?php if (!empty($arItem["PICTURES"])) : ?>

                            <a data-fancybox="gallery-<?= htmlspecialcharsbx($h) ?>" id="gallery-<?= htmlspecialcharsbx(md5("ts_" . time() . $arItem["PICTURES"][0]["ID"])) ?>" class="review-gallery" href="<?= htmlspecialcharsbx($arItem["PICTURES"][0]["SRC"]) ?>">Галерея</a>
                            <span class="hidden">
                                <?php if ($arItem["PICTURES"][1]): ?>
                                    <?php for ($i = 1; $i < count($arItem["PICTURES"]); $i++): ?>
                                        <a data-fancybox="gallery-<?= htmlspecialcharsbx($h) ?>" id="gallery-<?= htmlspecialcharsbx(md5("ts_" . time() . $arItem["PICTURES"][$i]["ID"])) ?>" class="review-gallery" href="<?= htmlspecialcharsbx($arItem["PICTURES"][$i]["SRC"]) ?>"></a>
                                    <?php endfor ?>
                                <?php endif ?>
                            </span>

                        <?php endif ?>
                    </div>
                    <div itemprop="reviewBody" id="review-text-<?= htmlspecialcharsbx($h) ?>" class="review-text"><?= htmlspecialcharsbx($reviewText) ?></div>
                </div>
            </div>
        </div>
        <?php
    endforeach;
    if (defined("TRAVELSOFT_REVIEWS_AJAX_CALL") && TRAVELSOFT_REVIEWS_AJAX_CALL === TRUE) {
        die;
    }
    ?>

</div>
<?php
if (
        isset($arResult["dbList"]->NavPageCount) &&
        isset($arResult["dbList"]->NavPageNomer) &&
        $arResult["dbList"]->NavPageNomer < $arResult["dbList"]->NavPageCount
):
    ?>
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-center">
            <button class="btn btn-success" id="show-more-reviews">+ Еще</button>
        </div>
    </div>
<?php endif ?>

<?php $this->addExternalJs($templateFolder . "/_script.min.js", true) ?>
<script>
    window.reviewsListJsParameters = {
        total_stars_count: <?= (int) Bitrix\Main\Config\Option::get("travelsoft.reviews", "MAX_RATING_VALUE") ?>,
        pageCount: "<?= (int) $arResult["dbList"]->NavPageCount ?>",
        page: "<?= (int) $arResult["dbList"]->NavPageNomer ?>",
        messages: {
            showMore: "<?= CUtil::JSEscape(GetMessage("SHOW_MORE"))?>",
            less: "<?= CUtil::JSEscape(GetMessage("LESS"))?>"
        }
    };
</script>
