<?php

namespace App\Http\Middleware;

use App\Models\Project;
use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;
use App\Helpers\Utils;

class ChatbotAuthenticate
{
    public function handle(Request $request, Closure $next): Response
    {
        $body = $request->all();

        $validator = Validator::make($body, [
            'apikey' => 'required',
        ], [
            'apikey.required' => trans('empty_project_api_key'),
        ]);
        if ($validator->fails()) {
            return Utils::responseJsonError($validator->errors()->first());
        }

        $project = Project::with('style')->where(['api_key' => $body['apikey']])->first();
        if (!$project) {
            return Utils::responseJsonError(trans('invalid_project_api_key'));
        }

        $request->merge([
           'project' => $project
        ]);

        return $next($request);
    }
}
