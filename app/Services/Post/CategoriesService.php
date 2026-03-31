<?php

namespace App\Services\Post;

use App\Models\ContentHeader;
use Illuminate\Http\Request;
use App\Models\Posts;
use App\Models\PostCategories;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\Post\PostRequest;
use App\Facades\Sqids;

class CategoriesService
{
    private function user(){
        return ['id', 'lang','title'];
    }

    public function index(array $filters)
    {
        return PostCategories::with('child')
            ->select($this->user())
            ->get();
    }
}
