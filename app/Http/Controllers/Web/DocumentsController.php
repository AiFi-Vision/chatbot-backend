<?php

namespace App\Http\Controllers\Web;

use App\Facades\HuggingFace;
use App\Http\Controllers\Controller as Controller;
use App\Models\Document;
use App\Models\Project;
use App\Validators\Model\Document as DocumentValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\Utils;
use Illuminate\Support\Facades\Storage;
use HelgeSverre\Chromadb\Facades\Chromadb;
use OpenAI\Laravel\Facades\OpenAI;
use PhpOffice\PhpWord\IOFactory;
use Smalot\PdfParser\Parser as PdfParser;

class DocumentsController extends Controller
{
    public function __construct()
    {
        parent::__construct(
            model: Document::class,
            validator: DocumentValidator::class,
            options: [
                'files' => [
                    'document' => [
                        'extension' => ['pdf', 'doc', 'docx', 'txt']
                    ]
                ]
            ]
        );
    }

    protected function beforeCreate(&$data)
    {
        $user = Auth::user();

        $project = Project::find($data['project_id']);
        if (!$project) {
            return trans('invalid_document_project_id');
        }

        if ($user['role'] === 'user') {
            if ($project['user_id'] !== $user['id']) {
                return trans('access_denied');
            }
        }

        $data['filename'] = $data['document']['filename'];
        $data['storage_path'] = $data['document']['storage_path'];
        $data['fileid'] = pathinfo($data['document']['storage_path'], PATHINFO_FILENAME);
        unset($data['document']);

        $extension = pathinfo($data['storage_path'], PATHINFO_EXTENSION);
        $path = Storage::path($data['storage_path']);

        if ($extension === 'txt') {
            $text = file_get_contents($path);
        } else if ($extension === 'pdf') {
            $text = (new PdfParser())->parseFile($path)->getText();
        } else if ($extension === 'doc' || $extension === 'docx') {
            $text = '';
            $phpWord = IOFactory::load($path);
            foreach ($phpWord->getSections() as $section) {
                foreach ($section->getElements() as $element) {
                    if (method_exists($element, 'getText')) {
                        $elementText = $element->getText();
                        if (gettype($elementText) === 'string' && !empty($elementText)) {
                            $text .= $elementText;
                        }
                    }
                }
            }
        } else {
            return trans('invalid_document_file');
        }

        $text = preg_replace("/\n+/", " ", $text);
        $chunks = preg_split('/(?<=[.?!])\s+(?=[a-z])/i', $text);
        $data['chunks'] = count($chunks);

        $platform = $project->embedding->platform;
        $model = $project->embedding->name;

        if ($platform === 'openai') {
            $response = OpenAI::embeddings()->create([
                'model' => $project->embedding->name,
                'input' => $chunks,
            ]);

            if (count($response['data']) == 0) {
                return trans('internal_error');
            }

            $result = array_map(function ($element) {
                return $element['embedding'];
            }, $response['data']);

        } else if ($platform === 'huggingface') {
            $response = HuggingFace::embedding(
                model: $model,
                inputs: $chunks,
            );

            if (!$response) {
                return trans('internal_error');
            }

            $result = $response;

        } else {
            return trans('internal_error');
        }

        $ids = [];
        for ($i = 0; $i < count($chunks); $i++) {
            $ids[] = $data['fileid'] . '-' . ($i + 1);
        }

        $response = Chromadb::items()->add(
            collectionId: $project['chromadb_collection_id'],
            embeddings: $result,
            documents: $chunks,
            ids: $ids,
        )->body();

        if ($response !== "true") {
            return trans('internal_error');
        }

        return null;
    }

    protected function beforeDelete($id)
    {
        $user = Auth::user();

        $document = Document::with('project')->find($id);
        $project = $document->project;

        if ($user['role'] === 'user') {
            if ($project['user_id'] !== $user['id']) {
                return trans('access_denied');
            }
        }

        $ids = [];
        for ($i = 0; $i < $document['chunks']; $i++) {
            $ids[] = $document['fileid'] . '-' . ($i + 1);
        }

        Chromadb::items()->delete(
            collectionId: $project['chromadb_collection_id'],
            ids: $ids,
        );

        return null;
    }

    protected function beforeGet(Request $request): array
    {
        $user = Auth::user();

        $conditions = [];

        if ($user['role'] === 'user') {
            $projects = Project::where('user_id', $user->id)->pluck('id')->toArray();
            $conditions[] = ['project_id', $projects];
        }

        return $conditions;
    }

    public function download(Request $request, $id)
    {
        $user = Auth::user();

        $document = Document::find($id);
        if (!$document) {
            return Utils::responseJsonError(trans('invalid_document_id'));
        }

        $project = Project::find($document['project_id']);
        if ($user['role'] === 'user') {
            if ($project['user_id'] !== $user['id']) {
                return Utils::responseJsonError(trans('access_denied'));
            }
        }

        $path = Storage::path($document['storage_path']);
        if (file_exists($path)) {
            return response()->download($path, $document['filename']);
        } else {
            return Utils::responseJsonError(trans('internal_error'));
        }
    }
}
