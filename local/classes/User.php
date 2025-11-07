<?php

namespace Firm;

use Bitrix\Main\AccessDeniedException;
use Bitrix\Main\Entity\ReferenceField;
use Bitrix\Main\UserTable;
use Firm\Models\PostsTable;

class User
{
    protected int $userID;

    private string $group = "";
    private array $post = [];

    public function __construct()
    {
        global $USER;
        $USER->Authorize(1);
        if (!$USER->IsAuthorized()) throw new AccessDeniedException('Нет доступа');
        $this->userID = $USER->GetID();
    }

    public function getUserID(): int
    {
        return $this->userID;
    }

    public function getGroup(): string
    {
        return $this->group;
    }

    public function getPost(): array
    {
        if (empty($this->post)) {
            $post = UserTable::getList([
                'select'=>['ID','UF_POST','POST.UF_NAME','POST.UF_CODE'],
                'filter'=>['ID' => $this->userID],
                'runtime'=>[
                    'POST'=>new ReferenceField('POST',PostsTable::class,[
                        'this.UF_POST'=>'ref.ID'
                    ])
                ]
            ])->fetchObject();
            if (!empty($post)) {
                $this->post = [
                    'ID'=>$post->get('UF_POST'),
                    'NAME'=>$post->get('POST')?->get('UF_NAME'),
                    'CODE'=>$post->get('POST')?->get('UF_CODE'),
                ];
            }
        }
        return $this->post;
    }
}
