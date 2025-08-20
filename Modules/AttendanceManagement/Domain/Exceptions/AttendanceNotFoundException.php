<?php

namespace Modules\AttendanceManagement\Domain\Exceptions;

use Exception;

/**
 * 考勤找不到例外
 */
class AttendanceNotFoundException extends Exception
{
    public function __construct(string $message = '考勤記錄不存在')
    {
        parent::__construct($message);
    }
}
