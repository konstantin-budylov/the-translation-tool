@extends('layouts/default')
@section('menu')
    @include('main.menu')
@endsection
@section('content')
    <div ng-controller="DictCtrl as $ctrl">
    <form class="form-inline"  ng-submit="" style="width: 1200px; position: relative; left: -100px;">
        <div ng-repeat="(i ,word) in $ctrl.words">
            <div class="form-group">
                <input type="text" ng-model="word.russian" ng-change="$ctrl.changeRussian(word.russian)" ng-keydown="$ctrl.keyDownRussian($event)" class="form-control small" style="width: 400px;"/>
                <!--
                <textarea ng-model="russian" name="russian" id="russian" style="width: 500px; height: 125px;" resizable="false" class="form-control"></textarea>
                -->
            </div>
            <div class="form-group">
                <input type="text" ng-model="word.wylie" ng-change="$ctrl.changeWylie(word.wylie)" ng-keydown="$ctrl.keyDownWylie($event)" class="form-control small" id="wylie" name="wylie" placeholder="" style="width: 400px;">
            </div>
            <div class="form-group">
                <input type="text" ng-model="word.unicode" class="form-control small disabled" style="width: 350px; font-size: 28px; padding-top: 0px; padding-bottom: 0px;" disabled="disabled">
            </div>
        </div>
        <div ng-class="{'error' : !$ctrl.typing.wylieSuccess}" style="font-size: 36px;">
            [[$ctrl.typing.unicode]]
        </div>
        <!--
        <div class="form-group">
            <input type="text" ng-model="$ctrl.word.wylie" class="form-control small" ng-change="$ctrl.searchWylie($ctrl.word.wylie)" ng-blur="$ctrl.onBlur()" id="wylie" name="wylie" placeholder="" style="margin-bottom: 5px;">
            <br />
            <input type="text" ng-model="$ctrl.word.tibetan" class="form-control small" ng-change="$ctrl.searchTibetan($ctrl.word.tibetan)" id="tibetan" name="tibetan" placeholder="" style="">
        </div>
        <button type="submit" class="btn" style="color: #333; text-decoration: none; background-color: unset; background-image: url('/img/btn-ok.ico'); background-size: 60px 60px; background-repeat: no-repeat; width: 60px; height: 60px;"></button>
         -->
    </form>
    </div>
    <!--
    todo: livesearch autocompletion dropdown lists for the inputs
    -->
@endsection