<?php

namespace App\Http\Controllers\Concerns\PluginController;

trait Index
{
    /**
     * List installed plugins with name, version, author, and status.
     */
    public function index()
    {
        $plugins = \App\Models\Plugin::where('tenant_id', auth()->user()->tenant_id)->latest()->get();
        return view('plugins.index', compact('plugins'));
    }
}
