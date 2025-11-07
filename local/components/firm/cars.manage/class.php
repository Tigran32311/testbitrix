<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
    die();
use Bitrix\Main\Application;
use Firm\Models;
use Firm\Models\ReservationsTable;

class CarsManage extends CBitrixComponent
{
    private bool $isValidParams = true;
    public function executeComponent()
    {
        $user = new \Firm\User();
        $data = $this->getParams();
        $this->arResult['DATA'] = [];
        if (!$this->isValidParams) {
            $this->arResult['ERROR'] = "Проверьте указанные данные";
        } else {
            $cars = Models\CarsTable::getList([
                'select'=>[
                    '*',
                    'CATEGORY.ID',
                    'CATEGORY.UF_NAME',
                    'DRIVER.NAME',
                    'DRIVER.LAST_NAME',
                    'DRIVER.SECOND_NAME',
                    'RESERVES.UF_START',
                    'RESERVES.UF_END'
                ],
                'filter'=>[
                    'CATEGORY.POSTS.UF_POST'=>$user->getPost()['ID'],
                ]
            ])->fetchCollection();
            if (!empty($cars)) {
                # получение бронирований машин в выбранный промежуток
                $reserves = ReservationsTable::getList([
                    'select'=>[
                        '*','CAR.ID'
                    ],
                    'filter'=>[
                        'LOGIC'=>'AND',
                        [
                            'CAR.ID' => $cars->getIdList(),
                        ],
                        [
                            'LOGIC'=>'OR',
                            [
                                '<=UF_START' => $data['END'],
                                '>=UF_END'   => $data['START'],
                            ],
                            [
                                '>=UF_START' => $data['START'],
                                '<=UF_START' => $data['END'],
                            ],
                            [
                                '>=UF_END'   => $data['START'],
                                '<=UF_END'   => $data['END'],
                            ],
                        ]
                    ]
                ])->fetchCollection();
                $reserveCars = [];
                if (!empty($reserves)) {
                    foreach ($reserves as $reserve) {
                        $reserveCars[] = $reserve->getCar()?->getId();
                    }
                }

                foreach ($cars as $car) {
                    if (!in_array($car->getId(),$reserveCars)) {
                        $this->arResult['DATA'][] = [
                            'ID' => $car->getId(),
                            'UF_NUMBER' => $car->get('UF_NUMBER'),
                            'UF_MODEL' => $car->get('UF_MODEL'),
                            'UF_BRAND' => $car->get('UF_BRAND'),
                            'CATEGORY_NAME' => $car->getCategory()?->get('UF_NAME'),
                            'DRIVER_NAME' => $car->getDriver()?->get('NAME'),
                            'DRIVER_LAST_NAME' => $car->getDriver()?->get('LAST_NAME'),
                            'DRIVER_SECOND_NAME' => $car->getDriver()?->get('SECOND_NAME'),
                        ];
                    }
                }
            }
        }

        print '<pre>';
        print_r($this->arResult);
        print '</pre>';
        $this->includeComponentTemplate();
    }

    private function getParams(): array
    {
        $context = Application::getInstance()->getContext();
        $request = $context->getRequest();
        if (!$this->isValidTimeString($request->get('start')) || !$this->isValidTimeString($request->get('end'))) {
            $this->isValidParams = false;
        }
        $params = [
            'START'=>new \Bitrix\Main\Type\DateTime(date('d.m.Y H:i:s',strtotime($request->get('start')))),
            'END'=>new \Bitrix\Main\Type\DateTime(date('d.m.Y H:i:s',strtotime($request->get('end')))),
        ];
        return $params;
    }

    function isValidTimeString($timeString) {
        try {
            $date = new DateTime($timeString);
            $errors = DateTime::getLastErrors();
            return $errors['warning_count'] === 0 && $errors['error_count'] === 0;
        } catch (Exception $e) {
            return false;
        }
    }
}
