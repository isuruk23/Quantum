<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
   public function index(Request $request)
    {
        $courses = Course::orderBy('id', 'desc')->get();

        return view('admin.courses.index', compact('courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_code' => [
                'required',
                'string',
                'max:20',
                'unique:courses,course_code',
            ],
            'course_name' => 'required|string|max:100',
            'duration_value' => 'nullable|integer|min:1',
            'duration_unit' => [
                'required',
                Rule::in(['Days', 'Months', 'Years']),
            ],
            'total_fee' => 'nullable|numeric|min:0|max:99999999.99',
            'registration_fee' => 'required|numeric|min:0|max:99999999.99',
            'payment_plan_type' => [
                'required',
                Rule::in(['Full', 'Auto', 'Custom']),
            ],
            'installment_count' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'status' => [
                'required',
                Rule::in(['Active', 'Inactive']),
            ],
        ]);

        if ($validated['payment_plan_type'] === 'Full') {
            $validated['installment_count'] = 1;
        }

        Course::create($validated);

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'Course created successfully.');
    }

    public function update(Request $request, $course)
    {
        $course = Course::findOrFail($course);

        $validated = $request->validate([
            'course_code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('courses', 'course_code')->ignore($course->id),
            ],
            'course_name' => 'required|string|max:100',
            'duration_value' => 'nullable|integer|min:1',
            'duration_unit' => [
                'required',
                Rule::in(['Days', 'Months', 'Years']),
            ],
            'total_fee' => 'nullable|numeric|min:0|max:99999999.99',
            'registration_fee' => 'required|numeric|min:0|max:99999999.99',
            'payment_plan_type' => [
                'required',
                Rule::in(['Full', 'Auto', 'Custom']),
            ],
            'installment_count' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'status' => [
                'required',
                Rule::in(['Active', 'Inactive']),
            ],
        ]);

        if ($validated['payment_plan_type'] === 'Full') {
            $validated['installment_count'] = 1;
        }

        $course->update($validated);

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'Course updated successfully.');
    }

    public function destroy($course)
    {
        $course = Course::findOrFail($course);

        // Prevent deleting a course that is already assigned to batches.
        if ($course->batches()->exists()) {
            return redirect()
                ->route('admin.courses.index')
                ->with('error', 'This course cannot be deleted because it is assigned to one or more batches.');
        }

        $course->delete();

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}
