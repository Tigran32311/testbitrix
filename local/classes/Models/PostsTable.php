<?php
namespace Firm\Models;
use Bitrix\Main\Entity;
use Bitrix\Main\ORM\Fields\Relations\ManyToMany;
use Bitrix\Main\ORM\Fields\Relations\OneToMany;

class PostsTable extends Entity\DataManager
{
    public static function getTableName()
    {
        return 'posts';
    }

    public static function getUfId()
    {
        return 'Posts';
    }

    public static function onBeforeAdd(Entity\Event $event)
    {
    }

    public static function getMap()
    {
        return array(
            new Entity\IntegerField('ID', array(
                'primary' => true,
                'autocomplete' => true
            )),
            new Entity\StringField('UF_NAME', array()),
            new Entity\StringField('UF_CODE', array()),
            new OneToMany('CATEGORIES', PostsCategoryTable::class,'POST'),
        );
    }
}