<?php

namespace App\Models;

use App\Helpers\Utils;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use SoftDeletes;

    protected $fillable = ['project_id', 'filename', 'storage_path', 'fileid', 'chunks'];

    public function project()
    {
        return $this->belongsTo(Project::class);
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
                'project_id' => [
                    'c' => ['user'],
                    'r' => ['user'],
                    'u' => [],
                ],
                'document' => [ // virtual field
                    'c' => ['user'],
                    'r' => [],
                    'u' => [],
                ],
                'filename' => [
                    'c' => [],
                    'r' => ['user'],
                    'u' => [],
                ],
                'storage_path' => [
                    'c' => [],
                    'r' => [],
                    'u' => [],
                ],
                'fileid' => [
                    'c' => [],
                    'r' => [],
                    'u' => [],
                ],
                'chunks' => [
                    'c' => [],
                    'r' => [],
                    'u' => [],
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
