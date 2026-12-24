
@extends('layouts.admin')

@section('content')
<div class="page-card">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

            <div>
                <h4 class="mb-1 fw-bold">Student Management</h4>
                <p class="text-muted mb-0 small">
                    Manage student registrations and information.
                </p>
            </div>

            <button type="button" class="btn btn-primary"
                    onclick="openAddModal()">
                <i class="bi bi-plus-circle me-1"></i>
                Add Student
            </button>

        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Please check the following errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row mb-3">
            <div class="col-md-4">
                <input type="text" id="studentSearch"
                       class="form-control"
                       placeholder="Search students...">
            </div>
        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle" id="studentsTable">

                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Photo</th>
                        <th>Student ID</th>
                        <th>Student Name</th>
                        <th>Passport No.</th>
                        <th>Phone</th>
                        <th>Registration Date</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($students as $student)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>
                                @if($student->profile_photo &&
                                    file_exists(public_path('uploads/students/'.$student->profile_photo)))

                                    <img src="{{ asset('uploads/students/'.$student->profile_photo) }}"
                                         class="student-photo"
                                         alt="Student Photo">

                                @else

                                    <span class="photo-placeholder">
                                        <i class="bi bi-person"></i>
                                    </span>

                                @endif
                            </td>

                            <td class="fw-semibold">
                                {{ $student->student_id }}
                            </td>

                            <td>
                                {{ $student->first_name }} {{ $student->last_name }}
                            </td>

                            <td>{{ $student->passport_no ?? '-' }}</td>

                            <td>{{ $student->phone ?? '-' }}</td>

                            <td>
                                {{ $student->registration_date
                                    ? \Carbon\Carbon::parse($student->registration_date)->format('d - M - Y')
                                    : '-' }}
                            </td>

                            <td>
                                @if($student->status == 'Active')
                                    <span class="badge bg-success">Active</span>
                                @elseif($student->status == 'Completed')
                                    <span class="badge bg-primary">Completed</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>

                            <td class="text-center">

                                <button type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        title="Edit Student"
                                        data-student='@json($student)'
                                        onclick="openEditModal(this)">
                                    <i class="bi bi-pencil-square"></i>
                                </button>

                                <form action="{{ route('admin.students.destroy', $student->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this student?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Delete Student">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                No students found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>


<!-- ADD / EDIT STUDENT MODAL -->

<div class="modal fade" id="studentModal" tabindex="-1">

    <div class="modal-dialog modal-xl modal-dialog-scrollable">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title" id="studentModalTitle">
                    Add New Student
                </h5>

                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>

            </div>

            <form id="studentForm"
                  action="{{ route('admin.students.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <input type="hidden" name="_method" id="formMethod" value="POST">

                <input type="hidden" name="record_id" id="record_id">

                <div class="modal-body">

                    <!-- BASIC INFORMATION -->

                    <div class="section-title">
                        <i class="bi bi-person me-2"></i>
                        Student Information
                    </div>

                    <div class="row g-3">

                        <div class="col-md-4">
                            <label class="form-label">Student ID *</label>
                            <input type="text" name="student_id"
                                   id="student_id" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">First Name *</label>
                            <input type="text" name="first_name"
                                   id="first_name" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Last Name *</label>
                            <input type="text" name="last_name"
                                   id="last_name" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Father Name</label>
                            <input type="text" name="father_name"
                                   id="father_name" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Mother Name</label>
                            <input type="text" name="mother_name"
                                   id="mother_name" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" name="date_of_birth"
                                   id="date_of_birth" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Gender</label>
                            <select name="gender" id="gender" class="form-select">
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Civil Status</label>
                            <select name="civil_status" id="civil_status" class="form-select">
                                <option value="">Select Civil Status</option>
                                <option value="Single">Single</option>
                                <option value="Married">Married</option>
                                <option value="Divorced">Divorced</option>
                                <option value="Widowed">Widowed</option>
                                <option value="Separated">Separated</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Nationality</label>
                            <input type="text" name="nationality"
                                   id="nationality" class="form-control">
                        </div>

                    </div>


                    <!-- CONTACT INFORMATION -->

                    <div class="section-title">
                        <i class="bi bi-telephone me-2"></i>
                        Contact Information
                    </div>

                    <div class="row g-3">

                        <div class="col-md-4">
                            <label class="form-label">Email</label>
                            <input type="email" name="email"
                                   id="email" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone"
                                   id="phone" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Emergency Contact</label>
                            <input type="text" name="emergency_contact"
                                   id="emergency_contact" class="form-control">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Address</label>
                            <textarea name="address" id="address"
                                      class="form-control" rows="2"></textarea>
                        </div>

                    </div>


                    <!-- DOCUMENT INFORMATION -->

                    <div class="section-title">
                        <i class="bi bi-passport me-2"></i>
                        Document Information
                    </div>

                    <div class="row g-3">

                        <div class="col-md-4">
                            <label class="form-label">NIC / Passport</label>
                            <input type="text" name="nic_passport"
                                   id="nic_passport" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Passport Number</label>
                            <input type="text" name="passport_no"
                                   id="passport_no" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">CDC Number</label>
                            <input type="text" name="cdc_no"
                                   id="cdc_no" class="form-control">
                        </div>

                    </div>


                    <!-- NEXT OF KIN -->

                    <div class="section-title">
                        <i class="bi bi-people me-2"></i>
                        Next of Kin Information
                    </div>

                    <div class="row g-3">

                        <div class="col-md-4">
                            <label class="form-label">Next of Kin Name</label>
                            <input type="text" name="next_of_kin_name"
                                   id="next_of_kin_name" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Relationship</label>
                            <input type="text" name="next_of_kin_relationship"
                                   id="next_of_kin_relationship" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Next of Kin Phone</label>
                            <input type="text" name="next_of_kin_phone"
                                   id="next_of_kin_phone" class="form-control">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Next of Kin Address</label>
                            <textarea name="next_of_kin_address"
                                      id="next_of_kin_address"
                                      class="form-control" rows="2"></textarea>
                        </div>

                    </div>


                    <!-- QUALIFICATIONS -->

                    <div class="section-title">
                        <i class="bi bi-mortarboard me-2"></i>
                        Education and Experience
                    </div>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Qualification</label>
                            <input type="text" name="qualification"
                                   id="qualification" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Previous Experience</label>
                            <textarea name="previous_experience"
                                      id="previous_experience"
                                      class="form-control" rows="2"></textarea>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Remarks</label>
                            <textarea name="remarks" id="remarks"
                                      class="form-control" rows="2"></textarea>
                        </div>

                    </div>


                    <!-- REGISTRATION -->

                    <div class="section-title">
                        <i class="bi bi-calendar-check me-2"></i>
                        Registration Information
                    </div>

                    <div class="row g-3">

                        <div class="col-md-4">
                            <label class="form-label">Registration Date</label>
                            <input type="date" name="registration_date"
                                   id="registration_date" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Student Status *</label>
                            <select name="status" id="status"
                                    class="form-select" required>
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                                <option value="Completed">Completed</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Profile Photo</label>
                            <input type="file" name="profile_photo"
                                   id="profile_photo"
                                   class="form-control"
                                   accept="image/jpeg,image/png,image/webp">

                            <small class="text-muted">
                                JPG, JPEG, PNG or WEBP. Maximum 2MB.
                            </small>

                            <div>
                                <img src="" id="photoPreview"
                                     class="preview-photo" alt="Profile Preview">
                            </div>
                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-light"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Save Student
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
@endsection

@section('scripts')
<script>

    const studentModalElement = document.getElementById('studentModal');
    const studentModal = new bootstrap.Modal(studentModalElement);

    const studentForm = document.getElementById('studentForm');

    const storeUrl = @json(route('admin.students.store'));
    const updateUrl = @json(route('admin.students.update', ['student' => '__ID__']));

    const studentFields = [
        'student_id',
        'first_name',
        'last_name',
        'father_name',
        'mother_name',
        'date_of_birth',
        'gender',
        'civil_status',
        'nationality',
        'email',
        'phone',
        'emergency_contact',
        'address',
        'nic_passport',
        'passport_no',
        'cdc_no',
        'next_of_kin_name',
        'next_of_kin_relationship',
        'next_of_kin_phone',
        'next_of_kin_address',
        'qualification',
        'previous_experience',
        'remarks',
        'registration_date',
        'status'
    ];

    function openAddModal() {

        studentForm.reset();

        studentForm.action = storeUrl;

        document.getElementById('formMethod').value = 'POST';
        document.getElementById('record_id').value = '';

        document.getElementById('studentModalTitle').innerText =
            'Add New Student';

        document.getElementById('photoPreview').style.display = 'none';
        document.getElementById('photoPreview').src = '';

        studentModal.show();
    }


    function openEditModal(button) {

        const student = JSON.parse(button.dataset.student);

        studentForm.reset();

        studentForm.action = updateUrl.replace('__ID__', student.id);

        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('record_id').value = student.id;

        document.getElementById('studentModalTitle').innerText =
            'Edit Student Information';

        studentFields.forEach(function(field) {

            const input = document.getElementById(field);

            if (input) {
                input.value = student[field] ?? '';
            }

        });

        const photoPreview = document.getElementById('photoPreview');

        if (student.profile_photo) {
            photoPreview.src = @json(asset('uploads/students')) + '/' +
                encodeURIComponent(student.profile_photo);

            photoPreview.style.display = 'block';
        } else {
            photoPreview.src = '';
            photoPreview.style.display = 'none';
        }

        studentModal.show();
    }


    // Preview newly selected profile photo
    document.getElementById('profile_photo').addEventListener('change', function(event) {

        const file = event.target.files[0];
        const preview = document.getElementById('photoPreview');

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        }

    });


    // Student search
    document.getElementById('studentSearch').addEventListener('keyup', function() {

        const searchValue = this.value.toLowerCase();

        document.querySelectorAll('#studentsTable tbody tr').forEach(function(row) {

            row.style.display = row.innerText.toLowerCase().includes(searchValue)
                ? ''
                : 'none';

        });

    });

</script>
@endsection
