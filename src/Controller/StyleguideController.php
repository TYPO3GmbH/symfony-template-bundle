<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use T3G\Bundle\TemplateBundle\Pdf\AbstractLayoutPdf;
use T3G\Bundle\TemplateBundle\Pdf\AssociationLayoutPdf;
use T3G\Bundle\TemplateBundle\Pdf\GmbhLayoutPdf;
use T3G\Bundle\TemplateBundle\Pdf\SimplePdf;
use T3G\Bundle\TemplateBundle\Styleguide\DataProvider\FormDataProvider;

/**
 * The styleguide of the bundle checks its PHP side: the Twig functions,
 * filters and tags, the form theme with real Symfony forms and the PDF
 * layouts. How things look is shown in the Storybook of t3g/hottie-ui.
 */
class StyleguideController extends AbstractController
{
    public function index(FormDataProvider $provider): Response
    {
        $forms = array_filter(
            $provider->getData(),
            static fn (string $key): bool => str_starts_with($key, 'symfony') || 'bundleTypes' === $key,
            \ARRAY_FILTER_USE_KEY
        );

        return $this->render('@Template/styleguide/index.html.twig', [
            'forms' => $forms,
            'date' => new \DateTimeImmutable('-90 minutes'),
            // The filter "markdown" needs the class of Parsedown 1.
            'parsedown' => class_exists(\Parsedown::class),
        ]);
    }

    /**
     * The search of the RemoteDatalistType in the forms: the organizations
     * whose label holds the words, as the script of the bundle expects them.
     */
    public function formSearch(Request $request, FormDataProvider $provider): JsonResponse
    {
        return new JsonResponse($provider->searchOrganizations((string) $request->query->get('term', '')));
    }

    public function pdfGmbH(): Response
    {
        return $this->renderPdf('TYPO3 GmbH', new GmbhLayoutPdf());
    }

    public function pdfAssoc(): Response
    {
        return $this->renderPdf('TYPO3 Association', new AssociationLayoutPdf());
    }

    private function renderPdf(string $title, AbstractLayoutPdf $layout): Response
    {
        $pdf = new SimplePdf($layout);
        $pdf->addPage();

        return $this->render('@Template/styleguide/pdf.html.twig', ['pdf' => $pdf, 'title' => $title]);
    }
}
