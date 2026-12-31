<?php

namespace Insula\Documentation;

use Illuminate\Database\Schema\Blueprint;

final class SchemaRecorder
{
    private array $columns = [];

    public function capture($connection, $table, $callback): Blueprint
    {
        return new RecordedBlueprint($connection, $table, $callback, $this);
    }

    public function record(Blueprint $blueprint): void
    {
        $table = $blueprint->getTable();
        foreach ($blueprint->getColumns() as $column) {
            $attributes = $column->getAttributes();
            if (!isset($this->columns[$table][$attributes['name']]) || !empty($attributes['change'])) {
                $this->columns[$table][$attributes['name']] = $attributes;
            }
        }
        foreach ($blueprint->getCommands() as $command) {
            if ($command->name === 'renameColumn' && isset($this->columns[$table][$command->from])) {
                $this->columns[$table][$command->to] = $this->columns[$table][$command->from];
                unset($this->columns[$table][$command->from]);
            }
        }
    }

    public function declaredColumns(): array
    {
        return $this->columns;
    }
}
