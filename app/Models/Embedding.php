<?php

namespace App\Models;

use App\Helpers\Utils;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Embedding extends Model
{
    protected $fillable = ['platform', 'name'];

    public function project()
    {
        $this->hasMany(Project::class);
    }

    public static function getAvailableFields($client, $role, $op)
    {
        $mapRolesToFields = [
            'web' => [
                'id' => [
                    'r' => ['user'],
                ],
                'platform' => [
                    'r' => ['user'],
                ],
                'name' => [
                    'r' => ['user'],
                ],
            ]
        ];
        return Utils::getAvailableFields($mapRolesToFields, $client, $role, $op);
    }
}
