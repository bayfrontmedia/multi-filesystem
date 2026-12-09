<?php

namespace Bayfront\MultiFilesystem\Tests;

use Bayfront\MultiFilesystem\Disk;
use Bayfront\MultiFilesystem\DiskName;
use Bayfront\MultiFilesystem\Exceptions\DiskNotFoundException;
use Bayfront\MultiFilesystem\Exceptions\MultiFilesystemException;
use League\Flysystem\Filesystem;
use League\Flysystem\FilesystemAdapter;
use PHPUnit\Framework\TestCase;

class DiskTest extends TestCase
{

    private function filesystem(): Filesystem
    {
        return new Filesystem($this->createMock(FilesystemAdapter::class));
    }

    public function testConstructorSetsDefaultDisk(): void
    {

        $local = $this->filesystem();
        $disk = new Disk(DiskName::LOCAL, $local);

        $this->assertSame(DiskName::LOCAL, $disk->getDefaultName());
        $this->assertSame([DiskName::LOCAL], $disk->getNames());
        $this->assertSame($local, $disk->get());
        $this->assertSame($local, $disk->get(DiskName::LOCAL));

    }

    public function testAddReturnsSelfAndAddsDisk(): void
    {

        $disk = new Disk(DiskName::LOCAL, $this->filesystem());
        $s3 = $this->filesystem();

        $this->assertSame($disk, $disk->add(DiskName::AWS_S3, $s3));
        $this->assertTrue($disk->exists(DiskName::AWS_S3));
        $this->assertSame($s3, $disk->get(DiskName::AWS_S3));
        $this->assertSame([DiskName::LOCAL, DiskName::AWS_S3], $disk->getNames());
        $this->assertSame(DiskName::LOCAL, $disk->getDefaultName());

    }

    public function testAddOverwritesExistingDisk(): void
    {

        $disk = new Disk(DiskName::LOCAL, $this->filesystem());
        $replacement = $this->filesystem();

        $disk->add(DiskName::LOCAL, $replacement);

        $this->assertSame($replacement, $disk->get());
        $this->assertSame([DiskName::LOCAL], $disk->getNames());

    }

    public function testExists(): void
    {

        $disk = new Disk(DiskName::LOCAL, $this->filesystem());

        $this->assertTrue($disk->exists(DiskName::LOCAL));
        $this->assertFalse($disk->exists(DiskName::FTP));
        $this->assertFalse($disk->exists(''));
        $this->assertFalse($disk->exists('local'));

    }

    public function testGetThrowsWhenDiskNotFound(): void
    {

        $disk = new Disk(DiskName::LOCAL, $this->filesystem());

        $this->expectException(DiskNotFoundException::class);
        $this->expectExceptionMessage('Unable to get disk (missing): disk not found');

        $disk->get('missing');

    }

    public function testDiskNotFoundExceptionExtendsMultiFilesystemException(): void
    {

        $disk = new Disk(DiskName::LOCAL, $this->filesystem());

        $this->expectException(MultiFilesystemException::class);

        $disk->get('missing');

    }

    public function testNumericDiskNames(): void
    {

        $ten = $this->filesystem();
        $disk = new Disk('10', $ten);
        $disk->add('0', $this->filesystem());

        $this->assertSame(['10', '0'], $disk->getNames());
        $this->assertSame('10', $disk->getDefaultName());
        $this->assertSame($ten, $disk->get());
        $this->assertTrue($disk->exists('0'));

        // Loosely equal names must not match

        $this->assertFalse($disk->exists('10.0'));
        $this->assertFalse($disk->exists(' 10'));

        $this->expectException(DiskNotFoundException::class);

        $disk->get('10.0');

    }

}
