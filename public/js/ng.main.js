//init application
angular.module('tibetan', [/*'angularHighlightTextarea'*/], function($interpolateProvider) {
    $interpolateProvider.startSymbol('[[');
    $interpolateProvider.endSymbol(']]');
});