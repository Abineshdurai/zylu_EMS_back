<?php

namespace App\Service;

use App\Repository\EmployeeRepo;
use Exception;

class EmployeeService
{
    /**
     * Create a new class instance.
     */
    public function __construct(private EmployeeRepo $employeeRepo)
    {
        
    }


    public function getAllEmployees($perPage, $page, $search = null, $isActive = null)
    {
        return $this->employeeRepo->getAllEmployees($perPage, $page, $search, $isActive);
    }

    public function createEmployee(array $data)
    {
        $employee = $this->employeeRepo->createEmployee($data);
        return $employee;
    }

    public function getEmployeeById($employeeId)
    {
        return $this->employeeRepo->getEmployeeById($employeeId);
    }

    public function updateEmployeeService(array $data, $employeeId)
    {
        $employee = $this->employeeRepo->getEmployeeById($employeeId);

        if (!$employee) {
            throw new Exception('Employee not found');
        }

        return $this->employeeRepo->updateEmployee($data, $employee);
    }

    public function deleteEmployeeService($employeeId)
    {
        return $this->employeeRepo->deleteEmployee($employeeId);
       
    }

    public function restoreEmployeeService($employeeId)
    {
        $employee = $this->employeeRepo->getDeletedEmployeeById($employeeId);

        if (!$employee) {
            throw new Exception('Employee not found');
        }

        // return $this->employeeRepo->restoreEmployee($employee->id);
        return $employee->restore();
    }
}
