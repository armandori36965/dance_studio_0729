<?php

namespace Modules\CampusManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\CampusManagement\Domain\ValueObjects\CampusId;
use Modules\CampusManagement\Domain\ValueObjects\CampusName;
use Modules\CampusManagement\Domain\ValueObjects\Address;
use Modules\CampusManagement\Domain\ValueObjects\PhoneNumber;
use Modules\CampusManagement\Domain\ValueObjects\Email;

/**
 * 更新校區命令
 */
class UpdateCampusCommand implements Command
{
    public function __construct(
        public readonly CampusId $campusId,
        public readonly CampusName $name,
        public readonly Address $address,
        public readonly PhoneNumber $phone,
        public readonly Email $email,
        public readonly ?string $description = null
    ) {}
}
