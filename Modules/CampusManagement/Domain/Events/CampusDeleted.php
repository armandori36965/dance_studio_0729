<?php

namespace Modules\CampusManagement\Domain\Events;

use Modules\Shared\Domain\Events\DomainEvent;
use Modules\CampusManagement\Domain\ValueObjects\CampusId;

/**
 * 校區刪除事件
 */
class CampusDeleted extends DomainEvent
{
    public function __construct(
        public readonly CampusId $campusId
    ) {
        parent::__construct();
    }

    public function getEventName(): string
    {
        return 'campus.deleted';
    }
}
