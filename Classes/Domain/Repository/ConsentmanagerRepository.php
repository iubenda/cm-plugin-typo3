<?php
namespace CONSENTMANGER\ConsentmanagerV2\Domain\Repository;

use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Persistence\Generic\Typo3QuerySettings;

class ConsentmanagerRepository extends \TYPO3\CMS\Extbase\Persistence\Repository
{
    public function initializeObject(): void
    {
        $querySettings = GeneralUtility::makeInstance(Typo3QuerySettings::class);
        $querySettings->setRespectStoragePage(false);
        $this->setDefaultQuerySettings($querySettings);
    }

    public function selectValue(): array
    {
        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getQueryBuilderForTable('tx_consentmanagerv2_domain_model_consentmanager');
        $row = $queryBuilder
            ->select('uid', 'type', 'cmp_id', 'cdnurl', 'deliveryurl', 'cmpcodeid_str', 'custom_field')
            ->from('tx_consentmanagerv2_domain_model_consentmanager')
            ->executeQuery()
            ->fetchAssociative();
        return is_array($row) ? $row : [];
    }

    public function updateValue(array $data): string
    {
        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getQueryBuilderForTable('tx_consentmanagerv2_domain_model_consentmanager');
        $queryBuilder
            ->update('tx_consentmanagerv2_domain_model_consentmanager')
            ->where($queryBuilder->expr()->eq('uid', $queryBuilder->createNamedParameter($data['uid'])))
            ->set('cmp_id', $data['cmp_id'])
            ->set('type', $data['type'])
            ->set('cdnurl', $data['cdnurl'])
            ->set('deliveryurl', $data['deliveryurl'])
            ->set('cmpcodeid_str', $data['cmpcodeid_str'])
            ->set('custom_field', $data['custom_field'])
            ->executeStatement();
        return 'updated';
    }

    public function insertValue(array $data): string
    {
        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getQueryBuilderForTable('tx_consentmanagerv2_domain_model_consentmanager');
        $queryBuilder
            ->insert('tx_consentmanagerv2_domain_model_consentmanager')
            ->values([
                'cmp_id' => $data['cmp_id'],
                'type' => $data['type'],
                'cdnurl' => 'https://cdn.consentmanager.net',
                'deliveryurl' => 'https://delivery.consentmanager.net',
                'cmpcodeid_str' => $data['cmpcodeid_str'],
                'custom_field' => $data['custom_field'],
            ])
            ->executeStatement();
        return 'saved';
    }
}
