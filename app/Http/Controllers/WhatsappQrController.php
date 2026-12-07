<?php

namespace App\Http\Controllers;

use App\Models\SiteSection;
use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Renderer\Color\Rgb;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\Fill;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;

class WhatsappQrController extends Controller
{
    public const DEFAULT_PHONE_DISPLAY = '+33 6 99 44 96 19';

    public const DEFAULT_WHATSAPP_MESSAGE = 'Bonjour KKS Technologies, je souhaite parler de mon projet.';

    /**
     * Resolve dynamic WhatsApp contact & QR code URLs from the CMS Contact section.
     *
     * @return array{
     *     phoneDisplay: string,
     *     phoneHref: string,
     *     whatsappHref: string,
     *     qrTargetUrl: string,
     *     qrImageUrl: string
     * }
     */
    public static function sharedContactData(): array
    {
        $phoneDisplay = self::resolvePhoneDisplay();
        $digits = preg_replace('/\D+/', '', $phoneDisplay) ?: '33699449619';
        $cleanedTel = preg_replace('/[^+\d]/', '', $phoneDisplay) ?: '+'.$digits;

        $qrTargetUrl = 'https://wa.me/'.$digits;
        $whatsappHref = $qrTargetUrl.'?text='.rawurlencode(self::DEFAULT_WHATSAPP_MESSAGE);

        return [
            'phoneDisplay' => $phoneDisplay,
            'phoneHref' => 'tel:'.$cleanedTel,
            'whatsappHref' => $whatsappHref,
            'qrTargetUrl' => $qrTargetUrl,
            'qrImageUrl' => '/whatsapp-qr.svg?v='.$digits,
        ];
    }

    public function show(): Response
    {
        $data = self::sharedContactData();

        $renderer = new ImageRenderer(
            new RendererStyle(
                240,
                1,
                null,
                null,
                Fill::uniformColor(
                    new Rgb(255, 255, 255),
                    new Rgb(19, 27, 46),
                ),
            ),
            new SvgImageBackEnd,
        );

        $writer = new Writer($renderer);
        $svg = $writer->writeString(
            $data['qrTargetUrl'],
            'UTF-8',
            ErrorCorrectionLevel::M(),
        );

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml; charset=utf-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    private static function resolvePhoneDisplay(): string
    {
        if (! Schema::hasTable('site_sections')) {
            return self::DEFAULT_PHONE_DISPLAY;
        }

        $section = SiteSection::query()
            ->where('page_slug', 'contact')
            ->where('section_key', 'hero')
            ->first();

        if (! $section || ! is_array($section->fields)) {
            return self::DEFAULT_PHONE_DISPLAY;
        }

        foreach ($section->fields as $field) {
            if (is_array($field) && ($field['key'] ?? null) === 'phone') {
                $value = trim((string) ($field['value'] ?? ''));
                if ($value !== '') {
                    return $value;
                }
            }
        }

        return self::DEFAULT_PHONE_DISPLAY;
    }
}

