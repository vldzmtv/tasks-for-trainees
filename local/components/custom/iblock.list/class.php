<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

class CustomIblockListComponent extends CBitrixComponent
{
    private array $filter = [];

    /**
     * Проверка и подготовка параметров компонента
     */
    private function prepareParameters(): bool
    {
        $this->arParams["IBLOCK_TYPE"] = trim(
            (string)($this->arParams["IBLOCK_TYPE"] ?? "")
        );

        $this->arParams["IBLOCK_ID"] = trim(
            (string)($this->arParams["IBLOCK_ID"] ?? "")
        );

        $this->arParams["NEWS_COUNT"] = (int)($this->arParams["NEWS_COUNT"] ?? 20);

        if ($this->arParams["IBLOCK_TYPE"] === "") {
            ShowError("Не указан тип инфоблока.");
            return false;
        }

        if ($this->arParams["IBLOCK_ID"] !== ""
            && !ctype_digit($this->arParams["IBLOCK_ID"])) {
            ShowError("ID инфоблока должен быть положительным числом.");
            return false;
        }

        if ($this->arParams["NEWS_COUNT"] <= 0) {
            ShowError("Количество элементов должно быть больше нуля.");
            return false;
        }

        return true;
    }

    /**
     * Проверка существования типа инфоблока
     */
    private function checkIblockType(): bool
    {
        $result = CIBlockType::GetByID($this->arParams["IBLOCK_TYPE"]);

        if (!$result->Fetch()) {
            ShowError("Указанный тип инфоблока не существует.");
            return false;
        }

        return true;
    }

    /**
     * Проверка ID инфоблока и его принадлежности к указанному типу
     */
    private function checkIblock(): bool
    {
        if ($this->arParams["IBLOCK_ID"] === "") {
            return true;
        }

        $result = CIBlock::GetList(
            [],
            [
                "ID" => (int)$this->arParams["IBLOCK_ID"],
                "TYPE" => $this->arParams["IBLOCK_TYPE"],
            ]
        );

        if (!$result->Fetch()) {
            ShowError("Инфоблок не найден или не принадлежит указанному типу.");
            return false;
        }

        return true;
    }

    /**
     * Подготовка дополнительного фильтра
     */
    private function prepareFilter(): bool
    {
        $filterName = trim((string)($this->arParams["FILTER_NAME"] ?? ""));

        if ($filterName === "") {
            $this->filter = [];
            return true;
        }

        if (!preg_match("/^[a-zA-Z_][a-zA-Z0-9_]*$/", $filterName)) {
            ShowError("Некорректное имя глобального фильтра.");
            return false;
        }

        global ${$filterName};

        if (!isset(${$filterName})) {
            $this->filter = [];
            return true;
        }

        if (!is_array(${$filterName})) {
            ShowError("Глобальный фильтр должен быть массивом.");
            return false;
        }

        $this->filter = ${$filterName};

        return true;
    }

    /**
     * Получение элементов инфоблоков
     */
    private function getItems(): array
    {
        $iblockResult = CIBlock::GetList(
            ["ID" => "ASC"],
            [
                "TYPE" => $this->arParams["IBLOCK_TYPE"],
                "CHECK_PERMISSIONS" => "N",
            ]
        );

        $iblockIds = [];

        while ($iblock = $iblockResult->Fetch()) {
            $iblockIds[] = (int)$iblock["ID"];
        }

        if ($this->arParams["IBLOCK_ID"] !== "") {
            $iblockIds = [(int)$this->arParams["IBLOCK_ID"]];
        }

        if (empty($iblockIds)) {
            return [];
        }

        $filter = $this->filter;
        $filter["IBLOCK_ID"] = $iblockIds;

        $sortBy = $this->arParams["SORT_BY1"] ?? "SORT";
        $sortOrder = $this->arParams["SORT_ORDER1"] ?? "ASC";

        $allowedSortFields = [
            "ID",
            "NAME",
            "SORT",
            "ACTIVE_FROM",
            "DATE_CREATE",
        ];

        if (!in_array($sortBy, $allowedSortFields, true)) {
            $sortBy = "SORT";
        }

        if (!in_array($sortOrder, ["ASC", "DESC"], true)) {
            $sortOrder = "ASC";
        }

        $result = CIBlockElement::GetList(
            [
                $sortBy => $sortOrder,
            ],
            $filter,
            false,
            [
                "nTopCount" => $this->arParams["NEWS_COUNT"],
            ],
            [
                "*",
                "IBLOCK_ID",
            ]
        );

        $items = [];

        while ($element = $result->GetNextElement()) {
            $fields = $element->GetFields();
            $fields["PROPERTIES"] = $element->GetProperties();

            $iblockId = (int)$fields["IBLOCK_ID"];
            $items[$iblockId][] = $fields;
        }
        return $items;
    }
    

    /**
     * Главный метод выполнения компонента
     */
    public function executeComponent()
    {
        if (!CModule::IncludeModule("iblock")) {
            ShowError("Модуль Информационные блоки не установлен.");
            return;
        }

        if (!$this->prepareParameters()) {
            return;
        }

        if (!$this->checkIblockType()) {
            return;
        }

        if (!$this->checkIblock()) {
            return;
        }

        if (!$this->prepareFilter()) {
            return;
        }

        if (!$this->StartResultCache(false, [
            $this->arParams,
            $this->filter,
        ])) {
            return;
        }

        $this->arResult = [
            "ITEMS" => $this->getItems(),
        ];

        $this->IncludeComponentTemplate();
    }
}
