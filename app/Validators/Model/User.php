<?php

namespace App\Validators\Model;

use App\Models\User as UserModel;

class User
{
    public static function validate($user, $avFields, $op) {
        if ($op === 'c') {
            if (in_array('username', $avFields) && !isset($user['username'])) return trans('empty_user_username');
            if (in_array('password', $avFields) && !isset($user['password'])) return trans('empty_user_password');
        }

        if ($op === 'u') {
            if (empty($user['id'])) return trans('empty_user_id');
        }

        if (!empty($user['id'])) {
            $userWithId = UserModel::find($user['id']);
            if (empty($userWithId)) return trans('invalid_user_id');
        }

        if (!empty($user['username'])) {
            $userWithSameUserName = UserModel::where('username', $user['username'])->first();
            if (!empty($userWithSameUserName) && ($op !== 'u' || $user['id'] != $userWithSameUserName->id))
                return trans('duplicate_user_username');
        }

        return null;
    }
}
