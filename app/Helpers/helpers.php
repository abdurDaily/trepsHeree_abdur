<?php

if (!function_exists('convertOEmbedToIframe')) {
    function convertOEmbedToIframe($html) {
        return preg_replace_callback(
            '/<oembed url="([^"]+)"><\/oembed>/i',
            function ($matches) {
                $url = $matches[1];

                // YouTube handling
                if (strpos($url, 'youtube.com') !== false || strpos($url, 'youtu.be') !== false) {
                    if (preg_match('/(?:v=|\/)([a-zA-Z0-9_-]{11})/', $url, $vid)) {
                        return '<iframe width="100%" height="250" src="https://www.youtube.com/embed/' . $vid[1] . '" frameborder="0" allowfullscreen></iframe>';
                    }
                }

                // Other oembed URLs can be added here
                return '';
            },
            $html
        );
    }
}
