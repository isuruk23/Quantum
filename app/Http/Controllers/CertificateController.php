<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Enrollment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class CertificateController extends Controller
{
    /**
     * Display all issued certificates.
     */
    public function index(Request $request)
    {
        $query = Certificate::query();

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('certificate_no', 'LIKE', "%{$search}%")
                    ->orWhere('student_name', 'LIKE', "%{$search}%")
                    ->orWhere('course_name', 'LIKE', "%{$search}%");
            });
        }

        $certificates = $query
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.certificates.index', compact('certificates'));
    }


    /**
     * Show completed enrollments eligible for certificate issuance.
     */
    public function create()
    {
        $enrollments = Enrollment::with([
            'student',
            'batch.course'
        ])
            ->where('status', 'Completed')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('certificates')
                    ->whereColumn(
                        'certificates.enrollment_id',
                        'enrollments.id'
                    );
            })
            ->orderByDesc('id')
            ->get();

        return view('admin.certificates.create', compact('enrollments'));
    }


    /**
     * Store / issue a new certificate.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'enrollment_id' => [
                'required',
                'integer',
                'exists:enrollments,id'
            ],

            'issue_date' => [
                'required',
                'date'
            ],

            'completion_date' => [
                'required',
                'date',
                'before_or_equal:issue_date'
            ],

            'grade' => [
                'nullable',
                'string',
                'max:10'
            ],

            'final_marks' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100'
            ],

            'certificate_text' => [
                'nullable',
                'string'
            ],
        ]);

        $certificate = DB::transaction(function () use ($validated) {

            /*
             * Lock the enrollment while issuing the certificate.
             */
            $enrollment = Enrollment::with([
                'student',
                'batch.course'
            ])
                ->where('id', $validated['enrollment_id'])
                ->lockForUpdate()
                ->firstOrFail();

            /*
             * Only completed enrollments are eligible.
             */
            if ($enrollment->status !== 'Completed') {
                throw ValidationException::withMessages([
                    'enrollment_id' => 'You can only issue certificates for completed enrollments.'
                ]);
            }

            /*
             * Prevent duplicate certificates.
             */
            $existingCertificate = Certificate::where(
                'enrollment_id',
                $enrollment->id
            )->exists();

            if ($existingCertificate) {
                throw ValidationException::withMessages([
                    'enrollment_id' => 'A certificate has already been issued for this enrollment.'
                ]);
            }

            /*
             * Check student information.
             */
            if (!$enrollment->student) {
                throw ValidationException::withMessages([
                    'enrollment_id' => 'Student information was not found.'
                ]);
            }

            /*
             * Check batch and course information.
             */
            if (!$enrollment->batch || !$enrollment->batch->course) {
                throw ValidationException::withMessages([
                    'enrollment_id' => 'Batch or course information was not found.'
                ]);
            }

            $student = $enrollment->student;
            $course = $enrollment->batch->course;

            $studentName = trim(
                $student->first_name . ' ' . $student->last_name
            );

            $courseName = $course->course_name;

            /*
             * Generate unique certificate number.
             * Example: QSMS-2026-A8F42B91
             */
            do {
                $certificateNo = 'QSMS-' .
                    date('Y') . '-' .
                    strtoupper(Str::random(8));

            } while (
                Certificate::where(
                    'certificate_no',
                    $certificateNo
                )->exists()
            );

            /*
             * Get issuer name from authenticated user.
             */
            $user = auth()->user();

            $issuedBy = 'Administration';

            if ($user) {
                $name = $user->getAttribute('name');

                if (empty($name)) {
                    $name = trim(
                        ($user->getAttribute('first_name') ?? '') . ' ' .
                        ($user->getAttribute('last_name') ?? '')
                    );
                }

                if (!empty($name)) {
                    $issuedBy = $name;
                }
            }

            /*
             * Default certificate text.
             */
            $certificateText = $validated['certificate_text']
                ?? 'This is to certify that the above-named student has successfully completed the course.';

            /*
             * Save certificate.
             */
            return Certificate::create([

                'enrollment_id' => $enrollment->id,

                'student_name' => $studentName,

                'course_name' => $courseName,

                'certificate_no' => $certificateNo,

                'issue_date' => $validated['issue_date'],

                'completion_date' => $validated['completion_date'],

                'grade' => $validated['grade'] ?? null,

                'final_marks' => $validated['final_marks'] ?? null,

                'issued_by' => $issuedBy,

                'certificate_text' => $certificateText,

                'qr_code' => null,

                'uploaded_to_website' => 0,

                'upload_date' => null,

            ]);
        });

        return redirect()
            ->route('admin.certificates.show', $certificate->id)
            ->with('success', 'Certificate issued successfully.');
    }


    /**
     * Display certificate details.
     */
    public function show($id)
    {
        $certificate = Certificate::with([
            'enrollment.student',
            'enrollment.batch.course'
        ])->findOrFail($id);

        return view(
            'admin.certificates.show',
            compact('certificate')
        );
    }


    /**
     * Generate and display certificate PDF in browser.
     */
   public function pdf($id)
{
    $certificate = Certificate::with([
        'enrollment.student',
        'enrollment.batch.course'
    ])->findOrFail($id);

    // dd($certificate);

    $date_of_birth = $certificate->enrollment->student->date_of_birth;
   
    $student = $certificate->enrollment->student;

    // Generate QR code
    $qrCode = QrCode::format('png')
        ->size(300)
        ->margin(1)
        ->errorCorrection('H')
        ->generate(
            route('certificate.verify', [
                'certificate_no' => $certificate->certificate_no
            ])
        );

    // Convert QR code to Base64
    $qr_code = 'data:image/png;base64,' . base64_encode($qrCode);

    $pdf = Pdf::setOptions([
        'isRemoteEnabled' => true,
        'isHtml5ParserEnabled' => true,
        'chroot' => public_path(),
    ])->loadView('admin.certificates.pdf', compact(
        'certificate',
        'qr_code',
        'date_of_birth',
    ));

    $pdf->setPaper('a4', 'landscape');

    return $pdf->stream($certificate->certificate_no . '.pdf');
}


    /**
     * Download certificate PDF.
     */
    public function download($id)
    {
        $certificate = Certificate::with([
            'enrollment.student',
            'enrollment.batch.course'
        ])->findOrFail($id);

        $pdf = Pdf::loadView(
            'admin.certificates.pdf',
            compact('certificate')
        );

        $pdf->setPaper('a4', 'landscape');

        return $pdf->download(
            $certificate->certificate_no . '.pdf'
        );
    }

    public function verify($certificate_no)
    {
        $certificate = Certificate::where('certificate_no', $certificate_no)
            ->with([
                'enrollment.student',
                'enrollment.batch.course'
            ])
            ->first();

    

        if (!$certificate) {
            return view('certificates_verify', [
                'valid' => false,
                'message' => 'Certificate not found or invalid.'
            ]);
        }

        return view('certificates_verify', [
            'valid' => true,
            'certificate' => $certificate
        ]);
    }


    /**
     * Delete an issued certificate.
     */
    public function destroy($id)
    {
        $certificate = Certificate::findOrFail($id);

        $certificate->delete();

        return redirect()
            ->route('admin.certificates.index')
            ->with('success', 'Certificate deleted successfully.');
    }


    public function verifyJson($certificate_no)
    {
        $certificate = Certificate::with([
            'enrollment.student',
            'enrollment.batch.course'
        ])
        ->where('certificate_no', $certificate_no)
        ->first();
       
        if (!$certificate) {
            return response()->json([
                'success' => false,
                'valid' => false,
                'message' => 'No certificate found with this Certificate ID.',
                'id' => $certificate_no,
                'data' => null
            ], 404);
        }

        $enrollment = $certificate->enrollment;
        $student = $enrollment ? $enrollment->student : null;
        $batch = $enrollment ? $enrollment->batch : null;

        // Change passport_number to your actual students table column if different.
        $passportNumber = $student->passport_number
            ?? $student->passport_no
            ?? '-';

        return response()->json([
            'success' => true,
            'valid' => true,
            'message' => 'Certificate successfully verified.',
            'id' => $certificate->certificate_no,

            'data' => [
                'certificate_no' => $certificate->certificate_no,

                'name' => $certificate->student_name,

                'program' => $certificate->enrollment->batch->course->course_name ?? '-',

                'passport_number' => $passportNumber,

                'started_date' => $batch && $batch->start_date
                    ? \Carbon\Carbon::parse($batch->start_date)->format('d - M - Y')
                    : ($enrollment && $enrollment->enrollment_date
                        ? \Carbon\Carbon::parse($enrollment->enrollment_date)->format('d - M - Y')
                        : '-'),

                'completion_date' => $certificate->completion_date
                    ? \Carbon\Carbon::parse($certificate->completion_date)->format('d - M - Y')
                    : '-',

                'issued' => $certificate->issue_date
                    ? \Carbon\Carbon::parse($certificate->issue_date)->format('d - M - Y')
                    : '-',

                'issued_by' => 'Quantum International Campus',
            ]
        ], 200);
    }
}
