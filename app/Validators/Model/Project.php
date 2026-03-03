<?php

namespace App\Validators\Model;

use App\Models\Project as ProjectModel;
use App\Models\User as UserModel;

class Project
{
    public static function validate($project, $avFields, $op) {
        if ($op === 'c') {
            if (in_array('user_id', $avFields) && !isset($project['user_id'])) return trans('empty_project_user_id');
            if (in_array('name', $avFields) && !isset($project['name'])) return trans('empty_project_name');
            if (in_array('llm_id', $avFields) && !isset($project['llm_id'])) return trans('empty_project_llm_id');
            if (in_array('embedding_id', $avFields) && !isset($project['embedding_id'])) return trans('empty_project_embedding_id');
        }

        if ($op === 'u') {
            if (empty($project['id'])) return trans('empty_project_id');
        }

        if (!empty($project['id'])) {
            $projectWithId = ProjectModel::find($project['id']);
            if (empty($projectWithId)) return trans('invalid_project_id');
        }

        if (!empty($project['user_id'])) {
            $ownerOfProject = UserModel::find($project['user_id']);
            if (empty($ownerOfProject)) return trans('invalid_project_user_id');
        }

        if (!empty($project['name'])) {
            $projectWithSameName = ProjectModel::where('name', $project['name'])->first();
            if (!empty($projectWithSameName) && ($op !== 'u' || $project['id'] != $projectWithSameName->id)) {
                return trans('duplicate_project_name');
            }
        }

        return null;
    }
}
