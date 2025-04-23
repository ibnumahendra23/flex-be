<?php

namespace App\Helpers;

class ModuleLangHelper
{
    public static function get(string $module, string $action): string
    {
        return __("module.{$module}.{$action}");
    }
}
