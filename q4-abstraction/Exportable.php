<?php
declare(strict_types=1);

// Name: Michael Asomani Quaning
// Student ID: 22443409
// Question: 4

interface Exportable
{
    public function export(array $rows): string;
}