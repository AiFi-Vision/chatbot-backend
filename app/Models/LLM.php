<?php

namespace App\Models;

use App\Helpers\Utils;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LLM extends Model
{
    protected $table = 'llms';

    protected $fillable = ['name'];

    public function project()
    {
        $this->hasMany(Project::class);
    }

    public static function getAvailableFields($client, $role, $op)
    {
        $mapRolesToFields = [
            'web' => [
                'id' => [
                    'c' => [],
                    'r' => ['user'],
                    'u' => [],
                ],
                'name' => [
                    'c' => [],
                    'r' => ['user'],
                    'u' => [],
                ],
            ]
        ];
        return Utils::getAvailableFields($mapRolesToFields, $client, $role, $op);
    }
}
