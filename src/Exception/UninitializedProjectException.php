<?php

declare(strict_types=1);

namespace App\Exception;


final class UninitializedProjectException extends \RuntimeException
{
    public function __construct(
        public readonly string $workingDirectory,
    ) {
        parent::__construct(sprintf(
            'Project at "%s" is not initialized. Run "dde project:init" to set it up.',
            $workingDirectory,
        ));
    }
}
