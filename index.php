<?
    require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
?>

<?php
global $APPLICATION;

$APPLICATION->IncludeComponent("firm:cars.manage", "", Array(
),
    false
);
?>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>