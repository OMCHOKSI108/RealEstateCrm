<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;
class BackupDatabase extends \Illuminate\Console\Command
{
    use \App\Console\Commands\Concerns\BackupDatabase\Handle;
    use \App\Console\Commands\Concerns\BackupDatabase\FinalizeBackup;
    use \App\Console\Commands\Concerns\BackupDatabase\PgsqlDumpBinary;
    use \App\Console\Commands\Concerns\BackupDatabase\PruneBackups;
    use \App\Console\Commands\Concerns\BackupDatabase\FormatBytes;
    protected $signature = 'backup:run {--keep=7 : Number of recent backups to keep}';
    protected $description = 'Create a database backup (PostgreSQL / MySQL supported)';
}
