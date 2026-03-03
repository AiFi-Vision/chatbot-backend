@php
    $partId = 'pt-form-style';
@endphp

<form class="{{ $partId }} {{ $assignedId }}">
    <div class="mb-10 form-group">
        <label class="form-label required">Title</label>
        <input type="text" class="form-control form-control-solid" name="chatbot_title"/>
    </div>
    <div class="separator separator-content my-15">Icon</div>
    <div class="row mb-10">
        <div class="col-5 d-flex justify-content-end">ChatBot Icon</div>
        <div class="col-7">
            @include('web.user.parts.image-input', ['assignedId' => $partId.'-'.$assignedId.'-chatboticon'])
        </div>
    </div>
    <div class="row mb-10">
        <div class="col-5 d-flex justify-content-end">User Icon</div>
        <div class="col-7">
            @include('web.user.parts.image-input', ['assignedId' => $partId.'-'.$assignedId.'-usericon'])
        </div>
    </div>
    <div class="row mb-10">
        <div class="col-5 d-flex justify-content-end">Icon For Opening ChatBot</div>
        <div class="col-7">
            @include('web.user.parts.image-input', ['assignedId' => $partId.'-'.$assignedId.'-openchatboticon'])
        </div>
    </div>
    <div class="row">
        <div class="col-5 d-flex justify-content-end">Icon For Closing ChatBot</div>
        <div class="col-7">
            @include('web.user.parts.image-input', ['assignedId' => $partId.'-'.$assignedId.'-closechatboticon'])
        </div>
    </div>
    <div class="separator separator-content my-15">Color</div>
    <div class="row">
        <div class="col-sm-6">
            <div class="mb-10 form-group">
                <label class="form-label">Header</label>
                <input type="color" class="form-control form-control-solid" name="header_color"/>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="mb-10 form-group">
                <label class="form-label">Background</label>
                <input type="color" class="form-control form-control-solid" name="background_color"/>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-6">
            <div class="mb-10 form-group">
                <label class="form-label">Input</label>
                <input type="color" class="form-control form-control-solid" name="input_color"/>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="mb-10 form-group">
                <label class="form-label">Button</label>
                <input type="color" class="form-control form-control-solid" name="button_color"/>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-6">
            <div class="mb-10 form-group">
                <label class="form-label">Border</label>
                <input type="color" class="form-control form-control-solid" name="border_color"/>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="mb-10 form-group">
                <label class="form-label">Icon</label>
                <input type="color" class="form-control form-control-solid" name="icon_color"/>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-6">
            <div class="mb-10 form-group">
                <label class="form-label">Message Received</label>
                <input type="color" class="form-control form-control-solid" name="message_received_color"/>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="mb-10 form-group">
                <label class="form-label">Message Sent</label>
                <input type="color" class="form-control form-control-solid" name="message_sent_color"/>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-6">
            <div class="mb-10 form-group">
                <label class="form-label">Iframe Border</label>
                <input type="color" class="form-control form-control-solid" name="iframe_border_color"/>
            </div>
        </div>
    </div>
    <div class="separator separator-content my-15">ScrollBar</div>
    <div class="row">
        <div class="col-sm-6">
            <div class="mb-10 form-group">
                <label class="form-label">Width</label>
                <input type="number" class="form-control" name="scrollbar_width"/>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-6">
            <div class="mb-10 form-group">
                <label class="form-label">Background</label>
                <input type="color" class="form-control form-control-solid" name="scrollbar_background_color"/>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="mb-10 form-group">
                <label class="form-label">Thumb</label>
                <input type="color" class="form-control form-control-solid" name="scrollbar_thumb_color"/>
            </div>
        </div>
    </div>
    <div class="separator separator-content my-15">Position Of Icon For Opening ChatBot</div>
    <div class="row mb-10">
        <div class="col-sm-6">
            <div class="form-group">
                <label class="form-label">Mobile Width</label>
                <input type="number" class="form-control" name="chatbot_icon_mobile_width"/>
            </div>
        </div>
        <small class="text-info">Width to decide whether current device is mobile or not</small>
    </div>

    <div class="d-flex flex-column flex-md-row gap-5">
        <div class="flex-row-fluid">
            <label class="form-label">Desktop</label>
            <div class="d-flex flex-column flex-md-row gap-5">
                <div class="flex-row-fluid">
                    <div class="input-group">
                        <span class="input-group-text">B</span>
                        <input type="number" class="form-control" placeholder="Bottom" name="chatbot_icon_bottom_desktop" />
                    </div>
                </div>
                <div class="flex-row-fluid">
                    <div class="input-group">
                        <span class="input-group-text">R</span>
                        <input type="number" class="form-control" placeholder="Right" name="chatbot_icon_right_desktop" />
                    </div>
                </div>
            </div>
        </div>
        <div class="flex-row-fluid">
            <label class="form-label">Mobile</label>
            <div class="d-flex flex-column flex-md-row gap-5">
                <div class="flex-row-fluid">
                    <div class="input-group">
                        <span class="input-group-text">B</span>
                        <input type="number" class="form-control" placeholder="Bottom" name="chatbot_icon_bottom_mobile" />
                    </div>
                </div>
                <div class="flex-row-fluid">
                    <div class="input-group">
                        <span class="input-group-text">R</span>
                        <input type="number" class="form-control" placeholder="Right" name="chatbot_icon_right_mobile" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
    <script type="text/javascript" src="{{ URL::asset('assets/web/user/js/parts/forms/style.js') }}"></script>
@endpush
