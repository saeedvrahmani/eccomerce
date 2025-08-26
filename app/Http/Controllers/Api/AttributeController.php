<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AttributeRequest;
use App\Models\Attribute;
use App\Services\AttributeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;


class AttributeController extends Controller
{

    protected AttributeService $attributeService;

    public function __construct(AttributeService $attributeService)
    {

        $this->attributeService = $attributeService;
    }

    public function index(): JsonResponse
    {

        $attributes = $this->attributeService->paginate(15);
        dd($attributes);
        return response()->json($attributes);
    }

    public function store(AttributeRequest $request): JsonResponse
    {

        $attribute = $this->attributeService->create($request->validated());
        return response()->json(
            [
                'message' => ' ویژگی جدید اضافه شد',
                'data' => $attribute
            ], 201

        );
    }


    public function show(Attribute $attribute): JsonResponse
    {
        return response()->json($attribute);
    }


    public function update(AttributeRequest $request, Attribute $attribute): JsonResponse
    {
        $this->attributeService->update($attribute, $request->validated());
        return response()->json([
            'message' => ' ویژگی با موفقیت بروزرسانی شد',
            'data' => $attribute,
        ]);
    }


    public function destroy(Attribute $id):JsonResponse
    {
        $this->attributeService->delete($id);
        return response()->json(
            [
                'message' => 'ویژگی مورد نطر حذف شد',
            ]);
    }
}
