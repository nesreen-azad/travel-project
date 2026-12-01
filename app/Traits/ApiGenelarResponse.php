<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

trait ApiGenelarResponse{
    protected function coreResponse(bool $success,mixed $data =null  ,int $statusCode =Response::HTTP_OK):JsonResponse{
        return response()->json([
            'success'=>$success,
            'data'=>$data,
        ],$statusCode);
    }

    protected function success(mixed $data=[]):JsonResponse{
        return $this->coreResponse(true,$data,Response::HTTP_OK);
    }

    protected function created(mixed $data=[]):JsonResponse{
        return $this->coreResponse(true,Response::HTTP_CREATED);
    }

    protected function noContent():JsonResponse{
        return $this->coreResponse(true,Response::HTTP_NO_CONTENT);
    }

    protected function error(int $statusCode =Response::HTTP_BAD_GATEWAY ):JsonResponse{
        return $this->coreResponse(false,$statusCode);
    }

    protected function unauthorized():JsonResponse{
        return $this->error(Response::HTTP_UNAUTHORIZED);
    }

}
