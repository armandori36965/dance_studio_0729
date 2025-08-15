<?php

namespace Modules\CampusManagement\Domain\Events;

use Modules\Shared\Domain\Events\DomainEvent;
use Modules\CampusManagement\Domain\ValueObjects\CampusId;

/**
 * 校區創建事件
 */
class CampusCreated extends DomainEvent
{
    public function __construct(
        public readonly CampusId $campusId
    ) {
        parent::__construct();
    }

    public function getEventName(): string
    {
        return 'campus.created';
    }
}
