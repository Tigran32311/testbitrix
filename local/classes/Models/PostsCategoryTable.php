<?php
namespace Firm\Models;
use Bitrix\Main\Entity;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\UserTable;

class PostsCategoryTable extends Entity\DataManager
{
    public static function getTableName()
    {
        return 'posts_category';
    }

    public static function getUfId()
    {
        return 'PostsCategory';
    }
    public static function getMap()
    {
        return array(
            new Entity\IntegerField('ID', array(
                'primary' => true,
                'autocomplete' => true
            )),
            new Entity\IntegerField('UF_POST', array()),
            new Entity\IntegerField('UF_CATEGORY', array()),
            new Entity\ReferenceField('CATEGORY', CarsCategoryTable::class, ['this.UF_CATEGORY' => 'ref.ID']),
            new Entity\ReferenceField('POST', PostsTable::class, ['this.UF_POST' => 'ref.ID']),
        );
    }
}