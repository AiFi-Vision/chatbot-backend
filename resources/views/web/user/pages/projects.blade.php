@extends('web.user.parts.layout')

@push('styles')
    <link href="{{ URL::asset('assets/web/user/plugins/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('content')
    <div class="toolbar" id="kt_toolbar">
        <div class="container-fluid d-flex flex-stack flex-wrap flex-sm-nowrap">
            <div class="d-flex flex-column align-items-start justify-content-center flex-wrap me-2">
                <h1 class="text-gray-900 fw-bold my-1 fs-2">Projects</h1>
            </div>
            <div class="d-flex align-items-center flex-nowrap text-nowrap py-1">
                <a href="#" class="btn btn-icon btn-primary pg-projects-create">
                    <i class="la la-plus fs-2"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="post fs-6 d-flex flex-column-fluid" id="kt_post">
        <div class="container-xxl">
            <div class="row g-xl-8 justify-content-center">
                <div class="col-xl-9">
                    <div class="card">
                        <div class="card-body">
                            <table class="table table-bordered gy-5 gs-7 pg-projects-table"></table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('modals')
    @include('web.user.parts.modals.project', ['assignedId' => 'pg-projects-modal-project'])
    @include('web.user.parts.modals.style', ['assignedId' => 'pg-projects-modal-style'])
@endpush

@push('scripts')
    <script type="text/javascript" src="{{ URL::asset('assets/web/user/plugins/datatables/datatables.bundle.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('assets/web/user/plugins/jquery-validation-1.19.5/jquery.validate.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('assets/web/user/plugins/jquery-validation-1.19.5/additional-methods.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('assets/web/user/js/pages/projects.js') }}"></script>
@endpush
