
@extends('layouts.web')


  @section('content')
<div class="verification-wrapper">

    <div class="verification-card">

        <div class="verification-header">
            <h2>QUANTUM INTERNATIONAL CAMPUS</h2>
            <p>Certificate Authenticity Verification</p>
        </div>

        <div class="verification-body">

            @if($valid && isset($certificate))

                @php
                    $enrollment = $certificate->enrollment;
                    $student = $enrollment ? $enrollment->student : null;
                    $batch = $enrollment ? $enrollment->batch : null;

                    $passportNumber = $student->passport_number
                        ?? $student->passport_no
                        ?? '-';

                    $startedDate = $batch && $batch->start_date
                        ? \Carbon\Carbon::parse($batch->start_date)->format('d - M - Y')
                        : ($enrollment && $enrollment->enrollment_date
                            ? \Carbon\Carbon::parse($enrollment->enrollment_date)->format('d - M - Y')
                            : '-');
                @endphp

                <div class="status-section">

                    <div class="status-icon status-valid">
                        <i class="fas fa-check"></i>
                    </div>

                    <div class="status-title text-success">
                        Certificate Verified
                    </div>

                    <div class="status-description">
                        This certificate is valid and officially registered
                        with Quantum International Campus.
                    </div>

                    <span class="valid-badge">
                        <i class="fas fa-shield-check me-1"></i>
                        VALID CERTIFICATE
                    </span>

                </div>

                <h5 class="details-heading">
                    <i class="fas fa-certificate me-2"></i>
                    Certificate Information
                </h5>

                <div class="details-grid">

                    <div class="detail-item">
                        <span class="detail-label">Certificate ID</span>
                        <span class="detail-value certificate-id">
                            {{ $certificate->certificate_no }}
                        </span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Student Name</span>
                        <span class="detail-value">
                            {{ $certificate->student_name ?? '-' }}
                        </span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Programme Name</span>
                        <span class="detail-value">
                            {{ $certificate->course_name ?? '-' }}
                        </span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Passport Number</span>
                        <span class="detail-value">
                            {{ $passportNumber }}
                        </span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Started Date</span>
                        <span class="detail-value">
                            {{ $startedDate }}
                        </span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Completed Date</span>
                        <span class="detail-value">
                            {{ $certificate->completion_date
                                ? \Carbon\Carbon::parse($certificate->completion_date)->format('d - M - Y')
                                : '-' }}
                        </span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Date Issued</span>
                        <span class="detail-value">
                            {{ $certificate->issue_date
                                ? \Carbon\Carbon::parse($certificate->issue_date)->format('d - M - Y')
                                : '-' }}
                        </span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Issued By</span>
                        <span class="detail-value">
                            Quantum International Campus
                        </span>
                    </div>

                </div>

                <div class="verification-note">
                    <i class="fas fa-info-circle me-2"></i>
                    This is a computer-generated certificate verification.
                    The above certificate details have been matched against
                    the official Quantum International Campus registry.
                </div>

            @else

                <div class="status-section">

                    <div class="status-icon status-invalid">
                        <i class="fas fa-times"></i>
                    </div>

                    <div class="status-title text-danger">
                        Certificate Not Verified
                    </div>

                    <div class="status-description">
                        {{ $message ?? 'Certificate not found or invalid.' }}
                    </div>

                </div>

                <div class="alert alert-danger text-center">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    We could not verify this certificate in our official registry.
                    Please check the Certificate ID or contact the campus.
                </div>

            @endif

        </div>

        <div class="verification-footer">
            &copy; {{ date('Y') }} Quantum International Campus.
            All Rights Reserved.
        </div>

    </div>

</div>

    @endsection

    @section('scripts')

  @endsection