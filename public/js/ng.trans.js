angular.module('tibetan').controller('TransCtrl', function($http){
    var $ctrl = this;

    //enabled by default
    $ctrl.dictionariesEnabled = [
        'jh-eng','jh-oe','jh-t',
        'ot', 'jh-deft', 'jh-defe',
        'jh-divt','jh-dive',
        //'jh-st', 'jh-se'
        'jh-c',
        'jh-ext','jh-exe',
        'dm','jv','rb','ry','iw'
    ];

    //hidden from list
    $ctrl.dictionariesHidden = [
        'gt'
    ];

    $ctrl.typing = {
        text: null,
        prevKeyCode: null
        /*,
        //todo: highlight textarea
        highlight: {
            words: ['test'],
            color: 'red'
        }
        */
    };

    $ctrl.dictionaries = [];
    $ctrl.translations = [];

    $ctrl.text = null;

    $ctrl.textKeyDown = function(event) {
        if($ctrl.isCtrlEnter(event.keyCode, $ctrl.typing.prevKeyCode)){
            $ctrl.searchTerm();
        }
        $ctrl.typing.prevKeyCode = event.keyCode;
    };

    $ctrl.textChange = function(text) {
        $ctrl.typing.text = text;
    }

    /*
    //todo: highlight textarea
    $ctrl.searchResultMouseOver = function(term){
        $ctrl.typing.highlight.words = [term.tibetan];
        console.log($ctrl.typing.highlight);
    };
    */

    $ctrl.searchTerm = function() {
        $ctrl.translations = [];
        $http.post('/api/v1/utils/thl/search',{
            dictionaries: $ctrl.dictionaries,
            term: $ctrl.typing.text
        }).then(
            function(response) {
                $ctrl.translations = response.data.results;
            },
            function(response) {

            }
        );
    };

    $ctrl.isEnter = function(keyCode) {
        return keyCode == 13;
    };

    $ctrl.isCtrlEnter = function(keyCode, prev) {
        return $ctrl.isEnter(keyCode) && prev == 17;
    };

    //load dictionaries
    $http.get('/api/v1/dictionaries').then(
        function(response){
            for(i in response.data){
                if($ctrl.dictionariesHidden.indexOf(response.data[i].name) === -1){
                    $ctrl.dictionaries[i] = response.data[i];
                    if($ctrl.dictionariesEnabled.indexOf(response.data[i].name) !== -1){
                        $ctrl.dictionaries[i].active = true;
                    } else{
                        $ctrl.dictionaries[i].active = false;
                    }
                }
            }
        }
    );
});
