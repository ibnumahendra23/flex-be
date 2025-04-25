<?php

namespace App\Helpers;

class ResponseHelper
{
    public static function success($data = [], $message = null, $code = 200)
    {
        return response()->json([
            'status' => 'success',
            'code' => $code,
            'message' => self::translateMessage($message, 'messages.success'),
            'result' => $data,
        ], $code);
    }

    public static function error($errors = [], $message = null, $code = 400)
    {
        return response()->json([
            'status' => 'error',
            'code' => $code,
            'message' => self::translateMessage($message, 'messages.error'),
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
