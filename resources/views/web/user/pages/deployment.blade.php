@extends('web.user.parts.layout')

@section('content')
    <div class="toolbar" id="kt_toolbar">
        <div class="container-fluid d-flex flex-stack flex-wrap flex-sm-nowrap">
            <div class="d-flex flex-column align-items-start justify-content-center flex-wrap me-2">
                <h1 class="text-gray-900 fw-bold my-1 fs-2">Deployment</h1>
            </div>
        </div>
    </div>
    <div class="post fs-6 d-flex flex-column-fluid" id="kt_post">
        <div class="container-xxl">
            <div class="row g-xl-8">
                <div class="card">
                    <div class="card-body">
                        <code>...</code>
                        <br/>
                        <code>&lt;link rel="stylesheet" type="text/css" href="https://aeonai.ai/deploy/a3chatbot.css" /&gt;</code>
                        <br/>
                        <code>...</code>
                        <br/>
                        <code>&lt;div id="a3chatbot"&gt;&lt;/div&gt;</code>
                        <br/>
                        <code>...</code>
                        <br/>
                        <code>&lt;script type="text/javascript" src="https://aeonai.ai/deploy/a3chatbot.js?apikey=YOUR_API_KEY&lang=LOCALE"&gt;&lt;/script&gt;</code>
                        <br/>
                        <code>...</code>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="text/javascript" src="{{ URL::asset('assets/web/user/js/pages/deployment.js') }}"></script>
@endpush
