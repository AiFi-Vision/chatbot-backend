<?php

namespace App\Http\Controllers;

use App\Helpers\Utils;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

abstract class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected $model = null;
    protected $modelName = null;
    protected $validator = null;

    public function __construct($model, $validator = null, $options = [])
    {
        $this->model = $model;
        $this->validator = $validator;
        $this->modelName = strtolower(class_basename($model));

        $fileOptions = [
            'modelName' => $this->modelName,
            'files' => !empty($options['files']) ? $options['files'] : []
        ];
        $this->middleware('fileupload:' . serialize($fileOptions))->only('post');
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function get(Request $request)
    {
        $user = Auth::user();

        /**
         * =================================
         * 1. Get Available Fields
         * =================================
         */
        $avFields = $this->model::getAvailableFields('web', $user->role, 'r');

        /**
         * =================================
         * 2. Request Validation
         * =================================
         */
        // Relationships
        $otherModels = [];
        $relationships = $request->query('with');
        if (is_array($relationships)) {
            foreach ($relationships as $relationship) {
                if (method_exists($this->model, $relationship)) {
                    $otherModel = (new ($this->model)())->{$relationship}()->getRelated();
                    $otherModels[] = $relationship . ':' . implode(',', $otherModel::getAvailableFields('web', $user->role, 'r'));
                }
            }
        }

        // Search Option
        $searchKey = $request->query('searchKey');
        $searchValue = $request->query('searchValue');
        $searchKeyType = gettype($searchKey);
        if ($searchKeyType === 'string' && !in_array($searchKey, $avFields))
            $searchKey = null;
        else if ($searchKeyType === 'array') {
            for ($i = 0; $i < count($searchKey); $i++) {
                if (!in_array($searchKey[$i], $avFields)) {
                    array_splice($searchKey, $i, 1);
                    $i--;
                }
            }
            if (count($searchKey) === 0) $searchKey = null;
        } else $searchValue = null;

        // Sort Option
        $sortKey = $request->query('sortKey');
        $sortArrow = $request->query('sortArrow');
        if (gettype($sortKey) !== 'string' || in_array($sortKey, $avFields)) $sortKey = null;
        if ($sortArrow !== 'desc' && $sortArrow !== 'asc') $sortArrow = null;

        // Pagination Option
        $pageSize = $request->query('pageSize');
        $pageIndex = $request->query('pageIndex');
        if (gettype($pageSize) !== 'integer' || $pageSize < 5 || $pageSize > 100) $pageSize = null;
        if (gettype($pageIndex) !== 'integer') $pageIndex = null;

        $conditions = $this->beforeGet($request);

        /**
         * =================================
         * 3. Get
         * =================================
         */
        $query = $this->model::select($avFields)
            ->with($otherModels)
            ->where(function ($query) use ($conditions) {
                if ($conditions) {
                    Utils::setConditions2Query($query, $conditions);
                }
            })
            ->where(function ($query) use ($searchValue, $searchKey) {
                if ($searchKey && $searchValue) {
                    Utils::setConditions2Query($query, [[$searchKey, 'like', '%' . $searchValue . '%']]);
                }
            });
        if ($sortKey && $sortArrow) {
            $query->orderBy($sortKey, $sortArrow);
        }
        if ($pageSize && $pageIndex) {
            $query->skip($pageSize * $pageIndex)->take($pageSize);
        }
        $data = $query->get();

        $error = $this->afterGet($request, $data);
        if ($error) return Utils::responseJsonError($error);

        return Utils::responseJsonData($data);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function getById(Request $request, $id)
    {
        $user = Auth::user();

        /**
         * =================================
         * 1. Request Validation
         * =================================
         */
        $error = $this->validateId($id);
        if ($error) {
            return Utils::responseJsonError($error);
        }

        // Relationships
        $otherModels = [];
        $relationships = $request->query('with');
        if (is_array($relationships)) {
            foreach ($relationships as $relationship) {
                if (method_exists($this->model, $relationship)) {
                    $otherModel = (new ($this->model)())->{$relationship}()->getRelated();
                    $otherModels[] = $relationship . ':' . implode(',', $otherModel::getAvailableFields('web', $user->role, 'r'));
                }
            }
        }

        /**
         * =================================
         * 2. Get Available Fields
         * =================================
         */
        $avFields = $this->model::getAvailableFields('web', $user->role, 'r');

        $error = $this->beforeGetById($id);
        if ($error) return Utils::responseJsonError($error);

        /**
         * =================================
         * 3. Get User
         * =================================
         */
        $data = $this->model::with($otherModels)
            ->select($avFields)
            ->where(is_array($id) ? $id : ['id' => $id])
            ->first();
        if (!$data) return Utils::responseJsonError(trans('invalid_' . $this->modelName . '_id'));

        $error = $this->afterGetById($data);
        if ($error) return Utils::responseJsonError($error);

        return Utils::responseJsonData($data);
    }

    /**
     * @param $id
     * @param $model
     * @param $foreignKey
     * @return JsonResponse
     */
    protected function getOthersById($id, $model, $foreignKey)
    {
        $user = Auth::user();

        /**
         * =================================
         * 1. Request Validation
         * =================================
         */
        $error = $this->validateId($id);
        if ($error) {
            return Utils::responseJsonError($error);
        }

        $data = $this->model::where(is_array($id) ? $id : ['id' => $id])->first();
        if (empty($data)) {
            return Utils::responseJsonError(trans('invalid_' . $this->modelName . '_id'));
        }

        /**
         * =================================
         * 2. Get Available Fields
         * =================================
         */
        $avFields = $model::getAvailableFields('web', $user->role, 'r');

        $error = $this->beforeGetOthersById($id, $model);
        if ($error) {
            return Utils::responseJsonError($error);
        }

        /**
         * =================================
         * 3. Get
         * =================================
         */
        if (is_array($id)) {
            $conditions = array_map(function ($field) use ($id) {
                return $id[$field];
            }, $foreignKey);
        } else {
            $conditions = [$foreignKey => $id];
        }
        $data = $model::select($avFields)
            ->where($conditions)
            ->get();

        $error = $this->afterGetOthersById($model, $data);
        if ($error) return Utils::responseJsonError($error);

        return Utils::responseJsonData($data);
    }


    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function post(Request $request)
    {
        $user = Auth::user();
        $body = $request->all();

        if (empty($body['id'])) {
            // Create
            /**
             * =================================
             * 1. Get Available Fields
             * =================================
             */
            $avFields = $this->model::getAvailableFields('web', $user->role, 'c');

            /**
             * =================================
             * 2. Request Validation
             * =================================
             */
            if (isset($this->validator)) {
                $validationError = $this->validator::validate($body, $avFields, 'c');
                if (!empty($validationError)) {
                    return Utils::responseJsonError($validationError);
                }
            }

            $data = Utils::onlyKeysInArray($body, $avFields);

            $error = $this->beforeCreate($data);
            if ($error) return Utils::responseJsonError($error);

            /**
             * =================================
             * 3. Create
             * =================================
             */
            $created = $this->model::create($data);

            if ($created) {
                return Utils::responseJsonData(['id' => $created->id]);
            } else {
                return Utils::responseJsonError(trans('internal_error'));
            }
        } else {
            // Update
            /**
             * =================================
             * 1. Get Available Fields
             * =================================
             */
            $avFields = $this->model::getAvailableFields('web', $user->role, 'u');

            /**
             * =================================
             * 2. Request Validation
             * =================================
             */
            if (isset($this->validator)) {
                $validationError = $this->validator::validate($body, $avFields, 'u');
                if (!empty($validationError)) {
                    return Utils::responseJsonError($validationError);
                }
            }

            $id = $body['id'];

            $data = Utils::onlyKeysInArray($body, $avFields);

            $error = $this->beforeUpdate($id, $data);
            if ($error) return Utils::responseJsonError($error);

            /**
             * =================================
             * 3. Update
             * =================================
             */
            $updated = $this->model::find($id)->update($data);

            if ($updated) {
                return Utils::responseJsonData();
            } else {
                return Utils::responseJsonError(trans('internal_error'));
            }
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function delete(Request $request)
    {
        /**
         * =================================
         * 1. Request Validation
         * =================================
         */
        $id = $request->all()['id'];

        $error = $this->validateId($id);
        if ($error) {
            return Utils::responseJsonError($error);
        }

        // Check if the identifier is valid
        $data = $this->model::find($id);
        if (!$data) {
            return Utils::responseJsonError('invalid_' . $this->modelName . '_id');
        }

        $error = $this->beforeDelete($id);
        if ($error) {
            return Utils::responseJsonError($error);
        }

        /**
         * =================================
         * 2. Delete row with id
         * =================================
         */
        $deleted = $this->model::destroy($id);
        if ($deleted) {
            return Utils::responseJsonData();
        } else {
            return Utils::responseJsonError(trans('invalid_' . $this->modelName . '_id'));
        }
    }

    /**
     * @param $id
     * @return string|null
     */
    protected function validateId($id): ?string
    {
        $validator = Validator::make(['id' => $id], [
            'id' => 'required|integer',
        ], [
            'id.required' => trans('empty_' . $this->modelName . '_id'),
            'id.integer' => trans('invalid_' . $this->modelName . '_id'),
        ]);
        if ($validator->fails()) {
            return $validator->errors()->first();
        }
        return null;
    }

    /**
     * @param Request $request
     * @return array
     */
    protected function beforeGet(Request $request): array { return []; }

    /**
     * @param Request $request
     * @param $data
     * @return null
     */
    protected function afterGet(Request $request, &$data){ return null; }

    /**
     * @param $id
     * @return null
     */
    protected function beforeGetById($id) { return null; }

    /**
     * @param $data
     * @return null
     */
    protected function afterGetById(&$data){ return null; }

    /**
     * @param $data
     * @return null
     */
    protected function beforeCreate(&$data){ return null; }

    /**
     * @param $id
     * @param $data
     * @return null
     */
    protected function beforeUpdate($id, &$data) { return null; }

    /**
     * @param $id
     * @return null
     */
    protected function beforeDelete($id) { return null; }

    /**
     * @param $id
     * @param $model
     * @return null
     */
    protected function beforeGetOthersById($id, $model) { return null; }

    /**
     * @param $model
     * @param $data
     * @return null
     */
    protected function afterGetOthersById($model, &$data) { return null; }
}
