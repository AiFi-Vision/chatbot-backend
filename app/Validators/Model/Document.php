<?php

namespace App\Validators\Model;

use App\Models\Document as DocumentModel;
use App\Models\User as UserModel;

class Document
{
    public static function validate($document, $avFields, $op) {
        if ($op === 'c') {
            if (in_array('project_id', $avFields) && !isset($document['project_id'])) return trans('empty_document_project_id');
            if (in_array('document', $avFields) && !isset($document['document'])) return trans('empty_document_file');
        }

        if ($op === 'u') {
            if (empty($document['id'])) return trans('empty_document_id');
        }

        if (!empty($document['id'])) {
            $documentWithId = DocumentModel::find($document['id']);
            if (empty($documentWithId)) return trans('invalid_document_id');
        }

        return null;
    }
}
