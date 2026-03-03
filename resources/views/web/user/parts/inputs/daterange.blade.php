@php
    $partId = 'pt-input-daterange';
@endphp

<div class="input-group {{ $partId }} {{ $assignedId }}">
    <input class="form-control form-control-solid" placeholder="Pick date range" />
    <button class="btn btn-icon btn-light">
        <i class="ki-duotone ki-cross fs-3">
            <span class="path1"></span>
            <span class="path2"></span>
        </i>
    </button>
</div>

@push('scripts')
    <script type="text/javascript" src="{{ URL::asset('assets/web/user/js/parts/inputs/daterange.js') }}"></script>
@endpush
