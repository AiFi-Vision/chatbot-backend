@php
    $partId = 'pt-form-project';
@endphp

<form class="{{ $partId }} {{ $assignedId }}">
    <div class="mb-10">
        <label class="form-label required">Project Name</label>
        <input type="text" class="form-control form-control-solid" name="name"/>
    </div>
    <div class="mb-10">
        <label class="form-label required">Embedding</label>
        <select class="form-control form-control-solid" name="embedding_id"></select>
        <div>
            <small class="text-info">Embedding cannot be changed after creating a project. We recommend text-embedding-ada-002 model of Open AI.</small>
        </div>
    </div>
    <div class="mb-10">
        <label class="form-label required">LLM</label>
        <select class="form-control form-control-solid" name="llm_id"></select>
        <div>
            <small class="text-info">If you have not upgraded to the required plan, we recommend gpt-3.5-turbo model of Open AI.</small>
        </div>
    </div>
    <div class="mb-10">
        <label class="form-label required">Distance</label>
        <input type="number" class="form-control form-control-solid" name="distance" step="0.1" />
        <div>
            <small class="text-info">
                This value affects response generation.
                Among the multiple results obtained when querying, results with a distance higher than this value do not participate in response generation.
                This value should be set sufficiently large initially and fine-tuned by referring to the <a href="{{ url('/user/history') }}">History</a> page.
            </small>
        </div>
    </div>
    <div class="mb-10 form-group">
        <label class="form-label">API Key</label>
        <input type="text" class="form-control form-control-solid" name="api_key" disabled/>
    </div>
</form>

@push('scripts')
    <script type="text/javascript" src="{{ URL::asset('assets/web/user/js/parts/forms/project.js') }}"></script>
@endpush
