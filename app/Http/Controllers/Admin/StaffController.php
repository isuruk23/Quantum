<?php
namespace App\Http\Controllers\Admin;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StaffController extends BaseModuleController
{
    protected string $model=Staff::class; protected string $view='admin.staff'; protected string $route='admin.staff';
    protected array $searchFields=['staff_id','username','first_name','last_name','email','phone'];
    protected array $rules=[
        'staff_id'=>['required','string','max:20'],'username'=>['nullable','string','max:50'],
        'password'=>['nullable','string','min:8','confirmed'],
        'role'=>['required',Rule::in(['custom','admin','manager','teacher','accountant','receptionist'])],
        'permissions'=>['nullable'],'is_active'=>['nullable','boolean'],
        'first_name'=>['required','string','max:50'],'last_name'=>['required','string','max:50'],
        'email'=>['nullable','email','max:100'],'phone'=>['nullable','string','max:20'],
        'position'=>['nullable','string','max:100'],'hire_date'=>['nullable','date'],
        'salary'=>['nullable','numeric','min:0'],'status'=>['required',Rule::in(['Active','Inactive'])],
    ];
    protected function rules(?int $id=null): array {
        $r=parent::rules($id);
        $r['staff_id']=['required','string','max:20',Rule::unique('staff','staff_id')->ignore($id)];
        $r['username']=['nullable','string','max:50',Rule::unique('staff','username')->ignore($id)];
        $r['email']=['nullable','email','max:100',Rule::unique('staff','email')->ignore($id)];
        if (!$id) $r['password']=['required','string','min:8','confirmed'];
        return $r;
    }
    protected function prepareData(Request $request,array $data,$record=null): array {
        if (!empty($data['password'])) $data['password']=Hash::make($data['password']); else unset($data['password']);
        $data['is_active']=$request->boolean('is_active');
        return $data;
    }
}