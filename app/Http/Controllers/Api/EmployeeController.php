<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EmployeeResource;
use App\Models\Employee;

class EmployeeController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Employee::class);

        return EmployeeResource::collection(Employee::with('department')->orderBy('name')->paginate(50));
    }

    public function show(Employee $employee)
    {
        $this->authorize('view', $employee);

        $employee->load('department');

        return new EmployeeResource($employee);
    }
}
