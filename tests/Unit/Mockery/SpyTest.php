<?php

declare(strict_types=1);

/**
 * Mockery (https://docs.mockery.io/en/stable/)
 *
 * @copyright https://github.com/mockery/mockery/blob/HEAD/COPYRIGHT.md
 * @license   https://github.com/mockery/mockery/blob/HEAD/LICENSE BSD 3-Clause License
 * @see       https://github.com/mockery/mockery for the canonical source repository
 */

namespace Tests\Unit\Mockery;

use Mockery;
use Mockery\Adapter\Phpunit\MockeryTestCase;
use Mockery\Exception\InvalidCountException;
use Throwable;

use function anyArgs;

/**
 * @coversDefaultClass \Mockery
 */
final class SpyTest extends MockeryTestCase
{
    /**
     * @throws Throwable
     */
    public function testAnyArgsCanBeUsedWithAlternativeSyntax(): void
    {
        $spy = Mockery::spy();
        $spy->foo(123, 456);

        $spy->shouldHaveReceived()
            ->foo(anyArgs());
    }

    /**
     * @throws Throwable
     */
    public function testItIncrementsExpectationCountWhenShouldHaveReceivedIsUsed(): void
    {
        $spy = Mockery::spy();
        $spy->myMethod('param1', 'param2');
        $spy->shouldHaveReceived('myMethod')
            ->with('param1', 'param2');
        self::assertSame(1, $spy->mockery_getExpectationCount());
    }

    /**
     * @throws Throwable
     */
    public function testItIncrementsExpectationCountWhenShouldNotHaveReceivedIsUsed(): void
    {
        $spy = Mockery::spy();
        $spy->shouldNotHaveReceived('method');
        self::assertSame(1, $spy->mockery_getExpectationCount());
    }

    /**
     * @throws Throwable
     */
    public function testItVerifiesAMethodWasCalled(): void
    {
        $spy = Mockery::spy();
        $spy->myMethod();
        $spy->shouldHaveReceived('myMethod');

        $this->expectException(InvalidCountException::class);
        $spy->shouldHaveReceived('someMethodThatWasNotCalled');
    }

    /**
     * @throws Throwable
     */
    public function testItVerifiesAMethodWasCalledASpecificNumberOfTimes(): void
    {
        $spy = Mockery::spy();
        $spy->myMethod();
        $spy->myMethod();
        $spy->shouldHaveReceived('myMethod')
            ->twice();

        $this->expectException(InvalidCountException::class);
        $spy->myMethod();
        $spy->shouldHaveReceived('myMethod')
            ->twice();
    }

    /**
     * @throws Throwable
     */
    public function testItVerifiesAMethodWasCalledWithSpecificArguments(): void
    {
        $spy = Mockery::spy();
        $spy->myMethod(123, 'a string');
        $spy->shouldHaveReceived('myMethod')
            ->with(123, 'a string');
        $spy->shouldHaveReceived('myMethod', [123, 'a string']);

        $this->expectException(InvalidCountException::class);
        $spy->shouldHaveReceived('myMethod')
            ->with(123);
    }

    /**
     * @throws Throwable
     */
    public function testItVerifiesAMethodWasNotCalled(): void
    {
        $spy = Mockery::spy();
        $spy->shouldNotHaveReceived('myMethod');

        $this->expectException(InvalidCountException::class);
        $spy->myMethod();
        $spy->shouldNotHaveReceived('myMethod');
    }

    /**
     * @throws Throwable
     */
    public function testItVerifiesAMethodWasNotCalledWithParticularArguments(): void
    {
        $spy = Mockery::spy();
        $spy->myMethod(123, 456);

        $spy->shouldNotHaveReceived('myMethod', [789, 10]);

        $this->expectException(InvalidCountException::class);
        $spy->shouldNotHaveReceived('myMethod', [123, 456]);
    }

    /**
     * @throws Throwable
     */
    public function testShouldHaveReceivedHigherOrderMessageCallAMethodWithCorrectArguments(): void
    {
        $spy = Mockery::spy();
        $spy->foo(123);

        $spy->shouldHaveReceived()
            ->foo(123);
    }

    /**
     * @throws Throwable
     */
    public function testShouldHaveReceivedHigherOrderMessageCallAMethodWithIncorrectArgumentsThrowsException(): void
    {
        $spy = Mockery::spy();
        $spy->foo(123);

        $this->expectException(InvalidCountException::class);
        $spy->shouldHaveReceived()
            ->foo(456);
    }

    /**
     * @throws Throwable
     */
    public function testShouldHaveReceivedReportsAMissingCallOfAMethodThatReturnsAFinalClass(): void
    {
        $mock = Mockery::mock(HandlesWithFinalResult::class);
        $mock->shouldReceive('handle')
            ->andReturn(new FinalResult());

        $mock->handle(1);

        $this->expectException(InvalidCountException::class);
        $mock->shouldHaveReceived('handle')
            ->twice();
    }

    /**
     * @throws Throwable
     */
    public function testShouldHaveReceivedVerifiesAMethodThatReturnsAFinalClass(): void
    {
        $mock = Mockery::mock(HandlesWithFinalResult::class);
        $mock->shouldReceive('handle')
            ->andReturn(new FinalResult());

        $mock->handle(1);

        $mock->shouldHaveReceived('handle')
            ->with(1)
            ->once();
        $mock->shouldHaveReceived()
            ->handle(1);
        $mock->shouldNotHaveReceived('handle', [2]);
    }

    /**
     * @throws Throwable
     */
    public function testShouldNotHaveReceivedHigherOrderMessageCallAMethodWithCorrectArgumentsThrowsAnException(): void
    {
        $spy = Mockery::spy();
        $spy->foo(123);

        $this->expectException(InvalidCountException::class);
        $spy->shouldNotHaveReceived()
            ->foo(123);
    }

    /**
     * @throws Throwable
     */
    public function testShouldNotHaveReceivedHigherOrderMessageCallAMethodWithIncorrectArguments(): void
    {
        $spy = Mockery::spy();
        $spy->foo(123);

        $spy->shouldNotHaveReceived()
            ->foo(456);
    }
}

final class FinalResult {}

interface HandlesWithFinalResult
{
    public function handle(int $id): FinalResult;
}
