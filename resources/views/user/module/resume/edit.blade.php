@extends('main.layout.main')

@section('content')
    <div class="container mb-4 pb-4">

        <form method="POST" action="{{ route('user.resume.update', $data->id) }}" enctype="multipart/form-data" class="mb-4 pb-4">
            @csrf
            @method('PUT')
            <!-- Nav tabs -->
            @include('user.module.resume.components-edit.nav')

            <!-- Tab panes -->
            <div class="tab-content resume-form-card mt-4" id="resumeTabsContent" style="margin-top:200px !important;">
                <!-- Profile Tab -->
                @include('user.module.resume.components-edit.profile')

                <!-- Skills Tab -->
                @include('user.module.resume.components-edit.skills')

                <!-- Education Tab -->
                @include('user.module.resume.components-edit.education')

                <!-- Experience Tab -->
                @include('user.module.resume.components-edit.experience')

                <!-- Languages Tab -->
                @include('user.module.resume.components-edit.language')

                <!-- Certificates Tab -->
                @include('user.module.resume.components-edit.certificates')

            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-dark mb-4">Save Resume</button>
            </div>
        </form>
    </div>

    @include('user.module.resume.components-edit.script')
@endsection

@push('styles')
<style>
    /* Modern Edit/Create Form Styles */
    .resume-form-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        box-shadow: 0 18px 45px rgba(0, 0, 0, 0.08);
        padding: 24px;
        /* Offset for fixed tabs so content doesn't hide underneath */
        margin-top: 92px;
    }

    /* Fixed top nav pills */
    #resumeTabs.nav.nav-pills {
        gap: 8px;
        position: fixed;
        top: 64px; /* sit below fixed navbar */
        left: 50%;
        transform: translateX(-50%);
        width: min(1100px, calc(100% - 24px));
        z-index: 1000;
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 8px;
        box-shadow: 0 14px 28px rgba(0, 0, 0, 0.08);
        overflow-x: auto;
        white-space: nowrap;
    }
    #resumeTabs::-webkit-scrollbar { height: 6px; }
    #resumeTabs::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 6px; }

    #resumeTabs .nav-item { flex: 0 0 auto; }

    #resumeTabs .nav-link {
        border-radius: 12px;
        padding: 10px 14px;
        color: #2d3748;
        background: transparent;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
        font-weight: 500;
    }
    #resumeTabs .nav-link:hover { background: #f7fafc; transform: translateY(-1px); }
    #resumeTabs .nav-link.active {
        color: #0f766e;
        background: rgba(0, 219, 172, 0.12);
        border: 1px solid #00dbac;
        font-weight: 600;
        box-shadow: 0 6px 14px rgba(0, 219, 172, 0.2);
    }
    #resumeTabs .nav-link.active::after {
        content: '';
        display: block;
        height: 3px;
        background: #00dbac;
        border-radius: 2px;
        margin-top: 6px;
    }

    .resume-form-card .form-group label {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 6px;
    }
    .resume-form-card .form-control,
    .resume-form-card textarea,
    .resume-form-card select {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        box-shadow: none;
        padding: 10px 12px;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .resume-form-card .form-control:focus,
    .resume-form-card textarea:focus,
    .resume-form-card select:focus {
        border-color: #00dbac;
        box-shadow: 0 0 0 3px rgba(0, 219, 172, 0.15);
    }
    .resume-form-card .form-control::placeholder,
    .resume-form-card textarea::placeholder { color: #a0aec0; }
    .resume-form-card .form-group { margin-bottom: 16px; }

    .resume-form-card .tab-pane {
        padding: 8px 4px;
    }

    .resume-form-card .btn-dark {
        background: #0f766e;
        border-color: #0f766e;
        border-radius: 10px;
        font-weight: 600;
        padding: 10px 16px;
    }
    .resume-form-card .btn-dark:hover {
        background: #115e59;
        border-color: #115e59;
    }
</style>
@endpush
