<?php

namespace App\Services\Post;

use App\Models\ContentHeader;
use Illuminate\Http\Request;
use App\Models\Posts;
use App\Models\PostCategories;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\Post\PostRequest;
use App\Facades\Sqids;

class PostService
{
    private function user(bool $user){
        return $user
            ? [
                'id','slug','title','body','published_at', 'post_category_id'
            ]
            : [
                'id', 'post_category_id', 'title', 'body',
                'slug', 'is_published', 'published_at', 
                'created_by', 'updated_by',
            ];
    }

    public function index(array $filters, bool $user)
    {
        $lang = $user ? ($filters['lang'] ?? 'id') : 'id';

        $query = Posts::with('header', 'media', 'parent')
            ->select($this->user($user))
            ->whereHas('parent', function ($q) use ($lang) {
                $q->where('lang', $lang);
            });
            
        return $query->get();
    }

    public function showBySlug(array $filters, string $slug)
    {
        return Posts::with(['parent', 'media', 'header'])
            ->select($this->user(true))
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();
    }

    public function store(PostRequest $request): ContentHeader
    {
        return DB::transaction(function () use ($request) {
            $details = $request->validated()['details'];
            $header  = ContentHeader::create([]);

            foreach ($details as $index => $detail) {
                $post = new Posts([
                    'owned_id'         => $request->header('X-User-ID'),
                    'lang'             => $detail['lang'],
                    'post_category_id' => $detail['post_category_id'],
                    'title'            => $detail['title'],
                    'slug'             => $detail['slug'],
                    'body'             => $detail['body'],
                    'is_published'     => $request->boolean('is_published'),
                    'published_at'     => $request->input('published_at'),
                    'created_by'       => $request->header('X-Username'),
                    'updated_by'       => $request->header('X-Username'),
                ]);

                $header->posts()->save($post);

                if ($request->hasFile("details.$index.banner")) {
                    $post->addMedia(
                        $request->file("details.$index.banner")
                    )->toMediaCollection('banner', 's3');
                }
            }
            return $header;
        });
    }

    public function update(ContentHeader $header, PostRequest $request): void
    {
        $details = $request->validated()['details'];

        DB::transaction(function () use ($header, $details, $request) {

            foreach ($details as $index => $detail) {
                $lang = strtolower(trim($detail['lang']));

                $post = $header->posts()->whereHas('parent', function ($q) use ($lang) {
                        $q->where('post_categories.lang', $lang);
                    })->first();

                if ($post) {
                    $post->update([
                        'post_category_id' => $detail['post_category_id'],
                        'title'            => $detail['title'],
                        'slug'             => $detail['slug'],
                        'body'             => $detail['body'],
                        'is_published'     => $request->boolean('is_published'),
                        'published_at'     => $request->input('published_at'),
                        'updated_by'       => $request->header('X-Username') ?? null,
                    ]);
                } else {
                    $post = new Posts([
                        'lang'             => $lang,
                        'post_category_id' => $categoryId,
                        'title'            => $detail['title'],
                        'slug'             => $detail['slug'],
                        'body'             => $detail['body'],
                        'is_published'     => $detail['is_published'] ?? false,
                        'published_at'     => $detail['published_at'] ?? null,
                        'created_by'       => $request->header('X-Username') ?? null,
                        'updated_by'       => $request->header('X-Username') ?? null,
                    ]);
                    $header->posts()->save($post);
                }

                if ($request->hasFile("details.$index.banner")) {
                    $file = $request->file("details.$index.banner");
                    $post->clearMediaCollection('banner');
                    $post->addMedia($file)
                        ->toMediaCollection('banner', 's3');
                }
            }
        });
    }


    public function destroy(int $headerId)
    {
        $header = ContentHeader::findOrFail($headerId);

        DB::transaction(function () use ($header) {
            $header->posts()->each(function ($post) {
                $post->update([
                    'deleted_by' => request()->header('X-Username'),
                ]);
                $post->delete();
            });

            $header->delete();
        });

        return response()->json([
            'success' => true,
            'message' => 'Post deleted successfully',
        ]);
    }
}
