<?php

declare(strict_types=1);

namespace App\Services;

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
                $options .= ' or ' . $value;
            } else {
                $options .= ($index === 0) ? $value : ', ' . $value;
            }
        }

        throw new Exception("Invalid {$type} used. " . ucfirst($type) . " must be either {$expectedChoices}. {$receivedChoice} received.");
    }

    public function EventsValidation(string $expectedType, string $receivedType, string $actionAttempted, string $name)
    {
        if ($expectedType !== $receivedType) {
            throw new Exception("Can only {$actionAttempted} if {$name} is of type {$expectedType}, {$receivedType} received.");
        }
    }
}
