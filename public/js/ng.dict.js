angular.module('tibetan').controller('DictCtrl', function($http){

    var $ctrl = this;

    $ctrl.found = {
        wylie: null,
        tibetan: null
    };

    $ctrl.words = [
        {
            russian: null,
            wylie: null,
            tibetan: null
        }
    ];

    $ctrl.typing = {
        russian: null,
        russianPrevKeyCode: null,
        wylie: null,
        wylieSuccess: true,
        wyliePrevKeyCode: null,
        wylieAfterChange: null,
        unicode: null
    };

    $ctrl.changeRussian = function(text) {
        $ctrl.typing.russian = text;
    };

    $ctrl.changeWylie = function(text, i) {
        $ctrl.typing.wylie = text;
        $http.get('/api/v1/utils/converter/wylie2uni/' + text).then(
            function(response){
                if(response.data && response.data.unicode){
                    $ctrl.words[i].unicode = response.data.unicode;
                } else {
                    $ctrl.typing.wylieSuccess = false;
                }
            },
            function(){
                $ctrl.typing.wylieSuccess = false;
            }
        );
    };


    $ctrl.isEnter = function(keyCode){
        return keyCode == 13;
    };

    $ctrl.isCtrlEnter = function(keyCode, prev){
        return $ctrl.isEnter(keyCode) && prev == 17;
    };

    $ctrl.isAutoCompleted = function(keyCode, prev)
    {
        return keyCode == 13 && (prev == 38 || prev == 40);
    }

    $ctrl.isTab = function(keyCode){
        return keyCode == 9;
    }

    $ctrl.keyDownWylie = function(event){
        if($ctrl.isCtrlEnter(event.keyCode, $ctrl.typing.wyliePrevKeyCode)){
            $ctrl.save();
        } else if($ctrl.isEnter(event.keyCode)) {
            if(!$ctrl.isAutoCompleted(event.keyCode, $ctrl.typing.wyliePrevKeyCode)){
                $ctrl.addNewWord();
            }
        } else if($ctrl.isTab(event.keyCode)) {
            $ctrl.addNewWord();
        }
        $ctrl.typing.wyliePrevKeyCode = event.keyCode;
    };

    $ctrl.keyDownRussian = function(event){
        if($ctrl.isCtrlEnter(event.keyCode, $ctrl.typing.russianPrevKeyCode)) {
            $ctrl.save();
        }
        $ctrl.typing.russianPrevKeyCode = event.keyCode;
    };

    $ctrl.addNewWord = function(){
        if($ctrl.typing.russian){
            if($ctrl.typing.wylie){

                $ctrl.words[$ctrl.words.length - 1].russian = $ctrl.typing.russian;
                $ctrl.words[$ctrl.words.length - 1].wylie = $ctrl.typing.wylie;
                //$ctrl.words[$ctrl.words.length - 1].unicode = $ctrl.typing.unicode;

                $ctrl.words.push({russian: null,wylie: null, unicode: null});

                $ctrl.typing.wylie = null;
                $ctrl.typing.russian = null;
                //$ctrl.typing.unicode = null;
                $ctrl.typing.wyliePrevKeyCode = null;
                $ctrl.typing.russianPrevKeyCode = null;

            } else {
                //angular.element('#wylie').focus();
            }
        } else {
            //angular.element('#russian').focus();
        }
    };

    $ctrl.save = function(){

        var words = [];
        for(var i in $ctrl.words){
            if($ctrl.words[i].russian && $ctrl.words[i].wylie){
                words.push($ctrl.words[i]);
            }
        }

        $http.post('/api/v1/dictionaries/gt/translations', {words: words}).then(
            function(response) {
                $ctrl.words = [
                    {
                        russian: null,
                        wylie: null,
                        tibetan: null
                    }
                ];
            },
            function(response) {

            }
        );

    };
});
