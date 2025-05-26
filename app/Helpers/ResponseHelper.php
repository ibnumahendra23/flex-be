<?php

namespace App\Helpers;

class ResponseHelper
{
    public static function success($data = [], $message = null, $code = 200)
    {
        return response()->json([
            'success' => true,
            'code' => $code,
            'message' => self::translateMessage($message, 'messages.success'),
            'result' => $data,
            'errors' => null,
        ], $code);
    }

    public static function error($errors = [], $message = null, $code = 400)
    {
        return response()->json([
            'success' => false,
            'code' => $code,
            'message' => self::translateMessage($message, 'messages.error'),
            'result' => null,
            'errors' => $errors,
        ], $code);
    }

    protected static function translateMessage($message, $fallbackKey)
    {
        if (is_null($message)) {
            return __($fallbackKey);
        }

        $translated = __($message);

        return $translated === $message ? $message : $translated;
    }
}
