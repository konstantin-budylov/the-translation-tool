<?php

namespace App\Console\Commands;

use App\Lib\Thl\Translator;
use App\Model\Dictionary;
use App\Model\Word;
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
            //parsing file contents
            $words = file($filename);
            if(!empty($words)){
                $lines = count($words);
                foreach($words as $string){
                    if( preg_match('/^[a-z \'.]+[a-z]/', $string, $matches) ) {
                        $total++;
                        try{
                            $result = $this->parser->translateWylie($matches[0]);
                            if($result->hasError()){
                                $fp = fopen('/home/buddha/thl_parser.error.words.txt', 'a+');
                                fwrite($fp, $matches[0]."\n");
                                fclose($fp);
                                $errors++;
                                $this->warn($result->getError());
                                continue;
                            } else {
                                $success++;
                                foreach ($result->getWords() as $item){

                                    $word = Word::firstOrNew([
                                        'wylie' => $item->getWylie(),
                                        'tibetan' => $item->getTibetan()
                                    ]);
                                    $word->save();

                                    if(!$item->getError()){
                                        foreach( $item->getTranslations() as $dictionary => $translations ) {
                                            $dictObject = Dictionary::firstOrNew([
                                                'name' => $dictionary
                                            ]);
                                            $dictObject->save();
                                            foreach ($translations as $translation){
                                                $word->addTranslation($dictObject->id, $translation);
                                            }
                                        }
                                        $this->info('Ok: '.$item->getWylie().' ['.$item->getTibetan().']: found: ['.count($item->getTranslations()).']');
                                    } else {
                                        $word->status = $item->getError();
                                        $word->save();
                                        $this->warn('Word ['.$item->getWylie().']: status: '.$item->getError());
                                    }
                                }

                            }
                        } catch(\RuntimeException $e) {
                            $errors++;
                        }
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

