<?php

namespace App\Services\Concerns\AiService;

trait PipelineHealth
{
    public function pipelineHealth(array $metrics): string
    {
        return $this->insights()->pipelineHealth($metrics);
    }
}
