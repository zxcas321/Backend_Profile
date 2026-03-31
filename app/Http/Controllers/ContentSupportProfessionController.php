<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContentSupportProfessionStoreRequest;
use App\Http\Requests\ContentSupportProfessionUpdateRequest;
use App\Http\Resources\ContentSupportProfessionResource;
use App\Models\ContentSupportProfession;
use Illuminate\Http\Request;

class ContentSupportProfessionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json([
            'success' => true,
            'message' => 'Content Support Profession info retrieved successfully.',
            'data' => ContentSupportProfessionResource::collection(ContentSupportProfession::all())
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ContentSupportProfessionStoreRequest $request)
    {
        ContentSupportProfession::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Content Support Profession created successfully.'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(ContentSupportProfession $contentSupportProfession)
    {
        return response()->json([   
            'success' => true,
            'message' => 'Content Support Profession retrieved successfully.',
            'data' => new ContentSupportProfessionResource($contentSupportProfession)
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ContentSupportProfession $contentSupportProfession)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ContentSupportProfessionUpdateRequest $request, ContentSupportProfession $contentSupportProfession)
    {
        $contentSupportProfession->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Content Support Profession updated successfully.'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ContentSupportProfession $contentSupportProfession)
    {
        $contentSupportProfession->delete();

        return response()->json([
            'success' => true,
            'message' => 'Content Support Profession deleted successfully.'
        ]);
    }
}
