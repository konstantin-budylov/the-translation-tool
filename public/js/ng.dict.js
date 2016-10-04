angular.module('tibetan').controller('DictCtrl', function($http){

    var $ctrl = this;

    $ctrl.word = {
        wylie: '',
        tibetan: '',
        russian: ''
    };

    $ctrl.found = {
        wylie: null,
        tibetan: null,
        translations: [],
        error: null
    };

    $ctrl.showWylie = true;
    $ctrl.showTibetan = true;
    $ctrl.expandWylie = false;
    $ctrl.expandTibetan = false;

    $ctrl.activateWylie = function(){
        if($ctrl.word.wylie){
            $ctrl.showTibetan = false;
            $ctrl.expandTibetan = false;
            $ctrl.showWylie = true;
            $ctrl.expandWylie = true;
        } else {
            $ctrl.resetControls();
        }
    };

    $ctrl.activateTibetan = function(){
        if($ctrl.word.tibetan){
            $ctrl.showWylie = false;
            $ctrl.expandWylie = false;
            $ctrl.showTibetan = true;
            $ctrl.expandTibetan = true;
        } else {
            $ctrl.resetControls();
        }
    };

    $ctrl.resetControls = function(){
        if(!$ctrl.word.tibetan && !$ctrl.word.wylie){
            $ctrl.showWylie = true;
            $ctrl.showTibetan = true;
            $ctrl.expandWylie = false;
            $ctrl.expandTibetan = false;
        }
    };

    $ctrl.addWord = function(){

        $ctrl.found = {
            wylie: null,
            tibetan: null,
            translations: [],
            error: null
        };

        $http.put('/dictionary/words', {
                wylie: $ctrl.word.wylie,
                tibetan: $ctrl.word.tibetan,
                russian: $ctrl.word.russian
            }).then(
            function(response){
                if(response.data.success){
                    for(var i in response.data.translations){
                        $ctrl.found.translations.push({dict: i, translation: response.data.translations[i]});
                    }
                    $ctrl.found.wylie = response.data.wylie;
                    $ctrl.found.tibetan = response.data.tibetan;
                    $ctrl.word.tibetan = response.data.tibetan;


                }
            },function(response){

            });
    };
});
