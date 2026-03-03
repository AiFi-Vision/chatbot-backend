<?php

namespace App\Models;

use App\Helpers\Utils;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class History extends Model
{
    use SoftDeletes;

    protected $table = 'history';

    protected $fillable = ['project_id', 'session_id', 'message', 'response', 'ip', 'country', 'status', 'distance_min', 'distance_max', 'distance_limit'];

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public static function getAvailableFields($client, $role, $op)
    {
        $mapRolesToFields = [
            'web' => [
                'id' => [
                    'r' => ['user'],
                ],
                'project_id' => [
                    'r' => ['user'],
                ],
                'session_id' => [
                    'r' => ['user'],
                ],
                'message' => [
                    'r' => ['user'],
                ],
                'response' => [
                    'r' => ['user'],
                ],
                'ip' => [
                    'r' => ['user'],
                ],
                'country' => [
                    'r' => ['user'],
                ],
                'status' => [
                    'r' => ['user'],
                ],
                'distance_min' => [
                    'r' => ['user'],
                ],
                'distance_max' => [
                    'r' => ['user'],
                ],
                'distance_limit' => [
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
