<?php
namespace CONSENTMANGER\ConsentmanagerV2\Controller;

use CONSENTMANGER\ConsentmanagerV2\Domain\Repository\ConsentmanagerRepository;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Core\Page\PageRenderer;
use TYPO3\CMS\Core\Utility\PathUtility;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;

class ConsentmanagerController extends ActionController
{
    protected ?ConsentmanagerRepository $consentmanagerRepository = null;

    public function __construct(protected readonly PageRenderer $pageRenderer)
    {
    }

    public function injectConsentmanagerRepository(ConsentmanagerRepository $consentmanagerRepository): void
    {
        $this->consentmanagerRepository = $consentmanagerRepository;
    }

    public function listAction(): ResponseInterface
    {
        return $this->htmlResponse();
    }

    public function editAction(): ResponseInterface
    {
        $this->pageRenderer->addCssFile(
            PathUtility::getPublicResourceWebPath('EXT:consentmanager_v2/Resources/Public/css/custom_v2.css')
        );
        $this->pageRenderer->addJsFooterFile(
            PathUtility::getPublicResourceWebPath('EXT:consentmanager_v2/Resources/Public/js/custom_v2.js')
        );

        $consentmanager = $this->consentmanagerRepository->selectValue();
        $this->view->assignMultiple([
            'consentmanagers' => $consentmanager,
            'typeAutomatic' => ($consentmanager['type'] ?? '') === 'automatic',
            'typeSemiAutomatic' => ($consentmanager['type'] ?? '') === 'semi_automatic',
        ]);
        return $this->htmlResponse();
    }

    public function checkAction(): ResponseInterface
    {
        $userData = $this->request->getArguments();
        if (!empty($userData['cmpId']) && !empty($userData['type'])) {
            $consentmanagers = $this->consentmanagerRepository->selectValue();

            $cmpcodeid_check = is_numeric($userData['cmpId']) ? 0 : 1;
            $cdnUrl = !empty($userData['cdnurl']) ? $userData['cdnurl'] : 'https://cdn.consentmanager.net';
            $deliveryUrl = !empty($userData['deliveryurl']) ? $userData['deliveryurl'] : 'https://delivery.consentmanager.net';

            $updateData = [
                'cmp_id' => $userData['cmpId'],
                'type' => $userData['type'],
                'cdnurl' => $cdnUrl,
                'deliveryurl' => $deliveryUrl,
                'custom_field' => $userData['customField'] ?? '',
                'uid' => $consentmanagers['uid'] ?? null,
                'cmpcodeid_str' => $cmpcodeid_check,
            ];

            if (!empty($consentmanagers['cmp_id']) && !empty($consentmanagers['type'])) {
                $this->consentmanagerRepository->updateValue($updateData);
                $this->addFlashMessage('Your data has been updated successfully');
            } else {
                $this->consentmanagerRepository->insertValue($updateData);
                $this->addFlashMessage('Your data has been saved successfully');
            }
        }

        return $this->redirect('edit');
    }
}
