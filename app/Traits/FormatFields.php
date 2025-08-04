<?php

namespace App\Traits;

trait FormatFields
{
    public static function bootFormatFields()
    {
        static::saving(function ($model) {
            foreach ($model->getAttributes() as $key => $value) {
                if (in_array($key, $model->upperCaseFields ?? [])) {
                    $model->$key = strtoupper($value);
                }
            }
        });
    }

    public function getAttribute($key)
    {
        $value = $this->attributes[$key] ?? null;

        if (in_array($key, $this->upperCaseFields ?? []) && is_string($value)) {
            return ucfirst(strtolower($value));
        }
        
        return $value;
    }
//
}
