@php
    $pageId = "pg-stats";
@endphp

@extends('web.user.parts.layout')

@push('styles')
    <link href="{{ URL::asset('assets/web/user/plugins/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css"/>
    <link href="{{ URL::asset('assets/web/user/css/pages/stats.css') }}" rel="stylesheet" type="text/css"/>
@endpush

@section('content')
    <div class="toolbar" id="kt_toolbar">
        <div class="container-fluid d-flex flex-stack flex-wrap flex-sm-nowrap">
            <div class="d-flex flex-column align-items-start justify-content-center flex-wrap me-2">
                <h1 class="text-gray-900 fw-bold my-1 fs-2">Stats</h1>
            </div>
        </div>
    </div>
    <div class="post fs-6 d-flex flex-column-fluid" id="kt_post">
        <div class="container-xxl">
            <div class="row g-0">
                <div class="card">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12 col-sm-auto">
                                <label class="col-form-label">Project: </label>
                            </div>
                            <div class="col-12 col-sm-auto">
                                @include('web.user.parts.inputs.project', ['assignedId' => $pageId . '-input-project'])
                            </div>
                            <div class="col-12 col-sm-auto">
                                <label class="col-form-label">Date Range: </label>
                            </div>
                            <div class="col-12 col-sm-auto">
                                @include('web.user.parts.inputs.daterange', ['assignedId' => $pageId . '-input-daterange'])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-xxl-10 mt-5">
                <div class="col-4 mt-0">
                    <div class="card h-100">
                        <div class="card-body d-flex flex-column align-items-center">
                            <span class="fs-2hx fw-bold text-gray-800 {{ $pageId }}-count-total">
                                <div class="spinner-border"></div>
                            </span>
                            <span class="fs-6 fw-semibold text-gray-500">Total Messages</span>
                        </div>
                    </div>
                </div>
                <div class="col-4 mt-0">
                    <div class="card h-100">
                        <div class="card-body d-flex flex-column align-items-center">
                            <span class="fs-2hx fw-bold text-gray-800 {{ $pageId }}-count-succeed">
                                <div class="spinner-border"></div>
                            </span>
                            <span class="fs-6 fw-semibold text-gray-500">Succeed Responses</span>
                        </div>
                    </div>
                </div>
                <div class="col-4 mt-0">
                    <div class="card h-100">
                        <div class="card-body d-flex flex-column align-items-center">
                            <span class="fs-2hx fw-bold text-gray-800 {{ $pageId }}-count-countries">
                                <div class="spinner-border"></div>
                            </span>
                            <span class="fs-6 fw-semibold text-gray-500">Countries</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-0 mt-5">
                <div class="card">
                    <div class="card-body">
                        <div class="{{ $pageId }}-chart-messages"></div>
                    </div>
                </div>
            </div>
            <div class="row g-0 mt-5">
                <div class="card">
                    <div class="card-body">
                        <div class="{{ $pageId }}-chart-sessions"></div>
                    </div>
                </div>
            </div>
            <div class="row g-0 mt-5">
                <div class="card">
                    <div class="card-body">
                        <div class="{{ $pageId }}-chart-countries"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="text/javascript" src="{{ URL::asset('assets/web/user/plugins/datatables/datatables.bundle.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('assets/web/user/js/pages/stats.js') }}"></script>
@endpush
