@php
    $partId = 'pt-menu';
@endphp

<div class="aside-menu flex-column-fluid ps-3 pe-1 {{ $partId }}">
    <div
        class="menu menu-sub-indention menu-column menu-rounded menu-title-gray-600 menu-icon-gray-500 menu-active-bg menu-state-primary menu-arrow-gray-500 fw-semibold fs-6 my-5 mt-lg-2 mb-lg-0"
        id="kt_aside_menu" data-kt-menu="true">
        <div class="hover-scroll-y mx-4" id="kt_aside_menu_wrapper" data-kt-scroll="true"
             data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-height="auto"
             data-kt-scroll-wrappers="#kt_aside_menu" data-kt-scroll-offset="20px"
             data-kt-scroll-dependencies="#kt_aside_logo, #kt_aside_footer">
            <div class="menu-item menu-accordion pt-menu-projects">
                <a class="menu-link" href="/user/projects">
                    <span class="menu-icon">
                        <i class="ki-duotone ki-folder fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                    </span>
                    <span class="menu-title">Projects</span>
                </a>
            </div>
            <div class="menu-item menu-accordion pt-menu-documents">
                <a class="menu-link" href="/user/documents">
                    <span class="menu-icon">
                        <i class="ki-duotone ki-document fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                    </span>
                    <span class="menu-title">Documents</span>
                </a>
            </div>
            <div class="menu-item menu-accordion pt-menu-test">
                <a class="menu-link" href="/user/test">
                    <span class="menu-icon">
                        <i class="ki-duotone ki-graph-3 fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                    </span>
                    <span class="menu-title">Test AI</span>
                </a>
            </div>
            <div class="menu-item menu-accordion pt-menu-history">
                <a class="menu-link" href="/user/history">
                    <span class="menu-icon">
                        <i class="ki-duotone ki-message-question fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                            <span class="path3"></span>
                        </i>
                    </span>
                    <span class="menu-title">History</span>
                </a>
            </div>
            <div class="menu-item menu-accordion pt-menu-stats">
                <a class="menu-link" href="/user/stats">
                    <span class="menu-icon">
                        <i class="ki-duotone ki-graph-up fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                            <span class="path3"></span>
                            <span class="path4"></span>
                            <span class="path5"></span>
                            <span class="path6"></span>
                        </i>
                    </span>
                    <span class="menu-title">Stats</span>
                </a>
            </div>
            <div class="menu-item menu-accordion pt-menu-deployment">
                <a class="menu-link" href="/user/deployment">
                    <span class="menu-icon">
                        <i class="ki-duotone ki-code fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                            <span class="path3"></span>
                            <span class="path4"></span>
                        </i>
                    </span>
                    <span class="menu-title">Deployment</span>
                </a>
            </div>
        </div>
    </div>
</div>
