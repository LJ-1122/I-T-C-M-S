<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Exceptions;
use League\Flysystem\UnableToWriteFile;
use Tests\TestCase;

/**
 * In production the photos are in a private bucket: see the s3 disk.
 */
class PhotoBucketTest extends TestCase
{
    public function test_a_bucket_that_fails_does_not_save_the_photo_and_is_reported(): void
    {
        Exceptions::fake();
        config(['filesystems.disks.s3' => [
            ...config('filesystems.disks.s3'),
            'key' => 'key', 'secret' => 'secret', 'region' => 'auto', 'bucket' => 'photos',
            // Nothing listens here.
            'endpoint' => 'http://127.0.0.1:1',
        ]]);

        $this->assertFalse(UploadedFile::fake()->create('site.jpg', 10, 'image/jpeg')->store('photos', 's3'));

        Exceptions::assertReported(UnableToWriteFile::class);
    }

    public function test_a_bucket_that_does_not_answer_is_given_up(): void
    {
        // Without limits, one upload would keep its work order locked for as long as the bucket is silent.
        $this->assertSame(['connect_timeout' => 5, 'timeout' => 30], config('filesystems.disks.s3.http'));
        $this->assertSame(1, config('filesystems.disks.s3.retries'));
    }
}
