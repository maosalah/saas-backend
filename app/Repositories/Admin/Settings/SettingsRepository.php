<?php

namespace App\Repositories\Admin\Settings;

use App\Repositories\Admin\SettingsRepositoryInterface;
use Rawilk\Settings\Facades\Settings;
use Illuminate\Support\Facades\Validator;

class SettingsRepository implements SettingsRepositoryInterface
{

    /**
     * Retrieve general settings for a given category.
     *
     * @param string $settingCategory The category of settings to retrieve.
     * @return array An array containing the settings for the specified category.
     */

    public function fetchSettings(string $settingCategory): array
    {
        try {
            // Retrieve settings parameters from config
            $settingsParams = config('custom_settings.params');

            $keySettings = $settingCategory . 'Settings';
            $settingsKeys = $settingsParams[$keySettings];
            // dd( $settingsKeys );

            $settings = [];
            foreach ($settingsKeys as $key => $value) {
                foreach ($value['storage'] as $v) {
                    if ($v == 'env') {
                        // Get setting value from environment variables or use default value
                        $settings[$key] = env($key) ?? $value['default'];
                    } else {
                        // Get setting value from Settings facade or use default value
                        $settings[$key] = Settings::get($key) ?? $value['default'];
                    }
                }
            }
            return $settings;
        } catch (\Exception $e) {
            // Handle exceptions

            if (env('APP_DEBUG') == true) {
                return ['error' => $e->getMessage()];
            } else {
                return ['error' => 'An error occurred'];
            }
        }
    }

    /**
     * Update settings for a given category.
     *
     * @param array $data An array containing the updated settings data.
     * @param string $settingCategory The category of settings to update.
     * @return array An array containing the updated settings.
     */

    public function updateSettings(array $data, string  $settingCategory): array
    {
        try {
            // Retrieve settings parameters from config
            $settingsParams = config('custom_settings.params');

            $keySettings = $settingCategory . 'Settings';
            $settingsKeys = $settingsParams[$keySettings];
            $settings = [];

            foreach ($settingsKeys as $key => $value) {

                foreach ($value['storage'] as $v) {
                    if ($v == 'env') {
                        // Update environment variable with new value
                        $settings[$key] = updateEnvKeyValue($key, $data[$key]);
                    } else {
                        // Update setting value using Settings facade
                        $settings[$key] = Settings::set($key, $data[$key]);
                    }
                }
                // Update settings array with new value from environment variable
                $settings[$key] = env($key);
            }

            return $settings;
        } catch (\Exception $e) {
            // Handle exceptions
            if (env('APP_DEBUG') == true) {
                return ['error' => $e->getMessage()];
            } else {
                return ['error' => 'An error occurred'];
            }
        }
    }

    /**
     * Validate the request data based on the configuration array.
     *
     * @param array $data The data to be validated.
     * @param string $settingCategory The category of settings to validate against.
     * @return \Illuminate\Contracts\Validation\Validator The validator instance.
     */

    public function requestValidation(array $data, string $settingCategory): \Illuminate\Contracts\Validation\Validator
    {
        // Retrieve settings parameters from config
        $settingsParams = config('custom_settings.params');
        $keySettings = $settingCategory . 'Settings';
        $settingsKeys = $settingsParams[$keySettings];

        // Initialize an empty array to store validation rules
        $rules = [];
        $customAttributes = [];

        // Build validation rules dynamically based on the configuration array
        foreach ($settingsKeys as $key => $value) {
            // If 'validation' key exists in the configuration
            if (isset($value['validation'])) {
                // Merge the validation rules for the current setting key
                $rules[$key] = $value['validation'];

                // Use human-readable field name for error messages
                $customAttributes[$key] = $key;
                // ucwords( str_replace( '_', ' ', strtolower( $key ) ) );
            }
        }

        // Perform validation using Laravel Validator
        $validator = Validator::make($data, $rules);

        // Set custom attribute names
        $validator->setAttributeNames($customAttributes);

        // Return the validator instance
        return $validator;
    }
}
