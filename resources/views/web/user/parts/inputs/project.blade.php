@php
    $partId = 'pt-input-project';
@endphp

<select class="form-control form-control-solid {{ $partId }} {{ $assignedId }}">
    <option value="-1">All</option>
</select>

@push('scripts')
    <script type="text/javascript" src="{{ URL::asset('assets/web/user/js/parts/inputs/project.js') }}"></script>
@endpush
