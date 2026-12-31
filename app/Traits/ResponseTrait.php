<?php

namespace App\Traits;

trait ResponseTrait
{

    private function successResponse(string $message, mixed $data = null, int $status = 200)
    {
        return response()->json([
            'message' => $message,
            'success' => true,
            'data' => $data,

        ], $status);
    }

    private function errorResponse(string $message, mixed $error = null, int $status = 400)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'error' => $error
        ], $status);
    }

    private function successResponsePagination(string $message, mixed $data = null, mixed $pagination = null, int $status = 200)
    {
        return response()->json([
            'message' => $message,
            'success' => true,
            'data' => $data,
            'pagination' => $this->paginateData($pagination)
        ], $status);
    }


    private function paginateData($pagination)
    {
        return [
            'current_page' => $pagination->currentPage(),
            'per_page' => $pagination->perPage(),
            'total' => $pagination->total(),
            'last_page' => $pagination->lastPage(),
            'next_page_url' => $pagination->nextPageUrl(),
            'prev_page_url' => $pagination->previousPageUrl(),
        ];
    }


    private function notFound()
    {
        return response()->json([
            'message' => 'No Data Found',
            'success' => false,
        ], 404);
    }

    private function UnAuthorized()
    {
        return response()->json([
            'message' => 'UnAuthorized',
            'success' => false
        ], 401);
    }
}
