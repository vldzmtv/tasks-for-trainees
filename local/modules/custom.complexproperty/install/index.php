<?php

use Bitrix\Main\EventManager;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;

Loc::loadMessages(__FILE__);

class custom_complexproperty extends CModule
{
    public $MODULE_ID = "custom.complexproperty";
    public $MODULE_VERSION;
    public $MODULE_VERSION_DATE;
    public $MODULE_NAME = "Комплексное свойство";
    public $MODULE_DESCRIPTION = "Комплексное свойство инфоблока с HTML-редактором";
    public $PARTNER_NAME = "Custom";
    public $PARTNER_URI = "";

    public function __construct()
    {
        $arModuleVersion = [];
        include __DIR__ . "/version.php";

        $this->MODULE_VERSION = $arModuleVersion["VERSION"];
        $this->MODULE_VERSION_DATE = $arModuleVersion["VERSION_DATE"];
    }

    public function DoInstall()
    {
        $this->InstallEvents();
        ModuleManager::registerModule($this->MODULE_ID);
    }

    public function DoUninstall()
    {
        $this->UnInstallEvents();
        ModuleManager::unRegisterModule($this->MODULE_ID);
    }

    public function InstallEvents()
    {
        EventManager::getInstance()->registerEventHandler(
            "iblock",
            "OnIBlockPropertyBuildList",
            $this->MODULE_ID,
            "CIBlockPropertyComplex",
            "GetUserTypeDescription"
        );

        return true;
    }

    public function UnInstallEvents()
    {
        EventManager::getInstance()->unRegisterEventHandler(
            "iblock",
            "OnIBlockPropertyBuildList",
            $this->MODULE_ID,
            "CIBlockPropertyComplex",
            "GetUserTypeDescription"
        );

        return true;
    }
}
