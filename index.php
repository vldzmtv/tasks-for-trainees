<?php

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");

$APPLICATION->SetTitle("Главная");

$GLOBALS["arrNewsFilter"] = [
    "ACTIVE" => "Y",
];

$APPLICATION->IncludeComponent(
	"custom:iblock.list", 
	".default", 
	[
		"IBLOCK_TYPE" => "test",
        "IBLOCK_ID" => "",
        "NEWS_COUNT" => "20",
        "FILTER_NAME" => "arrNewsFilter",
		"SORT_BY1" => "ID",
		"SORT_ORDER1" => "ASC",
		"CACHE_TIME" => "0",
		"COMPONENT_TEMPLATE" => ".default",
		"CACHE_TYPE" => "A"
	],
	false
);

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php");
