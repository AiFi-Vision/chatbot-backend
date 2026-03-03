<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\LLM;

class LLMsController extends Controller
{
    public function __construct()
    {
        parent::__construct(
            model: LLM::class
        );
    }
}
