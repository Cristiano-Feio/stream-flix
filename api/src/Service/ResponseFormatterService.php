<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class ResponseFormatterService
{
    /**
     * Format response based on Accept header or format query param
     */
    public function format(Request $request, array $data, int $statusCode = 200): Response
    {
        $format = $this->getRequestedFormat($request);

        if ($format === 'xml') {
            return $this->xmlResponse($data, $statusCode);
        }

        // Default to JSON
        return new Response(
            json_encode($data),
            $statusCode,
            ['Content-Type' => 'application/json']
        );
    }

    /**
     * Determine requested format from Accept header or query param
     */
    private function getRequestedFormat(Request $request): string
    {
        // Check query parameter first
        $formatParam = $request->query->get('format');
        if ($formatParam === 'xml') {
            return 'xml';
        }

        // Check Accept header
        $acceptHeader = $request->headers->get('Accept', '');
        if (str_contains($acceptHeader, 'application/xml') || str_contains($acceptHeader, 'text/xml')) {
            return 'xml';
        }

        return 'json';
    }

    /**
     * Create XML response from array
     */
    private function xmlResponse(array $data, int $statusCode): Response
    {
        $xml = new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><response/>');
        $this->arrayToXml($data, $xml);

        return new Response(
            $xml->asXML(),
            $statusCode,
            ['Content-Type' => 'application/xml']
        );
    }

    /**
     * Recursively convert array to XML
     */
    private function arrayToXml(array $data, \SimpleXMLElement &$xml): void
    {
        foreach ($data as $key => $value) {
            // Handle numeric keys
            if (is_numeric($key)) {
                $key = 'item';
            }

            // Sanitize key names
            $key = preg_replace('/[^a-zA-Z0-9_]/', '_', $key);

            if (is_array($value)) {
                // Check if it's an indexed array (list)
                if (array_keys($value) === range(0, count($value) - 1)) {
                    // It's a list
                    foreach ($value as $item) {
                        $subnode = $xml->addChild($key);
                        if (is_array($item)) {
                            $this->arrayToXml($item, $subnode);
                        } else {
                            $subnode[0] = htmlspecialchars((string)$item);
                        }
                    }
                } else {
                    // It's an associative array
                    $subnode = $xml->addChild($key);
                    $this->arrayToXml($value, $subnode);
                }
            } else {
                // Scalar value
                $xml->addChild($key, htmlspecialchars((string)$value));
            }
        }
    }
}
