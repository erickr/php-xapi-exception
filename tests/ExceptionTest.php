<?php

/*
 * This file is part of the xAPI package.
 *
 * (c) Christian Flothmann <christian.flothmann@xabbuh.de>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Xabbuh\XApi\Common\Exception\Tests;

use PHPUnit\Framework\TestCase;
use Xabbuh\XApi\Common\Exception\AccessDeniedException;
use Xabbuh\XApi\Common\Exception\ConflictException;
use Xabbuh\XApi\Common\Exception\NotFoundException;
use Xabbuh\XApi\Common\Exception\StatementIdAlreadyExistsException;
use Xabbuh\XApi\Common\Exception\UnsupportedOperationException;
use Xabbuh\XApi\Common\Exception\UnsupportedStatementVersionException;
use Xabbuh\XApi\Common\Exception\XApiException;

class ExceptionTest extends TestCase
{
    public static function exceptionProvider(): array
    {
        return [
            'access denied' => [new AccessDeniedException('message', 403), 'message', 403],
            'conflict' => [new ConflictException('message'), 'message', 409],
            'not found' => [new NotFoundException('message'), 'message', 404],
            'statement id exists' => [new StatementIdAlreadyExistsException('some-id'), 'A statement with ID "some-id" already exists.', 0],
            'unsupported operation' => [new UnsupportedOperationException('message'), 'message', 0],
            'unsupported statement version' => [new UnsupportedStatementVersionException('message'), 'message', 0],
        ];
    }

    /**
     * @dataProvider exceptionProvider
     */
    public function testExceptions(XApiException $exception, string $message, int $code)
    {
        $this->assertSame($message, $exception->getMessage());
        $this->assertSame($code, $exception->getCode());
        $this->assertNull($exception->getPrevious());
    }

    public function testStatementIdAlreadyExistsExceptionKeepsThePreviousException()
    {
        $previous = new \RuntimeException('previous');

        $this->assertSame($previous, (new StatementIdAlreadyExistsException('some-id', $previous))->getPrevious());
    }
}
