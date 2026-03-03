<?php

namespace App\Models;

use App\Helpers\Utils;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use SoftDeletes;

    protected $fillable = ['username', 'password', 'avatar', 'role'];

    public static function getAvailableFields($client, $role, $op)
    {
        $mapRolesToFields = [
            'web' => [
                'id' => [
                    'c' => [],
                    'r' => ['user'],
                    'u' => [],
                ],
                'username' => [
                    'c' => ['user'],
                    'r' => ['user'],
                    'u' => ['user'],
                ],
                'password' => [
                    'c' => ['user'],
                    'r' => [],
                    'u' => ['user'],
                ],
                'created_at' => [
                    'c' => [],
                    'r' => ['user'],
                    'u' => [],
                ],
                'updated_at' => [
                    'c' => [],
                    'r' => [],
                    'u' => [],
                ],
                'deleted_at' => [
                    'c' => [],
                    'r' => [],
                    'u' => [],
                ],
            ]
        ];
        return Utils::getAvailableFields($mapRolesToFields, $client, $role, $op);
    }
}
