<?php

/**
 * Mockery (https://docs.mockery.io/en/stable/)
 *
 * @copyright https://github.com/mockery/mockery/blob/HEAD/COPYRIGHT.md
 * @license   https://github.com/mockery/mockery/blob/HEAD/LICENSE BSD 3-Clause License
 * @see       https://github.com/mockery/mockery for the canonical source repository
 */

namespace Mockery;

use Mockery;

use Mockery\Exception\InvalidCountException;

use const PHP_EOL;

use function implode;

class ReceivedMethodCalls
{
    private $methodCalls = [];

    public function push(MethodCall $methodCall)
    {
        $this->methodCalls[] = $methodCall;
    }

    public function verify(Expectation $expectation)
    {
        $matchingCalls = 0;
        $receivedCalls = [];

        foreach ($this->methodCalls as $methodCall) {
            if ($methodCall->getMethod() !== $expectation->getName()) {
                continue;
            }

            $receivedCalls[] = Mockery::formatArgs($methodCall->getMethod(), $methodCall->getArgs());

            if (! $expectation->matchArgs($methodCall->getArgs())) {
                continue;
            }

            ++$matchingCalls;
            $expectation->verifyCall($methodCall->getArgs());
        }

        try {
            $expectation->verify();
        } catch (InvalidCountException $exception) {
            if (0 === $matchingCalls && [] !== $receivedCalls) {
                $replacement = new InvalidCountException(
                    $exception->getMessage() . PHP_EOL
                    . 'The method was called with different arguments:' . PHP_EOL
                    . implode(PHP_EOL, $receivedCalls)
                );
                $replacement->setMock($exception->getMock())
                    ->setMethodName($exception->getMethodName())
                    ->setExpectedCountComparative($exception->getExpectedCountComparative())
                    ->setExpectedCount($exception->getExpectedCount())
                    ->setActualCount($exception->getActualCount());

                throw $replacement;
            }

            throw $exception;
        }
    }
}
