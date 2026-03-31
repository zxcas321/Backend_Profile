<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\Setting\SettingRequest;
use App\Http\Resources\Setting\SettingResource;
use App\Models\Setting;
use App\Services\Setting\SettingService;

class SettingController extends Controller
{
    public function __construct(
        protected SettingService $settingService
    ) {}

    // 🔹 Admin - list all settings
    public function index()
    {
        $settings = $this->settingService->getAll();

        return $this->successResponse(
            SettingResource::collection($settings)
        );
    }

    // 🔹 Public - get settings as key-value map
    public function indexPublic()
    {
        $settings = $this->settingService->getPublicMap();

        return $this->successResponse($settings);
    }

    // 🔹 Admin - get single setting by key
    public function show(string $key)
    {
        $setting = $this->settingService->findByKey($key);

        if (!$setting) {
            return $this->errorResponse('Setting not found', 404);
        }

        return $this->successResponse(
            new SettingResource($setting)
        );
    }

    // 🔹 Admin - create setting
    public function store(SettingRequest $request)
    {
        $setting = $this->settingService->create($request->validated());

        return $this->successResponse(
            new SettingResource($setting),
            'Setting created successfully',
            201
        );
    }

    // 🔹 Admin - update setting by key
    public function update(SettingRequest $request, string $key)
    {
        $setting = $this->settingService->findByKey($key);

        if (!$setting) {
            return $this->errorResponse('Setting not found', 404);
        }

        $setting = $this->settingService->update($setting, $request->validated());

        return $this->successResponse(
            new SettingResource($setting),
            'Setting updated successfully'
        );
    }

    // 🔹 Admin - bulk update settings (e.g. save all from settings form)
    public function bulkUpdate(Request $request)
    {
        $this->settingService->bulkUpdate($request->all());

        return $this->successResponse(null, 'Settings updated successfully');
    }

    // 🔹 Admin - delete setting
    public function destroy(string $key)
    {
        $setting = $this->settingService->findByKey($key);

        if (!$setting) {
            return $this->errorResponse('Setting not found', 404);
        }

        $this->settingService->delete($setting);

        return $this->successResponse(null, 'Setting deleted successfully');
    }
}