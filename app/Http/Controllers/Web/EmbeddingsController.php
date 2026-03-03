<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Embedding;

class EmbeddingsController extends Controller
{
    public function __construct()
    {
        parent::__construct(
            model: Embedding::class
        );
    }
}
