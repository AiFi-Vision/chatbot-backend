<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Style;
use App\Validators\Model\Style as StyleValidator;
use Illuminate\Support\Facades\Auth;

class StylesController extends Controller
{
    public function __construct()
    {
        parent::__construct(
            model: Style::class,
            validator: StyleValidator::class,
            options: [
                'files' => [
                    'chatboticon' => [
                        'extension' => ['png', 'svg', 'jpg'],
                        'path' => 'uploads/public/chatbot',
                    ],
                    'usericon' => [
                        'extension' => ['png', 'svg', 'jpg'],
                        'path' => 'uploads/public/chatbot',
                    ],
                    'openchatboticon' => [
                        'extension' => ['png', 'svg', 'jpg'],
                        'path' => 'uploads/public/chatbot',
                    ],
                    'closechatboticon' => [
                        'extension' => ['png', 'svg', 'jpg'],
                        'path' => 'uploads/public/chatbot',
                    ],
                ]
            ]
        );
    }

    protected function beforeCreate(&$data)
    {
        $user = Auth::user();

        if ($user->role === 'user') {
            $project = Project::find($data['project_id']);
            if ($project->user_id !== $user->id) {
                return trans('access_denied');
            }
        }

        if (isset($data['chatboticon'])) {
            $data['chatbot_icon'] = '/' . str_replace('/public', '', $data['chatboticon']['storage_path']);
        } else {
            $data['chatbot_icon'] = '/assets/global/images/svg/chatbot.svg';
        }

        if (isset($data['usericon'])) {
            $data['user_icon'] = '/' . str_replace('/public', '', $data['usericon']['storage_path']);
        } else {
            $data['user_icon'] = '/assets/global/images/user.png';
        }

        if (isset($data['openchatboticon'])) {
            $data['open_chatbot_icon'] = '/' . str_replace('/public', '', $data['openchatboticon']['storage_path']);
        } else {
            $data['open_chatbot_icon'] = '/assets/global/images/svg/open_chatbot.svg';
        }

        if (isset($data['closechatboticon'])) {
            $data['close_chatbot_icon'] = '/' . str_replace('/public', '', $data['closechatboticon']['storage_path']);
        } else {
            $data['close_chatbot_icon'] = '/assets/global/images/svg/close_chatbot.svg';
        }

        unset($data['chatboticon']);
        unset($data['openchatboticon']);
        unset($data['closechatboticon']);

        return null;
    }

    protected function beforeUpdate($id, &$data)
    {
        $user = Auth::user();

        if ($user->role === 'user') {
            $style = Style::with('project')->find($id);
            if ($style->project->user_id !== $user->id) {
                return trans('access_denied');
            }
            if (isset($data['project_id'])) {
                $project = Project::find($data['project_id']);
                if ($project->user_id !== $user->id) {
                    return trans('access_denied');
                }
            }
        }

        if (isset($data['chatboticon'])) {
            $data['chatbot_icon'] = '/' . str_replace('/public', '', $data['chatboticon']['storage_path']);
        }
        if (isset($data['usericon'])) {
            $data['user_icon'] = '/' . str_replace('/public', '', $data['usericon']['storage_path']);
        }
        if (isset($data['openchatboticon'])) {
            $data['open_chatbot_icon'] = '/' . str_replace('/public', '', $data['openchatboticon']['storage_path']);
        }
        if (isset($data['closechatboticon'])) {
            $data['close_chatbot_icon'] = '/' . str_replace('/public', '', $data['closechatboticon']['storage_path']);
        }

        return null;
    }
}
