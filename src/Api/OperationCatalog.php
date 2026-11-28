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
    'args' => 
    array (
    ),
    'required' => 
    array (
    ),
    'selection' => '{ __typename }',
  ),
  'fairuSupportedDomains' => 
  array (
    'kind' => 'query',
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
    'args' => 
    array (
    ),
    'required' => 
    array (
    ),
    'selection' => '{ id name }',
  ),
  'fairuFile' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'id' => 'ID!',
    ),
    'required' => 
    array (
      0 => 'id',
    ),
    'selection' => '{ id name url }',
  ),
  'fairuFileByPath' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'path' => 'String!',
    ),
    'required' => 
    array (
      0 => 'path',
    ),
    'selection' => '{ id name url }',
  ),
  'fairuFileByFingerprint' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'fingerprint' => 'String!',
    ),
    'required' => 
    array (
      0 => 'fingerprint',
    ),
    'selection' => '{ id name url }',
  ),
  'fairuSearch' => 
  array (
    'kind' => 'query',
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
    'selection' => '{ data { id name url } paginatorInfo { count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuFileComments' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'file' => 'ID!',
    ),
    'required' => 
    array (
      0 => 'file',
    ),
    'selection' => '{ id }',
  ),
  'fairuMultipleFiles' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'ids' => '[ID!]',
    ),
    'required' => 
    array (
    ),
    'selection' => '{ id name url }',
  ),
  'fairuFilesTotalSize' => 
  array (
    'kind' => 'query',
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
    'selection' => '{ data { id name url } paginatorInfo { count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuFolder' => 
  array (
    'kind' => 'query',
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
    'selection' => '{ data { __typename } paginatorInfo { count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuFolderByPath' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'path' => 'String!',
    ),
    'required' => 
    array (
      0 => 'path',
    ),
    'selection' => '{ id name }',
  ),
  'fairuAllFilesFlat' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'afterCursor' => 'String',
      'limit' => 'Int',
    ),
    'required' => 
    array (
    ),
    'selection' => '{ __typename }',
  ),
  'fairuGallery' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'id' => 'ID!',
    ),
    'required' => 
    array (
      0 => 'id',
    ),
    'selection' => '{ id name items { id name url } }',
  ),
  'fairuGalleries' => 
  array (
    'kind' => 'query',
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
    'selection' => '{ data { id name items { id name url } } paginatorInfo { count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuCopyrights' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'page' => 'Int',
      'perPage' => 'Int',
    ),
    'required' => 
    array (
    ),
    'selection' => '{ data { id name } paginatorInfo { count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuCopyright' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'id' => 'ID',
    ),
    'required' => 
    array (
    ),
    'selection' => '{ id name }',
  ),
  'fairuTags' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'page' => 'Int',
      'perPage' => 'Int',
      'search' => 'String',
    ),
    'required' => 
    array (
    ),
    'selection' => '{ data { id name } paginatorInfo { count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuLabels' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
    ),
    'required' => 
    array (
    ),
    'selection' => '{ id name }',
  ),
  'fairuTag' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'id' => 'ID',
    ),
    'required' => 
    array (
    ),
    'selection' => '{ id name }',
  ),
  'fairuBlueprints' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'page' => 'Int',
      'perPage' => 'Int',
      'search' => 'String',
    ),
    'required' => 
    array (
    ),
    'selection' => '{ data { id name } paginatorInfo { count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuBlueprint' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'id' => 'ID',
      'handle' => 'String',
    ),
    'required' => 
    array (
    ),
    'selection' => '{ id name }',
  ),
  'fairuFieldsets' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'page' => 'Int',
      'perPage' => 'Int',
      'search' => 'String',
    ),
    'required' => 
    array (
    ),
    'selection' => '{ data { id name } paginatorInfo { count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuFieldset' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'id' => 'ID',
      'handle' => 'String',
    ),
    'required' => 
    array (
    ),
    'selection' => '{ id name }',
  ),
  'fairuCatalogs' => 
  array (
    'kind' => 'query',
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
    'selection' => '{ data { id name } paginatorInfo { count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuCatalog' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'id' => 'ID',
      'handle' => 'String',
    ),
    'required' => 
    array (
    ),
    'selection' => '{ id name }',
  ),
  'fairuFolderBlueprints' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'folder' => 'ID!',
    ),
    'required' => 
    array (
      0 => 'folder',
    ),
    'selection' => '{ __typename }',
  ),
  'fairuFilesByMetadata' => 
  array (
    'kind' => 'query',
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
    'selection' => '{ data { id name url } paginatorInfo { count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuMetadataFacets' => 
  array (
    'kind' => 'query',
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
    'selection' => '{ name }',
  ),
  'fairuFilesByTag' => 
  array (
    'kind' => 'query',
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
    'selection' => '{ data { id name url } paginatorInfo { count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuLicenses' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'page' => 'Int',
      'perPage' => 'Int',
    ),
    'required' => 
    array (
    ),
    'selection' => '{ data { id name } paginatorInfo { count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuLicense' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'id' => 'ID',
    ),
    'required' => 
    array (
    ),
    'selection' => '{ id name }',
  ),
  'fairuWorkflows' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'page' => 'Int',
      'perPage' => 'Int',
    ),
    'required' => 
    array (
    ),
    'selection' => '{ data { id name status } paginatorInfo { count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuWorkflow' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'id' => 'ID!',
    ),
    'required' => 
    array (
      0 => 'id',
    ),
    'selection' => '{ id name status }',
  ),
  'fairuUsers' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'page' => 'Int',
      'perPage' => 'Int',
    ),
    'required' => 
    array (
    ),
    'selection' => '{ data { id name status } paginatorInfo { count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuUser' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'id' => 'ID!',
    ),
    'required' => 
    array (
      0 => 'id',
    ),
    'selection' => '{ id name status }',
  ),
  'fairuRoles' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'page' => 'Int',
      'perPage' => 'Int',
    ),
    'required' => 
    array (
    ),
    'selection' => '{ data { id name } paginatorInfo { count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuRole' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'id' => 'ID!',
    ),
    'required' => 
    array (
      0 => 'id',
    ),
    'selection' => '{ id name }',
  ),
  'fairuDisks' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'page' => 'Int',
      'perPage' => 'Int',
    ),
    'required' => 
    array (
    ),
    'selection' => '{ data { id name } paginatorInfo { count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuDisk' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'id' => 'ID!',
    ),
    'required' => 
    array (
      0 => 'id',
    ),
    'selection' => '{ id name }',
  ),
  'fairuDiskStatus' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'id' => 'ID!',
    ),
    'required' => 
    array (
      0 => 'id',
    ),
    'selection' => '{ id }',
  ),
  'fairuBackups' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'page' => 'Int',
      'perPage' => 'Int',
    ),
    'required' => 
    array (
    ),
    'selection' => '{ data { id name } paginatorInfo { count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuBackup' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'id' => 'ID!',
    ),
    'required' => 
    array (
      0 => 'id',
    ),
    'selection' => '{ id name }',
  ),
  'fairuDmcas' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'page' => 'Int',
      'perPage' => 'Int',
    ),
    'required' => 
    array (
    ),
    'selection' => '{ data { id name status } paginatorInfo { count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuDmca' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'id' => 'ID!',
    ),
    'required' => 
    array (
      0 => 'id',
    ),
    'selection' => '{ id name status }',
  ),
  'fairuRakuCredentials' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
    ),
    'required' => 
    array (
    ),
    'selection' => '{ id name expires_at }',
  ),
  'fairuWebhooks' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'page' => 'Int',
      'perPage' => 'Int',
    ),
    'required' => 
    array (
    ),
    'selection' => '{ data { id name url } paginatorInfo { count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuWebhook' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'id' => 'ID!',
    ),
    'required' => 
    array (
      0 => 'id',
    ),
    'selection' => '{ id name url }',
  ),
  'fairuSubTenants' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
    ),
    'required' => 
    array (
    ),
    'selection' => '{ id name }',
  ),
  'fairuVideoChannels' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'page' => 'Int',
      'perPage' => 'Int',
      'search' => 'String',
    ),
    'required' => 
    array (
    ),
    'selection' => '{ data { id name kind } paginatorInfo { count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuPublicRadioStation' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'id' => 'ID!',
    ),
    'required' => 
    array (
      0 => 'id',
    ),
    'selection' => '{ id name url radio { id name status channel_id revision program_revision program_update loop shuffle server_time_ms stream_origin_ms position_seconds elapsed_seconds duration_seconds current_index current_title listener_count listener_url share_url state_url stream_url expires_at items { title duration_seconds episode_id kind artwork_url offset_seconds } } }',
  ),
  'fairuVideoChannel' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'id' => 'ID!',
    ),
    'required' => 
    array (
      0 => 'id',
    ),
    'selection' => '{ id name kind }',
  ),
  'fairuVideoChannelRadios' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'channel' => 'ID!',
    ),
    'required' => 
    array (
      0 => 'channel',
    ),
    'selection' => '{ id name status channel_id revision program_revision program_update loop shuffle server_time_ms stream_origin_ms position_seconds elapsed_seconds duration_seconds current_index current_title listener_count listener_url share_url state_url stream_url expires_at items { title duration_seconds episode_id kind artwork_url offset_seconds } }',
  ),
  'fairuVideoChannelRadio' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'id' => 'ID!',
    ),
    'required' => 
    array (
      0 => 'id',
    ),
    'selection' => '{ id name status channel_id revision program_revision program_update loop shuffle server_time_ms stream_origin_ms position_seconds elapsed_seconds duration_seconds current_index current_title listener_count listener_url share_url state_url stream_url expires_at items { title duration_seconds episode_id kind artwork_url offset_seconds } }',
  ),
  'fairuPublicVideoChannelRadio' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'token' => 'String!',
    ),
    'required' => 
    array (
      0 => 'token',
    ),
    'selection' => '{ id name status channel_id revision program_revision program_update loop shuffle server_time_ms stream_origin_ms position_seconds elapsed_seconds duration_seconds current_index current_title listener_count listener_url share_url state_url stream_url expires_at items { title duration_seconds episode_id kind artwork_url offset_seconds } }',
  ),
  'fairuVideoChannelBySlug' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'slug' => 'String!',
    ),
    'required' => 
    array (
      0 => 'slug',
    ),
    'selection' => '{ id name kind }',
  ),
  'fairuVideoChannelSchedule' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'from' => 'DateTime',
      'to' => 'DateTime',
      'limit' => 'Int',
    ),
    'required' => 
    array (
    ),
    'selection' => '{ id title }',
  ),
  'fairuPublicVideoChannel' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'id' => 'ID!',
    ),
    'required' => 
    array (
      0 => 'id',
    ),
    'selection' => '{ id name kind }',
  ),
  'fairuPublicVideoChannels' => 
  array (
    'kind' => 'query',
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
    'selection' => '{ data { id name kind } paginatorInfo { count total currentPage lastPage perPage hasMorePages } }',
  ),
  'fairuPublicVideoChannelBySlug' => 
  array (
    'kind' => 'query',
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
    'selection' => '{ id name kind }',
  ),
  '_entities' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
      'representations' => '[_Any!]!',
    ),
    'required' => 
    array (
      0 => 'representations',
    ),
    'selection' => '{ __typename }',
  ),
  '_service' => 
  array (
    'kind' => 'query',
    'args' => 
    array (
    ),
    'required' => 
    array (
    ),
    'selection' => '{ __typename }',
  ),
  'createFairuTenant' => 
  array (
    'kind' => 'mutation',
    'args' => 
    array (
      'name' => 'String!',
    ),
    'required' => 
    array (
      0 => 'name',
    ),
    'selection' => '{ id name }',
  ),
  'updateFairuTenant' => 
  array (
    'kind' => 'mutation',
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
    'selection' => '{ id name }',
  ),
  'createFairuUploadLink' => 
  array (
    'kind' => 'mutation',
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
    'selection' => '{ id }',
  ),
  'initFairuMultipartUpload' => 
  array (
    'kind' => 'mutation',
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
    'selection' => '{ id }',
  ),
  'getFairuMultipartPartUrl' => 
  array (
    'kind' => 'mutation',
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
    'selection' => '{ __typename }',
  ),
  'completeFairuMultipartUpload' => 
  array (
    'kind' => 'mutation',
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
    'selection' => '{ id }',
  ),
  'abortFairuMultipartUpload' => 
  array (
    'kind' => 'mutation',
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
    'args' => 
    array (
      'data' => 'FairuGalleryDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name items { id name url } }',
  ),
  'updateFairuGallery' => 
  array (
    'kind' => 'mutation',
    'args' => 
    array (
      'data' => 'FairuGalleryDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name items { id name url } }',
  ),
  'deleteFairuGallery' => 
  array (
    'kind' => 'mutation',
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
    'args' => 
    array (
      'name' => 'String!',
    ),
    'required' => 
    array (
      0 => 'name',
    ),
    'selection' => '{ id name }',
  ),
  'detachFairuSubTenant' => 
  array (
    'kind' => 'mutation',
    'args' => 
    array (
      'id' => 'ID!',
    ),
    'required' => 
    array (
      0 => 'id',
    ),
    'selection' => '{ id name }',
  ),
  'deleteFairuSubTenant' => 
  array (
    'kind' => 'mutation',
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
    'args' => 
    array (
      'data' => 'FairuDiskDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name }',
  ),
  'updateFairuDisk' => 
  array (
    'kind' => 'mutation',
    'args' => 
    array (
      'data' => 'FairuDiskDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name }',
  ),
  'deleteFairuDisk' => 
  array (
    'kind' => 'mutation',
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
    'args' => 
    array (
      'data' => 'FairuBackupDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name }',
  ),
  'updateFairuBackup' => 
  array (
    'kind' => 'mutation',
    'args' => 
    array (
      'data' => 'FairuBackupDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name }',
  ),
  'deleteFairuBackup' => 
  array (
    'kind' => 'mutation',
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
    'args' => 
    array (
      'data' => 'FairuRoleDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name }',
  ),
  'updateFairuRole' => 
  array (
    'kind' => 'mutation',
    'args' => 
    array (
      'data' => 'FairuRoleDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name }',
  ),
  'deleteFairuRole' => 
  array (
    'kind' => 'mutation',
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
    'args' => 
    array (
      'data' => 'FairuWorkflowDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name status }',
  ),
  'updateFairuWorkflow' => 
  array (
    'kind' => 'mutation',
    'args' => 
    array (
      'data' => 'FairuWorkflowDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name status }',
  ),
  'deleteFairuWorkflow' => 
  array (
    'kind' => 'mutation',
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
    'args' => 
    array (
      'data' => 'FairuWebhookDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name url }',
  ),
  'updateFairuWebhook' => 
  array (
    'kind' => 'mutation',
    'args' => 
    array (
      'data' => 'FairuWebhookDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name url }',
  ),
  'deleteFairuWebhooks' => 
  array (
    'kind' => 'mutation',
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
    'args' => 
    array (
      'data' => 'FairuFileDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name url }',
  ),
  'archiveFairuFile' => 
  array (
    'kind' => 'mutation',
    'args' => 
    array (
      'id' => 'ID!',
    ),
    'required' => 
    array (
      0 => 'id',
    ),
    'selection' => '{ id name url }',
  ),
  'deleteFairuFile' => 
  array (
    'kind' => 'mutation',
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
    'selection' => '{ id name url }',
  ),
  'moveFairuFile' => 
  array (
    'kind' => 'mutation',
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
    'args' => 
    array (
      'id' => 'ID!',
    ),
    'required' => 
    array (
      0 => 'id',
    ),
    'selection' => '{ id }',
  ),
  'createFairuFolder' => 
  array (
    'kind' => 'mutation',
    'args' => 
    array (
      'data' => 'FairuFolderDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name }',
  ),
  'updateFairuFolder' => 
  array (
    'kind' => 'mutation',
    'args' => 
    array (
      'data' => 'FairuFolderDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name }',
  ),
  'deleteFairuFolder' => 
  array (
    'kind' => 'mutation',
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
    'selection' => '{ id name }',
  ),
  'createFairuFolderFTP' => 
  array (
    'kind' => 'mutation',
    'args' => 
    array (
      'id' => 'ID!',
    ),
    'required' => 
    array (
      0 => 'id',
    ),
    'selection' => '{ id name }',
  ),
  'createFairuCopyright' => 
  array (
    'kind' => 'mutation',
    'args' => 
    array (
      'data' => 'FairuCopyrightDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name }',
  ),
  'updateFairuCopyright' => 
  array (
    'kind' => 'mutation',
    'args' => 
    array (
      'data' => 'FairuCopyrightDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name }',
  ),
  'deleteFairuCopyright' => 
  array (
    'kind' => 'mutation',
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
    'args' => 
    array (
      'data' => 'FairuTagDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name }',
  ),
  'updateFairuTag' => 
  array (
    'kind' => 'mutation',
    'args' => 
    array (
      'data' => 'FairuTagDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name }',
  ),
  'deleteFairuTag' => 
  array (
    'kind' => 'mutation',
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
    'args' => 
    array (
      'data' => 'FairuLabelDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name }',
  ),
  'updateFairuLabel' => 
  array (
    'kind' => 'mutation',
    'args' => 
    array (
      'data' => 'FairuLabelDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name }',
  ),
  'deleteFairuLabel' => 
  array (
    'kind' => 'mutation',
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
    'args' => 
    array (
      'data' => 'FairuBlueprintDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name }',
  ),
  'updateFairuBlueprint' => 
  array (
    'kind' => 'mutation',
    'args' => 
    array (
      'data' => 'FairuBlueprintDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name }',
  ),
  'deleteFairuBlueprint' => 
  array (
    'kind' => 'mutation',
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
    'args' => 
    array (
      'data' => 'FairuFieldsetDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name }',
  ),
  'updateFairuFieldset' => 
  array (
    'kind' => 'mutation',
    'args' => 
    array (
      'data' => 'FairuFieldsetDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name }',
  ),
  'deleteFairuFieldset' => 
  array (
    'kind' => 'mutation',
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
    'args' => 
    array (
      'data' => 'FairuFieldDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name }',
  ),
  'updateFairuField' => 
  array (
    'kind' => 'mutation',
    'args' => 
    array (
      'data' => 'FairuFieldDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name }',
  ),
  'deleteFairuField' => 
  array (
    'kind' => 'mutation',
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
    'args' => 
    array (
      'data' => 'FairuCatalogDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name }',
  ),
  'updateFairuCatalog' => 
  array (
    'kind' => 'mutation',
    'args' => 
    array (
      'data' => 'FairuCatalogDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name }',
  ),
  'promoteFairuCatalog' => 
  array (
    'kind' => 'mutation',
    'args' => 
    array (
      'id' => 'ID!',
    ),
    'required' => 
    array (
      0 => 'id',
    ),
    'selection' => '{ id name }',
  ),
  'syncFairuCatalog' => 
  array (
    'kind' => 'mutation',
    'args' => 
    array (
      'id' => 'ID!',
    ),
    'required' => 
    array (
      0 => 'id',
    ),
    'selection' => '{ id name }',
  ),
  'deleteFairuCatalog' => 
  array (
    'kind' => 'mutation',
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
    'args' => 
    array (
      'data' => 'FairuCatalogEntryDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id }',
  ),
  'updateFairuCatalogEntry' => 
  array (
    'kind' => 'mutation',
    'args' => 
    array (
      'data' => 'FairuCatalogEntryDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id }',
  ),
  'deleteFairuCatalogEntry' => 
  array (
    'kind' => 'mutation',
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
    'args' => 
    array (
      'data' => 'FairuLicenseDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name }',
  ),
  'updateFairuLicense' => 
  array (
    'kind' => 'mutation',
    'args' => 
    array (
      'data' => 'FairuLicenseDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name }',
  ),
  'deleteFairuLicense' => 
  array (
    'kind' => 'mutation',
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
    'args' => 
    array (
      'data' => 'FairuFilePdfSignatureRequestDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id status }',
  ),
  'startFairuPdfSignatureRequest' => 
  array (
    'kind' => 'mutation',
    'args' => 
    array (
      'id' => 'ID!',
    ),
    'required' => 
    array (
      0 => 'id',
    ),
    'selection' => '{ id status }',
  ),
  'cancelFairuPdfSignatureRequest' => 
  array (
    'kind' => 'mutation',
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
    'args' => 
    array (
      'data' => 'FairuDmcaDTO!',
    ),
    'required' => 
    array (
      0 => 'data',
    ),
    'selection' => '{ id name status }',
  ),
  'createFairuFileAccessSignature' => 
  array (
    'kind' => 'mutation',
    'args' => 
    array (
      'ids' => '[ID!]!',
      'valid_for_minutes' => 'Int',
    ),
    'required' => 
    array (
      0 => 'ids',
    ),
    'selection' => '{ expires_at }',
  ),
  'setFairuFileVisibility' => 
  array (
    'kind' => 'mutation',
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
    'selection' => '{ id name url }',
  ),
  'createFairuRakuCredential' => 
  array (
    'kind' => 'mutation',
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
    'selection' => '{ id name }',
  ),
  'revokeFairuRakuCredential' => 
  array (
    'kind' => 'mutation',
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
    'selection' => '{ id name url expires_at }',
  ),
  'fairuFileUrlByPath' => 
  array (
    'kind' => 'mutation',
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
    'args' => 
    array (
      'input' => 'FairuVideoChannelInput!',
    ),
    'required' => 
    array (
      0 => 'input',
    ),
    'selection' => '{ id name kind }',
  ),
  'updateFairuVideoChannel' => 
  array (
    'kind' => 'mutation',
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
    'selection' => '{ id name kind }',
  ),
  'startFairuVideoChannelPlaylist' => 
  array (
    'kind' => 'mutation',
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
    'selection' => '{ loop shuffle server_time_ms position_seconds elapsed_seconds duration_seconds current_index items { duration_seconds offset_seconds } }',
  ),
  'stopFairuVideoChannelPlaylist' => 
  array (
    'kind' => 'mutation',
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
    'selection' => '{ id name status channel_id revision program_revision program_update loop shuffle server_time_ms stream_origin_ms position_seconds elapsed_seconds duration_seconds current_index current_title listener_count listener_url share_url state_url stream_url expires_at items { title duration_seconds episode_id kind artwork_url offset_seconds } }',
  ),
  'controlFairuVideoChannelRadio' => 
  array (
    'kind' => 'mutation',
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
    'selection' => '{ id name status channel_id revision program_revision program_update loop shuffle server_time_ms stream_origin_ms position_seconds elapsed_seconds duration_seconds current_index current_title listener_count listener_url share_url state_url stream_url expires_at items { title duration_seconds episode_id kind artwork_url offset_seconds } }',
  ),
  'syncFairuVideoChannelFiles' => 
  array (
    'kind' => 'mutation',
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
    'selection' => '{ id title }',
  ),
  'deleteFairuVideoChannel' => 
  array (
    'kind' => 'mutation',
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
    'selection' => '{ id name }',
  ),
  'createFairuVideoChannelEpisode' => 
  array (
    'kind' => 'mutation',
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
    'selection' => '{ id title }',
  ),
  'importFairuPodcast' => 
  array (
    'kind' => 'mutation',
    'args' => 
    array (
      'url' => 'String!',
    ),
    'required' => 
    array (
      0 => 'url',
    ),
    'selection' => '{ id status message channel_id }',
  ),
  'purgeFairuCache' => 
  array (
    'kind' => 'mutation',
    'args' => 
    array (
      'ids' => '[ID!]!',
    ),
    'required' => 
    array (
      0 => 'ids',
    ),
    'selection' => '{ __typename }',
  ),
);
}
