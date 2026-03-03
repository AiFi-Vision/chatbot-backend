<?php

namespace App\Http\Controllers\Web;

use App\Helpers\Utils;
use App\Http\Controllers\Controller;
use App\Models\History;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class HistoryController extends Controller
{
    public function __construct()
    {
        parent::__construct(
            model: History::class,
        );
    }

    public function getStatistic(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'timezone' => ['required', 'regex:/^(\+|\-)(?:0[0-9]|1[0-3]):[0-5][0-9]$/'],
            'project_id' => 'integer',
            'startDate' => 'date_format:Y-m-d\TH:i:sP',
            'endDate' => 'date_format:Y-m-d\TH:i:sP',
        ], [
            'timezone.required' => trans('empty_timezone'),
            'timezone.regex' => trans('invalid_timezone'),
            'project_id.integer' => trans('invalid_project_id'),
            'startDate.date_format' => trans('invalid_date'),
            'endDate.date_format' => trans('invalid_date'),
        ]);
        if ($validator->fails()) {
            return Utils::responseJsonError($validator->errors()->first());
        }

        $clientTimezone = $request->all()['timezone'];
        $appTimezone = Utils::getTZOffset(config('app.timezone'));
        $projectId = $request->all()['project_id'] ?? null;
        $startDate = $request->all()['startDate'] ?? null;
        $endDate = $request->all()['endDate'] ?? null;

        $user = Auth::user();

        $conditions = [];

        if ($projectId) {
            $project = Project::find($projectId);
            if (!$project) {
                return Utils::responseJsonError(trans('invalid_project_id'));
            }
        }

        if ($startDate) {
            $startDate = Carbon::createFromFormat('Y-m-d\TH:i:sP', $startDate)
                ->timezone($appTimezone)
                ->format('Y-m-d H:i:s');
            $conditions[] = ['created_at', '>=', $startDate];
        }

        if($endDate) {
            $endDate = Carbon::createFromFormat('Y-m-d\TH:i:sP', $endDate)
                ->timezone($appTimezone)
                ->format('Y-m-d H:i:s');
            $conditions[] = ['created_at', '<=', $endDate];
        }

        if ($user->role === 'user') {
            if ($project ?? null) {
                $conditions[] = ['project_id', $project->id];
            } else {
                $projects = Project::where('user_id', $user->id)->get();
                $conditions[] = ['project_id', $projects->pluck('id')->toArray()];
            }
        }

        $conditions = function ($subquery) use ($conditions) {
            Utils::setConditions2Query($subquery, $conditions, 'and');
        };

        $count = [];
        $count['total'] = History::where($conditions)->count();
        $count['succeed'] = History::where($conditions)->where('status', 'succeed')->count();
        $count['countries'] = count(
            History::select('country')
                ->where($conditions)
                ->where('country', '!=', null)
                ->groupBy('country')
                ->get()
                ->toArray()
        );

        $messages = History::selectRaw('DATE(CONVERT_TZ(created_at, "' . $appTimezone . '", "' . $clientTimezone . '")) date')
            ->selectRaw('COUNT(*) total')
            ->selectRaw('SUM(If(status = "succeed", 1, 0)) succeed')
            ->selectRaw('SUM(If(status = "unresponded", 1, 0)) unresponded')
            ->selectRaw('SUM(If(status = "failed", 1, 0)) failed')
            ->where($conditions)
            ->groupByRaw('DATE(CONVERT_TZ(created_at, "' . $appTimezone . '", "' . $clientTimezone . '"))')
            ->get();

        $sessions = History::selectRaw('DATE(CONVERT_TZ(created_at, "' . $appTimezone . '", "' . $clientTimezone . '")) date')
            ->selectRaw('COUNT(DISTINCT session_id) sessions')
            ->where($conditions)
            ->groupByRaw('DATE(CONVERT_TZ(created_at, "' . $appTimezone . '", "' . $clientTimezone . '"))')
            ->get();

        $countries = History::selectRaw('COUNT(*) messages')
            ->selectRaw('COUNT(DISTINCT DATE(CONVERT_TZ(created_at, "' . $appTimezone . '", "' . $clientTimezone . '"))) dates')
            ->selectRaw('COUNT(DISTINCT session_id) sessions')
            ->where($conditions)
            ->where('country', '!=', null)
            ->groupBy('country')
            ->get();

        return Utils::responseJsonData([
            'count' => $count,
            'messages' => $messages,
            'sessions' => $sessions,
            'countries' => $countries,
        ]);
    }
}
