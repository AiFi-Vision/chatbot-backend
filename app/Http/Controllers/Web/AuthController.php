<?php

namespace App\Http\Controllers\Web;

use App\Helpers\Utils;
use App\Models\User;
use App\Validators\Model\User as UserValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends BaseController
{
    public function __construct()
    {

    }

    public function signin(Request $request)
    {
        // TODO: Set default messages of Validator
        $validator = Validator::make($request->all(), [
            'username' => 'required',
            'password' => 'required|string|min:6',
        ], [
            'username.required' => trans('empty_user_username'),
            'password.required' => trans('empty_user_password'),
            'password.string' => trans('invalid_user_password'),
            'password.min' => trans('invalid_user_password'),
        ]);

        if ($validator->fails()) {
            return Utils::responseJsonError($validator->errors()->first());
        }

        $credentials = $request->only('username', 'password');
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return Utils::responseJsonData();
        }

        return Utils::responseJsonError(trans('not_found_credential'));
    }

    public function signup(Request $request)
    {
        if (env('DISABLE_SIGNUP')) {
            return Utils::responseJsonError(trans('not_supported'));
        }

        $body = $request->all();

        /**
         * =================================
         * 1. Get Available Fields
         * =================================
         */
        $avFields = User::getAvailableFields('web', 'user', 'c');

        /**
         * =================================
         * 2. Request Validation
         * =================================
         */
        $validationError = UserValidator::validate($body, $avFields, 'c');
        if (!empty($validationError)) {
            return Utils::responseJsonError($validationError);
        }

        /**
         * =================================
         * 3. Create
         * =================================
         */
        $user = Utils::onlyKeysInArray($body, $avFields);
        $user['avatar'] = '/assets/web/user/images/svg/avatars/blank.svg';
        $user['role'] = 'user';
        $user['password'] = Hash::make($user['password']);

        $created = User::create($user);
        if ($created) {
            Auth::login($created);
            return Utils::responseJsonData();
        } else {
            return Utils::responseJsonError(trans('internal_error'));
        }
    }

    public function signout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return Utils::responseJsonData();
    }
}
