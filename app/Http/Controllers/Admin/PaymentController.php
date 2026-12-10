<?php
namespace App\Http\Controllers\Admin;
use App\Models\Payment; use App\Models\Enrollment; use Illuminate\Validation\Rule;
class PaymentController extends BaseModuleController {
 protected string $model=Payment::class; protected string $view='admin.payments'; protected string $route='admin.payments';
 protected array $with=['enrollment.student','enrollment.batch']; protected array $searchFields=['receipt_no'];
 protected array $rules=['enrollment_id'=>['required','exists:enrollments,id'],'payment_date'=>['nullable','date'],'due_date'=>['nullable','date'],
 'payment_status'=>['required',Rule::in(['Paid','Pending','Overdue'])],'amount'=>['required','numeric','gt:0'],
 'payment_type'=>['required',Rule::in(['Registration','Full','Installment','CreditNote'])],
 'installment_no'=>['nullable','integer','min:1'],'receipt_no'=>['nullable','string','max:50'],'remarks'=>['nullable','string']];
 protected function rules(?int $id=null): array {$r=parent::rules($id);$r['receipt_no']=['nullable','string','max:50',Rule::unique('payments','receipt_no')->ignore($id)];return $r;}
 protected function prepareData(\Illuminate\Http\Request $request,array $data,$record=null): array {if($data['payment_status']==='Paid' && empty($data['payment_date']))$data['payment_date']=now()->toDateString();return $data;}
 protected function viewData($record=null): array {return ['enrollments'=>Enrollment::with(['student','batch'])->get()];}
}