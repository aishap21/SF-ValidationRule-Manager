<?php

namespace App\Http\Controllers;

use App\Services\ValidationRuleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ValidationRuleController extends Controller
{
    protected ValidationRuleService $service;

    public function __construct(ValidationRuleService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $rules = $this->service->getAccountValidationRules();
        return view('validation-rules', ['rules' => $rules]);
    }



    
    
public function toggle(Request $request, string $id)
{
    $active = $request->boolean('active');
    $status = $this->service->toggleRule($id, $active);

    return redirect('/validation-rules');
}
}