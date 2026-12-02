<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

if (empty($arResult["ITEMS"])) {
    echo "<p>Элементы не найдены.</p>";
    return;
}
?>

<div class="iblock-list">
    <?php foreach ($arResult["ITEMS"] as $iblockId => $items): ?>
        <section class="iblock-list__group">
            <h2>Инфоблок #<?= (int)$iblockId ?></h2>

            <ul>
                <?php foreach ($items as $item): ?>
                    <li>
                        <strong>
                            <?= htmlspecialcharsbx($item["NAME"]) ?>
                        </strong>

                        <?php if (!empty($item["PREVIEW_TEXT"])): ?>
                            <p>
                                <?= $item["PREVIEW_TEXT"] ?>
                            </p>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endforeach; ?>
</div>
