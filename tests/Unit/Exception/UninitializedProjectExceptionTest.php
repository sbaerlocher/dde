<?php

declare(strict_types=1);

namespace Tests\Unit\Exception;

use App\Exception\UninitializedProjectException;
use PHPUnit\Framework\TestCase;

final class UninitializedProjectExceptionTest extends TestCase
{
    public function testMessageContainsWorkingDirectory(): void
    {
        $exception = new UninitializedProjectException('/Users/test/some/cwd');

        $this->assertStringContainsString('/Users/test/some/cwd', $exception->getMessage());
    }

    public function testMessageMentionsNotInitialized(): void
    {
        $exception = new UninitializedProjectException('/tmp/project');

        $this->assertStringContainsString('is not initialized', $exception->getMessage());
    }

    public function testMessageReferencesProjectInitCommand(): void
    {
        $exception = new UninitializedProjectException('/tmp/project');

        $this->assertStringContainsString('dde project:init', $exception->getMessage());
    }

    public function testWorkingDirectoryPropertyIsAccessible(): void
    {
        $exception = new UninitializedProjectException('/Users/test/foo');

        $this->assertSame('/Users/test/foo', $exception->workingDirectory);
    }

    public function testExtendsRuntimeException(): void
    {
        $exception = new UninitializedProjectException('/tmp');

        $this->assertInstanceOf(\RuntimeException::class, $exception);
    }
}
