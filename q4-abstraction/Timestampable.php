<?php
declare(strict_types=1);

// Name: Michael Asomani Quaning
// Student ID: 22443409
// Question: 4

trait Timestampable
{
    public function getTimestamp(): string
    {
        return date('Y-m-d H:i:s');
    }
}