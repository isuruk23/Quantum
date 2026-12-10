
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Issue New Certificate</h4>
            <p class="text-muted mb-0">Select a completed enrollment and enter certificate details.</p>
        </div>

        <a href="{{ route('admin.certificates.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            @if($enrollments->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-info-circle fs-1 text-muted"></i>
                    <h5 class="mt-3">No eligible enrollments found</h5>
                    <p class="text-muted">
                        Only completed enrollments without an existing certificate are listed here.
                    </p>
                    <a href="{{ route('admin.certificates.index') }}" class="btn btn-primary">
                        View Certificates
                    </a>
                </div>
            @else

                <form action="{{ route('admin.certificates.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">

                        <div class="col-md-12">
                            <label class="form-label fw-semibold">
                                Select Completed Student <span class="text-danger">*</span>
                            </label>

                            <select name="enrollment_id"
                                    id="enrollment_id"
                                    class="form-select"
                                    required>
                                <option value="">-- Select Student / Course --</option>

                                @foreach($enrollments as $enrollment)
                                    <option value="{{ $enrollment->id }}"
                                            data-student="{{ $enrollment->student->first_name }} {{ $enrollment->student->last_name }}"
                                            data-course="{{ $enrollment->batch->course->course_name }}"
                                            data-batch="{{ $enrollment->batch->batch_code }}"
                                            data-completion="{{ $enrollment->batch->end_date }}"
                                            {{ old('enrollment_id') == $enrollment->id ? 'selected' : '' }}>

                                        {{ $enrollment->student->student_id }}
                                        -
                                        {{ $enrollment->student->first_name }}
                                        {{ $enrollment->student->last_name }}
                                        |
                                        {{ $enrollment->batch->course->course_name }}
                                        |
                                        {{ $enrollment->batch->batch_code }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Student Name</label>
                            <input type="text" id="student_name" class="form-control" readonly>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Course Name</label>
                            <input type="text" id="course_name" class="form-control" readonly>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Batch</label>
                            <input type="text" id="batch_code" class="form-control" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Completion Date <span class="text-danger">*</span>
                            </label>

                            <input type="date"
                                   name="completion_date"
                                   id="completion_date"
                                   class="form-control"
                                   value="{{ old('completion_date') }}"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Certificate Issue Date <span class="text-danger">*</span>
                            </label>

                            <input type="date"
                                   name="issue_date"
                                   class="form-control"
                                   value="{{ old('issue_date', date('Y-m-d')) }}"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Grade</label>

                            <select name="grade" class="form-select">
                                <option value="">Select Grade</option>
                                <option value="A+" {{ old('grade') == 'A+' ? 'selected' : '' }}>A+</option>
                                <option value="A" {{ old('grade') == 'A' ? 'selected' : '' }}>A</option>
                                <option value="B+" {{ old('grade') == 'B+' ? 'selected' : '' }}>B+</option>
                                <option value="B" {{ old('grade') == 'B' ? 'selected' : '' }}>B</option>
                                <option value="C+" {{ old('grade') == 'C+' ? 'selected' : '' }}>C+</option>
                                <option value="C" {{ old('grade') == 'C' ? 'selected' : '' }}>C</option>
                                <option value="Pass" {{ old('grade') == 'Pass' ? 'selected' : '' }}>Pass</option>
                                <option value="Merit" {{ old('grade') == 'Merit' ? 'selected' : '' }}>Merit</option>
                                <option value="Distinction" {{ old('grade') == 'Distinction' ? 'selected' : '' }}>Distinction</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Final Marks (%)</label>

                            <input type="number"
                                   name="final_marks"
                                   class="form-control"
                                   min="0"
                                   max="100"
                                   step="0.01"
                                   value="{{ old('final_marks') }}"
                                   placeholder="e.g. 85.50">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Certificate Description</label>

                            <textarea name="certificate_text"
                                      class="form-control"
                                      rows="3"
                                      placeholder="This is to certify that the above-named student has successfully completed the course.">{{ old('certificate_text', 'This is to certify that the above-named student has successfully completed the course.') }}</textarea>
                        </div>

                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.certificates.index') }}"
                           class="btn btn-light">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-award me-1"></i> Issue Certificate
                        </button>
                    </div>

                </form>

            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const enrollmentSelect = document.getElementById('enrollment_id');

    if (!enrollmentSelect) return;

    function updateEnrollmentDetails() {
        const option = enrollmentSelect.options[enrollmentSelect.selectedIndex];

        document.getElementById('student_name').value =
            option.dataset.student || '';

        document.getElementById('course_name').value =
            option.dataset.course || '';

        document.getElementById('batch_code').value =
            option.dataset.batch || '';

        const completionDate = document.getElementById('completion_date');

        if (option.dataset.completion && !completionDate.value) {
            completionDate.value = option.dataset.completion;
        }
    }

    enrollmentSelect.addEventListener('change', updateEnrollmentDetails);

    if (enrollmentSelect.value) {
        updateEnrollmentDetails();
    }
});
</script>
@endsection
