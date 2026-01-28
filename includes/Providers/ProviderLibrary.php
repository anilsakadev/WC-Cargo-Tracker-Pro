<?php
declare(strict_types=1);

namespace WCCargoTracker\Providers;

/**
 * Class ProviderLibrary
 *
 * Stores the static list of supported cargo providers and their tracking URL templates.
 */
class ProviderLibrary
{
    /**
     * Get the list of all supported providers.
     *
     * @return array<string, array{label: string, url: string}>
     */
    public static function get_all(): array
    {
        return [
            'yurtici' => [
                'label' => 'Yurtiçi Kargo',
                'url' => 'https://www.yurticikargo.com/tr/online-servisler/gonderi-sorgula?code={tracking_number}'
            ],
            'aras' => [
                'label' => 'Aras Kargo',
                'url' => 'https://www.araskargo.com.tr/tr/kargo_takip?kargo_no={tracking_number}'
            ],
            'dhl' => [
                'label' => 'DHL eCommerce',
                'url' => 'https://www.mngkargo.com.tr/gonderitakip?gonderino={tracking_number}'
            ],
            'surat' => [
                'label' => 'Sürat Kargo',
                'url' => 'https://www.suratkargo.com.tr/KargoTakip/?kargotakipno={tracking_number}'
            ],
            'ptt' => [
                'label' => 'PTT Kargo',
                'url' => 'https://gonderitakip.ptt.gov.tr/Track/PttResult/Result?takipNo={tracking_number}'
            ],
            'ups' => [
                'label' => 'UPS Türkiye',
                'url' => 'https://www.ups.com.tr/WaybillSorgu.aspx?Waybill={tracking_number}'
            ],
            'hepsijet' => [
                'label' => 'HepsiJET',
                'url' => 'https://www.hepsijet.com/gonderi-takibi/{tracking_number}'
            ],
            'trendyol_express' => [
                'label' => 'Trendyol Express',
                'url' => 'https://kargotakip.trendyol.com/?orderNumber={tracking_number}'
            ],
            'kolay_gelsin' => [
                'label' => 'Kolay Gelsin',
                'url' => 'https://esube.kolaygelsin.com/shipment-tracking?trackingNumber={tracking_number}'
            ],
            'scotty' => [
                'label' => 'Scotty',
                'url' => 'https://scotty.com.tr/kargom-nerede?tracking_code={tracking_number}'
            ],
            'kargoist' => [
                'label' => 'Kargoist',
                'url' => 'https://kargotakip.kargoist.com/takip.php?takipno={tracking_number}'
            ],
            'jetizz' => [
                'label' => 'Jetizz',
                'url' => 'https://jetizz.com/kargo-takip?tracking_code={tracking_number}'
            ],
            'sendeo' => [
                'label' => 'Sendeo',
                'url' => 'https://kargotakip.sendeo.com.tr/kargo-takip-sonuc?trackingNumber={tracking_number}'
            ]
        ];
    }
}
