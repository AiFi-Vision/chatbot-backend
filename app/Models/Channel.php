<?php

namespace App\Models;

use App\Helpers\Utils;
use Illuminate\Database\Eloquent\Model;

class Channel extends Model
{
    protected $table = 'channels';

    protected $fillable = ['project_id'];

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public static function getAvailableFields($client, $role, $op)
    {
        $mapRolesToFields = [
            'web' => [
                'project_id' => [
                    'r' => ['user'],
                ],
                'session_id' => [
                    'r' => ['user'],
                ],
                'created_at' => [
                    'r' => ['user'],
                ],
            ]
        ];
        return Utils::getAvailableFields($mapRolesToFields, $client, $role, $op);
    }
}
