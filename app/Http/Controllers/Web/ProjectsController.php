<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\History;
use App\Models\Project;
use App\Models\Style;
use HelgeSverre\Chromadb\Facades\Chromadb;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Validators\Model\Project as ProjectValidator;
use Illuminate\Support\Str;

class ProjectsController extends Controller
{
    public function __construct()
    {
        parent::__construct(
            model: Project::class,
            validator: ProjectValidator::class,
        );
    }

    protected function beforeCreate(&$data)
    {
        $user = Auth::user();

        if ($user['role'] === 'user') {
            $data['user_id'] = $user['id'];
        }

        do {
            $apiKey = Str::random(32);
            $projectWithSameApiKey = Project::where('api_key', $apiKey)->get();
            if ($projectWithSameApiKey->isEmpty()) {
                break;
            }
        } while (1);
        $data['api_key'] = $apiKey;

        $responseBody = Chromadb::collections()->create(name: $data['name'])->body();
        $collectionInfo = json_decode($responseBody);
        $data['chromadb_collection_id'] = $collectionInfo->id;

        return null;
    }

    protected function beforeDelete($id)
    {
        $user = Auth::user();

        $project = Project::find($id);

        if ($user['role'] === 'user') {
            if ($project['user_id'] !== $user['id']) {
                return trans('access_denied');
            }
        }

        Document::where(['project_id' => $project['id']])->delete();
        Style::where(['project_id' => $project['id']])->delete();
        History::where(['project_id' => $project['id']])->delete();

        Chromadb::collections()->delete(
            collectionName: $project['name']
        );

        return null;
    }

    protected function beforeGet(Request $request): array
    {
        $user = Auth::user();

        $conditions = [];

        if ($user['role'] === 'user') {
            $conditions[] = ['user_id', $user['id']];
        }

        return $conditions;
    }

    public function getStyleById(Request $request, $id)
    {
        return $this->getOthersById($id, Style::class, 'project_id');
    }
}
