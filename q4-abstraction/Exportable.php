<?php
declare(strict_types=1);

// Name: Gifty Ntow
// Student ID: 22461638
// Question 4: Abstraction

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}