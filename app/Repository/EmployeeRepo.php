<?php

namespace App\Repository;

use App\Models\Employee;
use Exception;

class EmployeeRepo
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function getAllEmployees($perPage, $page, $search = null, $isActive = null)
    {
        return Employee::when($search, function ($query) use ($search) {

            $query->where(function ($inner) use ($search) {

                $inner->where('emp_name', 'like', "%{$search}%")
                    ->orWhere('emp_email', 'like', "%{$search}%")
                    ->orWhere('emp_phone', 'like', "%{$search}%")
                    ->orWhere('emp_address', 'like', "%{$search}%")
                    ->orWhere('emp_designation', 'like', "%{$search}%");
            });
        })
            ->when($isActive !== null, function ($query) use ($isActive) {

                $query->where('emp_status', $isActive);
            })
            ->paginate($perPage, ['*'], 'page', $page);
    }

    
    public function createEmployee(array $data)
    {
        return Employee::create($data);
    }


    public function getEmployeeById($employeeId)
    {
        return Employee::find($employeeId);
    }

    public function updateEmployee(array $data, Employee $employee)
    {
        $employee->update($data);

        return $employee->fresh();
    }

    public function deleteEmployee($employeeId)
    {
        return Employee::find($employeeId)->delete();
    }

    public function restoreEmployee($employeeId)
    {
        return Employee::find($employeeId)->restore();
    }

    public function getDeletedEmployeeById($employeeId)
    {
        return Employee::onlyTrashed()->find($employeeId);
    }
}
