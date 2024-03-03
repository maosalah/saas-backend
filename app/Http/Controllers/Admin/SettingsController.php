<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Repositories\Admin\SettingsRepositoryInterface;

class SettingsController extends Controller
{
    /**
     * Instance of SettingsRepositoryInterface.
     *
     * @var SettingsRepositoryInterface
     */
    protected $settingsRepository;

    /**
     * SettingsController constructor.
     *
     * @param SettingsRepositoryInterface $settingsRepository
     */

    public function __construct(SettingsRepositoryInterface $settingsRepository)
    {
        $this->settingsRepository = $settingsRepository;
    }

    /**
     * Get settings for a specific category.
     *
     * @param string $settingCategory The category of settings.
     * @return JsonResponse
     */

    public function getSettings($settingCategory)
    {

        $data = $this->settingsRepository->fetchSettings($settingCategory);
        return response()->json($data);
    }

    /**
     * Set settings for a specific category.
     *
     * @param Request $request The HTTP request.
     * @param string $settingCategory The category of settings.
     * @return JsonResponse
     */

    public function setSettings(Request $request, $settingCategory)
    {
        // Extract all input data from the request
        $request = $request->all();

        // Perform validation on the request data
        $validator =  $this->settingsRepository->requestValidation($request, $settingCategory);

        // If validation fails, return error response
        if ($validator->fails()) {
            $errors = $validator->errors();
            $otherErrors =  count($errors->all()) > 0 ? ' (and ' . count($errors->all()) . ' more errors)' : '';
            $message = $errors->first() . $otherErrors;
            return response()->json(['message' => $message, 'errors' => $errors], 422);
        }

        // Update settings using repository method
        $data = $this->settingsRepository->updateSettings($request, $settingCategory);

        // Return response with updated settings
        return response()->json($data);
    }
}
