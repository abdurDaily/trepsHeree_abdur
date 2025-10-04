<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;

class HelperClass
{
    //Image Upload
    public static function image_uploader($request, $field_name, $model, $prefix, $disk = "public")
    {
        if ($request->hasFile($field_name)) {
            $image = $request->file($field_name);
            if ($model->$field_name !== null && Storage::disk($disk)->exists($model->$field_name)) {
                Storage::disk($disk)->delete($model->$field_name);
            }
            $image_name = $prefix . '-' . time() . str()->random(3) . '.' . $image->extension();
            $path = $image->storeAs(str()->plural($prefix), $image_name, $disk);
            return $path;
        } else {
            if ($request->method() === 'PUT' || $request->method() === 'PATCH') {
                return $model->$field_name;
            } else {
                return null;
            }
        }
    }

    
}
