<?php

namespace App\Observers;

use App\Models\TestModel;

class TestObserver
{
    /**
     * Handle the TestModel "created" event.
     */
    public function created(TestModel $testModel): void
    {
        //
    }

    /**
     * Handle the TestModel "updated" event.
     */
    public function updated(TestModel $testModel): void
    {
        //
    }

    /**
     * Handle the TestModel "deleted" event.
     */
    public function deleted(TestModel $testModel): void
    {
        //
    }

    /**
     * Handle the TestModel "restored" event.
     */
    public function restored(TestModel $testModel): void
    {
        //
    }

    /**
     * Handle the TestModel "force deleted" event.
     */
    public function forceDeleted(TestModel $testModel): void
    {
        //
    }
}
