<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use App\Helpers\Utils;

class WebAuthenticate
{
    protected $roles = ['user'];

    protected $mapRolesToUrls = [
        'GET-/user/projects' => ['user'],
        'GET-/user/documents' => ['user'],
        'GET-/user/test' => ['user'],
        'GET-/user/history' => ['user'],
        'GET-/user/stats' => ['user'],
        'GET-/user/deployment' => ['user'],
        'POST-/web/auth/signout' => ['user'],
        'GET-/web/projects' => ['user'],
        'GET-/web/projects/{id}' => ['user'],
        'POST-/web/projects' => ['user'],
        'DELETE-/web/projects' => ['user'],
        'GET-/web/projects/{id}/style' => ['user'],
        'GET-/web/documents' => ['user'],
        'POST-/web/documents' => ['user'],
        'DELETE-/web/documents' => ['user'],
        'GET-/web/documents/{id}/download' => ['user'],
        'GET-/web/llms' => ['user'],
        'GET-/web/embeddings' => ['user'],
        'POST-/web/styles' => ['user'],
        'GET-/web/history/statistic' => ['user'],
        'GET-/web/history/channels' => ['user'],
        'GET-/web/history/channels/{projectId}/{sessionId}' => ['user'],
        'GET-/web/history/channels/{projectId}/{sessionId}/messages' => ['user']
    ];

    public function handle(Request $request, Closure $next, string ...$params): Response
    {
        // define auth page urls
        $authPageUrls = [
            'GET-/user/auth/signin',
            'GET-/user/auth/signup',
        ];

        // get method and url of request
        $requestedMethod = $request->getMethod();
        $requestedUrl = $request->getPathInfo();
        if (key_exists(0, $params)) {
            $requestedUrl = $params[0];
        }

        if (Auth::check()) {
            // if user has already signed in and url requested is auth page url, redirect default page per role
            if (in_array($requestedMethod . '-' . $requestedUrl, $authPageUrls)) {
                $user = Auth::user();
                $redirectUrl = match ($user->role) {
                    'user' => '/user/projects',
                    default => null
                };
                if ($redirectUrl === null)
                    return Utils::responseJsonError(trans('invalid_user'));
                return response()->redirectTo($redirectUrl);
            }

            // check if current user has authority for access to this url
            if (key_exists($requestedMethod . '-' . $requestedUrl, $this->mapRolesToUrls))
                return $next($request);
            else
                return Utils::responseJsonError(trans('access_denied'));
        } else {
            // if current user did not sign in yet, redirect to sign in page
            if (!in_array($requestedMethod . '-' . $requestedUrl, $authPageUrls)) {
                $role = explode('/', $requestedUrl)[1];
                return response()->redirectTo((in_array($role, $this->roles) ? '/'.$role : '/user') . '/auth/signin');
            } else {
                return $next($request);
            }
        }
    }
}
