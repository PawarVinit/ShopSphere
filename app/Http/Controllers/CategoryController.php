<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreCategoryRequest;

class CategoryController extends Controller
{
     function store(StoreCategoryRequest $request)
{
    $validated = $request->validated();

    // We will add category-saving logic here.
}
}
