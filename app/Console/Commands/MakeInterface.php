<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeInterface extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:interface {name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'this command to make interface file';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name =  $this->argument('name');
        $path = app_path("Contracts/{$name}Interface.php");

        if(file_exists($path)){
            $this->error("Interface {$name} already exists!");
            return;
        }
        File::ensureDirectoryExists(app_path('Contracts'));
        
        File::put($path, <<<PHP
        <?php

        namespace App\Contracts;

        interface {$name}
        {
        }
        PHP);

        $this->info("Interface {$name} created successfully.");
    }

}
