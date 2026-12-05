<?php

namespace App\Http\Controllers;

use App\Services\LibrarySoapService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SoapController extends Controller
{
    /**
     * SOAP 1.1 endpoint (non-WSDL mode). Requires the PHP "soap" extension.
     * Client:  new SoapClient(null, ['location' => url('/soap/library'), 'uri' => url('/soap/library')])
     */
    public function handle(Request $request): Response
    {
        $server = new \SoapServer(null, ['uri' => url('/soap/library')]);
        $server->setObject(new LibrarySoapService());

        ob_start();
        $server->handle($request->getContent());
        $xml = ob_get_clean();

        return response($xml, 200, ['Content-Type' => 'text/xml; charset=utf-8']);
    }
}
