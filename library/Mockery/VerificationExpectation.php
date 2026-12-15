<?php

/**
 * Mockery (https://docs.mockery.io/en/stable/)
 *
 * @copyright https://github.com/mockery/mockery/blob/HEAD/COPYRIGHT.md
 * @license   https://github.com/mockery/mockery/blob/HEAD/LICENSE BSD 3-Clause License
 * @see       https://github.com/mockery/mockery for the canonical source repository
 */

namespace Mockery;

use Override;

class VerificationExpectation extends Expectation
{
    #[Override]
    public function __clone()
    {
        parent::__clone();

        $this->_actualCount = 0;
    }

    /**
     * Counts a call that the mock has received.
     *
     * Verification only counts the calls, so it does not make a return value for them. Making one would mock
     * the method's return type, which fails when that type is a final class.
     *
     * @return null
     */
    #[Override]
    public function verifyCall(array $args)
    {
        $this->validateOrder();

        ++$this->_actualCount;

        return null;
    }

    /**
     * @return void
     */
    public function clearCountValidators()
    {
        $this->_countValidators = [];
    }
}
