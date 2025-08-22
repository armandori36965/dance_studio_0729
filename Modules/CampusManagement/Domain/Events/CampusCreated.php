<?php

namespace Modules\CampusManagement\Domain\Events;

use Modules\Shared\Domain\Events\DomainEvent;
use Modules\CampusManagement\Domain\ValueObjects\CampusId;

/**
 * 校區創建事件
 */
class CampusCreated extends DomainEvent
{
    private CampusId $campusId;

    public function __construct(CampusId $campusId)
    {
        parent::__construct($campusId);
        $this->campusId = $campusId;
    }

    public function getCampusId(): CampusId
    {
        return $this->campusId;
    }

    /**
     * 取得事件載荷
     */
    public function payload(): array
    {
        return [
            'campus_id' => $this->campusId->value(),
        ];
    }
}
