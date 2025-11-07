<?php
namespace Firm\Models;
use Bitrix\Main\Entity;
use Bitrix\Main\ORM\Fields\Relations\OneToMany;
use Bitrix\Main\UserTable;

class CarsTable extends Entity\DataManager
{
    public static function getTableName()
    {
        return 'cars';
    }

    public static function getUfId()
    {
        return 'Cars';
    }
    public static function getMap()
    {
        return array(
            new Entity\IntegerField('ID', array(
                'primary' => true,
                'autocomplete' => true
            )),
            new Entity\StringField('UF_NUMBER', array()),
            new Entity\StringField('UF_MODEL', array()),
            new Entity\StringField('UF_BRAND', array()),
            new Entity\IntegerField('UF_DRIVER', array()),
            new Entity\IntegerField('UF_CATEGORY', array()),
            new Entity\ReferenceField('CATEGORY', CarsCategoryTable::class, ['this.UF_CATEGORY' => 'ref.ID']),
            new Entity\ReferenceField('DRIVER', UserTable::class, ['this.UF_DRIVER' => 'ref.ID']),
            new OneToMany('RESERVES', ReservationsTable::class,'CAR'),
        );
    }
}