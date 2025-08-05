<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Support\Collection;

class PerMinuteCheckEvent
{
    use Dispatchable;

    public Collection $result;

    /**
     * CheckEvent constructor.
     * @param Collection $result
     */
    public function __construct(Collection $result)
    {
        $this->result = $result;
    }
}
