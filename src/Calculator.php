<?php

declare(strict_types=1);

class Calculator
{
    /**
     * Calcula o lucro da operação e as projeções para 7, 15 e 30 dias.
     *
     * @param array $input
     * @return array
     * @throws InvalidArgumentException
     */
    public static function calculate(array $input): array
    {
        $adSpend = self::toFloat($input['ad_spend'] ?? 0);
        $adTaxPercent = self::toFloat($input['ad_tax_percent'] ?? 0);
        $avgTicket = self::toFloat($input['avg_ticket'] ?? 0);
        $cpa = self::toFloat($input['cpa'] ?? 0);
        $periodDays = (int) ($input['period_days'] ?? 1);
        $fees = is_array($input['fees'] ?? null) ? $input['fees'] : [];

        if ($adSpend < 0) {
            throw new InvalidArgumentException('O gasto em Ads não pode ser negativo.');
        }
        if ($adTaxPercent < 0) {
            throw new InvalidArgumentException('O imposto sobre Ads não pode ser negativo.');
        }
        if ($avgTicket < 0) {
            throw new InvalidArgumentException('O ticket médio não pode ser negativo.');
        }
        if ($cpa <= 0) {
            throw new InvalidArgumentException('O CPA atual deve ser maior que zero.');
        }
        if ($periodDays < 1) {
            $periodDays = 1;
        }

        $conversions = $adSpend / $cpa;
        $grossRevenue = $conversions * $avgTicket;
        $adTaxAmount = $adSpend * ($adTaxPercent / 100.0);

        $normalizedFees = [];
        $totalTransactionFees = 0.0;
        $fixedFeePerSale = 0.0;
        $percentFeeRate = 0.0;

        foreach ($fees as $index => $fee) {
            if (!is_array($fee)) {
                continue;
            }
            $type = ($fee['type'] ?? 'percent') === 'fixed' ? 'fixed' : 'percent';
            $value = max(0.0, self::toFloat($fee['value'] ?? 0));
            $name = trim((string) ($fee['name'] ?? ''));
            if ($name === '') {
                $name = 'Taxa ' . ($index + 1);
            }

            if ($type === 'fixed') {
                $feeAmount = $conversions * $value;
                $fixedFeePerSale += $value;
            } else {
                $feeAmount = $grossRevenue * ($value / 100.0);
                $percentFeeRate += ($value / 100.0);
            }

            $totalTransactionFees += $feeAmount;
            $normalizedFees[] = [
                'name' => $name,
                'type' => $type,
                'value' => round($value, 4),
                'amount' => round($feeAmount, 2),
            ];
        }

        $totalCost = $adSpend + $adTaxAmount + $totalTransactionFees;
        $netProfit = $grossRevenue - $totalCost;

        $roas = $adSpend > 0 ? ($grossRevenue / $adSpend) : 0.0;
        $roi = $totalCost > 0 ? (($netProfit / $totalCost) * 100.0) : 0.0;
        $margin = $grossRevenue > 0 ? (($netProfit / $grossRevenue) * 100.0) : 0.0;

        $netPerSaleBeforeAds = $avgTicket - $fixedFeePerSale - ($avgTicket * $percentFeeRate);
        $adTaxMultiplier = 1.0 + ($adTaxPercent / 100.0);
        $breakEvenCpa = $adTaxMultiplier > 0 ? max(0.0, $netPerSaleBeforeAds / $adTaxMultiplier) : 0.0;

        $projections = [];
        foreach ([7, 15, 30] as $days) {
            $factor = $days / $periodDays;
            $projGross = $grossRevenue * $factor;
            $projAdSpend = $adSpend * $factor;
            $projAdTax = $adTaxAmount * $factor;
            $projFees = $totalTransactionFees * $factor;
            $projTotalCost = $totalCost * $factor;
            $projProfit = $netProfit * $factor;
            $projConversions = $conversions * $factor;

            $projections[(string) $days] = [
                'days' => $days,
                'conversions' => round($projConversions, 2),
                'ad_spend' => round($projAdSpend, 2),
                'ad_tax_amount' => round($projAdTax, 2),
                'transaction_fees' => round($projFees, 2),
                'total_cost' => round($projTotalCost, 2),
                'gross_revenue' => round($projGross, 2),
                'net_profit' => round($projProfit, 2),
            ];
        }

        return [
            'inputs' => [
                'ad_spend' => round($adSpend, 2),
                'ad_tax_percent' => round($adTaxPercent, 4),
                'avg_ticket' => round($avgTicket, 2),
                'cpa' => round($cpa, 2),
                'period_days' => $periodDays,
                'fees' => $normalizedFees,
            ],
            'summary' => [
                'conversions' => round($conversions, 2),
                'gross_revenue' => round($grossRevenue, 2),
                'ad_spend' => round($adSpend, 2),
                'ad_tax_amount' => round($adTaxAmount, 2),
                'total_transaction_fees' => round($totalTransactionFees, 2),
                'total_cost' => round($totalCost, 2),
                'net_profit' => round($netProfit, 2),
                'roas' => round($roas, 2),
                'roi_percent' => round($roi, 2),
                'margin_percent' => round($margin, 2),
                'break_even_cpa' => round($breakEvenCpa, 2),
            ],
            'projections' => $projections,
        ];
    }

    private static function toFloat(mixed $value): float
    {
        if (is_int($value) || is_float($value)) {
            return (float) $value;
        }
        $str = trim((string) $value);
        if ($str === '') {
            return 0.0;
        }
        // Suporta vírgula decimal caso venha como string pt-BR sem separador de milhar
        if (str_contains($str, ',') && !str_contains($str, '.')) {
            $str = str_replace(',', '.', $str);
        }
        return (float) $str;
    }
}
