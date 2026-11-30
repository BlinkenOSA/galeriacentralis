<?php

namespace App\Http\Requests\Twill;

use A17\Twill\Http\Requests\Admin\Request;

class EventRequest extends Request
{
    public function rulesForCreate()
    {
        return $this->timeRules();
    }

    public function rulesForUpdate()
    {
        return $this->timeRules();
    }

    private function timeRules(): array
    {
        $optionalTime = ['nullable', 'regex:/\A(?:[01][0-9]|2[0-3]):[0-5][0-9](?::[0-5][0-9])?\z/'];

        return [
            'start_time' => $optionalTime,
            'end_time' => $optionalTime,
        ];
    }
}
