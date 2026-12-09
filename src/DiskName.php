<?php /** @noinspection PhpUnused */

namespace Bayfront\MultiFilesystem;

class DiskName
{

    /*
     * Names of official Flysystem adapters
     */

    public const LOCAL = 'LOCAL';
    public const FTP = 'FTP';
    public const MEMORY = 'MEMORY';
    public const PATH_PREFIXING = 'PATH_PREFIXING';
    public const AWS_S3 = 'AWS_S3';
    public const ASYNC_AWS_S3 = 'ASYNC_AWS_S3';
    public const AZURE_BLOB_STORAGE = 'AZURE_BLOB_STORAGE';
    public const CLOUDFLARE_R2 = 'CLOUDFLARE_R2';
    public const DIGITALOCEAN_SPACES = 'DIGITALOCEAN_SPACES';
    public const GOOGLE_CLOUD_STORAGE = 'GOOGLE_CLOUD_STORAGE';
    public const SFTP_V2 = 'SFTP_V2';
    public const SFTP_V3 = 'SFTP_V3';
    public const WEBDAV = 'WEBDAV';
    public const ZIP_ARCHIVE = 'ZIP_ARCHIVE';

}