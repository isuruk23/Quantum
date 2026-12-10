<?php
namespace App\Http\Controllers\Admin;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends BaseModuleController
{
    protected string $model = Student::class;
    protected string $view = 'admin.students';
    protected string $route = 'admin.students';
    protected array $searchFields = ['student_id','first_name','last_name','email','phone','nic_passport'];
    protected array $rules = [
        'student_id'=>['required','string','max:20'],
        'first_name'=>['required','string','max:50'],'last_name'=>['required','string','max:50'],
        'father_name'=>['nullable','string','max:100'],'mother_name'=>['nullable','string','max:100'],
        'email'=>['nullable','email','max:100'],'phone'=>['nullable','string','max:20'],
        'emergency_contact'=>['nullable','string','max:20'],'next_of_kin_name'=>['nullable','string','max:100'],
        'next_of_kin_relationship'=>['nullable','string','max:50'],'next_of_kin_address'=>['nullable','string'],
        'next_of_kin_phone'=>['nullable','string','max:20'],'nic_passport'=>['nullable','string','max:50'],
        'cdc_no'=>['nullable','string','max:50'],'passport_no'=>['nullable','string','max:50'],
        'civil_status'=>['nullable',Rule::in(['Single','Married','Divorced','Widowed','Separated'])],
        'remarks'=>['nullable','string'],'qualification'=>['nullable','string','max:100'],
        'previous_experience'=>['nullable','string'],'address'=>['nullable','string'],
        'date_of_birth'=>['nullable','date'],'gender'=>['nullable',Rule::in(['Male','Female','Other'])],
        'nationality'=>['nullable','string','max:50'],'photo'=>['nullable','image','max:2048'],
        'registration_date'=>['nullable','date'],'status'=>['required',Rule::in(['Active','Inactive','Completed'])],
    ];
    protected function rules(?int $id = null): array {
        $r = parent::rules($id);
        $r['student_id'] = ['required','string','max:20',Rule::unique('students','student_id')->ignore($id)];
        return $r;
    }
    protected function prepareData(Request $request,array $data,$record=null): array {
        if ($request->hasFile('photo')) {
            if ($record && $record->photo) \Illuminate\Support\Facades\Storage::disk('public')->delete($record->photo);
            $data['photo'] = $request->file('photo')->store('students','public');
        } else unset($data['photo']);
        return $data;
    }
}