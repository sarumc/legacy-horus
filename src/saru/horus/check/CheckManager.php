<?php

declare(strict_types = 1);

namespace saru\horus\check;

final class CheckManager {

    /** @var Check[] */
    private array $checks = [];

    public function __construct() {

    }

    /**
     * Retrieves a Check object by its class name.
     *
     * @param Check $className The class name of the Check to retrieve.
     * @return Check|null The Check object if found, or null if not found.
     */
    public function getCheckByClass(Check $className) : ?Check {
        foreach ($this->checks as $check) {
            if(get_class($check) === $className) {
                return $check;
            }
        }

        return null;
    }

    /**
     * Retrieves a Check object by its name.
     *
     * @param string $name The name of the check.
     * @return Check|null The Check object if found, or null if not found.
     */
    public function getCheckByName(string $name) : ?Check {
        return $this->checks[$name];
    }

    /**
     * Retrieves all the registered checks.
     *
     * @return Check[] The registered Check objects.
     */
    public function getChecks() : array {
        return $this->checks;
    }
}