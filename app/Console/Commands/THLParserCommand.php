<?php

namespace App\Console\Commands;

use App\Lib\Thl\Translator;
use Carbon\Carbon;
use Illuminate\Console\Command;

class THLParserCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'thl:translate {source?} {--source=?} {--format=wylie} {--dict=?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'THL translation tool';

    /**
     * @param App\Lib\THLParser
     */
    protected $parser;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();

        $this->parser = new Translator();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $status = 0;
        $this->comment('Starting at: '.Carbon::create());
        if($this->hasArgument('source') && $this->argument('source')){
            //translate word

        } else if($this->hasOption('source')) {
            //translate from file
            $cwd = getcwd();
            $filename = $cwd . '/' . $this->option('source');
            $this->info("Source: $filename");
            try{
                $status = $this->parseFile($filename);
            } catch( \RuntimeException $e ) {
                $this->error($e->getMessage());
                $status = 1;
            }
        }
        $this->comment("Ended up with status ($status) at: ".Carbon::create());
        
        return 0;
    }

    /**
     * Parse file
     *
     * @throws \RuntimeException
    */
    protected function parseFile($filename)
    {
        $lines = 0;
        $total = 0;
        $success = 0;
        $errors = 0;

        if(is_file($filename) && is_readable($filename)) {
            //todo progress bar
            //$bar = $this->output->createProgressBar(100);

            //parsing file contents
            $words = file($filename);
            if(!empty($words)){

                $lines = count($words);

                foreach($words as $string){
                    if( preg_match('/^[a-z \'.]+[a-z]/', $string, $matches) ) {
                        $total++;
                        try{
                            //$result = $this->parser->wylie($matches[0]);

                            //todo insert word into DB
                            //todo insert translations into DB

                        } catch(\RuntimeException $e) {
                            $errors++;
                        }
                        $success++;
                    }
                }
            } else {
                $this->info('File is empty');
            }
        } else {
            throw new \RuntimeException("File [$filename] not exists or not readable");
        }

        $this->info("Parsed: $lines lines; Found words: $total; Success: $success, errors: $errors");
        
        return 0;
    }
}

