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
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use T3G\Bundle\TemplateBundle\Pdf\AssociationLayoutPdf;
use T3G\Bundle\TemplateBundle\Pdf\GmbhLayoutPdf;
use T3G\Bundle\TemplateBundle\Pdf\SimplePdf;
use T3G\Bundle\TemplateBundle\Styleguide\DataProvider\FormDataProvider;
use T3G\Bundle\TemplateBundle\Styleguide\Navigation;
use T3G\Bundle\TemplateBundle\Styleguide\Status;
use T3G\Bundle\TemplateBundle\Styleguide\Usage;
use T3G\Bundle\TemplateBundle\Twig\Extension\StyleguideExtension;
use Twig\Environment;

class StyleguideController extends AbstractController
{
    /**
     * @return Response
     */
    public function index(): Response
    {
        return $this->render('@Template/styleguide/index.html.twig');
    }

    /**
     * What is done and what is still open in the styleguide.
     */
    public function status(Status $status, StyleguideExtension $styleguide): Response
    {
        return $this->render('@Template/styleguide/status.html.twig', [
            'pages' => $status->getPages($styleguide->hasData(...)),
            'open' => Status::OPEN,
        ]);
    }

    /**
     * All examples per application: a preview, the route of the original,
     * the components they are built of and what is still open.
     */
    public function examples(Environment $twig): Response
    {
        $applications = [];
        foreach (Navigation::getExamples() as $application => $entries) {
            foreach ($entries as $entry) {
                $template = '@Template/styleguide/example/' . $entry['key'] . '.html.twig';
                $code = $twig->getLoader()->exists($template) ? $twig->getLoader()->getSourceContext($template)->getCode() : '';
                $applications[$application][] = [
                    'entry' => $entry,
                    'components' => Usage::componentsIn($code),
                    'open' => Status::getOpen(Status::pageKey($entry)),
                ];
            }
        }
        $labels = [];
        foreach (Navigation::getEntries() as $entry) {
            if (!$entry['isExample']) {
                $labels[$entry['key']] = $entry;
            }
        }

        return $this->render('@Template/styleguide/examples.html.twig', [
            'applications' => $applications,
            'components' => $labels,
        ]);
    }

    /**
     * A whole page as an application builds it, with the data of the
     * provider "example/<name>".
     */
    public function example(string $name, StyleguideExtension $styleguide): Response
    {
        if (!Navigation::hasExample($name)) {
            throw new NotFoundHttpException(sprintf('The styleguide has no example "%s".', $name));
        }

        return $this->render('@Template/styleguide/example/' . $name . '.html.twig', array_merge(
            $styleguide->getData('example/' . $name),
            ['exampleName' => $name]
        ));
    }

    /**
     * @return Response
     */
    public function componentSiteLinks(): Response
    {
        return $this->render('@Template/styleguide/component/site_links.html.twig');
    }

    /**
     * @return Response
     */
    public function componentSiteQuote(): Response
    {
        return $this->render('@Template/styleguide/component/site_quote.html.twig');
    }

    /**
     * @return Response
     */
    public function componentSiteButtons(): Response
    {
        return $this->render('@Template/styleguide/component/site_buttons.html.twig');
    }

    /**
     * @return Response
     */
    public function componentSiteCards(): Response
    {
        return $this->render('@Template/styleguide/component/site_cards.html.twig');
    }

    /**
     * @return Response
     */
    public function componentAccordion(): Response
    {
        return $this->render('@Template/styleguide/component/accordion.html.twig');
    }

    /**
     * @return Response
     */
    public function componentAggregation(): Response
    {
        return $this->render('@Template/styleguide/component/aggregation.html.twig');
    }

    /**
     * @return Response
     */
    public function componentAlert(): Response
    {
        return $this->render('@Template/styleguide/component/alert.html.twig');
    }

    /**
     * @return Response
     */
    public function componentBadge(): Response
    {
        return $this->render('@Template/styleguide/component/badge.html.twig');
    }

    /**
     * @return Response
     */
    public function componentButton(): Response
    {
        return $this->render('@Template/styleguide/component/button.html.twig');
    }

    /**
     * @return Response
     */
    public function componentCard(): Response
    {
        return $this->render('@Template/styleguide/component/card.html.twig');
    }

    /**
     * @return Response
     */
    public function componentDashboard(): Response
    {
        return $this->render('@Template/styleguide/component/dashboard.html.twig');
    }

    /**
     * @return Response
     */
    public function componentDropdown(): Response
    {
        return $this->render('@Template/styleguide/component/dropdown.html.twig');
    }

    /**
     * @return Response
     */
    public function componentForm(): Response
    {
        return $this->render('@Template/styleguide/component/form.html.twig');
    }

    /**
     * The search of the RemoteDatalistType in the form demos: the
     * organizations whose label holds the words, as the script of the
     * bundle expects them.
     */
    public function componentFormSearch(Request $request, FormDataProvider $provider): JsonResponse
    {
        return new JsonResponse($provider->searchOrganizations((string) $request->query->get('term', '')));
    }

    /**
     * @return Response
     */
    public function componentNavigation(): Response
    {
        return $this->render('@Template/styleguide/component/navigation.html.twig');
    }

    /**
     * @return Response
     */
    public function componentColor(): Response
    {
        return $this->render('@Template/styleguide/component/color.html.twig');
    }

    /**
     * @return Response
     */
    public function componentToken(): Response
    {
        return $this->render('@Template/styleguide/component/token.html.twig');
    }

    /**
     * @return Response
     */
    public function componentFrame(): Response
    {
        return $this->render('@Template/styleguide/component/frame.html.twig');
    }

    /**
     * @return Response
     */
    public function componentStatus(): Response
    {
        return $this->render('@Template/styleguide/component/status.html.twig');
    }

    /**
     * @return Response
     */
    public function componentPricing(): Response
    {
        return $this->render('@Template/styleguide/component/pricing.html.twig');
    }

    /**
     * @return Response
     */
    public function componentProgress(): Response
    {
        return $this->render('@Template/styleguide/component/progress.html.twig');
    }

    /**
     * @return Response
     */
    public function componentDataTable(): Response
    {
        return $this->render('@Template/styleguide/component/datatable.html.twig');
    }

    /**
     * @return Response
     */
    public function componentGuide(): Response
    {
        return $this->render('@Template/styleguide/component/guide.html.twig');
    }

    /**
     * @return Response
     */
    public function componentText(): Response
    {
        return $this->render('@Template/styleguide/component/text.html.twig');
    }

    /**
     * @return Response
     */
    public function componentAvatar(): Response
    {
        return $this->render('@Template/styleguide/component/avatar.html.twig');
    }

    /**
     * @return Response
     */
    public function componentContentSection(): Response
    {
        return $this->render('@Template/styleguide/component/contentsection.html.twig');
    }

    /**
     * @return Response
     */
    public function componentSwitchTo(): Response
    {
        return $this->render('@Template/styleguide/component/switchto.html.twig');
    }

    /**
     * @return Response
     */
    public function componentChip(): Response
    {
        return $this->render('@Template/styleguide/component/chip.html.twig');
    }

    /**
     * @return Response
     */
    public function componentFileupload(): Response
    {
        return $this->render('@Template/styleguide/component/fileupload.html.twig');
    }

    /**
     * @return Response
     */
    public function componentDialog(): Response
    {
        return $this->render('@Template/styleguide/component/dialog.html.twig');
    }

    /**
     * @return Response
     */
    public function componentToc(): Response
    {
        return $this->render('@Template/styleguide/component/toc.html.twig');
    }

    /**
     * @return Response
     */
    public function componentHeading(): Response
    {
        return $this->render('@Template/styleguide/component/heading.html.twig');
    }

    /**
     * @return Response
     */
    public function componentTagLabel(): Response
    {
        return $this->render('@Template/styleguide/component/taglabel.html.twig');
    }

    /**
     * @return Response
     */
    public function componentToggle(): Response
    {
        return $this->render('@Template/styleguide/component/toggle.html.twig');
    }

    /**
     * @return Response
     */
    public function componentUser(): Response
    {
        return $this->render('@Template/styleguide/component/user.html.twig');
    }

    /**
     * @return Response
     */
    public function componentBoardCard(): Response
    {
        return $this->render('@Template/styleguide/component/boardcard.html.twig');
    }

    /**
     * @return Response
     */
    public function componentInfoCard(): Response
    {
        return $this->render('@Template/styleguide/component/infocard.html.twig');
    }

    /**
     * @return Response
     */
    public function componentActionBanner(): Response
    {
        return $this->render('@Template/styleguide/component/actionbanner.html.twig');
    }

    /**
     * @return Response
     */
    public function componentDetail(): Response
    {
        return $this->render('@Template/styleguide/component/detail.html.twig');
    }

    /**
     * @return Response
     */
    public function componentTimeline(): Response
    {
        return $this->render('@Template/styleguide/component/timeline.html.twig');
    }

    /**
     * @return Response
     */
    public function componentSearchField(): Response
    {
        return $this->render('@Template/styleguide/component/searchfield.html.twig');
    }

    /**
     * @return Response
     */
    public function componentPersonSearch(): Response
    {
        return $this->render('@Template/styleguide/component/personsearch.html.twig');
    }

    /**
     * @return Response
     */
    public function componentDaypicker(): Response
    {
        return $this->render('@Template/styleguide/component/daypicker.html.twig');
    }

    /**
     * @return Response
     */
    public function componentChangeSize(): Response
    {
        return $this->render('@Template/styleguide/component/changesize.html.twig');
    }

    /**
     * @return Response
     */
    public function componentCertificationTile(): Response
    {
        return $this->render('@Template/styleguide/component/certificationtile.html.twig');
    }

    /**
     * @return Response
     */
    public function componentBadgeImage(): Response
    {
        return $this->render('@Template/styleguide/component/badgeimage.html.twig');
    }

    /**
     * @return Response
     */
    public function componentChangeList(): Response
    {
        return $this->render('@Template/styleguide/component/changelist.html.twig');
    }

    /**
     * @return Response
     */
    public function componentTimer(): Response
    {
        return $this->render('@Template/styleguide/component/timer.html.twig');
    }

    /**
     * @return Response
     */
    public function componentAccountSummary(): Response
    {
        return $this->render('@Template/styleguide/component/accountsummary.html.twig');
    }

    /**
     * @return Response
     */
    public function componentLinkTile(): Response
    {
        return $this->render('@Template/styleguide/component/linktile.html.twig');
    }

    /**
     * @return Response
     */
    public function componentShowMore(): Response
    {
        return $this->render('@Template/styleguide/component/showmore.html.twig');
    }

    /**
     * @return Response
     */
    public function componentRowList(): Response
    {
        return $this->render('@Template/styleguide/component/rowlist.html.twig');
    }

    /**
     * @return Response
     */
    public function componentCodeName(): Response
    {
        return $this->render('@Template/styleguide/component/codename.html.twig');
    }

    /**
     * @return Response
     */
    public function componentCodeBox(): Response
    {
        return $this->render('@Template/styleguide/component/codebox.html.twig');
    }

    /**
     * @return Response
     */
    public function componentRecordCard(): Response
    {
        return $this->render('@Template/styleguide/component/recordcard.html.twig');
    }

    /**
     * @return Response
     */
    public function componentLogView(): Response
    {
        return $this->render('@Template/styleguide/component/logview.html.twig');
    }

    /**
     * @return Response
     */
    public function componentIconToolbar(): Response
    {
        return $this->render('@Template/styleguide/component/icontoolbar.html.twig');
    }

    /**
     * @return Response
     */
    public function componentTitleField(): Response
    {
        return $this->render('@Template/styleguide/component/titlefield.html.twig');
    }

    /**
     * @return Response
     */
    public function componentFormLayout(): Response
    {
        return $this->render('@Template/styleguide/component/formlayout.html.twig');
    }

    /**
     * @return Response
     */
    public function componentIconPicker(): Response
    {
        return $this->render('@Template/styleguide/component/iconpicker.html.twig');
    }

    /**
     * @return Response
     */
    public function componentChipSelect(): Response
    {
        return $this->render('@Template/styleguide/component/chipselect.html.twig');
    }

    /**
     * @return Response
     */
    public function componentBreadcrumb(): Response
    {
        return $this->render('@Template/styleguide/component/breadcrumb.html.twig');
    }

    /**
     * @return Response
     */
    public function componentTable(): Response
    {
        return $this->render('@Template/styleguide/component/table.html.twig');
    }

    /**
     * @return Response
     */
    public function componentViewTabs(): Response
    {
        return $this->render('@Template/styleguide/component/viewtabs.html.twig');
    }

    /**
     * @return Response
     */
    public function componentStatTile(): Response
    {
        return $this->render('@Template/styleguide/component/stattile.html.twig');
    }

    /**
     * @return Response
     */
    public function componentMeter(): Response
    {
        return $this->render('@Template/styleguide/component/meter.html.twig');
    }

    /**
     * @return Response
     */
    public function componentFactList(): Response
    {
        return $this->render('@Template/styleguide/component/factlist.html.twig');
    }

    /**
     * @return Response
     */
    public function componentEmptyState(): Response
    {
        return $this->render('@Template/styleguide/component/emptystate.html.twig');
    }

    /**
     * @return Response
     */
    public function componentSteps(): Response
    {
        return $this->render('@Template/styleguide/component/steps.html.twig');
    }

    /**
     * @return Response
     */
    public function componentLivetoggle(): Response
    {
        return $this->render('@Template/styleguide/component/livetoggle.html.twig');
    }

    /**
     * @return Response
     */
    public function componentChoicecard(): Response
    {
        return $this->render('@Template/styleguide/component/choicecard.html.twig');
    }

    /**
     * @return Response
     */
    public function componentToast(): Response
    {
        return $this->render('@Template/styleguide/component/toast.html.twig');
    }

    /**
     * @return Response
     */
    public function componentNotice(): Response
    {
        return $this->render('@Template/styleguide/component/notice.html.twig');
    }

    /**
     * @return Response
     */
    public function componentSteplist(): Response
    {
        return $this->render('@Template/styleguide/component/steplist.html.twig');
    }

    /**
     * @return Response
     */
    public function componentDetailsmenu(): Response
    {
        return $this->render('@Template/styleguide/component/detailsmenu.html.twig');
    }

    /**
     * @return Response
     */
    public function componentPanelcard(): Response
    {
        return $this->render('@Template/styleguide/component/panelcard.html.twig');
    }

    /**
     * @return Response
     */
    public function componentWidgetgrid(): Response
    {
        return $this->render('@Template/styleguide/component/widgetgrid.html.twig');
    }

    /**
     * @return Response
     */
    public function componentKanban(): Response
    {
        return $this->render('@Template/styleguide/component/kanban.html.twig');
    }

    /**
     * The server of the kanban demo that moves cards (libs/kanban-move.js):
     * "ok" takes any move to a column, also to a place in it (the field
     * "position" of a board with data-kanban-sort), "fail" answers with an
     * error.
     */
    public function componentKanbanMove(Request $request, string $result): Response
    {
        if ('fail' === $result || '' === (string) $request->request->get('column', '')) {
            return new Response('', Response::HTTP_CONFLICT);
        }

        return new Response('', Response::HTTP_NO_CONTENT);
    }

    /**
     * @return Response
     */
    public function componentActivityfeed(): Response
    {
        return $this->render('@Template/styleguide/component/activityfeed.html.twig');
    }

    /**
     * @return Response
     */
    public function componentIdentity(): Response
    {
        return $this->render('@Template/styleguide/component/identity.html.twig');
    }

    /**
     * @return Response
     */
    public function componentTrend(): Response
    {
        return $this->render('@Template/styleguide/component/trend.html.twig');
    }

    /**
     * @return Response
     */
    public function componentBarrows(): Response
    {
        return $this->render('@Template/styleguide/component/barrows.html.twig');
    }

    /**
     * @return Response
     */
    public function componentColumnchart(): Response
    {
        return $this->render('@Template/styleguide/component/columnchart.html.twig');
    }

    /**
     * @return Response
     */
    public function componentChart(): Response
    {
        return $this->render('@Template/styleguide/component/chart.html.twig');
    }

    /**
     * @return Response
     */
    public function componentPdfGmbH(): Response
    {
        $pdf = new SimplePdf(new GmbhLayoutPdf());
        $pdf->addPage();
        return $this->render('@Template/styleguide/component/pdf.html.twig', [
            'pdf' => $pdf
        ]);
    }

    /**
     * @return Response
     */
    public function componentPdfAssoc(): Response
    {
        $pdf = new SimplePdf(new AssociationLayoutPdf());
        $pdf->addPage();
        return $this->render('@Template/styleguide/component/pdf.html.twig', [
            'pdf' => $pdf
        ]);
    }
}
