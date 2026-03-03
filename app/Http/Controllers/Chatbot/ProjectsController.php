<?php

namespace App\Http\Controllers\Chatbot;

use App\Helpers\Utils;
use App\Models\Project;
use App\Models\Style;
use HelgeSverre\Chromadb\Facades\Chromadb;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use OpenAI\Laravel\Facades\OpenAI;

class ProjectsController extends BaseController
{
    public function getStyleByAPIKey(Request $request)
    {
        $project = $request->all()['project'];

        $style = $project->style ? $project->style->toArray() : [];

        $avFields = Style::getAvailableFields('chatbot', null, 'r');
        $style = Utils::onlyKeysInArray($style, $avFields);

        return Utils::responseJsonData($style);
    }
}
