<?php

namespace App\Models;

use App\Helpers\Utils;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use SoftDeletes;

    protected $fillable = ['user_id', 'name', 'api_key', 'llm_id', 'embedding_id', 'distance', 'chromadb_collection_id'];

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function llm()
    {
        return $this->belongsTo(LLM::class);
    }

    public function embedding()
    {
        return $this->belongsTo(Embedding::class);
    }

    public function style()
    {
        return $this->hasOne(Style::class);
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
                'user_id' => [
                    'c' => [],
                    'r' => [],
                    'u' => [],
                ],
                'name' => [
                    'c' => ['user'],
                    'r' => ['user'],
                    'u' => ['user'],
                ],
                'api_key' => [
                    'c' => [],
                    'r' => ['user'],
                    'u' => [],
                ],
                'llm_id' => [
                    'c' => ['user'],
                    'r' => ['user'],
                    'u' => ['user'],
                ],
                'embedding_id' => [
                    'c' => ['user'],
                    'r' => ['user'],
                    'u' => [],
                ],
                'distance' => [
                    'c' => ['user'],
                    'r' => ['user'],
                    'u' => ['user'],
                ],
                'chromadb_collection_id' => [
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
