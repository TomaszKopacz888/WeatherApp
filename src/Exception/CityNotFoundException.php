<?php

namespace App\Exception;

use DomainException;

class CityNotFoundException extends DomainException
{
    public function __construct(string $city)
    {
        parent::__construct("Miasto $city nie zostało znalezione");
    }
}
