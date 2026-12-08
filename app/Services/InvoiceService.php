<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Http\Response;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;
use Mpdf\Mpdf;

class InvoiceService
{
    public function generatePdf(Order $order): Mpdf
    {
        $order->load(['user', 'items.book.author', 'items.stationery', 'address', 'coupon']);

        $fontPath = resource_path('fonts');

        $defaultConfig = (new ConfigVariables)->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new FontVariables)->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_top' => 14,
            'margin_bottom' => 16,
            'margin_left' => 14,
            'margin_right' => 14,
            'fontDir' => array_merge($fontDirs, [$fontPath]),
            'fontdata' => $fontData + [
                'solaimanlipi' => [
                    'R' => 'SolaimanLipi.ttf',
                    'useOTL' => 0xFF,
                    'useKashida' => 75,
                ],
            ],
            'default_font' => 'solaimanlipi',
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
            'tempDir' => storage_path('mpdf'),
        ]);

        $html = view('invoices.order', [
            'order' => $order,
            'logoDataUri' => $this->resolveLogoDataUri(),
        ])->render();
        $mpdf->WriteHTML($html);

        return $mpdf;
    }

    /**
     * Resolve the configured company logo into a data URI that mPDF can embed reliably.
     */
    protected function resolveLogoDataUri(): ?string
    {
        $candidates = array_filter([
            setting('header_logo'),
            setting('footer_logo'),
        ]);

        foreach ($candidates as $relativePath) {
            $paths = [
                storage_path('app/public/'.ltrim($relativePath, '/')),
                public_path('storage/'.ltrim($relativePath, '/')),
            ];

            foreach ($paths as $fullPath) {
                if (! is_file($fullPath) || ! is_readable($fullPath)) {
                    continue;
                }

                $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
                $contents = @file_get_contents($fullPath);
                if ($contents === false) {
                    continue;
                }

                // Convert WebP to PNG when GD is available because mPDF support varies across builds.
                if ($ext === 'webp' && function_exists('imagecreatefromstring')) {
                    $image = @imagecreatefromstring($contents);
                    if ($image !== false) {
                        ob_start();
                        imagepng($image);
                        $pngData = ob_get_clean();
                        imagedestroy($image);
                        if ($pngData) {
                            return 'data:image/png;base64,'.base64_encode($pngData);
                        }
                    }
                }

                $mime = match ($ext) {
                    'jpg', 'jpeg' => 'image/jpeg',
                    'png' => 'image/png',
                    'gif' => 'image/gif',
                    'svg' => 'image/svg+xml',
                    'webp' => 'image/webp',
                    default => null,
                };

                if ($mime) {
                    return 'data:'.$mime.';base64,'.base64_encode($contents);
                }
            }
        }

        return null;
    }

    public function download(Order $order): Response
    {
        $mpdf = $this->generatePdf($order);

        return response($mpdf->Output("invoice-{$order->invoice_no}.pdf", 'S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="invoice-'.$order->invoice_no.'.pdf"',
        ]);
    }

    public function stream(Order $order): Response
    {
        $mpdf = $this->generatePdf($order);

        return response($mpdf->Output("invoice-{$order->invoice_no}.pdf", 'S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="invoice-'.$order->invoice_no.'.pdf"',
        ]);
    }
}
