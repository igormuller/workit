<?php

if(!function_exists('scaffoldPrepareData')) {
    /**
     * Function prepare data to scaffold
     * 
     * @param array $data
     * @param array $scaffold
     * @return array
     */
    function scaffoldPrepareData(array $data, array $scaffold): array
    {
        $model = [];
        foreach ($scaffold as $key => $value) {
            if (key_exists($value, $data)) {
                $model[$key] = empty($data[$value]) ? null : $data[$value];
            }
        }

        return $model;
    }
}