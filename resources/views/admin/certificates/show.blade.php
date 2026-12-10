
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Certificate Details</h4>
            <p class="text-muted mb-0">
                {{ $certificate->certificate_no }}
            </p>
        </div>

        <a href="{{ route('admin.certificates.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="text-center mb-4">
                <i class="bi bi-award text-primary" style="font-size: 55px;"></i>
                <h4 class="mt-2">Certificate Issued Successfully</h4>
                <p class="text-muted">The certificate is ready to print or download.</p>
            </div>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="text-muted small">Certificate Number</label>
                    <div class="fw-bold">{{ $certificate->certificate_no }}</div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Student Name</label>
                    <div class="fw-bold">{{ $certificate->student_name }}</div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Course</label>
                    <div class="fw-bold">{{ $certificate->course_name }}</div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Enrollment ID</label>
                    <div class="fw-bold">{{ $certificate->enrollment_id }}</div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Completion Date</label>
                    <div class="fw-bold">
                        {{ $certificate->completion_date?->format('d F Y') ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Issue Date</label>
                    <div class="fw-bold">
                        {{ $certificate->issue_date?->format('d F Y') ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Grade</label>
                    <div class="fw-bold">{{ $certificate->grade ?: '-' }}</div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Final Marks</label>
                    <div class="fw-bold">
                        {{ $certificate->final_marks !== null
                            ? number_format((float) $certificate->final_marks, 2) . '%'
                            : '-' }}
                    </div>
                </div>

                <div class="col-md-12">
                    <label class="text-muted small">Issued By</label>
                    <div class="fw-bold">{{ $certificate->issued_by ?: '-' }}</div>
                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-center flex-wrap gap-2">

                <a href="{{ route('admin.certificates.pdf', $certificate->id) }}"
                   target="_blank"
                   class="btn btn-primary">
                    <i class="bi bi-printer me-1"></i> Print Certificate
                </a>

                <a href="{{ route('admin.certificates.download', $certificate->id) }}"
                   class="btn btn-success">
                    <i class="bi bi-download me-1"></i> Download PDF
                </a>

                <a href="{{ route('admin.certificates.index') }}"
                   class="btn btn-outline-secondary">
                    Certificate List
                </a>

            </div>

        </div>
    </div>
</div>
@endsection
