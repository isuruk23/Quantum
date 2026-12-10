<?php
namespace App\Http\Controllers\Admin;
use App\Models\ExamResult; use App\Models\Examination; use App\Models\Enrollment; use Illuminate\Http\Request;
class ExamResultController extends BaseModuleController {
 protected string $model=ExamResult::class; protected string $view='admin.exam_results'; protected string $route='admin.exam-results';
 protected array $with=['examination','enrollment.student','enrollment.batch']; protected array $rules=[
 'exam_id'=>['required','exists:examinations,id'],'enrollment_id'=>['required','exists:enrollments,id'],
 'marks_obtained'=>['required','numeric','min:0'],'grade'=>['nullable','string','max:5'],'remarks'=>['nullable','string']];
 protected function prepareData(Request $request,array $data,$record=null): array {
  $exam=Examination::findOrFail($data['exam_id']); $enrollment=Enrollment::findOrFail($data['enrollment_id']);
  if($exam->batch_id && (int)$exam->batch_id !== (int)$enrollment->batch_id) throw \Illuminate\Validation\ValidationException::withMessages(['enrollment_id'=>'Student is not enrolled in this examination batch.']);
  if($data['marks_obtained']>$exam->max_marks) throw \Illuminate\Validation\ValidationException::withMessages(['marks_obtained'=>'Marks exceed maximum marks.']);
  $q=ExamResult::where('exam_id',$data['exam_id'])->where('enrollment_id',$data['enrollment_id'])->when($record,fn($q)=>$q->where('id','!=',$record->id));
  if($q->exists()) throw \Illuminate\Validation\ValidationException::withMessages(['enrollment_id'=>'Result already exists.']);
  return $data;
 }
 protected function viewData($record=null): array {return ['examinations'=>Examination::with('batch')->get(),'enrollments'=>Enrollment::with(['student','batch'])->get()];}
}