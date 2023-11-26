<?php

declare(strict_types=1);

namespace App\Domain\Services;

use Exception;

class Validation
{
    private static $instance;

    private function __construct()
    {
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function validationError(string $type, array $expectedChoices, string $receivedChoice)
    {
        $options = '';
        foreach ($expectedChoices as $index => $value) {
            if ($index === count($expectedChoices) - 1) {
                $options .= ', or ' . $value;
            } else {
                $options .= ($index === 0) ? $value : ', ' . $value;
            }
        }

        throw new Exception("Invalid " . $type . "used. " . ucfirst($type) . " must be either 'none', 'at_war', 'alliance' or 'non-aggression', " . $receivedChoice . "received.");
    }
}
