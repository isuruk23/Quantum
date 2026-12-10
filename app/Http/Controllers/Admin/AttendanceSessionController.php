<?php
namespace App\Http\Controllers\Admin;
use App\Models\AttendanceSession; use App\Models\Batch; use App\Models\Staff; use Illuminate\Http\Request; use Illuminate\Validation\Rule;
class AttendanceSessionController extends BaseModuleController {
 protected string $model=AttendanceSession::class; protected string $view='admin.attendance_sessions'; protected string $route='admin.attendance-sessions';
 protected array $with=['batch.course','creator']; protected array $rules=['batch_id'=>['required','exists:batches,id'],'session_date'=>['required','date'],
 'session_type'=>['required',Rule::in(['Morning','Afternoon','Full Day'])],'start_time'=>['nullable','date_format:H:i'],
 'end_time'=>['nullable','date_format:H:i'],'created_by'=>['nullable','exists:staff,id']];
 protected function prepareData(Request $request,array $data,$record=null): array {
  $q=AttendanceSession::where('batch_id',$data['batch_id'])->whereDate('session_date',$data['session_date'])->where('session_type',$data['session_type'])->when($record,fn($q)=>$q->where('id','!=',$record->id));
  if($q->exists()) throw \Illuminate\Validation\ValidationException::withMessages(['session_date'=>'Session already exists.']);
  return $data;
 }
 protected function viewData($record=null): array {return ['batches'=>Batch::orderBy('batch_code')->get(),'staffMembers'=>Staff::orderBy('first_name')->get()];}
}