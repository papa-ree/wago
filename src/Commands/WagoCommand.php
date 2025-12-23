<?php

namespace Nawasara\Wago\Commands;

use Illuminate\Console\Command;

class WagoCommand extends Command
{
    public $signature = 'wago';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
