<?php

namespace App\Validators\Model;

use App\Models\Project as ProjectModel;
use App\Models\Style as StyleModel;

class Style
{
    public static function validate($style, $avFields, $op) {
        if ($op === 'c') {
            if (in_array('project_id', $avFields) && !isset($style['project_id'])) return trans('empty_style_project_id');
        }

        if ($op === 'u') {
            if (empty($style['id'])) return trans('empty_style_id');
        }

        if (!empty($style['id'])) {
            $style = StyleModel::find($style['id']);
            if (!$style) return trans('invalid_style_id');
        }

        if (!empty($style['project_id'])) {
            $project = ProjectModel::find($style['project_id']);
            if (!$project) return trans('invalid_style_project_id');
        }

        return null;
    }
}
