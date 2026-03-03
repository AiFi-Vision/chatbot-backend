@php
    $pageId = "pg-history";
@endphp

@extends('web.user.parts.layout')

@push('styles')
    <link href="{{ URL::asset('assets/web/user/plugins/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css"/>
@endpush

@section('content')
    <div class="toolbar" id="kt_toolbar">
        <div class="container-fluid d-flex flex-stack flex-wrap flex-sm-nowrap">
            <div class="d-flex flex-column align-items-start justify-content-center flex-wrap me-2">
                <h1 class="text-gray-900 fw-bold my-1 fs-2">History</h1>
            </div>
        </div>
    </div>
    <div class="post fs-6 d-flex flex-column-fluid" id="kt_post">
        <div class="container-xxl">
            <div class="row g-0 mt-5">
                <div class="card card-flush">
                    <div class="card-header">
                        <div class="d-flex flex-column flex-sm-row gap-2 w-100">
                            <div class="d-flex align-items-center position-relative w-sm-250px">
                                <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-4">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <input type="text" class="form-control form-control-solid ps-12 {{ $pageId }}-search" placeholder="Search">
                            </div>
                            <div class="input-group d-flex align-items-center w-sm-300px">
                                <button class="btn btn-icon btn-light">
                                    <i class="ki-duotone ki-calendar fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                </button>
                                <input type="text" class="form-control form-control-solid {{ $pageId }}-daterange" placeholder="Select Date Range" />
                                <button class="btn btn-icon btn-light {{ $pageId }}-daterange-clear">
                                    <i class="ki-duotone ki-cross fs-3">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <table class="table table-bordered gy-5 gs-7 {{ $pageId }}-table"></table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('modals')
    @include('web.user.parts.modals.messages', ['assignedId' => $pageId . '-modal-messages'])
@endpush

@push('scripts')
    <script type="text/javascript" src="{{ URL::asset('assets/web/user/plugins/datatables/datatables.bundle.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('assets/web/user/js/pages/history.js') }}"></script>
@endpush
