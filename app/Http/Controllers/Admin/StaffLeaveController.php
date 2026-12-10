<?php
namespace App\Http\Controllers\Admin;
use App\Models\StaffLeave; use App\Models\Staff; use Illuminate\Validation\Rule;
class StaffLeaveController extends BaseModuleController {
 protected string $model=StaffLeave::class; protected string $view='admin.staff_leaves'; protected string $route='admin.staff-leaves';
 protected array $with=['staff']; protected array $rules=['staff_id'=>['required','exists:staff,id'],'leave_date'=>['required','date'],
 'leave_type'=>['required',Rule::in(['Sick','Casual','Earned','Other'])],'remarks'=>['nullable','string']];
 protected function viewData($record=null): array {return ['staffMembers'=>Staff::orderBy('first_name')->get()];}
}