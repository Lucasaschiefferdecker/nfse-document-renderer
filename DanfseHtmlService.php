<?php

namespace GenHTML;

use Nfse\Dto\Nfse\NfseData;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

require_once __DIR__ . '/DanfseLayout.php';

class DanfseHtmlService
{
    public static function render(NfseData $nfseData): string
    {
        //=========================================
        // Layout
        //=========================================

        $layout = DanfseLayout::build($nfseData);

        //=========================================
        // QR Code
        //=========================================

        if (!empty($layout['data']['urlConsulta'])) {

            $options = new QROptions([
                'version'      => QRCode::VERSION_AUTO,
                'eccLevel'     => QRCode::ECC_M,
                'scale'        => 6,
                'quietzoneSize'=> 0,
                'outputType'   => QRCode::OUTPUT_IMAGE_PNG,
                'imageBase64'  => false, // importante
            ]);

            $png = (new QRCode($options))
                ->render($layout['data']['urlConsulta']);

            $layout['qrCode'] = base64_encode($png);
        }

        //=========================================
        // Logo
        //=========================================

        $logoPath = __DIR__ . '/nfse-logo-horizontal.png';

        $layout['logoData'] = is_file($logoPath)
            ? base64_encode((string)file_get_contents($logoPath))
            : null;

        
        //=========================================
        // Logo Prefeitura
        //=========================================

        $logoPathPrefeitura = __DIR__ . '/prefeitura.png';

        $layout['logoPrefeitura'] = is_file($logoPathPrefeitura)
            ? base64_encode((string)file_get_contents($logoPathPrefeitura))
            : null;


        //$layout['codigoBarras'] = null, OPCIONAL, NÃO IMPLEMENTADO AINDA

        //=========================================
        // Render
        //=========================================

        /* Debug
        echo '<pre>';
        print_r($layout['data']);
        die();
        */

        extract($layout);

        ob_start();

        include __DIR__ . '/template.php';

        return ob_get_clean();
    }
}