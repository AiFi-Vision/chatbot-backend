@php
    $partId = 'pt-form-document';
@endphp

<form class="{{ $partId }} {{ $assignedId }}">
    <div class="mb-10">
        <label class="form-label required">Project</label>
        <select class="form-control form-control-solid" name="project_id"></select>
    </div>
    <div class="mb-10">
        <label class="form-label required">Document</label>
        <input type="file" class="form-control form-control-solid" name="documentFile"/>
        <div>
            <small class="text-info">Only .txt, .doc, .docx, and .pdf extensions are available. If there are too many characters in one file, errors may occur. Please split into multiple files and upload them.</small>
        </div>
    </div>
</form>

@push('scripts')
    <script type="text/javascript" src="{{ URL::asset('assets/web/user/js/parts/forms/document.js') }}"></script>
@endpush
