<?php

namespace App\Http\Controllers\Concerns\InstallController;

trait Setup
{
    /**
     * Step 3: Application setup form.
     */
    public function setup()
    {
        if ($this->isInstalled()) {
            return redirect('/login');
        }
        $this->ensureEnvFileExists();
        return view('install.setup', ['installContext' => $this->detectInstallContext(request()), 'demoDataAvailable' => class_exists(\Faker\Factory::class), 'dbCapabilities' => session('db_capabilities'), 'usesEnvAdmin' => filled(config('super_admin.username')) || filled(config('super_admin.password'))]);
    }
}
