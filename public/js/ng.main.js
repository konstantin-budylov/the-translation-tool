//init application
angular.module('tibetan', ['ngAnimate'], function($interpolateProvider) {
    $interpolateProvider.startSymbol('[[');
    $interpolateProvider.endSymbol(']]');
});

//compiling dynamic content
angular.module('tibetan').directive('dynamic', function ($compile) {
    return {
        restrict: 'A',
        replace: true,
        link: function (scope, ele, attrs) {
            scope.$watch(attrs.dynamic, function(html) {
                ele.html(html);
                $compile(ele.contents())(scope);
            });
        }
    };
});

angular.module('tibetan').component('topMenu',{
    templateUrl: '/templates/top-menu.html',
    bindings: {
        active: '@'
    },
    controller: function(){
        var $ctrl = this;

        $ctrl.items = [
            {
                title: 'Add translation',
                url: '#',
                active: true
            },
            {
                title: 'Translate',
                url: '#',
                active: false
            }
        ];


    }
});