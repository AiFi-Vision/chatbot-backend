<link rel="stylesheet" type="text/css" href="{{ URL::asset('deploy/a3chatbot.css') }}"/>
<div id="a3chatbot" style="bottom: 20px; right: 20px;"></div>
<script type="text/javascript"
        src="{{ URL::asset('deploy/a3chatbot.js') }}?apikey={{env('CHATBOT_API_KEY')}}&lang={{env('LANG')}}"></script>
