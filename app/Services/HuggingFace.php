<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class HuggingFace
{
    private string $API_URL = 'https://api-inference.huggingface.co/pipeline/feature-extraction/{model_name}';

    protected ?string $accessToken = null;

    public function __construct($accessToken)
    {
        $this->accessToken = $accessToken;
    }

    public function embedding($model, $inputs)
    {
        $url = str_replace('{model_name}', $model, $this->API_URL);
        $data = [
            'inputs' => $inputs,
            'options' => [
                'wait_for_model' => true
            ],
        ];
        $response = Http::withToken($this->accessToken)
            ->withBody(json_encode($data))
            ->post($url)
            ->json();
        return $response ?? null;
    }
}
