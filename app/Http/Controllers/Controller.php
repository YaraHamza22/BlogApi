<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

abstract class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected function successResponse(
        mixed $data = null,
        string $message = 'Success',
        int $status = 200
    ) {
        return response()->json([
            'status'  => true,
            'message' => $message,
            'data'    => $data,
        ], $status);
    }

    protected function errorResponse(
        string $message = 'Error',
        int $status = 400,
        mixed $errors = null
    ) {
        return response()->json([
            'status'  => false,
            'message' => $message,
            'errors'  => $errors,
        ], $status);
    }

    protected function paginateResponse($resource, $pagination, string $message = 'Success')
    {
        return response()->json([
            'status'  => true,
            'message' => $message,
            'data'    => $resource,
            'meta'    => [
                'current_page' => $pagination->currentPage(),
                'last_page'    => $pagination->lastPage(),
                'per_page'     => $pagination->perPage(),
                'total'        => $pagination->total(),
            ]
        ]);
    }
}
