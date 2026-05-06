<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\FxRate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use SimpleXMLElement;

class EcbFxService
{
    private const ECB_URL = 'https://www.ecb.europa.eu/stats/eurofxref/eurofxref-hist.xml';

    /** Download and upsert ECB rates. Returns count of upserted rows. */
    public function refresh(): int
    {
        $xml = $this->fetchXml();
        $count = 0;

        foreach ($xml->Cube->Cube as $timeCube) {
            $date = (string) $timeCube['time'];

            foreach ($timeCube->Cube as $rateCube) {
                $currency = (string) $rateCube['currency'];
                $rate     = (float) $rateCube['rate'];

                FxRate::updateOrCreate(
                    ['currency' => $currency, 'rate_date' => $date],
                    ['rate_to_eur' => $rate, 'source' => 'ecb_auto']
                );
                $count++;
            }
        }

        Log::info("ECB FX refresh: {$count} rates upserted.");

        return $count;
    }

    /** Manually set a rate (admin override). */
    public function setManual(string $currency, string $date, float $rate): FxRate
    {
        return FxRate::updateOrCreate(
            ['currency' => $currency, 'rate_date' => $date],
            ['rate_to_eur' => $rate, 'source' => 'manual_admin']
        );
    }

    private function fetchXml(): SimpleXMLElement
    {
        $response = Http::timeout(30)->get(self::ECB_URL);
        $response->throw();

        return new SimpleXMLElement($response->body());
    }
}
