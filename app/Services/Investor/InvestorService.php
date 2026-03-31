<?php

namespace App\Services\Investor;

use Illuminate\Http\Request;
use App\Models\Investor;
use App\Models\InvestorCategory;
use App\Models\ContentHeader;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\Investor\InvestorRequest;
use App\Facades\Sqids;

class InvestorService
{
    private function user(bool $user)
    {
        return $user
            ? [
                'id', 'investor_category_id', 'lang', 
                'title', 'description', 'published_year'
            ] 
            : [
                'id', 'investor_category_id', 'lang', 
                'title', 'description','published_year', 
                'created_by', 'updated_by'
            ];
    }

    public function index(array $filters, bool $user)
    {
        $lang = $user ? ($filters['lang'] ?? 'id') : 'id'; 
        return Investor::with('category', 'header')
            ->select($this->user($user))
            ->where('lang', $lang)
            ->get()
            ->map(function($item){
                $item->investor_category_id = $item->category->title;
                return $item;
            });
    }

    public function category(array $filters)
    {   
        $lang = $filters['lang'] ?? 'id';

        return InvestorCategory::with(['children' => fn($q) => $q->where('lang', $lang)])
            ->where('lang', $lang)
            ->whereNull('parent_id')
            ->get();
    }

    public function allCategory(array $filters)
    {   
        return InvestorCategory::with(['children'])
            ->whereNull('parent_id')
            ->get();
    }

    public function store(InvestorRequest $request): ContentHeader
    {
        return DB::transaction(function () use ($request) {

            $details = $request->input('details', []);

            $header = ContentHeader::create([]);

            foreach ($details as $index => $detail) {
                $investor = new Investor([
                    'owned_id'             => $request->header('X-User-ID'),
                    'investor_category_id' => $detail['investor_category_id'],
                    'lang'                 => strtolower($detail['lang']),
                    'title'                => $detail['title'],
                    'description'          => $detail['description'] ?? null,
                    'published_year'       => $detail['published_year'] ?? null,
                    'created_by'           => $request->header('X-Username'),
                    'updated_by'           => $request->header('X-Username'),
                ]);
                $header->investors()->save($investor);

                if ($request->hasFile("details.$index.file_url")) {
                    $pdf = $request->file("details.$index.file_url");
                    $investor->addMedia($pdf)->toMediaCollection('file_url', 's3');
                }

                if ($request->hasFile("details.$index.cover_url")) {
                    $cover = $request->file("details.$index.cover_url");
                    $investor->addMedia($cover)->toMediaCollection('cover_url', 's3');
                }
            }
            return $header;
        });
    }

    public function update(ContentHeader $header, InvestorRequest $request): void
    {
        $details = $request->input('details', []);

        DB::transaction(function () use ($header,$details, $request) {
            foreach($details as $index => $detail){
                $lang = strtolower($detail['lang']);
                $investor = $header->investors()->where('lang', $lang)->first();

                if($investor) {
                    $investor->update([
                        'owned_id'             => $request->header('X-User-ID'),
                        'investor_category_id' => $detail['investor_category_id'],
                        'lang'                 => strtolower($detail['lang']),
                        'title'                => $detail['title'],
                        'description'          => $detail['description'] ?? null,
                        'published_year'       => $detail['published_year'] ?? null,
                        'updated_by'           => $request->header('X-Username'),
                    ]);
                } else {
                    $investor = new Investor([
                        'owned_id'             => $request->header('X-User-ID'),
                        'investor_category_id' => $detail['investor_category_id'],
                        'lang'                 => strtolower($detail['lang']),
                        'title'                => $detail['title'],
                        'description'          => $detail['description'] ?? null,
                        'published_year'       => $detail['published_year'] ?? null,
                        'created_by'           => $request->header('X-Username'),
                        'updated_by'           => $request->header('X-Username'),
                    ]);
                    $header->investors()->save($investor);
                }

                if ($request->hasFile("details.$index.file_url")) {
                    $pdf = $request->file("details.$index.file_url");
                    $investor->clearMediaCollection('file_url');
                    $investor->addMedia($pdf)->toMediaCollection('file_url', 's3');
                }

                if ($request->hasFile("details.$index.cover_url")) {
                    $cover = $request->file("details.$index.cover_url");
                    $investor->clearMediaCollection('cover_url');
                    $investor->addMedia($cover)->toMediaCollection('cover_url', 's3');
                }
            }   
        });
    }

    public function delete(int $header)
    {
        $header = ContentHeader::findOrFail($header);

        DB::transaction(function () use ($header) {
            $header->investors()->each(function ($investor) {
                $investor->update(['deleted_by' => request()->header('X-Username')]);
                $investor->delete();
            });
            $header->delete();
        });
    }
}