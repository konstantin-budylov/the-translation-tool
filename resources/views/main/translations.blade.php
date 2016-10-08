@extends('layouts/default')
@section('menu')
    @include('main.menu')
@endsection
@section('content')
    <div ng-controller="TransCtrl as $ctrl">
    <h3 style="text-align: left; padding-left: 30px; font-size: 17px; font-weight: bold; color: #777; padding-bottom: 30px;">Горячев и тарасов</h3>
    <form class="form-inline"  ng-submit="$ctrl.save()" style="width: 1200px; position: relative; left: -100px;">
        <div class="form-group">
            <input type="text" ng-model="$ctrl.word.russian" class="form-control" ng-change="$ctrl.searchRussian($ctrl.word.russian)" id="russian" name="russian" placeholder="" style="width: 200px;">
        </div>
        <div class="form-group">
            <input type="text" ng-model="$ctrl.word.wylie" class="form-control small" ng-change="$ctrl.searchWylie($ctrl.word.wylie)" id="wylie" name="wylie" placeholder="rig pa" style="">
        </div>
        <div class="form-group">
            <input type="text" ng-model="$ctrl.word.tibetan" class="form-control small" ng-change="$ctrl.searchTibetan($ctrl.word.tibetan)" id="tibetan" name="tibetan" placeholder="རིག་པ་" style="">
        </div>
        <button type="submit" class="btn" style="color: #333; text-decoration: none; background-color: none; background-image: url('/img/btn-ok.ico'); background-size: 60px 60px; background-repeat: no-repeat; width: 60px; height: 60px;"></button>
    </form>
    </div>
    <!--
    todo: livesearch autocompletion dropdown lists for the inputs
    -->
@endsection