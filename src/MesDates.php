<?php

declare(strict_types=1);

namespace UPJV;

class MesDates
{
    public function demain(): string
    {
        $date = new \DateTime('tomorrow');

        return json_encode([
            'demain' => $date->format('d-m-Y'),
        ], JSON_THROW_ON_ERROR);
    }
} 
