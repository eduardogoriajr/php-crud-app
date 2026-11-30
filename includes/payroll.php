<?php
declare(strict_types=1);

const PAYROLL_DEPARTMENTS = ['Service', 'IT', 'Security', 'Management'];

/**
 * Tax rate by gross income and department.
 *   gross > 20,000: IT/Management 20%, Security/Service 15%
 *   gross > 10,000: IT/Management 10%, Security/Service  5%
 *   otherwise:      0%
 */
function payroll_tax_rate(float $gross, string $department): float
{
    $senior = in_array($department, ['IT', 'Management'], true);
    if ($gross > 20000) {
        return $senior ? 0.20 : 0.15;
    }
    if ($gross > 10000) {
        return $senior ? 0.10 : 0.05;
    }
    return 0.0;
}

function compute_payroll(float $rate, float $hours, string $department): array
{
    $gross   = $rate * $hours;
    $taxRate = payroll_tax_rate($gross, $department);
    $tax     = $gross * $taxRate;
    return [
        'gross'    => $gross,
        'tax_rate' => $taxRate,
        'tax'      => $tax,
        'net'      => $gross - $tax,
    ];
}
