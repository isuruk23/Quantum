<?php
namespace App\Http\Controllers\Admin;
use App\Models\Attendance; use App\Models\Batch; use App\Models\Enrollment; use Illuminate\Validation\Rule;
class AttendanceController extends BaseModuleController {
 protected string $model=Attendance::class; protected string $view='admin.attendance'; protected string $route='admin.attendance';
 protected array $with=['enrollment.student','enrollment.batch']; protected array $rules=[
 'enrollment_id'=>['required','exists:enrollments,id'],'attendance_date'=>['required','date'],
 'status'=>['required',Rule::in(['Present','Absent','Leave'])],'remarks'=>['nullable','string'],
 'check_in_time'=>['nullable','date_format:H:i'],'check_out_time'=>['nullable','date_format:H:i','after_or_equal:check_in_time']];
 protected function prepareData(\Illuminate\Http\Request $request,array $data,$record=null): array {
  $q=Attendance::where('enrollment_id',$data['enrollment_id'])->whereDate('attendance_date',$data['attendance_date'])->when($record,fn($q)=>$q->where('id','!=',$record->id));
  if($q->exists()) throw \Illuminate\Validation\ValidationException::withMessages(['attendance_date'=>'Attendance already exists for this enrollment and date.']);
  return $data;
 }
 protected function viewData($record=null): array {return ['enrollments'=>Enrollment::with(['student','batch'])->get(),'batches'=>Batch::orderBy('batch_code')->get()];}
}