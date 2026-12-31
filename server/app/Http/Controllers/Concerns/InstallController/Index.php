<?php

namespace App\Http\Controllers\Concerns\InstallController;

trait Index
{
    /**
     * Show the installer wizard.
     */
    public function index()
    {
        if ($this->isInstalled()) {
            return redirect('/login');
        }
        $this->ensureEnvFileExists();
        return view('install.index', ['step' => 1]);
    }
}
