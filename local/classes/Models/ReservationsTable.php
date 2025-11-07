<?php
namespace Firm\Models;
use Bitrix\Main\Entity;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\UserField\Types\EnumType;
use Bitrix\Main\UserTable;
use Webizi\Helpers\EnumHelper;

class ReservationsTable extends Entity\DataManager
{
    public static function getTableName()
    {
        return 'reservations';
    }

    public static function getUfId()
    {
        return 'Reservations';
    }
    public static function getMap()
    {
        return array(
            new Entity\IntegerField('ID', array(
                'primary' => true,
                'autocomplete' => true
            )),
            new Entity\DatetimeField('UF_START', array()),
            new Entity\DatetimeField('UF_END', array()),
            new Entity\IntegerField('UF_USER', array()),
            new Entity\IntegerField('UF_CAR', array()),
            new Entity\ReferenceField('CAR', CarsTable::class, ['this.UF_CAR' => 'ref.ID']),
            new Entity\ReferenceField('USER', UserTable::class, ['this.UF_USER' => 'ref.ID']),
        );
    }
}