<?php

namespace App\Services\CompanyGovernance;

use App\Models\ContentHeader;
use Illuminate\Http\Request;
use App\Models\CompanyGovernances;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\CompanyGovernance\CompanyGovernancesRequest;
use App\Facades\Sqids;

class CompanyGovernanceService
{
    private function user(bool $user){
        return $user
        ? [
            'id', 'title', 'lang', 'description'
        ]
        : [
            'id', 'title', 'lang', 'description', 'created_by', 'updated_by',
        ];
    }

    public function index(array $filters, bool $user)
    {
        $lang = $filters['lang'] ?? 'id';
        
        return CompanyGovernances::with('header')
            ->select($this->user($user))
            ->where('lang', $lang)
            ->get();
    }

    public function show(ContentHeader $header)
    {
        $governances = $header->companyGovernances()->get();
        return $this->successResponse(
            new ShowGovernancesResource([
                'header_id' => $header->id,
                'details'   => $governances,
            ])
        );
    }

    public function store(CompanyGovernancesRequest $request): ContentHeader
    {
        return DB::transaction(function () use ($request) {
            $details = $request->validated()['details'];
            $header  = ContentHeader::create([]);

            foreach ($details as $index => $detail) {
                $governances = new CompanyGovernances([
                    'owned_id'         => $request->header('X-User-ID'),
                    'lang'             => $detail['lang'],
                    'title'            => $detail['title'],
                    'description'      => $detail['description'],
                    'created_by'       => $request->header('X-Username'),
                    'updated_by'       => $request->header('X-Username'),
                ]);
                $header->companyGovernances()->save($governances);
            }
            return $header;
        });
    }

    public function update(ContentHeader $header, CompanyGovernancesRequest $request): void
    {
        $details = $request->input('details', []);

        DB::transaction(function () use ($header, $details, $request) {
            foreach ($details as $index => $detail) {
                $lang = strtolower(trim($detail['lang']));
                $governances = $header->companyGovernances()->where('lang', $lang)->first();

                if($governances) {
                    $governances->update([
                        'title' => $detail['title'],
                        'description'   => $detail['description'],
                        'updated_by'      => $request->header('X-Username') ?? null,
                    ]);
                } else {
                    $governances = new CompanyGovernances([
                        'lang'  => $lang,
                        'title' => $detail['title'],
                        'description'   => $detail['description'],
                        'created_by'      => $request->header('X-Username') ?? null,
                        'updated_by'      => $request->header('X-Username') ?? null,
                    ]);
                    $governances->contentGovernances()->save($governances);
                }
            }
        });
    }

    public function destroy(int $header)
    {
        $header = ContentHeader::findOrFail($header);

        DB::transaction(function () use ($header) {
            $header->companyGovernances()->each(function ($CompanyGovernances) {
                $CompanyGovernances->update([
                    'deleted_by' => request()->header('X-Username'),
                ]);

                $CompanyGovernances->delete();
            });     
            $header->delete();
        });

        return response()->json([
            'success' => true,
            'message' => 'Content Company Governances deleted successfully',
        ]);
    }

}