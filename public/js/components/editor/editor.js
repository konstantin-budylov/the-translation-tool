angular.module('tibetan').component('editor',{
    templateUrl: '/js/components/editor/editor.html',
    bindings: {
        id: '@'
    },
    controller: function($http){
        var $ctrl = this;

        $ctrl.topMenuItems = [

        ];




        //todo: load editor state
        $ctrl.load = function(){

        };
    }
});