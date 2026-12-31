<?php

namespace Insula\Documentation;

use Illuminate\Database\Schema\Blueprint;

final class RecordedBlueprint extends Blueprint
{
    public function __construct($connection, $table, $callback, private SchemaRecorder $recorder)
    {
        parent::__construct($connection, $table, $callback);
    }

    public function build(): void
    {
        // Capture declarations after create callbacks, before grammar compilation mutates them.
        $this->recorder->record($this);
        parent::build();
    }
}
