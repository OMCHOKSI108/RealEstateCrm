<?php

namespace Tests\Feature\Concerns\UpdateManagerTest;

trait TearDownOperation
{
    protected function tearDown(): void
    {
        \Illuminate\Support\Facades\File::deleteDirectory($this->tempRoot);
        parent::tearDown();
    }
}
