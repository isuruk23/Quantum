
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Certificate Management</h4>
            <p class="text-muted mb-0">Manage and print student course certificates.</p>
        </div>

        <a href="{{ route('admin.certificates.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Issue Certificate
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form method="GET" action="{{ route('admin.certificates.index') }}" class="row g-2 mb-4">
                <div class="col-md-5">
                    <input type="text"
                           name="search"
                           class="form-control"
                           value="{{ request('search') }}"
                           placeholder="Search certificate number, student or course">
                </div>

                <div class="col-md-2">
                    <button class="btn btn-dark w-100" type="submit">
                        <i class="bi bi-search me-1"></i> Search
                    </button>
                </div>

                <div class="col-md-2">
                    <a href="{{ route('admin.certificates.index') }}"
                       class="btn btn-outline-secondary w-100">
                        Reset
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Certificate No.</th>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Completion Date</th>
                            <th>Issue Date</th>
                            <th>Grade</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($certificates as $certificate)
                            <tr>
                                <td>{{ $certificates->firstItem() + $loop->index }}</td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ $certificate->certificate_no }}
                                    </span>
                                </td>

                                <td>{{ $certificate->student_name }}</td>

                                <td>{{ $certificate->course_name }}</td>

                                <td>
                                    {{ $certificate->completion_date
                                        ? $certificate->completion_date->format('d M Y')
                                        : '-' }}
                                </td>

                                <td>
                                    {{ $certificate->issue_date
                                        ? $certificate->issue_date->format('d M Y')
                                        : '-' }}
                                </td>

                                <td>
                                    {{ $certificate->grade ?: '-' }}
                                </td>

                                <td class="text-end">
                                    <a href="{{ route('admin.certificates.show', $certificate->id) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('admin.certificates.pdf', $certificate->id) }}"
                                       target="_blank"
                                       class="btn btn-sm btn-outline-success"
                                       title="Print">
                                        <i class="bi bi-printer"></i>
                                    </a>

                                    <a href="{{ route('admin.certificates.download', $certificate->id) }}"
                                       class="btn btn-sm btn-outline-dark"
                                       title="Download">
                                        <i class="bi bi-download"></i>
                                    </a>

                                    <form action="{{ route('admin.certificates.destroy', $certificate->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this certificate?')">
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
                                <td colspan="8" class="text-center text-muted py-5">
                                    <i class="bi bi-award fs-2 d-block mb-2"></i>
                                    No certificates found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $certificates->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
