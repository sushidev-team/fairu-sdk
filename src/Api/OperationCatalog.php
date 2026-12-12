<?php

declare(strict_types=1);

namespace SushiDev\Fairu\Api;

/** Generated from tests/fixtures/schema.graphql by composer schema:sync. */
final class OperationCatalog
{
    public const OPERATIONS = array (
  'fairuHealthCheck' =>
  array (
    'kind' => 'query',
    'field' => 'fairuHealthCheck',
    'operationName' => 'ApiFairuHealthCheck',
    'args' =>
    array (
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename healthy }',
  ),
  'fairuSupportedDomains' =>
  array (
    'kind' => 'query',
    'field' => 'fairuSupportedDomains',
    'operationName' => 'ApiFairuSupportedDomains',
    'args' =>
    array (
    ),
    'required' =>
    array (
    ),
    'selection' => '',
  ),
  'fairuTenant' =>
  array (
    'kind' => 'query',
    'field' => 'fairuTenant',
    'operationName' => 'ApiFairuTenant',
    'args' =>
    array (
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename id name }',
  ),
  'fairuFile' =>
  array (
    'kind' => 'query',
    'field' => 'fairuFile',
    'operationName' => 'ApiFairuFile',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '{ __typename id mime size name url }',
  ),
  'fairuFileByPath' =>
  array (
    'kind' => 'query',
    'field' => 'fairuFileByPath',
    'operationName' => 'ApiFairuFileByPath',
    'args' =>
    array (
      'path' => 'String!',
    ),
    'required' =>
    array (
      0 => 'path',
    ),
    'selection' => '{ __typename id mime size name url }',
  ),
  'fairuFileByFingerprint' =>
  array (
    'kind' => 'query',
    'field' => 'fairuFileByFingerprint',
    'operationName' => 'ApiFairuFileByFingerprint',
    'args' =>
    array (
      'fingerprint' => 'String!',
    ),
    'required' =>
    array (
      0 => 'fingerprint',
    ),
    'selection' => '{ __typename id mime size name url }',
  ),
  'fairuSearch' =>
  array (
    'kind' => 'query',
    'field' => 'fairuSearch',
    'operationName' => 'ApiFairuSearch',
    'args' =>
    array (
      'page' => 'Int',
      'perPage' => 'Int',
      'search' => 'String!',
      'folders' => '[ID!]',
      'includeDescendants' => 'Boolean',
      'orderBy' => 'String',
      'orderDirection' => 'FairuSortingDirection',
    ),
    'required' =>
    array (
      0 => 'search',
    ),
    'selection' => '{ __typename data { __typename id mime size name url } paginatorInfo { __typename count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuFileComments' =>
  array (
    'kind' => 'query',
    'field' => 'fairuFileComments',
    'operationName' => 'ApiFairuFileComments',
    'args' =>
    array (
      'file' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'file',
    ),
    'selection' => '{ __typename id file_id }',
  ),
  'fairuMultipleFiles' =>
  array (
    'kind' => 'query',
    'field' => 'fairuMultipleFiles',
    'operationName' => 'ApiFairuMultipleFiles',
    'args' =>
    array (
      'ids' => '[ID!]',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename id mime size name url }',
  ),
  'fairuFilesTotalSize' =>
  array (
    'kind' => 'query',
    'field' => 'fairuFilesTotalSize',
    'operationName' => 'ApiFairuFilesTotalSize',
    'args' =>
    array (
      'ids' => '[ID!]!',
    ),
    'required' =>
    array (
      0 => 'ids',
    ),
    'selection' => '',
  ),
  'fairuFiles' =>
  array (
    'kind' => 'query',
    'field' => 'fairuFiles',
    'operationName' => 'ApiFairuFiles',
    'args' =>
    array (
      'page' => 'Int',
      'perPage' => 'Int',
      'folder' => 'ID',
      'search' => 'String',
      'filter' => 'FairuFolderFilter',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename data { __typename id mime size name url } paginatorInfo { __typename count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuFilesCursor' =>
  array (
    'kind' => 'query',
    'field' => 'fairuFilesCursor',
    'operationName' => 'ApiFairuFilesCursor',
    'args' =>
    array (
      'first' => 'Int',
      'after' => 'String',
      'folder' => 'ID',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename data { __typename id name mime } pageInfo { __typename endCursor hasNextPage } }',
  ),
  'fairuFolder' =>
  array (
    'kind' => 'query',
    'field' => 'fairuFolder',
    'operationName' => 'ApiFairuFolder',
    'args' =>
    array (
      'page' => 'Int',
      'perPage' => 'Int',
      'folder' => 'ID',
      'search' => 'String',
      'globalSearch' => 'Boolean',
      'orderBy' => 'String',
      'orderDirection' => 'FairuSortingDirection',
      'onlyFolder' => 'Boolean',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename data { __typename ... on FairuAsset { id name mime } ... on FairuFolder { id name } } paginatorInfo { __typename total currentPage lastPage hasMorePages } }',
  ),
  'fairuFolderByPath' =>
  array (
    'kind' => 'query',
    'field' => 'fairuFolderByPath',
    'operationName' => 'ApiFairuFolderByPath',
    'args' =>
    array (
      'path' => 'String!',
    ),
    'required' =>
    array (
      0 => 'path',
    ),
    'selection' => '{ __typename id name }',
  ),
  'fairuAllFilesFlat' =>
  array (
    'kind' => 'query',
    'field' => 'fairuAllFilesFlat',
    'operationName' => 'ApiFairuAllFilesFlat',
    'args' =>
    array (
      'afterCursor' => 'String',
      'limit' => 'Int',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename entries { __typename id name path mime size } nextCursor hasMore }',
  ),
  'fairuGallery' =>
  array (
    'kind' => 'query',
    'field' => 'fairuGallery',
    'operationName' => 'ApiFairuGallery',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '{ __typename id name items { __typename id mime size name url } }',
  ),
  'fairuGalleries' =>
  array (
    'kind' => 'query',
    'field' => 'fairuGalleries',
    'operationName' => 'ApiFairuGalleries',
    'args' =>
    array (
      'tenants' => '[ID!]!',
      'page' => 'Int',
      'perPage' => 'Int',
      'from' => 'String',
      'until' => 'String',
      'search' => 'String',
      'orderBy' => 'String',
      'orderDirection' => 'String',
    ),
    'required' =>
    array (
      0 => 'tenants',
    ),
    'selection' => '{ __typename data { __typename id name items { __typename id mime size name url } } paginatorInfo { __typename count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuCopyrights' =>
  array (
    'kind' => 'query',
    'field' => 'fairuCopyrights',
    'operationName' => 'ApiFairuCopyrights',
    'args' =>
    array (
      'page' => 'Int',
      'perPage' => 'Int',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename data { __typename id name } paginatorInfo { __typename count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuCopyright' =>
  array (
    'kind' => 'query',
    'field' => 'fairuCopyright',
    'operationName' => 'ApiFairuCopyright',
    'args' =>
    array (
      'id' => 'ID',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename id name }',
  ),
  'fairuTags' =>
  array (
    'kind' => 'query',
    'field' => 'fairuTags',
    'operationName' => 'ApiFairuTags',
    'args' =>
    array (
      'page' => 'Int',
      'perPage' => 'Int',
      'search' => 'String',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename data { __typename id name } paginatorInfo { __typename count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuLabels' =>
  array (
    'kind' => 'query',
    'field' => 'fairuLabels',
    'operationName' => 'ApiFairuLabels',
    'args' =>
    array (
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename id name }',
  ),
  'fairuTag' =>
  array (
    'kind' => 'query',
    'field' => 'fairuTag',
    'operationName' => 'ApiFairuTag',
    'args' =>
    array (
      'id' => 'ID',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename id name }',
  ),
  'fairuBlueprints' =>
  array (
    'kind' => 'query',
    'field' => 'fairuBlueprints',
    'operationName' => 'ApiFairuBlueprints',
    'args' =>
    array (
      'page' => 'Int',
      'perPage' => 'Int',
      'search' => 'String',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename data { __typename id name } paginatorInfo { __typename count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuBlueprint' =>
  array (
    'kind' => 'query',
    'field' => 'fairuBlueprint',
    'operationName' => 'ApiFairuBlueprint',
    'args' =>
    array (
      'id' => 'ID',
      'handle' => 'String',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename id name }',
  ),
  'fairuFieldsets' =>
  array (
    'kind' => 'query',
    'field' => 'fairuFieldsets',
    'operationName' => 'ApiFairuFieldsets',
    'args' =>
    array (
      'page' => 'Int',
      'perPage' => 'Int',
      'search' => 'String',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename data { __typename id name } paginatorInfo { __typename count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuFieldset' =>
  array (
    'kind' => 'query',
    'field' => 'fairuFieldset',
    'operationName' => 'ApiFairuFieldset',
    'args' =>
    array (
      'id' => 'ID',
      'handle' => 'String',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename id name }',
  ),
  'fairuCatalogs' =>
  array (
    'kind' => 'query',
    'field' => 'fairuCatalogs',
    'operationName' => 'ApiFairuCatalogs',
    'args' =>
    array (
      'page' => 'Int',
      'perPage' => 'Int',
      'search' => 'String',
      'includeFieldScoped' => 'Boolean',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename data { __typename id name } paginatorInfo { __typename count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuCatalog' =>
  array (
    'kind' => 'query',
    'field' => 'fairuCatalog',
    'operationName' => 'ApiFairuCatalog',
    'args' =>
    array (
      'id' => 'ID',
      'handle' => 'String',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename id name }',
  ),
  'fairuFolderBlueprints' =>
  array (
    'kind' => 'query',
    'field' => 'fairuFolderBlueprints',
    'operationName' => 'ApiFairuFolderBlueprints',
    'args' =>
    array (
      'folder' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'folder',
    ),
    'selection' => '{ __typename blueprint { __typename id handle name } source folder_id }',
  ),
  'fairuFilesByMetadata' =>
  array (
    'kind' => 'query',
    'field' => 'fairuFilesByMetadata',
    'operationName' => 'ApiFairuFilesByMetadata',
    'args' =>
    array (
      'filters' => '[FairuMetadataFilterInput!]',
      'folder' => 'ID',
      'folders' => '[ID!]',
      'includeDescendants' => 'Boolean',
      'onlyIncomplete' => 'Boolean',
      'search' => 'String',
      'page' => 'Int',
      'perPage' => 'Int',
      'orderBy' => 'String',
      'orderDirection' => 'FairuSortingDirection',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename data { __typename id mime size name url } paginatorInfo { __typename count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuMetadataFacets' =>
  array (
    'kind' => 'query',
    'field' => 'fairuMetadataFacets',
    'operationName' => 'ApiFairuMetadataFacets',
    'args' =>
    array (
      'filters' => '[FairuMetadataFilterInput!]',
      'folder' => 'ID',
      'folders' => '[ID!]',
      'includeDescendants' => 'Boolean',
      'onlyIncomplete' => 'Boolean',
      'search' => 'String',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename handle name type options { __typename value label total } }',
  ),
  'fairuFilesByTag' =>
  array (
    'kind' => 'query',
    'field' => 'fairuFilesByTag',
    'operationName' => 'ApiFairuFilesByTag',
    'args' =>
    array (
      'tagIds' => '[ID!]',
      'tagNames' => '[String!]',
      'page' => 'Int',
      'perPage' => 'Int',
      'search' => 'String',
      'orderBy' => 'String',
      'orderDirection' => 'FairuSortingDirection',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename data { __typename id mime size name url } paginatorInfo { __typename count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuLicenses' =>
  array (
    'kind' => 'query',
    'field' => 'fairuLicenses',
    'operationName' => 'ApiFairuLicenses',
    'args' =>
    array (
      'page' => 'Int',
      'perPage' => 'Int',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename data { __typename id name } paginatorInfo { __typename count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuLicense' =>
  array (
    'kind' => 'query',
    'field' => 'fairuLicense',
    'operationName' => 'ApiFairuLicense',
    'args' =>
    array (
      'id' => 'ID',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename id name }',
  ),
  'fairuWorkflows' =>
  array (
    'kind' => 'query',
    'field' => 'fairuWorkflows',
    'operationName' => 'ApiFairuWorkflows',
    'args' =>
    array (
      'page' => 'Int',
      'perPage' => 'Int',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename data { __typename id name status } paginatorInfo { __typename count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuWorkflow' =>
  array (
    'kind' => 'query',
    'field' => 'fairuWorkflow',
    'operationName' => 'ApiFairuWorkflow',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '{ __typename id name status }',
  ),
  'fairuUsers' =>
  array (
    'kind' => 'query',
    'field' => 'fairuUsers',
    'operationName' => 'ApiFairuUsers',
    'args' =>
    array (
      'page' => 'Int',
      'perPage' => 'Int',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename data { __typename id name status } paginatorInfo { __typename count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuUser' =>
  array (
    'kind' => 'query',
    'field' => 'fairuUser',
    'operationName' => 'ApiFairuUser',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '{ __typename id name status }',
  ),
  'fairuPermissions' =>
  array (
    'kind' => 'query',
    'field' => 'fairuPermissions',
    'operationName' => 'ApiFairuPermissions',
    'args' =>
    array (
    ),
    'required' =>
    array (
    ),
    'selection' => '',
  ),
  'fairuRoles' =>
  array (
    'kind' => 'query',
    'field' => 'fairuRoles',
    'operationName' => 'ApiFairuRoles',
    'args' =>
    array (
      'page' => 'Int',
      'perPage' => 'Int',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename data { __typename id name } paginatorInfo { __typename count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuRole' =>
  array (
    'kind' => 'query',
    'field' => 'fairuRole',
    'operationName' => 'ApiFairuRole',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '{ __typename id name }',
  ),
  'fairuDisks' =>
  array (
    'kind' => 'query',
    'field' => 'fairuDisks',
    'operationName' => 'ApiFairuDisks',
    'args' =>
    array (
      'page' => 'Int',
      'perPage' => 'Int',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename data { __typename id name } paginatorInfo { __typename count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuDisk' =>
  array (
    'kind' => 'query',
    'field' => 'fairuDisk',
    'operationName' => 'ApiFairuDisk',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '{ __typename id name }',
  ),
  'fairuDiskStatus' =>
  array (
    'kind' => 'query',
    'field' => 'fairuDiskStatus',
    'operationName' => 'ApiFairuDiskStatus',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '{ __typename id syncing open pending synced failed }',
  ),
  'fairuBackups' =>
  array (
    'kind' => 'query',
    'field' => 'fairuBackups',
    'operationName' => 'ApiFairuBackups',
    'args' =>
    array (
      'page' => 'Int',
      'perPage' => 'Int',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename data { __typename id name } paginatorInfo { __typename count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuBackup' =>
  array (
    'kind' => 'query',
    'field' => 'fairuBackup',
    'operationName' => 'ApiFairuBackup',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '{ __typename id name }',
  ),
  'fairuDmcas' =>
  array (
    'kind' => 'query',
    'field' => 'fairuDmcas',
    'operationName' => 'ApiFairuDmcas',
    'args' =>
    array (
      'page' => 'Int',
      'perPage' => 'Int',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename data { __typename id name status } paginatorInfo { __typename count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuDmca' =>
  array (
    'kind' => 'query',
    'field' => 'fairuDmca',
    'operationName' => 'ApiFairuDmca',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '{ __typename id name status }',
  ),
  'fairuRakuCredentials' =>
  array (
    'kind' => 'query',
    'field' => 'fairuRakuCredentials',
    'operationName' => 'ApiFairuRakuCredentials',
    'args' =>
    array (
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename id name expires_at }',
  ),
  'fairuWebhooks' =>
  array (
    'kind' => 'query',
    'field' => 'fairuWebhooks',
    'operationName' => 'ApiFairuWebhooks',
    'args' =>
    array (
      'page' => 'Int',
      'perPage' => 'Int',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename data { __typename id name url } paginatorInfo { __typename count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuWebhook' =>
  array (
    'kind' => 'query',
    'field' => 'fairuWebhook',
    'operationName' => 'ApiFairuWebhook',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '{ __typename id name url }',
  ),
  'fairuSubTenants' =>
  array (
    'kind' => 'query',
    'field' => 'fairuSubTenants',
    'operationName' => 'ApiFairuSubTenants',
    'args' =>
    array (
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename id name }',
  ),
  'fairuVideoChannels' =>
  array (
    'kind' => 'query',
    'field' => 'fairuVideoChannels',
    'operationName' => 'ApiFairuVideoChannels',
    'args' =>
    array (
      'page' => 'Int',
      'perPage' => 'Int',
      'search' => 'String',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename data { __typename id name kind } paginatorInfo { __typename count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuPublicRadioStation' =>
  array (
    'kind' => 'query',
    'field' => 'fairuPublicRadioStation',
    'operationName' => 'ApiFairuPublicRadioStation',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '{ __typename id name description url website logo cover accent publicDesign { __typename background surface accent border border_width radius } radio { __typename id channel_id name status revision program_revision program_update loop shuffle server_time_ms stream_origin_ms position_seconds elapsed_seconds duration_seconds current_index current_title listener_count listener_url share_url state_url stream_url expires_at items { __typename episode_id kind title artwork_url offset_seconds duration_seconds } } }',
  ),
  'fairuPodcastImport' =>
  array (
    'kind' => 'query',
    'field' => 'fairuPodcastImport',
    'operationName' => 'ApiFairuPodcastImport',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '{ __typename id status source_url feed_url channel_id message episodes_total episodes_queued episodes_skipped episodes_failed created_at updated_at }',
  ),
  'fairuVideoChannel' =>
  array (
    'kind' => 'query',
    'field' => 'fairuVideoChannel',
    'operationName' => 'ApiFairuVideoChannel',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '{ __typename id name slug kind description playlist_enabled playlist_shuffle auto_sync auto_import_files radio_settings ad_clips episodes { __typename id title description asset { __typename id name mime url } cover_image { __typename id url } advertising { __typename vmap preRoll midRolls { __typename at tagUrl } clips { __typename id title src position time duration skip_after click_url } } } }',
  ),
  'fairuVideoChannelRadios' =>
  array (
    'kind' => 'query',
    'field' => 'fairuVideoChannelRadios',
    'operationName' => 'ApiFairuVideoChannelRadios',
    'args' =>
    array (
      'channel' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'channel',
    ),
    'selection' => '{ __typename id name status channel_id revision program_revision program_update loop shuffle server_time_ms stream_origin_ms position_seconds elapsed_seconds duration_seconds current_index current_title listener_count listener_url share_url state_url stream_url expires_at items { __typename title duration_seconds episode_id kind artwork_url offset_seconds } }',
  ),
  'fairuVideoChannelRadio' =>
  array (
    'kind' => 'query',
    'field' => 'fairuVideoChannelRadio',
    'operationName' => 'ApiFairuVideoChannelRadio',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '{ __typename id name status channel_id revision program_revision program_update loop shuffle server_time_ms stream_origin_ms position_seconds elapsed_seconds duration_seconds current_index current_title listener_count listener_url share_url state_url stream_url expires_at items { __typename title duration_seconds episode_id kind artwork_url offset_seconds } }',
  ),
  'fairuPublicVideoChannelRadio' =>
  array (
    'kind' => 'query',
    'field' => 'fairuPublicVideoChannelRadio',
    'operationName' => 'ApiFairuPublicVideoChannelRadio',
    'args' =>
    array (
      'token' => 'String!',
    ),
    'required' =>
    array (
      0 => 'token',
    ),
    'selection' => '{ __typename id name status channel_id revision program_revision program_update loop shuffle server_time_ms stream_origin_ms position_seconds elapsed_seconds duration_seconds current_index current_title listener_count listener_url share_url state_url stream_url expires_at items { __typename title duration_seconds episode_id kind artwork_url offset_seconds } }',
  ),
  'fairuVideoChannelBySlug' =>
  array (
    'kind' => 'query',
    'field' => 'fairuVideoChannelBySlug',
    'operationName' => 'ApiFairuVideoChannelBySlug',
    'args' =>
    array (
      'slug' => 'String!',
    ),
    'required' =>
    array (
      0 => 'slug',
    ),
    'selection' => '{ __typename id name kind }',
  ),
  'fairuVideoChannelSchedule' =>
  array (
    'kind' => 'query',
    'field' => 'fairuVideoChannelSchedule',
    'operationName' => 'ApiFairuVideoChannelSchedule',
    'args' =>
    array (
      'from' => 'DateTime',
      'to' => 'DateTime',
      'limit' => 'Int',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename id title }',
  ),
  'fairuPublicVideoChannel' =>
  array (
    'kind' => 'query',
    'field' => 'fairuPublicVideoChannel',
    'operationName' => 'ApiFairuPublicVideoChannel',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '{ __typename id name slug kind description cover_image { __typename id url } episodes { __typename id title description asset { __typename id name mime url } cover_image { __typename id url } advertising { __typename vmap preRoll midRolls { __typename at tagUrl } clips { __typename id title src position time duration skip_after click_url } } } }',
  ),
  'fairuPublicVideoChannels' =>
  array (
    'kind' => 'query',
    'field' => 'fairuPublicVideoChannels',
    'operationName' => 'ApiFairuPublicVideoChannels',
    'args' =>
    array (
      'tenant' => 'ID!',
      'page' => 'Int',
      'perPage' => 'Int',
      'search' => 'String',
    ),
    'required' =>
    array (
      0 => 'tenant',
    ),
    'selection' => '{ __typename data { __typename id name kind } paginatorInfo { __typename count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuPublicVideoChannelBySlug' =>
  array (
    'kind' => 'query',
    'field' => 'fairuPublicVideoChannelBySlug',
    'operationName' => 'ApiFairuPublicVideoChannelBySlug',
    'args' =>
    array (
      'tenant' => 'ID!',
      'slug' => 'String!',
    ),
    'required' =>
    array (
      0 => 'tenant',
      1 => 'slug',
    ),
    'selection' => '{ __typename id name kind }',
  ),
  'createFairuTenant' =>
  array (
    'kind' => 'mutation',
    'field' => 'createFairuTenant',
    'operationName' => 'ApiCreateFairuTenant',
    'args' =>
    array (
      'name' => 'String!',
    ),
    'required' =>
    array (
      0 => 'name',
    ),
    'selection' => '{ __typename id name api_key }',
  ),
  'updateFairuTenant' =>
  array (
    'kind' => 'mutation',
    'field' => 'updateFairuTenant',
    'operationName' => 'ApiUpdateFairuTenant',
    'args' =>
    array (
      'name' => 'String',
      'force_license' => 'Boolean',
      'use_ai' => 'Boolean',
      'use_ai_onupload' => 'Boolean',
      'avatar_id' => 'ID',
      'fallback_image_id' => 'ID',
      'fallback_image_blocked_id' => 'ID',
      'ai_language' => 'String',
      'ai_nsfw' => 'Boolean',
      'ai_blur_faces' => 'Boolean',
      'force_file_alt' => 'Boolean',
      'force_file_description' => 'Boolean',
      'force_file_caption' => 'Boolean',
      'force_file_copyright' => 'Boolean',
      'force_file_policy' => 'Boolean',
      'block_files_with_error' => 'Boolean',
      'custom_domain' => 'String',
      'hide_dotfiles' => 'Boolean',
    ),
    'required' =>
    array (
    ),
    'selection' => '{ __typename id name }',
  ),
  'createFairuUploadLink' =>
  array (
    'kind' => 'mutation',
    'field' => 'createFairuUploadLink',
    'operationName' => 'ApiCreateFairuUploadLink',
    'args' =>
    array (
      'type' => 'FairuUploadType',
      'download_url' => 'String',
      'folder' => 'ID',
      'filename' => 'String!',
      'id' => 'ID',
      'fileSize' => 'Int',
      'alt' => 'String',
      'caption' => 'String',
      'description' => 'String',
      'focal_point' => 'String',
      'copyright' => 'String',
    ),
    'required' =>
    array (
      0 => 'filename',
    ),
    'selection' => '{ __typename id upload_url sync_url mime }',
  ),
  'initFairuMultipartUpload' =>
  array (
    'kind' => 'mutation',
    'field' => 'initFairuMultipartUpload',
    'operationName' => 'ApiInitFairuMultipartUpload',
    'args' =>
    array (
      'filename' => 'String!',
      'folder' => 'ID',
      'fileSize' => 'Int',
      'contentType' => 'String',
      'alt' => 'String',
      'caption' => 'String',
      'description' => 'String',
      'copyright' => 'String',
    ),
    'required' =>
    array (
      0 => 'filename',
    ),
    'selection' => '{ __typename id uploadId partSize totalParts sync_url parts { __typename partNumber uploadUrl } }',
  ),
  'getFairuMultipartPartUrl' =>
  array (
    'kind' => 'mutation',
    'field' => 'getFairuMultipartPartUrl',
    'operationName' => 'ApiGetFairuMultipartPartUrl',
    'args' =>
    array (
      'fileId' => 'ID!',
      'uploadId' => 'String!',
      'partNumber' => 'Int!',
    ),
    'required' =>
    array (
      0 => 'fileId',
      1 => 'uploadId',
      2 => 'partNumber',
    ),
    'selection' => '{ __typename partNumber uploadUrl }',
  ),
  'completeFairuMultipartUpload' =>
  array (
    'kind' => 'mutation',
    'field' => 'completeFairuMultipartUpload',
    'operationName' => 'ApiCompleteFairuMultipartUpload',
    'args' =>
    array (
      'fileId' => 'ID!',
      'uploadId' => 'String!',
      'parts' => '[FairuMultipartPartInput!]!',
    ),
    'required' =>
    array (
      0 => 'fileId',
      1 => 'uploadId',
      2 => 'parts',
    ),
    'selection' => '{ __typename id upload_url sync_url mime }',
  ),
  'abortFairuMultipartUpload' =>
  array (
    'kind' => 'mutation',
    'field' => 'abortFairuMultipartUpload',
    'operationName' => 'ApiAbortFairuMultipartUpload',
    'args' =>
    array (
      'fileId' => 'ID!',
      'uploadId' => 'String!',
    ),
    'required' =>
    array (
      0 => 'fileId',
      1 => 'uploadId',
    ),
    'selection' => '',
  ),
  'createFairuGallery' =>
  array (
    'kind' => 'mutation',
    'field' => 'createFairuGallery',
    'operationName' => 'ApiCreateFairuGallery',
    'args' =>
    array (
      'data' => 'FairuGalleryDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name items { __typename id mime size name url } }',
  ),
  'updateFairuGallery' =>
  array (
    'kind' => 'mutation',
    'field' => 'updateFairuGallery',
    'operationName' => 'ApiUpdateFairuGallery',
    'args' =>
    array (
      'data' => 'FairuGalleryDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name items { __typename id mime size name url } }',
  ),
  'deleteFairuGallery' =>
  array (
    'kind' => 'mutation',
    'field' => 'deleteFairuGallery',
    'operationName' => 'ApiDeleteFairuGallery',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'createFairuGalleryShareLink' =>
  array (
    'kind' => 'mutation',
    'field' => 'createFairuGalleryShareLink',
    'operationName' => 'ApiCreateFairuGalleryShareLink',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'createFairuSubTenant' =>
  array (
    'kind' => 'mutation',
    'field' => 'createFairuSubTenant',
    'operationName' => 'ApiCreateFairuSubTenant',
    'args' =>
    array (
      'name' => 'String!',
    ),
    'required' =>
    array (
      0 => 'name',
    ),
    'selection' => '{ __typename id name api_key }',
  ),
  'detachFairuSubTenant' =>
  array (
    'kind' => 'mutation',
    'field' => 'detachFairuSubTenant',
    'operationName' => 'ApiDetachFairuSubTenant',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '{ __typename id name }',
  ),
  'deleteFairuSubTenant' =>
  array (
    'kind' => 'mutation',
    'field' => 'deleteFairuSubTenant',
    'operationName' => 'ApiDeleteFairuSubTenant',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'createFairuDisk' =>
  array (
    'kind' => 'mutation',
    'field' => 'createFairuDisk',
    'operationName' => 'ApiCreateFairuDisk',
    'args' =>
    array (
      'data' => 'FairuDiskDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name }',
  ),
  'updateFairuDisk' =>
  array (
    'kind' => 'mutation',
    'field' => 'updateFairuDisk',
    'operationName' => 'ApiUpdateFairuDisk',
    'args' =>
    array (
      'data' => 'FairuDiskDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name }',
  ),
  'deleteFairuDisk' =>
  array (
    'kind' => 'mutation',
    'field' => 'deleteFairuDisk',
    'operationName' => 'ApiDeleteFairuDisk',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'createFairuBackup' =>
  array (
    'kind' => 'mutation',
    'field' => 'createFairuBackup',
    'operationName' => 'ApiCreateFairuBackup',
    'args' =>
    array (
      'data' => 'FairuBackupDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name }',
  ),
  'updateFairuBackup' =>
  array (
    'kind' => 'mutation',
    'field' => 'updateFairuBackup',
    'operationName' => 'ApiUpdateFairuBackup',
    'args' =>
    array (
      'data' => 'FairuBackupDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name }',
  ),
  'deleteFairuBackup' =>
  array (
    'kind' => 'mutation',
    'field' => 'deleteFairuBackup',
    'operationName' => 'ApiDeleteFairuBackup',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'createFairuRole' =>
  array (
    'kind' => 'mutation',
    'field' => 'createFairuRole',
    'operationName' => 'ApiCreateFairuRole',
    'args' =>
    array (
      'data' => 'FairuRoleDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name }',
  ),
  'updateFairuRole' =>
  array (
    'kind' => 'mutation',
    'field' => 'updateFairuRole',
    'operationName' => 'ApiUpdateFairuRole',
    'args' =>
    array (
      'data' => 'FairuRoleDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name }',
  ),
  'deleteFairuRole' =>
  array (
    'kind' => 'mutation',
    'field' => 'deleteFairuRole',
    'operationName' => 'ApiDeleteFairuRole',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'inviteFairuUser' =>
  array (
    'kind' => 'mutation',
    'field' => 'inviteFairuUser',
    'operationName' => 'ApiInviteFairuUser',
    'args' =>
    array (
      'email' => 'String!',
      'role' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'email',
      1 => 'role',
    ),
    'selection' => '',
  ),
  'deleteFairuUser' =>
  array (
    'kind' => 'mutation',
    'field' => 'deleteFairuUser',
    'operationName' => 'ApiDeleteFairuUser',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'createFairuWorkflow' =>
  array (
    'kind' => 'mutation',
    'field' => 'createFairuWorkflow',
    'operationName' => 'ApiCreateFairuWorkflow',
    'args' =>
    array (
      'data' => 'FairuWorkflowDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name status }',
  ),
  'updateFairuWorkflow' =>
  array (
    'kind' => 'mutation',
    'field' => 'updateFairuWorkflow',
    'operationName' => 'ApiUpdateFairuWorkflow',
    'args' =>
    array (
      'data' => 'FairuWorkflowDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name status }',
  ),
  'deleteFairuWorkflow' =>
  array (
    'kind' => 'mutation',
    'field' => 'deleteFairuWorkflow',
    'operationName' => 'ApiDeleteFairuWorkflow',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'createFairuWebhook' =>
  array (
    'kind' => 'mutation',
    'field' => 'createFairuWebhook',
    'operationName' => 'ApiCreateFairuWebhook',
    'args' =>
    array (
      'data' => 'FairuWebhookDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name url }',
  ),
  'updateFairuWebhook' =>
  array (
    'kind' => 'mutation',
    'field' => 'updateFairuWebhook',
    'operationName' => 'ApiUpdateFairuWebhook',
    'args' =>
    array (
      'data' => 'FairuWebhookDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name url }',
  ),
  'deleteFairuWebhooks' =>
  array (
    'kind' => 'mutation',
    'field' => 'deleteFairuWebhooks',
    'operationName' => 'ApiDeleteFairuWebhooks',
    'args' =>
    array (
      'ids' => '[ID!]!',
    ),
    'required' =>
    array (
      0 => 'ids',
    ),
    'selection' => '',
  ),
  'updateFairuFile' =>
  array (
    'kind' => 'mutation',
    'field' => 'updateFairuFile',
    'operationName' => 'ApiUpdateFairuFile',
    'args' =>
    array (
      'data' => 'FairuFileDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id mime size name url }',
  ),
  'archiveFairuFile' =>
  array (
    'kind' => 'mutation',
    'field' => 'archiveFairuFile',
    'operationName' => 'ApiArchiveFairuFile',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '{ __typename id mime size name url }',
  ),
  'deleteFairuFile' =>
  array (
    'kind' => 'mutation',
    'field' => 'deleteFairuFile',
    'operationName' => 'ApiDeleteFairuFile',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'blockFairuFile' =>
  array (
    'kind' => 'mutation',
    'field' => 'blockFairuFile',
    'operationName' => 'ApiBlockFairuFile',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'unblockFairuFile' =>
  array (
    'kind' => 'mutation',
    'field' => 'unblockFairuFile',
    'operationName' => 'ApiUnblockFairuFile',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'renameFairuFile' =>
  array (
    'kind' => 'mutation',
    'field' => 'renameFairuFile',
    'operationName' => 'ApiRenameFairuFile',
    'args' =>
    array (
      'id' => 'ID!',
      'name' => 'String!',
    ),
    'required' =>
    array (
      0 => 'id',
      1 => 'name',
    ),
    'selection' => '{ __typename id mime size name url }',
  ),
  'moveFairuFile' =>
  array (
    'kind' => 'mutation',
    'field' => 'moveFairuFile',
    'operationName' => 'ApiMoveFairuFile',
    'args' =>
    array (
      'id' => 'ID!',
      'parent' => 'ID',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'moveFairuFolder' =>
  array (
    'kind' => 'mutation',
    'field' => 'moveFairuFolder',
    'operationName' => 'ApiMoveFairuFolder',
    'args' =>
    array (
      'id' => 'ID!',
      'parent' => 'ID',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'duplicateFairuFile' =>
  array (
    'kind' => 'mutation',
    'field' => 'duplicateFairuFile',
    'operationName' => 'ApiDuplicateFairuFile',
    'args' =>
    array (
      'id' => 'ID!',
      'parent' => 'ID',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'redownloadFairuFile' =>
  array (
    'kind' => 'mutation',
    'field' => 'redownloadFairuFile',
    'operationName' => 'ApiRedownloadFairuFile',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'replaceFairuFile' =>
  array (
    'kind' => 'mutation',
    'field' => 'replaceFairuFile',
    'operationName' => 'ApiReplaceFairuFile',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '{ __typename id mime }',
  ),
  'createFairuFolder' =>
  array (
    'kind' => 'mutation',
    'field' => 'createFairuFolder',
    'operationName' => 'ApiCreateFairuFolder',
    'args' =>
    array (
      'data' => 'FairuFolderDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name }',
  ),
  'updateFairuFolder' =>
  array (
    'kind' => 'mutation',
    'field' => 'updateFairuFolder',
    'operationName' => 'ApiUpdateFairuFolder',
    'args' =>
    array (
      'data' => 'FairuFolderDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name }',
  ),
  'deleteFairuFolder' =>
  array (
    'kind' => 'mutation',
    'field' => 'deleteFairuFolder',
    'operationName' => 'ApiDeleteFairuFolder',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'renameFairuFolder' =>
  array (
    'kind' => 'mutation',
    'field' => 'renameFairuFolder',
    'operationName' => 'ApiRenameFairuFolder',
    'args' =>
    array (
      'id' => 'ID!',
      'name' => 'String!',
    ),
    'required' =>
    array (
      0 => 'id',
      1 => 'name',
    ),
    'selection' => '{ __typename id name }',
  ),
  'createFairuFolderFTP' =>
  array (
    'kind' => 'mutation',
    'field' => 'createFairuFolderFTP',
    'operationName' => 'ApiCreateFairuFolderFTP',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '{ __typename id name }',
  ),
  'createFairuCopyright' =>
  array (
    'kind' => 'mutation',
    'field' => 'createFairuCopyright',
    'operationName' => 'ApiCreateFairuCopyright',
    'args' =>
    array (
      'data' => 'FairuCopyrightDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name }',
  ),
  'updateFairuCopyright' =>
  array (
    'kind' => 'mutation',
    'field' => 'updateFairuCopyright',
    'operationName' => 'ApiUpdateFairuCopyright',
    'args' =>
    array (
      'data' => 'FairuCopyrightDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name }',
  ),
  'deleteFairuCopyright' =>
  array (
    'kind' => 'mutation',
    'field' => 'deleteFairuCopyright',
    'operationName' => 'ApiDeleteFairuCopyright',
    'args' =>
    array (
      'id' => 'ID!',
      'deleteAssets' => 'Boolean',
      'deleteLicenses' => 'Boolean',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'createFairuTag' =>
  array (
    'kind' => 'mutation',
    'field' => 'createFairuTag',
    'operationName' => 'ApiCreateFairuTag',
    'args' =>
    array (
      'data' => 'FairuTagDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name }',
  ),
  'updateFairuTag' =>
  array (
    'kind' => 'mutation',
    'field' => 'updateFairuTag',
    'operationName' => 'ApiUpdateFairuTag',
    'args' =>
    array (
      'data' => 'FairuTagDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name }',
  ),
  'deleteFairuTag' =>
  array (
    'kind' => 'mutation',
    'field' => 'deleteFairuTag',
    'operationName' => 'ApiDeleteFairuTag',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'createFairuLabel' =>
  array (
    'kind' => 'mutation',
    'field' => 'createFairuLabel',
    'operationName' => 'ApiCreateFairuLabel',
    'args' =>
    array (
      'data' => 'FairuLabelDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name }',
  ),
  'updateFairuLabel' =>
  array (
    'kind' => 'mutation',
    'field' => 'updateFairuLabel',
    'operationName' => 'ApiUpdateFairuLabel',
    'args' =>
    array (
      'data' => 'FairuLabelDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name }',
  ),
  'deleteFairuLabel' =>
  array (
    'kind' => 'mutation',
    'field' => 'deleteFairuLabel',
    'operationName' => 'ApiDeleteFairuLabel',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'createFairuBlueprint' =>
  array (
    'kind' => 'mutation',
    'field' => 'createFairuBlueprint',
    'operationName' => 'ApiCreateFairuBlueprint',
    'args' =>
    array (
      'data' => 'FairuBlueprintDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name }',
  ),
  'updateFairuBlueprint' =>
  array (
    'kind' => 'mutation',
    'field' => 'updateFairuBlueprint',
    'operationName' => 'ApiUpdateFairuBlueprint',
    'args' =>
    array (
      'data' => 'FairuBlueprintDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name }',
  ),
  'deleteFairuBlueprint' =>
  array (
    'kind' => 'mutation',
    'field' => 'deleteFairuBlueprint',
    'operationName' => 'ApiDeleteFairuBlueprint',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'createFairuFieldset' =>
  array (
    'kind' => 'mutation',
    'field' => 'createFairuFieldset',
    'operationName' => 'ApiCreateFairuFieldset',
    'args' =>
    array (
      'data' => 'FairuFieldsetDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name }',
  ),
  'updateFairuFieldset' =>
  array (
    'kind' => 'mutation',
    'field' => 'updateFairuFieldset',
    'operationName' => 'ApiUpdateFairuFieldset',
    'args' =>
    array (
      'data' => 'FairuFieldsetDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name }',
  ),
  'deleteFairuFieldset' =>
  array (
    'kind' => 'mutation',
    'field' => 'deleteFairuFieldset',
    'operationName' => 'ApiDeleteFairuFieldset',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'createFairuField' =>
  array (
    'kind' => 'mutation',
    'field' => 'createFairuField',
    'operationName' => 'ApiCreateFairuField',
    'args' =>
    array (
      'data' => 'FairuFieldDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name }',
  ),
  'updateFairuField' =>
  array (
    'kind' => 'mutation',
    'field' => 'updateFairuField',
    'operationName' => 'ApiUpdateFairuField',
    'args' =>
    array (
      'data' => 'FairuFieldDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name }',
  ),
  'deleteFairuField' =>
  array (
    'kind' => 'mutation',
    'field' => 'deleteFairuField',
    'operationName' => 'ApiDeleteFairuField',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'createFairuCatalog' =>
  array (
    'kind' => 'mutation',
    'field' => 'createFairuCatalog',
    'operationName' => 'ApiCreateFairuCatalog',
    'args' =>
    array (
      'data' => 'FairuCatalogDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name }',
  ),
  'updateFairuCatalog' =>
  array (
    'kind' => 'mutation',
    'field' => 'updateFairuCatalog',
    'operationName' => 'ApiUpdateFairuCatalog',
    'args' =>
    array (
      'data' => 'FairuCatalogDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name }',
  ),
  'promoteFairuCatalog' =>
  array (
    'kind' => 'mutation',
    'field' => 'promoteFairuCatalog',
    'operationName' => 'ApiPromoteFairuCatalog',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '{ __typename id name }',
  ),
  'syncFairuCatalog' =>
  array (
    'kind' => 'mutation',
    'field' => 'syncFairuCatalog',
    'operationName' => 'ApiSyncFairuCatalog',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '{ __typename id name }',
  ),
  'deleteFairuCatalog' =>
  array (
    'kind' => 'mutation',
    'field' => 'deleteFairuCatalog',
    'operationName' => 'ApiDeleteFairuCatalog',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'createFairuCatalogEntry' =>
  array (
    'kind' => 'mutation',
    'field' => 'createFairuCatalogEntry',
    'operationName' => 'ApiCreateFairuCatalogEntry',
    'args' =>
    array (
      'data' => 'FairuCatalogEntryDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id }',
  ),
  'updateFairuCatalogEntry' =>
  array (
    'kind' => 'mutation',
    'field' => 'updateFairuCatalogEntry',
    'operationName' => 'ApiUpdateFairuCatalogEntry',
    'args' =>
    array (
      'data' => 'FairuCatalogEntryDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id }',
  ),
  'deleteFairuCatalogEntry' =>
  array (
    'kind' => 'mutation',
    'field' => 'deleteFairuCatalogEntry',
    'operationName' => 'ApiDeleteFairuCatalogEntry',
    'args' =>
    array (
      'id' => 'ID!',
      'force' => 'Boolean',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'updateFairuFilesMetadata' =>
  array (
    'kind' => 'mutation',
    'field' => 'updateFairuFilesMetadata',
    'operationName' => 'ApiUpdateFairuFilesMetadata',
    'args' =>
    array (
      'ids' => '[ID!]!',
      'metadata' => '[FairuFileMetadataInput!]!',
    ),
    'required' =>
    array (
      0 => 'ids',
      1 => 'metadata',
    ),
    'selection' => '',
  ),
  'setFairuWatermark' =>
  array (
    'kind' => 'mutation',
    'field' => 'setFairuWatermark',
    'operationName' => 'ApiSetFairuWatermark',
    'args' =>
    array (
      'ids' => '[ID!]!',
      'value' => 'Boolean',
    ),
    'required' =>
    array (
      0 => 'ids',
    ),
    'selection' => '',
  ),
  'createFairuLicense' =>
  array (
    'kind' => 'mutation',
    'field' => 'createFairuLicense',
    'operationName' => 'ApiCreateFairuLicense',
    'args' =>
    array (
      'data' => 'FairuLicenseDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name }',
  ),
  'updateFairuLicense' =>
  array (
    'kind' => 'mutation',
    'field' => 'updateFairuLicense',
    'operationName' => 'ApiUpdateFairuLicense',
    'args' =>
    array (
      'data' => 'FairuLicenseDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name }',
  ),
  'deleteFairuLicense' =>
  array (
    'kind' => 'mutation',
    'field' => 'deleteFairuLicense',
    'operationName' => 'ApiDeleteFairuLicense',
    'args' =>
    array (
      'id' => 'ID!',
      'deleteAssets' => 'Boolean',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'createFairuPdfSignatureRequest' =>
  array (
    'kind' => 'mutation',
    'field' => 'createFairuPdfSignatureRequest',
    'operationName' => 'ApiCreateFairuPdfSignatureRequest',
    'args' =>
    array (
      'data' => 'FairuFilePdfSignatureRequestDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id status }',
  ),
  'startFairuPdfSignatureRequest' =>
  array (
    'kind' => 'mutation',
    'field' => 'startFairuPdfSignatureRequest',
    'operationName' => 'ApiStartFairuPdfSignatureRequest',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '{ __typename id status }',
  ),
  'cancelFairuPdfSignatureRequest' =>
  array (
    'kind' => 'mutation',
    'field' => 'cancelFairuPdfSignatureRequest',
    'operationName' => 'ApiCancelFairuPdfSignatureRequest',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'createFairuDmcaComplain' =>
  array (
    'kind' => 'mutation',
    'field' => 'createFairuDmcaComplain',
    'operationName' => 'ApiCreateFairuDmcaComplain',
    'args' =>
    array (
      'data' => 'FairuDmcaComplainDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '',
  ),
  'updateFairuDmcaComplain' =>
  array (
    'kind' => 'mutation',
    'field' => 'updateFairuDmcaComplain',
    'operationName' => 'ApiUpdateFairuDmcaComplain',
    'args' =>
    array (
      'data' => 'FairuDmcaDTO!',
    ),
    'required' =>
    array (
      0 => 'data',
    ),
    'selection' => '{ __typename id name status }',
  ),
  'createFairuFileAccessSignature' =>
  array (
    'kind' => 'mutation',
    'field' => 'createFairuFileAccessSignature',
    'operationName' => 'ApiCreateFairuFileAccessSignature',
    'args' =>
    array (
      'ids' => '[ID!]!',
      'valid_for_minutes' => 'Int',
    ),
    'required' =>
    array (
      0 => 'ids',
    ),
    'selection' => '{ __typename file_id signature expires_at }',
  ),
  'setFairuFileVisibility' =>
  array (
    'kind' => 'mutation',
    'field' => 'setFairuFileVisibility',
    'operationName' => 'ApiSetFairuFileVisibility',
    'args' =>
    array (
      'id' => 'ID!',
      'private' => 'Boolean!',
    ),
    'required' =>
    array (
      0 => 'id',
      1 => 'private',
    ),
    'selection' => '{ __typename id mime size name url }',
  ),
  'createFairuRakuCredential' =>
  array (
    'kind' => 'mutation',
    'field' => 'createFairuRakuCredential',
    'operationName' => 'ApiCreateFairuRakuCredential',
    'args' =>
    array (
      'name' => 'String',
      'bucket' => 'String',
      'permissions' => '[String!]!',
    ),
    'required' =>
    array (
      0 => 'permissions',
    ),
    'selection' => '{ __typename id name access_key_id secret_access_key bucket permissions }',
  ),
  'revokeFairuRakuCredential' =>
  array (
    'kind' => 'mutation',
    'field' => 'revokeFairuRakuCredential',
    'operationName' => 'ApiRevokeFairuRakuCredential',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'deleteFairuRakuCredential' =>
  array (
    'kind' => 'mutation',
    'field' => 'deleteFairuRakuCredential',
    'operationName' => 'ApiDeleteFairuRakuCredential',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'createFairuFolderUploadShareLink' =>
  array (
    'kind' => 'mutation',
    'field' => 'createFairuFolderUploadShareLink',
    'operationName' => 'ApiCreateFairuFolderUploadShareLink',
    'args' =>
    array (
      'id' => 'ID!',
      'expires_in' => 'FairuUploadShareLinkExpiration',
      'name' => 'String',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '{ __typename id name url expires_at }',
  ),
  'fairuFileUrlByPath' =>
  array (
    'kind' => 'mutation',
    'field' => 'fairuFileUrlByPath',
    'operationName' => 'ApiFairuFileUrlByPath',
    'args' =>
    array (
      'tenant' => 'ID!',
      'path' => 'String!',
      'width' => 'Int',
      'height' => 'Int',
      'focal_point' => 'String',
      'withStoredFocalPoint' => 'Boolean',
      'quality' => 'Int',
      'version' => 'FairuAssetVideoVersions',
    ),
    'required' =>
    array (
      0 => 'tenant',
      1 => 'path',
    ),
    'selection' => '',
  ),
  'createFairuVideoChannel' =>
  array (
    'kind' => 'mutation',
    'field' => 'createFairuVideoChannel',
    'operationName' => 'ApiCreateFairuVideoChannel',
    'args' =>
    array (
      'input' => 'FairuVideoChannelInput!',
    ),
    'required' =>
    array (
      0 => 'input',
    ),
    'selection' => '{ __typename id name kind }',
  ),
  'updateFairuVideoChannel' =>
  array (
    'kind' => 'mutation',
    'field' => 'updateFairuVideoChannel',
    'operationName' => 'ApiUpdateFairuVideoChannel',
    'args' =>
    array (
      'id' => 'ID!',
      'input' => 'FairuVideoChannelInput!',
    ),
    'required' =>
    array (
      0 => 'id',
      1 => 'input',
    ),
    'selection' => '{ __typename id name kind }',
  ),
  'startFairuVideoChannelPlaylist' =>
  array (
    'kind' => 'mutation',
    'field' => 'startFairuVideoChannelPlaylist',
    'operationName' => 'ApiStartFairuVideoChannelPlaylist',
    'args' =>
    array (
      'id' => 'ID!',
      'shuffle' => 'Boolean',
      'seed' => 'String',
      'loop' => 'Boolean',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '{ __typename loop shuffle server_time_ms position_seconds elapsed_seconds duration_seconds current_index items { __typename duration_seconds offset_seconds } }',
  ),
  'stopFairuVideoChannelPlaylist' =>
  array (
    'kind' => 'mutation',
    'field' => 'stopFairuVideoChannelPlaylist',
    'operationName' => 'ApiStopFairuVideoChannelPlaylist',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'startFairuVideoChannelRadio' =>
  array (
    'kind' => 'mutation',
    'field' => 'startFairuVideoChannelRadio',
    'operationName' => 'ApiStartFairuVideoChannelRadio',
    'args' =>
    array (
      'channel' => 'ID!',
      'input' => 'FairuVideoChannelRadioInput!',
    ),
    'required' =>
    array (
      0 => 'channel',
      1 => 'input',
    ),
    'selection' => '{ __typename id name status channel_id revision program_revision program_update loop shuffle server_time_ms stream_origin_ms position_seconds elapsed_seconds duration_seconds current_index current_title listener_count listener_url share_url state_url stream_url expires_at items { __typename title duration_seconds episode_id kind artwork_url offset_seconds } }',
  ),
  'controlFairuVideoChannelRadio' =>
  array (
    'kind' => 'mutation',
    'field' => 'controlFairuVideoChannelRadio',
    'operationName' => 'ApiControlFairuVideoChannelRadio',
    'args' =>
    array (
      'id' => 'ID!',
      'command' => 'FairuRadioCommand!',
      'revision' => 'Int!',
      'position_seconds' => 'Float',
    ),
    'required' =>
    array (
      0 => 'id',
      1 => 'command',
      2 => 'revision',
    ),
    'selection' => '{ __typename id name status channel_id revision program_revision program_update loop shuffle server_time_ms stream_origin_ms position_seconds elapsed_seconds duration_seconds current_index current_title listener_count listener_url share_url state_url stream_url expires_at items { __typename title duration_seconds episode_id kind artwork_url offset_seconds } }',
  ),
  'updateFairuVideoChannelRadio' =>
  array (
    'kind' => 'mutation',
    'field' => 'updateFairuVideoChannelRadio',
    'operationName' => 'ApiUpdateFairuVideoChannelRadio',
    'args' =>
    array (
      'id' => 'ID!',
      'crossfade_seconds' => 'Int!',
    ),
    'required' =>
    array (
      0 => 'id',
      1 => 'crossfade_seconds',
    ),
    'selection' => '{ __typename id channel_id status revision crossfade_seconds }',
  ),
  'syncFairuVideoChannelFiles' =>
  array (
    'kind' => 'mutation',
    'field' => 'syncFairuVideoChannelFiles',
    'operationName' => 'ApiSyncFairuVideoChannelFiles',
    'args' =>
    array (
      'channel' => 'ID!',
      'limit' => 'Int',
    ),
    'required' =>
    array (
      0 => 'channel',
    ),
    'selection' => '',
  ),
  'updateFairuVideoChannelEpisode' =>
  array (
    'kind' => 'mutation',
    'field' => 'updateFairuVideoChannelEpisode',
    'operationName' => 'ApiUpdateFairuVideoChannelEpisode',
    'args' =>
    array (
      'channel' => 'ID!',
      'id' => 'ID!',
      'input' => 'FairuVideoChannelEpisodeUpdateInput!',
    ),
    'required' =>
    array (
      0 => 'channel',
      1 => 'id',
      2 => 'input',
    ),
    'selection' => '{ __typename id title }',
  ),
  'deleteFairuVideoChannel' =>
  array (
    'kind' => 'mutation',
    'field' => 'deleteFairuVideoChannel',
    'operationName' => 'ApiDeleteFairuVideoChannel',
    'args' =>
    array (
      'id' => 'ID!',
    ),
    'required' =>
    array (
      0 => 'id',
    ),
    'selection' => '',
  ),
  'createFairuVideoChannelSeason' =>
  array (
    'kind' => 'mutation',
    'field' => 'createFairuVideoChannelSeason',
    'operationName' => 'ApiCreateFairuVideoChannelSeason',
    'args' =>
    array (
      'channel' => 'ID!',
      'input' => 'FairuVideoChannelSeasonInput!',
    ),
    'required' =>
    array (
      0 => 'channel',
      1 => 'input',
    ),
    'selection' => '{ __typename id name }',
  ),
  'createFairuVideoChannelEpisode' =>
  array (
    'kind' => 'mutation',
    'field' => 'createFairuVideoChannelEpisode',
    'operationName' => 'ApiCreateFairuVideoChannelEpisode',
    'args' =>
    array (
      'season' => 'ID!',
      'input' => 'FairuVideoChannelEpisodeInput!',
    ),
    'required' =>
    array (
      0 => 'season',
      1 => 'input',
    ),
    'selection' => '{ __typename id title }',
  ),
  'importFairuPodcast' =>
  array (
    'kind' => 'mutation',
    'field' => 'importFairuPodcast',
    'operationName' => 'ApiImportFairuPodcast',
    'args' =>
    array (
      'url' => 'String!',
    ),
    'required' =>
    array (
      0 => 'url',
    ),
    'selection' => '{ __typename id status source_url feed_url channel_id message episodes_total episodes_queued episodes_skipped episodes_failed created_at updated_at }',
  ),
  'purgeFairuCache' =>
  array (
    'kind' => 'mutation',
    'field' => 'purgeFairuCache',
    'operationName' => 'ApiPurgeFairuCache',
    'args' =>
    array (
      'ids' => '[ID!]!',
    ),
    'required' =>
    array (
      0 => 'ids',
    ),
    'selection' => '{ __typename queued missing }',
  ),
);
}
