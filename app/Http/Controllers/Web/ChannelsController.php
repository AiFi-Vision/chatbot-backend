<?php

namespace App\Http\Controllers\Web;

use App\Helpers\Utils;
use App\Http\Controllers\Controller;
use App\Models\Channel;
use App\Models\History;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ChannelsController extends Controller
{
    public function __construct()
    {
        parent::__construct(
            model: Channel::class,
        );
    }

    protected function beforeGet(Request $request): array
    {
        $user = Auth::user();

        $searchKey = $request->query('searchKey');
        $searchValue = $request->query('searchValue');
        $startDate = $request->query('startDate');
        $endDate = $request->query('endDate');

        $conditions = [];

        if ($searchKey === 'message' && is_string($searchValue)) {
            $channels = History::select(['project_id', 'session_id'])
                ->where('message', 'like', '%' . $searchValue . '%')
                ->groupBy(['project_id', 'session_id'])
                ->get()
                ->toArray();
            if (count($channels) > 0) {
                $subCondition = [];
                for ($i = 0; $i < count($channels); $i++) {
                    $subCondition[] = [['project_id', $channels[$i]['project_id']], ['session_id', $channels[$i]['session_id']], null, 'and'];
                }
                $subCondition[] = null;
                $subCondition[] = null;
                $subCondition[] = 'or';
            } else {
                $subCondition = false;
            }
            $conditions[] = $subCondition;
        }

        $validator = Validator::make([
            'startDate' => $startDate,
            'endDate' => $endDate
        ], [
            'startDate' => 'required|date_format:Y-m-d\TH:i:sP',
            'endDate' => 'required|date_format:Y-m-d\TH:i:sP',
        ]);
        if (!$validator->fails()) {
            $startDate = Carbon::createFromFormat('Y-m-d\TH:i:sP', $startDate)
                ->timezone(config('app.timezone'))
                ->format('Y-m-d H:i:s');
            $endDate = Carbon::createFromFormat('Y-m-d\TH:i:sP', $endDate)
                ->timezone(config('app.timezone'))
                ->format('Y-m-d H:i:s');
            $conditions[] = [
                ['created_at', '>=', $startDate],
                ['created_at', '<=', $endDate],
                null,
                'and'
            ];
        }

        if ($user['role'] === 'user') {
            $projects = Project::where('user_id', $user->id)->get();
            $conditions[] = ['project_id', $projects->pluck('id')->toArray()];
        }

        return $conditions;
    }

    protected function afterGet(Request $request, &$data)
    {
        $user = Auth::user();

        $withParam = $request->query('with');

        if (!is_array($withParam) || count($withParam) === 0) {
            return;
        }

        $data = $data->toArray();

        if (in_array('messages', $withParam)) {
            $avFields['history.r'] = History::getAvailableFields('web', $user->role, 'r');
            for ($i = 0; $i < count($data); $i++) {
                $messages = History::select($avFields['history.r'])
                    ->where([
                        'project_id' => $data[$i]['project_id'],
                        'session_id' => $data[$i]['session_id']
                    ])
                    ->get()
                    ->toArray();
                $data[$i]['messages'] = $messages;
            }
        }
    }

    public function getChannelById(Request $request, $projectId, $sessionId)
    {
        return parent::getById($request, [
            'project_id' => $projectId,
            'session_id' => $sessionId
        ]);
    }

    public function getMessagesById(Request $request, $projectId, $sessionId)
    {
        return parent::getOthersById(
            [
                'project_id' => $projectId,
                'session_id' => $sessionId
            ], History::class, [
                'project_id' => 'project_id',
                'session_id' => 'session_id'
            ]);
    }

    protected function validateId($id): ?string
    {
        $validator = Validator::make($id, [
            'project_id' => 'integer',
            'session_id' => 'string',
        ], [
            'project_id.integer' => trans('invalid_project_id'),
            'session_id.string' => trans('invalid_history_session_id')
        ]);
        if ($validator->fails()) {
            return $validator->errors()->first();
        }
        return null;
    }

    protected function beforeGetById($id)
    {
        $user = Auth::user();

        if ($user->role === 'user') {
            $project = Project::find($id['project_id']);
            if (!$project || $project->user_id !== $user->id) {
                return Utils::responseJsonError(trans('access_denied'));
            }
        }

        return null;
    }

    protected function beforeGetOthersById($id, $model)
    {
        $user = Auth::user();

        if ($user->role === 'user') {
            $project = Project::find($id['project_id']);
            if (!$project || $project->user_id !== $user->id) {
                return Utils::responseJsonError(trans('access_denied'));
            }
        }

        return null;
    }
}
