<?php
namespace App\Http\Controllers\Admin;
use App\Models\Batch; use App\Models\Course; use Illuminate\Validation\Rule;
class BatchController extends BaseModuleController {
 protected string $model=Batch::class; protected string $view='admin.batches'; protected string $route='admin.batches';
 protected array $with=['course']; protected array $searchFields=['batch_code'];
 protected array $rules=['batch_code'=>['required','string','max:20'],'course_id'=>['required','exists:courses,id'],
 'start_date'=>['nullable','date'],'end_date'=>['nullable','date','after_or_equal:start_date'],
 'class_schedule'=>['nullable','string'],'max_students'=>['nullable','integer','min:1'],
 'status'=>['required',Rule::in(['Active','Inactive','Completed'])]];
 protected function rules(?int $id=null): array {$r=parent::rules($id);$r['batch_code']=['required','string','max:20',Rule::unique('batches','batch_code')->ignore($id)];return $r;}
 protected function viewData($record=null): array {return ['courses'=>Course::orderBy('course_name')->get()];}
}