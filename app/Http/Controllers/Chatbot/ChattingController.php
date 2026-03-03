<?php

namespace App\Http\Controllers\Chatbot;

use App\Facades\HuggingFace;
use App\Helpers\Utils;
use App\Models\History;
use HelgeSverre\Chromadb\Facades\Chromadb;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Validator;
use OpenAI\Laravel\Facades\OpenAI;

class ChattingController extends BaseController
{
    public function response(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required|string',
            'lang' => 'regex:/^[a-z]{2}$/',
        ], [
            'message.required' => trans('empty_chatting_message'),
            'message.string' => trans('invalid_chatting_message'),
            'lang.regex' => trans('invalid_chatting_lang'),
        ]);
        if ($validator->fails()) {
            return Utils::responseJsonError($validator->errors()->first());
        }

        $project = $request->all()['project'];
        $platform = $project['embedding']['platform'];
        $model = $project['embedding']['name'];
        $message = $request->all()['message'];
        $lang = $request->all()['lang'] ?? null;

        $ip = $request->ip();
        $xml = simplexml_load_file("https://ad.adschemist.com/capability?ip=" . $ip);
        $country = strtolower((string)$xml->COUNTRY);
        $country = strlen($country) === 2 ? $country : null;

        $log = [
            'project_id' => $project['id'],
            'session_id' => $request->session()->getId(),
            'message' => $message,
            'ip' => $ip,
            'country' => $country,
        ];

        try {

            if ($platform === 'openai') {
                $vector = OpenAI::embeddings()->create([
                    'model' => $model,
                    'input' => $message,
                ])['data'][0]['embedding'];

            } else if ($platform === 'huggingface') {
                $vector = HuggingFace::embedding(
                    model: $model,
                    inputs: [$message]
                )[0];

            } else {
                throw new \Exception('Incorrect platform of embedding model');
            }

            $results = Chromadb::items()
                ->query(
                    collectionId: $project['chromadb_collection_id'],
                    queryEmbeddings: [$vector],
                    include: ['documents', 'metadatas', 'distances'],
                    nResults: 20
                )
                ->json();

            $documents = $results['documents'][0];
            $distances = $results['distances'][0];

            $nResults = count($documents);

            $log['distance_min'] = $distances[0];
            $log['distance_max'] = $distances[$nResults - 1];
            $log['distance_limit'] = $project['distance'];

            for ($i = 0; $i < $nResults; $i++) {
                if (($distances[$i] ?? null) <= $project['distance']) {
                    continue;
                }
                array_splice($distances, $i, 1);
                array_splice($documents, $i, 1);
                $i--;
            }

            if (empty($documents)) {
                $error = trans(key: 'not_found_response', locale: $lang ?? 'en');
                $log['response'] = $error;
                $log['status'] = 'unresponded';
                History::create($log);
                return Utils::responseJsonError($error);
            }

            $template = "
        Use the following pieces of context to response the users question.
        If you don't know the response, just say that you don't know, don't try to make up an response.
        ----------------
        {context}
        ";
            $prompt = str_replace("{context}", implode('\\n', $documents), $template);
            $stream = OpenAI::chat()->createStreamed([
                'model' => $project['llm']['name'],
                'temperature' => 0.8,
                'messages' => [
                    ['role' => 'system', 'content' => $prompt],
                    ['role' => 'user', 'content' => $message],
                ],
            ]);
            $response = "";
            foreach ($stream as $responses) {
                $response .= $responses->choices[0]->delta->content;
                if (connection_aborted()) {
                    break;
                }
            }

            $log['response'] = $response;
            $log['status'] = 'succeed';
            History::create($log);

            return Utils::responseJsonData($response);

        } catch (\Exception $e) {
            $error = trans('internal_error');
            $log['response'] = $error;
            $log['status'] = 'failed';
            History::create($log);
            return Utils::responseJsonError($error);
        }
    }
}
