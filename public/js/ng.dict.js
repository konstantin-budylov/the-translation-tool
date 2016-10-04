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
