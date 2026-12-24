@extends('layouts.admin')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Bulk Student Import</h4>
            <p class="text-muted mb-0">Import multiple student records using a CSV file.</p>
        </div>

        <a href="{{ route('admin.students.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Students
        </a>
    </div>

    {{-- Success message --}}
    @if(session('imported') !== null)
        <div class="alert alert-success">
            <h6 class="fw-bold mb-2">
                <i class="bi bi-check-circle"></i> Import Completed
            </h6>

            Successfully imported:
            <strong>{{ session('imported') }}</strong> students.

            <br>

            Skipped:
            <strong>{{ session('skipped') }}</strong> rows.
        </div>
    @endif

    {{-- General error --}}
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Validation errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Import row errors --}}
    @if(session('import_errors'))
        <div class="card border-danger mb-4">
            <div class="card-header bg-danger text-white">
                <strong>
                    <i class="bi bi-exclamation-triangle"></i>
                    Import Warnings
                </strong>
            </div>

            <div class="card-body">
                <div style="max-height:300px; overflow-y:auto;">
                    <ul class="mb-0">
                        @foreach(session('import_errors') as $error)
                            <li class="mb-1">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <div class="row">

        {{-- Instructions --}}
        <div class="col-lg-5 mb-4">

            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-info-circle text-primary"></i>
                        Import Instructions
                    </h5>

                    <ol class="ps-3 text-muted">
                        <li class="mb-3">
                            Download the CSV template using the button below.
                        </li>

                        <li class="mb-3">
                            Enter student information into the CSV file.
                        </li>

                        <li class="mb-3">
                            Save the completed file in CSV format.
                        </li>

                        <li class="mb-3">
                            Upload the CSV file using the import form.
                        </li>

                        <li>
                            Review the import summary and any skipped rows.
                        </li>
                    </ol>

                    <hr>

                    <a href="{{ route('admin.students.bulk-import.template') }}"
                       class="btn btn-success w-100">
                        <i class="bi bi-download"></i>
                        Download CSV Template
                    </a>

                    <div class="alert alert-warning mt-3 mb-0">
                        <strong>Important:</strong>
                        <ul class="mb-0 mt-2 small">
                            <li>Student ID is required and must be unique.</li>
                            <li>First Name is required.</li>
                            <li>Use YYYY-MM-DD for dates.</li>
                            <li>Duplicate Student IDs will be skipped.</li>
                            <li>Profile photos are not imported through CSV.</li>
                        </ul>
                    </div>

                </div>
            </div>

        </div>

        {{-- Upload form --}}
        <div class="col-lg-7 mb-4">

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-4">
                        <i class="bi bi-file-earmark-arrow-up text-primary"></i>
                        Upload Student CSV
                    </h5>

                    <form action="{{ route('admin.students.bulk-import.store') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="border rounded-3 p-4 text-center bg-light mb-4">

                            <i class="bi bi-filetype-csv text-success"
                               style="font-size:55px;"></i>

                            <h6 class="fw-bold mt-3">
                                Select CSV File
                            </h6>

                            <p class="text-muted small">
                                Supported formats: CSV, TXT
                                <br>
                                Maximum file size: 10 MB
                            </p>

                            <input type="file"
                                   name="csv_file"
                                   id="csv_file"
                                   class="form-control"
                                   accept=".csv,.txt"
                                   required>

                            <div id="selectedFile"
                                 class="text-success small mt-2"></div>

                        </div>

                        <div class="d-flex justify-content-end gap-2">

                            <a href="{{ route('admin.students.index') }}"
                               class="btn btn-light border">
                                Cancel
                            </a>

                            <button type="submit"
                                    class="btn btn-primary"
                                    id="importButton">
                                <i class="bi bi-upload"></i>
                                Import Students
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>

    </div>

</div>

@endsection

@section('scripts')
<script>
    document.getElementById('csv_file').addEventListener('change', function () {
        const file = this.files[0];
        const selectedFile = document.getElementById('selectedFile');

        if (file) {
            selectedFile.innerHTML =
                '<i class="bi bi-file-earmark-check"></i> ' + file.name;
        } else {
            selectedFile.innerHTML = '';
        }
    });

    document.querySelector('form').addEventListener('submit', function () {
        const button = document.getElementById('importButton');

        button.disabled = true;
        button.innerHTML =
            '<span class="spinner-border spinner-border-sm me-2"></span> Importing...';
    });
</script>
@endsection