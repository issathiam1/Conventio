<?php

namespace App\Controller;

use Sensiolabs\GotenbergBundle\GotenbergPdfInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TestController extends AbstractController
{
    #[Route('/pdf/from-docx', name: 'app_pdf_docx')]
    public function convertDocx(GotenbergPdfInterface $gotenberg): Response
    {
        $cheminDocx = $this->getParameter('kernel.project_dir') . '/Convention-template-fr.docx';

        return $gotenberg->office()
            ->files($cheminDocx)
            ->generate()
            ->stream();
    }
}
