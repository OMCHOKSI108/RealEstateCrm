<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;
class RestoreDatabase extends \Illuminate\Console\Command
{
    use \App\Console\Commands\Concerns\RestoreDatabase\Handle;
    use \App\Console\Commands\Concerns\RestoreDatabase\DecompressGzipBackup;
    use \App\Console\Commands\Concerns\RestoreDatabase\MysqlBinary;
    use \App\Console\Commands\Concerns\RestoreDatabase\PgsqlBinary;
    protected $signature = 'backup:restore
        {filename : Backup filename relative to storage/app/backups/}
        {--force : Skip confirmation prompt}';
    protected $description = 'Restore the database from a backup file';
}
