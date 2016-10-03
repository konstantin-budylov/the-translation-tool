angular.module('tibetan').controller('DictCtrl', function($http){

    var $ctrl = this;

    $ctrl.word = {
        wylie: '',
        tibetan: '',
        russian: ''
    };

    $ctrl.addWord = function(){
        alert('$ctrl.addWord');
        $http.put('/dictionary/words', {
                wylie: $ctrl.word.wylie,
                tibetan: $ctrl.word.tibetan,
                russian: $ctrl.word.russian
            }).then(
            function(response){

            },function(response){

            });
    };
});
