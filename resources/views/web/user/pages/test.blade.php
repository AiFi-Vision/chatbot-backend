@extends('web.user.parts.layout')

@section('content')
    <div class="toolbar" id="kt_toolbar">
        <div class="container-fluid d-flex flex-stack flex-wrap flex-sm-nowrap">
            <div class="d-flex flex-column align-items-start justify-content-center flex-wrap me-2">
                <h1 class="text-gray-900 fw-bold my-1 fs-2">Test AI</h1>
            </div>
        </div>
    </div>
    <div class="post fs-6 d-flex flex-column-fluid" id="kt_post">
        <div class="container-xxl">
            <div class="row g-xl-8">
                <div class="card" id="kt_chat_messenger">
                    <div class="card-header" id="kt_chat_messenger_header">
                        <div class="card-title">
                            <div class="d-flex align-items-center">
                                <label class="me-1">Project: </label>
                                <select class="form-control form-control-solid pg-test-projects"></select>
                            </div>
                        </div>
                    </div>
                    <div class="card-body" id="kt_chat_messenger_body">
                        <div class="scroll-y me-n5 pe-5 h-300px h-lg-auto pg-test-messages" data-kt-element="messages"
                             data-kt-scroll="true" data-kt-scroll-activate="{default: false, lg: true}"
                             data-kt-scroll-max-height="auto"
                             data-kt-scroll-dependencies="#kt_header, #kt_app_header, #kt_app_toolbar, #kt_toolbar, #kt_footer, #kt_app_footer, #kt_chat_messenger_header, #kt_chat_messenger_footer"
                             data-kt-scroll-wrappers="#kt_content, #kt_app_content, #kt_chat_messenger_body"
                             data-kt-scroll-offset="5px">
                            <div class="d-flex justify-content-start mb-10">
                                <div class="d-flex flex-column align-items-start">
                                    <div
                                        class="p-5 rounded bg-light-info text-gray-900 fw-semibold mw-lg-400px text-start"
                                        data-kt-element="message-text">Hi! How can I assist you?
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end mb-10 d-none pg-test-message-template-out">
                                <div class="d-flex flex-column align-items-end">
                                    <div
                                        class="p-5 rounded bg-light-primary text-gray-900 fw-semibold mw-lg-400px text-end pg-test-message-text"
                                        data-kt-element="message-text">
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-start mb-10 d-none pg-test-message-template-in">
                                <div class="d-flex flex-column align-items-start">
                                    <div
                                        class="p-5 rounded bg-light-info text-gray-900 fw-semibold mw-lg-400px text-start pg-test-message-text"
                                        data-kt-element="message-text">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer pt-4" id="kt_chat_messenger_footer">
                        <textarea class="form-control form-control-flush mb-3 pg-test-input-message" rows="1" data-kt-element="input" placeholder="Type a message"></textarea>
                        <div class="d-flex justify-content-end">
                            <button class="btn btn-primary pg-test-send-message" type="button" data-kt-element="send">Send</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="text/javascript" src="{{ URL::asset('assets/web/user/plugins/jquery-validation-1.19.5/jquery.validate.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('assets/web/user/plugins/jquery-validation-1.19.5/additional-methods.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('assets/web/user/js/pages/test.js') }}"></script>
@endpush
