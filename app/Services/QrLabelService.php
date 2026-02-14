<?php

namespace App\Services;

use App\Models\Vehicle;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Support\Facades\Storage;

class QrLabelService
{
    /**
     * Generate QR code as SVG string (plain, no logo inside - for mobile scanning).
     */
    public function qrSvg(string $content): string
    {
        $options = new QROptions([
            'outputType' => QRCode::OUTPUT_MARKUP_SVG,
            'scale' => 8,
            'markupDark' => '#000000',
            'markupLight' => '#ffffff',
            'addQuietzone' => true,
            'quietzoneSize' => 4,
            'imageBase64' => false,
        ]);
        return (new QRCode($options))->render($content);
    }

    /**
     * Content to encode in QR: vehicle ID for app to look up vehicle and its data.
     * PIN (4-digit) is used separately to complete the refuel.
     */
    public function qrContentForVehicle(Vehicle $vehicle): string
    {
        return (string) $vehicle->id;
    }

    /**
     * Generate PDF label for vehicle (brand colors, org name, plate, QR).
     * Returns path in private storage or temp.
     */
    public function generateLabelPdf(Vehicle $vehicle): string
    {
        $vehicle->load('organization');
        $qrSvg = $this->qrSvg($this->qrContentForVehicle($vehicle));

        $html = view('pdf.vehicle-qr-label', [
            'vehicle' => $vehicle,
            'qrSvg' => $qrSvg,
        ])->render();

        $pdf = \PDF::loadHTML($html)->setWarnings(false);
        $path = 'labels/vehicle-' . $vehicle->id . '-' . now()->format('Y-m-d-His') . '.pdf';
        $fullPath = Storage::disk('local')->path($path);
        \Illuminate\Support\Facades\File::ensureDirectoryExists(dirname($fullPath));
        $pdf->save($fullPath);

        return $path;
    }
}
