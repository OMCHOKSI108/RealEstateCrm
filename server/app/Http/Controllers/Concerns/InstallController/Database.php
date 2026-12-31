<?php

namespace App\Http\Controllers\Concerns\InstallController;

trait Database
{
    /**
     * Step 2: Database configuration form.
     */
    public function database()
    {
        if ($this->isInstalled()) {
            return redirect('/login');
        }
        $this->ensureEnvFileExists();
        return view('install.database', ['installContext' => $this->detectInstallContext(request())]);
    }
}
