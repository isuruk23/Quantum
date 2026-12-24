<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class StudentController extends Controller
{
   private function uploadProfilePhoto($file)
    {
        $uploadPath = public_path('uploads/students');

        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        // Maximum filename length is 15 characters, within VARCHAR(20).
        $extension = strtolower($file->getClientOriginalExtension());
        $filename = Str::random(10) . '.' . $extension;

        $file->move($uploadPath, $filename);

        return $filename;
    }

    private function deleteProfilePhoto($filename)
    {
        if (!$filename) {
            return;
        }

        $path = public_path('uploads/students/' . basename($filename));

        if (File::exists($path)) {
            File::delete($path);
        }
    }

    public function index(Request $request)
    {
        $students = Student::orderBy('id', 'desc')->get();

        return view('admin.students.index', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => [
                'required',
                'string',
                'max:20',
                'unique:students,student_id',
            ],

            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',

            'father_name' => 'nullable|string|max:100',
            'mother_name' => 'nullable|string|max:100',

            'email' => 'nullable|email|max:100',
            'phone' => 'nullable|string|max:20',
            'emergency_contact' => 'nullable|string|max:20',

            'next_of_kin_name' => 'nullable|string|max:100',
            'next_of_kin_relationship' => 'nullable|string|max:50',
            'next_of_kin_address' => 'nullable|string',
            'next_of_kin_phone' => 'nullable|string|max:20',

            'nic_passport' => 'nullable|string|max:50',
            'cdc_no' => 'nullable|string|max:50',
            'passport_no' => 'nullable|string|max:50',

            'civil_status' => [
                'nullable',
                Rule::in(['Single', 'Married', 'Divorced', 'Widowed', 'Separated']),
            ],

            'remarks' => 'nullable|string',
            'qualification' => 'nullable|string|max:100',
            'previous_experience' => 'nullable|string',
            'address' => 'nullable|string',

            'date_of_birth' => 'nullable|date',

            'gender' => [
                'nullable',
                Rule::in(['Male', 'Female', 'Other']),
            ],

            'nationality' => 'nullable|string|max:50',
            'registration_date' => 'nullable|date',

            'status' => [
                'required',
                Rule::in(['Active', 'Inactive', 'Completed']),
            ],

            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        unset($validated['profile_photo']);

        if ($request->hasFile('profile_photo')) {
            $validated['profile_photo'] = $this->uploadProfilePhoto(
                $request->file('profile_photo')
            );
        }

        Student::create($validated);

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Student added successfully.');
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'student_id' => [
                'required',
                'string',
                'max:20',
                Rule::unique('students', 'student_id')->ignore($student->id),
            ],

            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',

            'father_name' => 'nullable|string|max:100',
            'mother_name' => 'nullable|string|max:100',

            'email' => 'nullable|email|max:100',
            'phone' => 'nullable|string|max:20',
            'emergency_contact' => 'nullable|string|max:20',

            'next_of_kin_name' => 'nullable|string|max:100',
            'next_of_kin_relationship' => 'nullable|string|max:50',
            'next_of_kin_address' => 'nullable|string',
            'next_of_kin_phone' => 'nullable|string|max:20',

            'nic_passport' => 'nullable|string|max:50',
            'cdc_no' => 'nullable|string|max:50',
            'passport_no' => 'nullable|string|max:50',

            'civil_status' => [
                'nullable',
                Rule::in(['Single', 'Married', 'Divorced', 'Widowed', 'Separated']),
            ],

            'remarks' => 'nullable|string',
            'qualification' => 'nullable|string|max:100',
            'previous_experience' => 'nullable|string',
            'address' => 'nullable|string',

            'date_of_birth' => 'nullable|date',

            'gender' => [
                'nullable',
                Rule::in(['Male', 'Female', 'Other']),
            ],

            'nationality' => 'nullable|string|max:50',
            'registration_date' => 'nullable|date',

            'status' => [
                'required',
                Rule::in(['Active', 'Inactive', 'Completed']),
            ],

            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        unset($validated['profile_photo']);

        if ($request->hasFile('profile_photo')) {

            $oldPhoto = $student->profile_photo;

            $validated['profile_photo'] = $this->uploadProfilePhoto(
                $request->file('profile_photo')
            );

            $student->update($validated);

            // Delete the previous image after the new image is saved.
            $this->deleteProfilePhoto($oldPhoto);

        } else {
            $student->update($validated);
        }

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Student updated successfully.');
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);

        $this->deleteProfilePhoto($student->profile_photo);

        $student->delete();

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Student deleted successfully.');
    }


    public function bulkImportForm()
    {
        return view('admin.students.bulk-import');
    }

    public function downloadTemplate()
    {
        $headers = [
            'student_id',
            'first_name',
            'last_name',
            'father_name',
            'mother_name',
            'email',
            'phone',
            'emergency_contact',
            'next_of_kin_name',
            'next_of_kin_relationship',
            'next_of_kin_address',
            'next_of_kin_phone',
            'nic_passport',
            'cdc_no',
            'passport_no',
            'civil_status',
            'remarks',
            'qualification',
            'previous_experience',
            'address',
            'date_of_birth',
            'gender',
            'nationality',
            'registration_date',
            'status'
        ];

        $callback = function () use ($headers) {
            $file = fopen('php://output', 'w');

            // UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, $headers);

            // Example row
            fputcsv($file, [
                'STU0001',
                'John',
                'Perera',
                'David Perera',
                'Mary Perera',
                'john@example.com',
                '0771234567',
                '0711234567',
                'David Perera',
                'Father',
                'Colombo, Sri Lanka',
                '0711234567',
                '123456789V',
                '',
                'N1234567',
                'Single',
                '',
                'GCE A/L',
                '',
                'Colombo',
                '2000-05-15',
                'Male',
                'Sri Lankan',
                '2026-12-24',
                'Active'
            ]);

            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="student_import_template.csv"',
        ]);
    }

    public function bulkImport(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:10240',
        ]);

        $filePath = $request->file('csv_file')->getRealPath();
        $handle = fopen($filePath, 'r');

        if (!$handle) {
            return back()->with('error', 'Unable to read the uploaded CSV file.');
        }

        $headers = fgetcsv($handle, 0, ',', '"', '\\');

        if (!$headers) {
            fclose($handle);

            return back()->with('error', 'The CSV file is empty.');
        }

        // Remove UTF-8 BOM and normalize headers
        $headers = array_map(function ($header) {
            $header = preg_replace('/^\xEF\xBB\xBF/', '', $header);

            return strtolower(trim($header));
        }, $headers);

        $allowedFields = [
            'student_id',
            'first_name',
            'last_name',
            'father_name',
            'mother_name',
            'email',
            'phone',
            'emergency_contact',
            'next_of_kin_name',
            'next_of_kin_relationship',
            'next_of_kin_address',
            'next_of_kin_phone',
            'nic_passport',
            'cdc_no',
            'passport_no',
            'civil_status',
            'remarks',
            'qualification',
            'previous_experience',
            'address',
            'date_of_birth',
            'gender',
            'nationality',
            'registration_date',
            'status',
        ];

        $imported = 0;
        $skipped = 0;
        $errors = [];
        $seenStudentIds = [];

        $rowNumber = 1;

        DB::beginTransaction();

        try {
            while (($row = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
                $rowNumber++;

                // Skip completely empty rows
                if (count(array_filter($row, function ($value) {
                    return trim((string) $value) !== '';
                })) === 0) {
                    continue;
                }

                // Match CSV values with header names
                $data = [];

                foreach ($headers as $index => $header) {
                    if (in_array($header, $allowedFields)) {
                        $data[$header] = isset($row[$index])
                            ? trim($row[$index])
                            : null;
                    }
                }

                // Required fields
                if (empty($data['student_id']) || empty($data['first_name'])) {
                    $errors[] = "Row {$rowNumber}: Student ID and First Name are required.";
                    $skipped++;
                    continue;
                }

                // Check duplicate Student ID in database
                if (Student::where('student_id', $data['student_id'])->exists()) {
                    $errors[] = "Row {$rowNumber}: Student ID {$data['student_id']} already exists.";
                    $skipped++;
                    continue;
                }

                // Check duplicate Student ID in the uploaded CSV
                if (isset($seenStudentIds[$data['student_id']])) {
                    $errors[] = "Row {$rowNumber}: Duplicate Student ID {$data['student_id']} in CSV.";
                    $skipped++;
                    continue;
                }

                $seenStudentIds[$data['student_id']] = true;

                // Normalize empty values
                foreach ($data as $key => $value) {
                    if ($value === '') {
                        $data[$key] = null;
                    }
                }

                // Validate email when supplied
                if (!empty($data['email']) &&
                    !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                    $errors[] = "Row {$rowNumber}: Invalid email address.";
                    $skipped++;
                    continue;
                }

                // Validate and normalize dates
                foreach (['date_of_birth', 'registration_date'] as $dateField) {
                    if (!empty($data[$dateField])) {
                        try {
                            $data[$dateField] = Carbon::parse($data[$dateField])
                                ->format('Y-m-d');
                        } catch (\Exception $e) {
                            $errors[] = "Row {$rowNumber}: Invalid {$dateField}. Use YYYY-MM-DD.";
                            continue 2;
                        }
                    }
                }

                // Only import fields included in the CSV
                $studentData = array_intersect_key(
                    $data,
                    array_flip($allowedFields)
                );

                Student::create($studentData);

                $imported++;
            }

            fclose($handle);

            DB::commit();

        } catch (\Exception $e) {
            fclose($handle);

            DB::rollBack();

            return back()->with('error', 'Import failed: ' . $e->getMessage());
        }

        return redirect()
            ->route('admin.students.bulk-import')
            ->with('imported', $imported)
            ->with('skipped', $skipped)
            ->with('import_errors', $errors);
    }

    public function show($id)
    {
        $student = Student::findOrFail($id);

        return view('admin.students.show', compact('student'));
    }

}