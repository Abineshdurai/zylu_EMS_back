<?php

namespace App\Http\Controllers;

use App\Models\Employees\Employee;
use App\Service\EmployeeService;
use Illuminate\Http\Request;
use App\Traits\ResponseTrait;
use App\Http\Requests\Employee\AddEmployeeRequest;
use App\Http\Requests\Employee\UpdateEmployeeRequest;
use Exception;

class EmployeeController extends Controller
{
    use ResponseTrait;

    public function __construct(private EmployeeService $employeeService) {}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $perPage = request()->query('per_page', 10);
            $page = request()->query('page', 1);
            $search = request()->query('search', '');
            $isActive = request()->query('isActive', null);
            $employees = $this->employeeService->getAllEmployees($perPage, $page, $search, $isActive);
            return $this->successResponsePagination(
                message: 'Employees retrieved successfully',
                data: $employees->items(),
                pagination: $employees
            );
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(AddEmployeeRequest $request)
    {
        try {
            $validatedData = $request->validated();
            $employee = $this->employeeService->createEmployee($validatedData);
            return $this->successResponse('Employee created successfully', $employee, 201);
        } catch (Exception $e) {
            return $this->errorResponse('Failed to create employee', 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function getEmployyeById($employeeId)
    {
        try {
            $employee = $this->employeeService->getEmployeeById($employeeId);
            if (!$employee) {
                return $this->errorResponse('Employee not found', 404);
            }
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
        return $this->successResponse('Employee retrieved successfully', $employee);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function update(UpdateEmployeeRequest $request)
    {
        try {
            $employeeId = $request->query('employeeId');
            $validatedData = $request->validated();
            $employee = $this->employeeService->updateEmployeeService(
                $validatedData,
                $employeeId
            );
            return $this->successResponse(
                message: 'Employee updated successfully',
                data: $employee
            );
        } catch (Exception $e) {
            return $this->errorResponse(
                $e->getMessage(),
                500
            );
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        try {
            $employeeId = $request->query('employeeId');
            $employee = $this->employeeService->deleteEmployeeService($employeeId);
            return $this->successResponse('Employee deleted successfully');
        } catch (Exception $e) {
            return $this->errorResponse('Failed to delete employee', 500);
        }
    }

    public function restore(Request $request)
    {
        try{
            $employeeId = $request->query('employeeId');
            $employee = $this->employeeService->restoreEmployeeService($employeeId);
            return $this->successResponse('Employee restored successfully', $employee);
        } catch (Exception $e) {
            return $this->errorResponse(
                message: 'Failed to restore employee', 
                status: 500,
                error: $e->getMessage());
        }
    }
}
