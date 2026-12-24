@extends('layouts.admin')

@section('content')

<div class="container-fluid py-3">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Course Management</h4>
            <p class="text-muted mb-0">Manage courses, fees and payment plans.</p>
        </div>

        <button type="button" class="btn btn-primary" onclick="openAddModal()">
            <i class="bi bi-plus-circle me-1"></i> Add New Course
        </button>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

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

    {{-- Course Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h6 class="mb-0 fw-bold">All Courses</h6>
                </div>
                <div class="col-md-6 mt-2 mt-md-0">
                    <input type="text"
                           id="courseSearch"
                           class="form-control"
                           placeholder="Search course code, name or status...">
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="coursesTable">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Course Code</th>
                            <th>Course Name</th>
                            <th>Duration</th>
                            <th>Total Fee</th>
                            <th>Registration Fee</th>
                            <th>Payment Plan</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($courses as $course)
                            <tr>
                                <td class="ps-3">{{ $loop->iteration }}</td>

                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ $course->course_code }}
                                    </span>
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $course->course_name }}
                                    </div>
                                </td>

                                <td>
                                    @if($course->duration_value)
                                        {{ $course->duration_value }}
                                        {{ $course->duration_unit }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    {{ $course->total_fee !== null
                                        ? number_format((float)$course->total_fee, 2)
                                        : '-' }}
                                </td>

                                <td>
                                    {{ number_format((float)$course->registration_fee, 2) }}
                                </td>

                                <td>
                                    @if($course->payment_plan_type === 'Full')
                                        <span class="badge bg-primary">Full Payment</span>
                                    @elseif($course->payment_plan_type === 'Auto')
                                        <span class="badge bg-info text-dark">
                                            Auto ({{ $course->installment_count }})
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            Custom ({{ $course->installment_count }})
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($course->status === 'Active')
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary"
                                            onclick='editCourse(@json($course))'
                                            title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <form action="{{ route('admin.courses.destroy', ['course' => $course->id]) }}"
                                          method="POST"
                                          class="d-inline delete-course-form">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="bi bi-journal-x fs-2 d-block mb-2"></i>
                                    No courses found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-white text-muted small">
            Total Courses: {{ $courses->count() }}
        </div>
    </div>
</div>


{{-- Add/Edit Course Modal --}}
<div class="modal fade" id="courseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="courseModalTitle">
                    <i class="bi bi-journal-plus me-2"></i>Add New Course
                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
            </div>

            <form id="courseForm"
                  action="{{ route('admin.courses.store') }}"
                  method="POST">

                @csrf

                <div id="courseMethod"></div>

                <div class="modal-body">

                    <div class="row g-3">

                        {{-- Course Code --}}
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">
                                Course Code <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="course_code"
                                   id="course_code"
                                   class="form-control"
                                   maxlength="20"
                                   required>
                        </div>

                        {{-- Course Name --}}
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">
                                Course Name <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="course_name"
                                   id="course_name"
                                   class="form-control"
                                   maxlength="100"
                                   required>
                        </div>

                        <div class="col-12">
                            <hr class="my-1">
                            <h6 class="fw-bold text-primary">Course Duration</h6>
                        </div>

                        {{-- Duration --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Duration Value
                            </label>

                            <input type="number"
                                   name="duration_value"
                                   id="duration_value"
                                   class="form-control"
                                   min="1"
                                   placeholder="e.g. 6">
                        </div>

                        {{-- Duration Unit --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Duration Unit <span class="text-danger">*</span>
                            </label>

                            <select name="duration_unit"
                                    id="duration_unit"
                                    class="form-select"
                                    required>
                                <option value="Days">Days</option>
                                <option value="Months" selected>Months</option>
                                <option value="Years">Years</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <hr class="my-1">
                            <h6 class="fw-bold text-primary">Course Fees & Payment Plan</h6>
                        </div>

                        {{-- Total Fee --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Total Course Fee
                            </label>

                            <input type="number"
                                   name="total_fee"
                                   id="total_fee"
                                   class="form-control"
                                   min="0"
                                   step="0.01"
                                   placeholder="0.00">
                        </div>

                        {{-- Registration Fee --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Registration Fee <span class="text-danger">*</span>
                            </label>

                            <input type="number"
                                   name="registration_fee"
                                   id="registration_fee"
                                   class="form-control"
                                   min="0"
                                   step="0.01"
                                   value="0.00"
                                   required>
                        </div>

                        {{-- Payment Plan --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Payment Plan Type <span class="text-danger">*</span>
                            </label>

                            <select name="payment_plan_type"
                                    id="payment_plan_type"
                                    class="form-select"
                                    required>
                                <option value="Full">Full Payment</option>
                                <option value="Auto">Automatic Installments</option>
                                <option value="Custom">Custom Installments</option>
                            </select>
                        </div>

                        {{-- Installment Count --}}
                        <div class="col-md-6"
                             id="installmentCountWrapper"
                             style="display:none;">

                            <label class="form-label fw-semibold">
                                Number of Installments
                                <span class="text-danger">*</span>
                            </label>

                            <input type="number"
                                   name="installment_count"
                                   id="installment_count"
                                   class="form-control"
                                   min="1"
                                   value="1">

                            <small class="text-muted">
                                Number of installments for this course.
                            </small>
                        </div>

                        <div class="col-12">
                            <hr class="my-1">
                            <h6 class="fw-bold text-primary">Other Information</h6>
                        </div>

                        {{-- Description --}}
                        <div class="col-12">
                            <label class="form-label fw-semibold">Description</label>

                            <textarea name="description"
                                      id="description"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Enter course description..."></textarea>
                        </div>

                        {{-- Status --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Status <span class="text-danger">*</span>
                            </label>

                            <select name="status"
                                    id="status"
                                    class="form-select"
                                    required>
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>

                    </div>
                </div>

                <div class="modal-footer bg-light">
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        <span id="saveButtonText">Save Course</span>
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection


@section('scripts')
<script>
    const courseModalElement = document.getElementById('courseModal');
    const courseModal = new bootstrap.Modal(courseModalElement);

    const courseForm = document.getElementById('courseForm');

    const storeUrl = @json(route('admin.courses.store'));

    const updateUrl = @json(
        route('admin.courses.update', ['course' => '__ID__'])
    );

    function toggleInstallmentField() {
        const paymentType = document.getElementById('payment_plan_type').value;
        const wrapper = document.getElementById('installmentCountWrapper');
        const installmentInput = document.getElementById('installment_count');

        if (paymentType === 'Full') {
            wrapper.style.display = 'none';
            installmentInput.value = 1;
            installmentInput.required = false;
        } else {
            wrapper.style.display = 'block';
            installmentInput.required = true;

            if (!installmentInput.value || installmentInput.value < 1) {
                installmentInput.value = 1;
            }
        }
    }

    document.getElementById('payment_plan_type')
        .addEventListener('change', toggleInstallmentField);


    function openAddModal() {
        courseForm.reset();

        courseForm.action = storeUrl;

        document.getElementById('courseMethod').innerHTML = '';

        document.getElementById('courseModalTitle').innerHTML =
            '<i class="bi bi-journal-plus me-2"></i>Add New Course';

        document.getElementById('saveButtonText').textContent = 'Save Course';

        document.getElementById('duration_unit').value = 'Months';
        document.getElementById('registration_fee').value = '0.00';
        document.getElementById('payment_plan_type').value = 'Full';
        document.getElementById('installment_count').value = 1;
        document.getElementById('status').value = 'Active';

        toggleInstallmentField();

        courseModal.show();
    }


    function editCourse(course) {
        courseForm.reset();

        courseForm.action = updateUrl.replace('__ID__', course.id);

        document.getElementById('courseMethod').innerHTML =
            '<input type="hidden" name="_method" value="PUT">';

        document.getElementById('courseModalTitle').innerHTML =
            '<i class="bi bi-pencil-square me-2"></i>Edit Course';

        document.getElementById('saveButtonText').textContent = 'Update Course';

        document.getElementById('course_code').value = course.course_code ?? '';
        document.getElementById('course_name').value = course.course_name ?? '';
        document.getElementById('duration_value').value = course.duration_value ?? '';
        document.getElementById('duration_unit').value = course.duration_unit ?? 'Months';
        document.getElementById('total_fee').value = course.total_fee ?? '';
        document.getElementById('registration_fee').value = course.registration_fee ?? '0.00';
        document.getElementById('payment_plan_type').value = course.payment_plan_type ?? 'Full';
        document.getElementById('installment_count').value = course.installment_count ?? 1;
        document.getElementById('description').value = course.description ?? '';
        document.getElementById('status').value = course.status ?? 'Active';

        toggleInstallmentField();

        courseModal.show();
    }


    // Search table
    document.getElementById('courseSearch').addEventListener('keyup', function () {
        const searchValue = this.value.toLowerCase();

        document.querySelectorAll('#coursesTable tbody tr').forEach(function (row) {
            row.style.display = row.innerText.toLowerCase().includes(searchValue)
                ? ''
                : 'none';
        });
    });


    // Delete confirmation
    document.querySelectorAll('.delete-course-form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!confirm('Are you sure you want to delete this course?')) {
                e.preventDefault();
            }
        });
    });

    toggleInstallmentField();
</script>
@endsection