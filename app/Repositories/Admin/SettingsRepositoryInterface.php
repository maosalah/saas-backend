<?php

namespace App\Repositories\Admin;



/**
 * Interface EloquentRepositoryInterface
 * @package App\Repositories
 */

interface SettingsRepositoryInterface
{
    /**
     * @param string $settingCategory
     * @return array
     */
    public function fetchSettings(string $settingCategory): array;

    /**
     * @param array $data
     * @param string $settingCategory
     * @return array
     */
    public function updateSettings(array $data, string $settingCategory): array;


    /**
     * @param array $data
     * @param string $settingCategory
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function requestValidation(array $data, string $settingCategory): \Illuminate\Contracts\Validation\Validator;
}
