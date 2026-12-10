<?php
namespace App\Http\Controllers\Admin;
use App\Models\Enrollment; use App\Models\Student; use App\Models\Batch; use Illuminate\Http\Request; use Illuminate\Validation\Rule;
class EnrollmentController extends BaseModuleController {
 protected string $model=Enrollment::class; protected string $view='admin.enrollments'; protected string $route='admin.enrollments';
 protected array $with=['student','batch.course']; protected array $searchFields=[];
 protected array $rules=['student_id'=>['required','exists:students,id'],'batch_id'=>['required','exists:batches,id'],
 'enrollment_date'=>['required','date'],'course_fee'=>['required','numeric','min:0'],
 'discount'=>['nullable','numeric','min:0'],'status'=>['required',Rule::in(['Active','Completed','Dropped'])]];
 protected function prepareData(Request $request,array $data,$record=null): array {
  $data['discount']=$data['discount']??0;
  if($data['discount']>$data['course_fee']) throw \Illuminate\Validation\ValidationException::withMessages(['discount'=>'Discount cannot exceed course fee.']);
  $data['net_fee']=max(0,(float)$data['course_fee']-(float)$data['discount']);
  $duplicate=Enrollment::where('student_id',$data['student_id'])->where('batch_id',$data['batch_id'])->when($record,fn($q)=>$q->where('id','!=',$record->id))->exists();
  if($duplicate) throw \Illuminate\Validation\ValidationException::withMessages(['student_id'=>'Student already enrolled in this batch.']);
  return $data;
 }
 protected function viewData($record=null): array {return ['students'=>Student::orderBy('first_name')->get(),'batches'=>Batch::with('course')->orderBy('batch_code')->get()];}
}