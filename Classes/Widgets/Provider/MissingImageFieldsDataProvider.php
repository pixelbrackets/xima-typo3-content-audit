<?php

declare(strict_types=1);

namespace Xima\XimaTypo3ContentAudit\Widgets\Provider;

use TYPO3\CMS\Core\Authentication\BackendUserAuthentication;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\QueryBuilder;
use TYPO3\CMS\Core\Resource\Folder;
use TYPO3\CMS\Core\Resource\ResourceFactory;
use TYPO3\CMS\Dashboard\Widgets\ListDataProviderInterface;

class MissingImageFieldsDataProvider implements ListDataProviderInterface
{
    private const DISPLAY_LIMIT = 20;

    protected string $missingField = 'alternative';
    public function __construct(private readonly ConnectionPool $connectionPool, private readonly ResourceFactory $resourceFactory)
    {
    }

    /**
    * @param string $missingField
    */
    public function setMissingField(string $missingField): void
    {
        $this->missingField = $missingField;
    }

    /**
    * @throws \Doctrine\DBAL\Exception
    */
    public function getItems(): array
    {
        $queryBuilder = $this->createImageMetadataQueryBuilder();
        if ($queryBuilder === null) {
            // Non-admin user without any writable file mount
            return [
                'matchCount' => 0,
                'totalCount' => 0,
                'results' => [],
            ];
        }

        $queryBuilder->andWhere(
            $queryBuilder->expr()->or(
                $queryBuilder->expr()->eq('meta.' . $this->missingField, $queryBuilder->createNamedParameter('')),
                $queryBuilder->expr()->isNull('meta.' . $this->missingField)
            )
        );

        // Count missing alt texts
        $missingCountQueryBuilder = clone $queryBuilder;
        $matchCount = (int)$missingCountQueryBuilder->count('meta.uid')->executeQuery()->fetchOne();

        $rows = $queryBuilder
            ->select(
                'meta.uid',
                'meta.title',
                'meta.sys_language_uid',
                'meta.tstamp',
                'meta.crdate',
                'meta.' . $this->missingField,
                'meta.file', // reference to sys_file
                'file.identifier',
                'file.name',
                'file.mime_type'
            )
            ->orderBy('meta.tstamp', 'DESC')
            ->addOrderBy('meta.uid', 'ASC')
            ->executeQuery()
            ->fetchAllAssociative();

        // Check if the current BE user can edit the metadata of the file
        $results = [];
        foreach ($rows as $row) {
            $fileObject = $this->resourceFactory->getFileObject((int)$row['file']);
            try {
                $fileObject->getParentFolder();
            } catch (\Throwable $th) {
                $fileObject->setMissing(true);
            }

            if (!$fileObject->getStorage()->checkFileActionPermission('editMeta', $fileObject)) {
                continue;
            }

            $row['file'] = $fileObject;
            $results[] = $row;
            if (count($results) >= self::DISPLAY_LIMIT) {
                break;
            }
        }

        // Count total image metadata records
        $totalCount = (int)$this->createImageMetadataQueryBuilder()
            ?->count('meta.uid')
            ->executeQuery()
            ->fetchOne();

        return [
            'matchCount' => $matchCount,
            'totalCount' => $totalCount,
            'results' => $results,
        ];
    }

    /**
    * Query for metadata of all images whose metadata the current backend user may edit,
    * or null if the user may not edit the metadata of any file.
    */
    private function createImageMetadataQueryBuilder(): ?QueryBuilder
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('sys_file_metadata');
        $queryBuilder
            ->from('sys_file_metadata', 'meta')
            ->innerJoin(
                'meta',
                'sys_file',
                'file',
                'file.uid = meta.file'
            )
            ->where(
                $queryBuilder->expr()->like(
                    'file.mime_type',
                    $queryBuilder->createNamedParameter('image/%')
                )
            );

        $backendUser = $this->getBackendUser();
        if ($backendUser === null || $backendUser->isAdmin()) {
            return $queryBuilder;
        }

        // Restrict to writable file mounts; read-only mounts (e.g. from
        // options.folderTree.altElementBrowserMountPoints) don't allow editing metadata
        $fileMountConstraints = [];
        foreach ($backendUser->getFileStorages() as $storage) {
            foreach ($storage->getFileMounts() as $fileMount) {
                if (!empty($fileMount['read_only']) || !($fileMount['folder'] ?? null) instanceof Folder) {
                    continue;
                }
                $folderIdentifier = rtrim($fileMount['folder']->getIdentifier(), '/') . '/';
                $fileMountConstraints[] = $queryBuilder->expr()->and(
                    $queryBuilder->expr()->eq(
                        'file.storage',
                        $queryBuilder->createNamedParameter($storage->getUid(), Connection::PARAM_INT)
                    ),
                    $queryBuilder->expr()->like(
                        'file.identifier',
                        $queryBuilder->createNamedParameter($queryBuilder->escapeLikeWildcards($folderIdentifier) . '%')
                    )
                );
            }
        }

        if ($fileMountConstraints === []) {
            return null;
        }

        return $queryBuilder->andWhere($queryBuilder->expr()->or(...$fileMountConstraints));
    }

    private function getBackendUser(): ?BackendUserAuthentication
    {
        $backendUser = $GLOBALS['BE_USER'] ?? null;
        return $backendUser instanceof BackendUserAuthentication ? $backendUser : null;
    }
}
