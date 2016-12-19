<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Translation extends Model
{
    /**
     * Tables of the dictionaries
     * @var array
     */
    protected static $dictionaryTables = [
        Dictionary::JH_ENG => 'translations_jh_eng',
        Dictionary::JH_OE => 'translations_jh_oe',
        Dictionary::JH_T => 'translations_jh_t',
        Dictionary::JH_SKT => 'translations_jh_skt',
        Dictionary::OT => 'translations_ot',
        Dictionary::JH_DEFT => 'translations_jh_deft',
        Dictionary::JH_DEFE => 'translations_jh_defe',
        Dictionary::JH_DIVT => 'translations_jh_divt',
        Dictionary::JH_DIVE => 'translations_jh_dive',
        Dictionary::JH_ST => 'translations_jh_st',
        Dictionary::JH_SE => 'translations_jh_se',
        Dictionary::JH_C => 'translations_jh_c',
        Dictionary::JH_EXT => 'translations_jh_ext',
        Dictionary::JH_EXE => 'translations_jh_exe',
        Dictionary::YOGA => 'translations_yoga',
        Dictionary::DM => 'translations_dm',
        Dictionary::JV => 'translations_jv',
        Dictionary::IW => 'translations_iw',
        Dictionary::RB => 'translations_rb',
        Dictionary::RY => 'translations_ry',
        Dictionary::GT => 'translations_gt'
    ];

    protected $fillable = [
        'word_id', 'text', 'dictionary_id', 'weight'
    ];

    /**
     * Translation constructor.
     * @param array $attributes
     * @throws \RuntimeException
     */
    public function __construct(array $attributes = [])
    {
        if(array_key_exists('dictionary', $attributes)){
            $table = $this->getDictionaryTable($attributes['dictionary']);
            if( null !== $table ){
                $this->setTable($table);
                unset($attributes['dictionary']);
            } else {
                throw new \RuntimeException('Dictionary '.$attributes['dictionary'].' is not exists');
            }
        }
        parent::__construct($attributes);
    }

    /**
     * TODO: search term through specified dictionaries
     *
     * @param string $term
     * @param array $dictionaries
     * @return \Illuminate\Database\Query\Builder
     * @throws \RuntimeException
     */
    public static function search( $term, array $dictionaries = [])
    {
        $tables = self::getDictionaryTables($dictionaries);

        if(!empty($tables)){
            $query = null;
            foreach($tables as $dictionaryId => $table)
            {
                if($query){
                    $$table = \DB::table($table)
                        -> select($table.'.*', \DB::raw("'$dictionaryId' as `dictionary`"))
                        -> where(\DB::raw($table.'.text LIKE \'?%\''))
                        -> addBinding($term, 'where');
                    $query = $query->union($$table);
                } else {
                    $query = \DB::table($table)
                        -> select($table.'.*', \DB::raw("'$dictionaryId' as `dictionary`"))
                        -> where(\DB::raw($table.'.text LIKE \'?%\''))
                        -> addBinding($term, 'where');
                }
            }
            $query = $query -> orderBy('text');
            return $query;
        } else {
            throw new \RuntimeException('Empty dictionary list');
        }
    }

    /**
     * TODO: search wylie term through specified dictionaries
     *
     * @param string $term
     * @param array $dictionaries
     * @return \Illuminate\Database\Query\Builder
     * @throws \RuntimeException
     */
    public static function searchWylie( $term, array $dictionaries = [] )
    {
        $tables = self::getDictionaryTables($dictionaries);

        if(!empty($tables)){
            $query = null;
            foreach($tables as $dictionaryId => $table)
            {
                if($query){
                    $$table = \DB::table('words')
                        -> join($table, 'words.id', '=', $table.'.word_id')
                        -> select(\DB::raw("'$dictionaryId' as `dictionary`"), 'words.wylie', 'words.tibetan', $table.'.id', $table.'.text', $table.'.word_id')
                        -> where(['words.wylie' => $term]);
                    $query = $query->union($$table);
                } else {
                    $query = \DB::table('words')
                        -> join($table, 'words.id', '=', $table.'.word_id')
                        -> select(\DB::raw("'$dictionaryId' as `dictionary`"), 'words.wylie', 'words.tibetan', $table.'.id', $table.'.text', $table.'.word_id')
                        -> where(['words.wylie' => $term]);
                }
            }
            $query = $query -> orderBy('wylie');
            return $query;
        } else {
            throw new \RuntimeException('Empty dictionary list');
        }
    }

    /**
     * TODO: search tibetan term through specified dictionaries
     *
     * @param string $term
     * @param array $dictionaries
     * @return \Illuminate\Database\Query\Builder
     * @throws \RuntimeException
     */
    public static function searchTibetan( $term, array $dictionaries = [] )
    {
        $tables = self::getDictionaryTables($dictionaries);

        if(!empty($tables)){
            $query = null;
            foreach($tables as $dictionaryId => $table)
            {
                if($query){
                    $$table = \DB::table('words')
                        -> join($table, 'words.id', '=', $table.'.word_id')
                        -> select(\DB::raw("'$dictionaryId' as `dictionary`"), 'words.wylie', 'words.tibetan', $table.'.id', $table.'.text', $table.'.word_id')
                        -> where(['words.tibetan' => $term]);
                    $query = $query->union($$table);
                } else {
                    $query = \DB::table('words')
                        -> join($table, 'words.id', '=', $table.'.word_id')
                        -> select(\DB::raw("'$dictionaryId' as `dictionary`"), 'words.wylie', 'words.tibetan', $table.'.id', $table.'.text', $table.'.word_id')
                        -> where(['words.tibetan' => $term]);
                }
            }
            $query = $query -> orderBy('wylie');
            return $query;
        } else {
            throw new \RuntimeException('Empty dictionary list');
        }
    }

    /**
     * Get dictionaries table names for specified dictionaries
     *
     * @param array $dictionaries
     * @return array
     */
    protected static function getDictionaryTables( array $dictionaries = [] )
    {
        if($dictionaries) {
            return array_intersect_key(self::$dictionaryTables,array_flip($dictionaries));
        }
        return self::$dictionaryTables;
    }

    /**
     * Get table name for dictionary
     *
     * @param string $dictionary
     * @return mixed string|null
     */
    protected function getDictionaryTable( $dictionary )
    {
        if(array_key_exists($dictionary, self::$dictionaryTables)){
            return self::$dictionaryTables[$dictionary];
        }
        return null;
    }

    /**
     * Save the model
     *
     * @param array $options
     * @return bool
     * @throws \RuntimeException
     */
    public function save(array $options = [])
    {
        if( null !== $this->text ){
            $this->hash = $this->generateTranslationHash($this->text);
            return parent::save($options);
        } else {
            throw new \RuntimeException('Empty translation text');
        }
    }

    /**
     * Generate translation hash
     *
     * @param string $text
     * @return string
     */
    protected function generateTranslationHash($text)
    {
        return md5($text);
    }
}
