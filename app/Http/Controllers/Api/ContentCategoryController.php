<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ContentCategoryResource;
use Illuminate\Http\Request;

class ContentCategoryController extends Controller
{
    public function index()
    {
        return apiResourceResponse(ContentCategoryResource::collection(categories()));
    }
}
