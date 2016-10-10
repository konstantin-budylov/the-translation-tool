<?php

namespace App\Console\Commands;

use App\Lib\Thl\Translator;
use App\Model\Dictionary;
use App\Model\Translation;
use App\Model\Word;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Console\Command;
use Symfony\Component\DomCrawler\Crawler;

class THLParserCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'thl:parse';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'THL parser';

    /**
     * @param App\Lib\THLParser
     */
    protected $parser;

    protected $total = 0;
    protected $warnings = 0;
    protected $errors = 0;
    protected $success = 0;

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

        try{
            $status = $this->parse();
        } catch( \Exception $e ) {
            $this->error($e->getMessage());
            $status = 1;
        }

        $this->comment("Ended up with status ($status) at: ".Carbon::create());
        $this->comment("Total: ".$this->total.". Errors: $this->errors. Warnings: $this->warnings. Success: $this->success");
        
        return 0;
    }

    /**
     * Parse file
     *
     * @throws \RuntimeException
    */
    protected function parse()
    {
        $Client = new Client();

        $e404_count = 0;

        //  TODO: before from 407 to 137003 we must repeat because we probably
        //  has a lost some translations for the word,
        //  in case that we just has pass to the next,
        //  if word has been found in the database
        for($i = 172260; $i <= 500000; $i++){

            if($e404_count > 1000){
                $this->info('There is 1000 client errors (404) at the time. I\'ll give up.');
                break;
            }

            $this->total++;

            $url = 'http://dictionary.thlib.org/internal_definitions/public_term/';
            $_url = $url . $i . '?mode=browse&list_view=true';

            try {

                $response = $Client->get($_url);
                $status = $response->getStatusCode();

                if ($status != 404) {

                    $e404_count = 0;

                    $html = $response->getBody()->getContents();
                    $crawler = new Crawler($html);


                    $term = trim($crawler->filterXPath('//div/table/tr[1]/td[2]/span[@class="tib1"]')->text());
                    $converted = strtr($term, array_flip(get_html_translation_table(HTML_ENTITIES, ENT_QUOTES)));
                    $term = trim($converted, chr(0xC2) . chr(0xA0));
                    $term = preg_replace('/[\x{0f0b}\x{0f0d}]$/u', '', $term);

                    $wylie = trim($crawler->filterXPath('//div/table/tr[2]/td[2]')->text());
                    $wylie = preg_replace('/[\/]$/', '', $wylie);

                    $trans = trim($crawler->filterXPath('//div/table/tr[3]/td[2]')->text());

                    $fp = fopen('/home/buddha/Desktop/thl.wordlist.txt', 'a+');
                    fwrite($fp, "$i -- $term -- $wylie -- $trans \n");
                    fclose($fp);

                    $w = Word::where('wylie', $wylie)->first();
                    if ($w) {
                        $this->info('Found in database: '.$term.':'.$wylie.'('.$w->id.')');
                        $w->phonetics = $trans;
                        $w->thl_id = $i;
                        $w->save();
                        //$this->success++;
                        //continue;
                    } else {
                        $this->info('Not found in database: '.$term.':'.$wylie);
                    }

                    if(!empty($term)){
                        if(preg_match('/[a-z]/', $term)){
                            $this->warn('Invalid term ['.$term.']');
                            $this->warnings++;
                        } else {

                            $result = $this->parser->translateTibetan($term);
                            $words = $result->getWords();

                            $this->success++;

                            foreach ($words as $word) {

                                $model = Word::firstOrNew([
                                    'wylie' => $word->getWylie()
                                ]);
                                if($trans){
                                    $model->phonetics = $trans;
                                }
                                $model->tibetan = $word->getTibetan();
                                $model->thl_id = $i;
                                $model->save();

                                $this->comment("[$i]:[ $model->wylie ] : [ $model->tibetan ] : added: $model->id");

                                foreach($word->getTranslations() as $dict => $translations){
                                    $dictionary = Dictionary::firstOrNew([
                                        'name' => $dict
                                    ]);
                                    foreach($translations as $translation){
                                        $attributes = [
                                            'word_id' => $model->id,
                                            'dictionary_id' => $dictionary->id,
                                            'text' => $translation
                                        ];
                                        $t = Translation::create($attributes);
                                        $this->info('['.$i.'] : ['.$model->id.'] : translation ('.$t->id.'): '.$t->hash);
                                    }
                                }
                            }
                        }
                    } else {
                        $this->warn('term['.$i.']: empty ');
                        $this->warnings++;
                    }
                } else {
                    $this->warnings++;
                    continue;
                }

            } catch( \GuzzleHttp\Exception\ClientException $e ){
                if($e->getCode() == 404){
                    $e404_count++;
                }
                $this->errors++;
                $this->warn('Client exception: '.$e->getCode());
            } catch(\Exception $e) {
                $this->errors++;
                $this->warn('term ['.$term.']: ['.$e->getMessage().']:');
            }
        }
        return 0;
    }
}

