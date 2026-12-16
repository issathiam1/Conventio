<?php

namespace App\Service;

use Symfony\Component\Mime\Part\DataPart;
use Symfony\Component\Mime\Part\Multipart\FormDataPart;
use Symfony\Contracts\HttpClient\HttpClientInterface;
class YouTrustService
{
    private HttpClientInterface $yousignClient;

    // Constructeur : injection du client HTTP
    public function __construct(HttpClientInterface $yousignClient)
    {
        $this->yousignClient = $yousignClient;
    }

    // Créer une demande de signature
    public function createSignatureRequest(string $nameSignatureRequest): string
    {
        $data = [
            'delivery_mode' => 'email',
            'reminder_settings' => [
                'interval_in_days' => 1,
                'max_occurrences' => 10,
            ],
            'name' => $nameSignatureRequest,
            'ordered_signers' => true,
            'ordered_approvers' => false,
            'timezone' => 'Europe/Paris',
        ];

        $response = $this->yousignClient->request(
            'POST',
            'signature_requests',
            [
                'json' => $data,
            ]
        );

        return $response->getContent();
    }

    // Ajouter un document à une demande de signature
    public function addDocumentToSignatureRequest(
        string $idSignatureRequest,
        string $filePath,
        string $fileName
    ): string {
        $formFields = [
            'nature' => 'signable_document',
            'file' => DataPart::fromPath(
                $filePath,
                $fileName,
                'application/pdf'
            ),
            'parse_anchors' => 'true',
        ];

        $formData = new FormDataPart($formFields);

        $response = $this->yousignClient->request(
            'POST',
            sprintf(
                'signature_requests/%s/documents',
                $idSignatureRequest
            ),
            [
                'headers' => $formData->getPreparedHeaders()->toArray(),
                'body' => $formData->bodyToIterable(),
            ]
        );

        return $response->getContent();
    }

    // Ajouter un signataire à une demande de signature
    public function addSignerToSignatureRequest(
        string $documentId,
        string $idSignatureRequest
    ): string {
        $data = [
            'info' => [
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'jdoe@example.com',
                'locale' => 'fr',
            ],
            'fields' => [
                [
                    'type' => 'signature',
                    'document_id' => $documentId,
                    'page' => 1,
                    'x' => 77,
                    'y' => 581,
                ],
            ],
            'signature_level' => 'electronic_signature',
            'signature_authentication_mode' => 'no_otp',
        ];

        $response = $this->yousignClient->request(
            'POST',
            sprintf(
                'signature_requests/%s/signers',
                $idSignatureRequest
            ),
            [
                'json' => $data,
            ]
        );

        return $response->getContent();
    }
}
