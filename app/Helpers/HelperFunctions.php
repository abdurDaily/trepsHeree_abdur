<?php

//Image Name
if (!function_exists('img_name')) {
    function img_name($image = null, $type = null)
    {
        if ($image == null || $image == "dummy") {
            if ($type === 'user') {
                return asset('images/user-profile-placeholder.webp');
            } elseif ($type == 'placeholder') {
                return asset('images/placeholder-image.webp');
            } elseif ($type == 'upload') {
                return asset('images/upload.webp');
            } else {
                return '';
            }
        } else {
            return asset('storage/' . $image);
        }
    }
}
