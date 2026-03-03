<?php

namespace App\Models;

use App\Helpers\Utils;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Style extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'project_id',
        'chatbot_title',
        'chatbot_icon',
        'user_icon',
        'open_chatbot_icon',
        'close_chatbot_icon',
        'iframe_border_color',
        'header_color',
        'background_color',
        'input_color',
        'button_color',
        'border_color',
        'icon_color',
        'message_received_color',
        'message_sent_color',
        'scrollbar_width',
        'scrollbar_background_color',
        'scrollbar_thumb_color',
        'chatbot_icon_mobile_width',
        'chatbot_icon_bottom_desktop',
        'chatbot_icon_right_desktop',
        'chatbot_icon_bottom_mobile',
        'chatbot_icon_right_mobile',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public static function getAvailableFields($client, $role, $op)
    {
        $mapRolesToFields = [
            'web' => [
                'id' => [
                    'r' => ['user'],
                ],
                'project_id' => [
                    'c' => ['user'],
                    'r' => ['user'],
                    'u' => ['user'],
                ],
                'chatbot_title' => [
                    'c' => ['user'],
                    'r' => ['user'],
                    'u' => ['user'],
                ],
                'chatboticon' => [ // virtual field
                    'c' => ['user'],
                    'r' => [],
                    'u' => ['user'],
                ],
                'usericon' => [ // virtual field
                    'c' => ['user'],
                    'r' => [],
                    'u' => ['user'],
                ],
                'openchatboticon' => [ // virtual field
                    'c' => ['user'],
                    'r' => [],
                    'u' => ['user'],
                ],
                'closechatboticon' => [ // virtual field
                    'c' => ['user'],
                    'r' => [],
                    'u' => ['user'],
                ],
                'chatbot_icon' => [
                    'c' => [],
                    'r' => ['user'],
                    'u' => [],
                ],
                'user_icon' => [
                    'c' => [],
                    'r' => ['user'],
                    'u' => [],
                ],
                'open_chatbot_icon' => [
                    'c' => [],
                    'r' => ['user'],
                    'u' => [],
                ],
                'close_chatbot_icon' => [
                    'c' => [],
                    'r' => ['user'],
                    'u' => [],
                ],
                'iframe_border_color' => [
                    'c' => ['user'],
                    'r' => ['user'],
                    'u' => ['user'],
                ],
                'header_color' => [
                    'c' => ['user'],
                    'r' => ['user'],
                    'u' => ['user'],
                ],
                'background_color' => [
                    'c' => ['user'],
                    'r' => ['user'],
                    'u' => ['user'],
                ],
                'input_color' => [
                    'c' => ['user'],
                    'r' => ['user'],
                    'u' => ['user'],
                ],
                'button_color' => [
                    'c' => ['user'],
                    'r' => ['user'],
                    'u' => ['user'],
                ],
                'border_color' => [
                    'c' => ['user'],
                    'r' => ['user'],
                    'u' => ['user'],
                ],
                'icon_color' => [
                    'c' => ['user'],
                    'r' => ['user'],
                    'u' => ['user'],
                ],
                'message_received_color' => [
                    'c' => ['user'],
                    'r' => ['user'],
                    'u' => ['user'],
                ],
                'message_sent_color' => [
                    'c' => ['user'],
                    'r' => ['user'],
                    'u' => ['user'],
                ],
                'scrollbar_width' => [
                    'c' => ['user'],
                    'r' => ['user'],
                    'u' => ['user'],
                ],
                'scrollbar_background_color' => [
                    'c' => ['user'],
                    'r' => ['user'],
                    'u' => ['user'],
                ],
                'scrollbar_thumb_color' => [
                    'c' => ['user'],
                    'r' => ['user'],
                    'u' => ['user'],
                ],
                'chatbot_icon_mobile_width' => [
                    'c' => ['user'],
                    'r' => ['user'],
                    'u' => ['user'],
                ],
                'chatbot_icon_bottom_desktop' => [
                    'c' => ['user'],
                    'r' => ['user'],
                    'u' => ['user'],
                ],
                'chatbot_icon_right_desktop' => [
                    'c' => ['user'],
                    'r' => ['user'],
                    'u' => ['user'],
                ],
                'chatbot_icon_bottom_mobile' => [
                    'c' => ['user'],
                    'r' => ['user'],
                    'u' => ['user'],
                ],
                'chatbot_icon_right_mobile' => [
                    'c' => ['user'],
                    'r' => ['user'],
                    'u' => ['user'],
                ],
                'created_at' => [
                    'r' => ['user'],
                ],
            ],
            'chatbot' => [
                'chatbot_title' => [
                    'r' => ['global'],
                ],
                'chatbot_icon' => [
                    'r' => ['global'],
                ],
                'user_icon' => [
                    'r' => ['global'],
                ],
                'open_chatbot_icon' => [
                    'r' => ['global'],
                ],
                'close_chatbot_icon' => [
                    'r' => ['global'],
                ],
                'iframe_border_color' => [
                    'r' => ['global'],
                ],
                'header_color' => [
                    'r' => ['global'],
                ],
                'background_color' => [
                    'r' => ['global'],
                ],
                'input_color' => [
                    'r' => ['global'],
                ],
                'button_color' => [
                    'r' => ['global'],
                ],
                'border_color' => [
                    'r' => ['global'],
                ],
                'icon_color' => [
                    'r' => ['global'],
                ],
                'message_received_color' => [
                    'r' => ['global'],
                ],
                'message_sent_color' => [
                    'r' => ['global'],
                ],
                'scrollbar_width' => [
                    'r' => ['global'],
                ],
                'scrollbar_background_color' => [
                    'r' => ['global'],
                ],
                'scrollbar_thumb_color' => [
                    'r' => ['global'],
                ],
                'chatbot_icon_mobile_width' => [
                    'r' => ['global'],
                ],
                'chatbot_icon_bottom_desktop' => [
                    'r' => ['global'],
                ],
                'chatbot_icon_right_desktop' => [
                    'r' => ['global'],
                ],
                'chatbot_icon_bottom_mobile' => [
                    'r' => ['global'],
                ],
                'chatbot_icon_right_mobile' => [
                    'r' => ['global'],
                ],
            ],
        ];
        return Utils::getAvailableFields($mapRolesToFields, $client, $role, $op);
    }
}
