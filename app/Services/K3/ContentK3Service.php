<?php

namespace App\Services\K3;

use App\Models\ContentHeader;
use Illuminate\Http\Request;
use App\Models\ContentK3;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\K3\ContentK3Request;
use App\Facades\Sqids;

class ContentK3Service
{
    private function user(bool $user){
        return $user
            ? [
                'id', 'lang', 'name',
                'sequence_number','published_at'
            ]
            : [
                'id', 'lang', 'name',
                'sequence_number', 'published_at', 'is_published', 
                'created_by', 'updated_by'
            ];
    }

    public function index(array $filters, bool $user)
    {
        $lang = $user ? ($filters['lang'] ?? 'id') : 'id'; 
        return ContentK3::with('header', 'media')
            ->select($this->user($user))
            ->where('lang', $lang)
            ->when(isset($filters['id']), function ($query) use ($filters) {
                $query->where('id', $filters['id']);
            })
            ->get();
    }

    public function store(Request $request): ContentHeader
    {
        return DB::transaction(function() use ($request) {
            $details = $request->input('details', []);
            $header = ContentHeader::create([]);

            foreach ($details as $index => $detail) {
                $content = new ContentK3([
                    'owned_id'        => $request->header('X-User-ID') ?? null,
                    'lang'            => $detail['lang'],
                    'name'            => $detail['name'],
                    'is_published'    => $detail['is_published'] ?? false,
                    'sequence_number' => $detail['sequence_number'],
                    'published_at'    => $detail['published_at'] ?? null,
                    'created_by'      => $request->header('X-Username') ?? null,
                    'updated_by'      => $request->header('X-Username') ?? null,
                ]);

                $header->k3()->save($content);

                if($request->hasFile("details.$index.pdf_url")){
                    $file = $request->file("details.$index.pdf_url");

                    $content->addMedia($file)->toMediaCollection('pdf', 's3');
                }
            }

            return $header;
        });
    }

    public function update(ContentHeader $header, ContentK3Request $request): void
    {
        $details = $request->input('details', []);

        DB::transaction(function () use ($header, $details, $request) {

            foreach ($details as $index => $detail) {
                $lang = strtolower(trim($detail['lang']));

                $content = $header->k3()->where('lang', $lang)->first();

                if ($content) {
                    $content->update([
                        'name'            => $detail['name'],
                        'is_published'    => $detail['is_published'] ?? false,
                        'sequence_number' => $detail['sequence_number'],
                        'published_at'    => $detail['published_at'] ?? null,
                        'updated_by'      => $request->header('X-Username') ?? null,
                    ]);
                } else {
                    $content = new ContentK3([
                        'lang'            => $lang,
                        'name'            => $detail['name'],
                        'is_published'    => $detail['is_published'] ?? false,
                        'sequence_number' => $detail['sequence_number'],
                        'published_at'    => $detail['published_at'] ?? null,
                        'created_by'      => $request->header('X-Username') ?? null,
                        'updated_by'      => $request->header('X-Username') ?? null,
                    ]);
                    $header->k3()->save($content);
                }

                // Handle PDF file if uploaded
                if ($request->hasFile("details.$index.pdf_url")) {
                    $file = $request->file("details.$index.pdf_url");
                    $content->clearMediaCollection('pdf');
                    $content->addMedia($file)
                            ->usingName("k3-{$lang}")
                            ->usingFileName("k3-{$lang}.pdf")
                            ->toMediaCollection('pdf', 's3');
                }
            }
        });
    }

    public function destroy(int $header)
    {
        $header = ContentHeader::findOrFail($header);

        DB::transaction(function () use ($header) {
            $header->k3()->each(function ($k3) {
                $k3->update([
                    'deleted_by' => request()->header('X-Username'),
                ]);

                $k3->delete();
            });     
            $header->delete();
        });

        return response()->json([
            'success' => true,
            'message' => 'K3 deleted successfully',
        ]);
    }

}
