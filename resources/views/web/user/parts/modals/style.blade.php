@php
    $partId = 'pt-modal-style';
@endphp

<div class="modal fade {{ $partId }} {{ $assignedId }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">ChatBot Style</h3>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                </div>
            </div>
            <div class="modal-body">
                @include('web.user.parts.forms.style', ['assignedId' => $partId.'-'.$assignedId.'-form'])
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary pt-modal-style-submit">Submit</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script type="text/javascript" src="{{ URL::asset('assets/web/user/js/parts/modals/style.js') }}"></script>
@endpush
