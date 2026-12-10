<?php
namespace App\Http\Controllers\Admin;
use App\Models\Examination; use App\Models\Batch;
class ExaminationController extends BaseModuleController {
 protected string $model=Examination::class; protected string $view='admin.examinations'; protected string $route='admin.examinations';
 protected array $with=['batch.course']; protected array $searchFields=['exam_name'];
 protected array $rules=['batch_id'=>['required','exists:batches,id'],'exam_name'=>['required','string','max:100'],
 'exam_date'=>['nullable','date'],'max_marks'=>['required','numeric','gt:0']];
 protected function viewData($record=null): array {return ['batches'=>Batch::orderBy('batch_code')->get()];}
}