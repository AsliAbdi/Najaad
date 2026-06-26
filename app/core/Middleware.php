<?php
// Base Middleware Class

namespace App\Core;

abstract class Middleware {
    /**
     * Executes the middleware check.
     * Should return true to proceed, or redirect/halt request and return false.
     *
     * @return bool
     */
    abstract public function execute(): bool;
}
