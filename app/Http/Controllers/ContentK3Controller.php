<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\K3\ContentK3Request;
use App\Http\Resources\K3\AdminResource;
use App\Http\Resources\K3\UserResource;
use App\Http\Resources\K3\ShowResource;
use App\Models\ContentHeader;
use App\Services\K3\ContentK3Service;

class ContentK3Controller extends Controller
{
    public function __construct(
        protected ContentK3Service $contentK3Service
    ){}

    public function index(Request $request)
    {
        $index = $this->contentK3Service->index($request->all(), false);

        return $this->successResponse(
            AdminResource::collection($index)
        );
    }

    public function indexUser(Request $request)
    {
        $lang = $request->input('lang', 'id');

        if (!in_array($lang, ['id','en'])) {
            return $this->errorResponse('Invalid language', 422);
        };

        $index = $this->contentK3Service->index($request->all(), true);

        return $this->successResponse(
            UserResource::collection($index)
        ); 
    }

    public function store(ContentK3Request $request)
    {
        $header = $this->contentK3Service->store($request);

        return response()->json([
            'message'   => 'Content K3 created successfully',
            'header_id' => $header->id,
        ], 201);
    }


    public function show(ContentHeader $header)
    {   
        $k3 = $header->k3()->with('media')->get();

        if ($k3->isEmpty()) {
            abort(404, 'Content K3 not found');
        }

        return $this->successResponse(
            new ShowResource([
                'header_id' => $header->id,
                'details'   => $k3,
            ])
        );
    }

    public function update(ContentK3Request $request, ContentHeader $header)
    {
        $this->contentK3Service->update($header, $request);
        
        return response()->json([
            'message' => 'Content K3 updated successfully',
        ]);

    }

    public function destroy(int $header)
    {   
        $this->contentK3Service->destroy($header);
        
        return response()->json([
            'message' => 'Content K3 deleted successfully'
        ]);
    }
}
