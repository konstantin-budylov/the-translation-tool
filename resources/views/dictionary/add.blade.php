@extends('layouts/default')
@section('content')
    <div class="jumbotron" ng-controller="DictCtrl as $ctrl">
        <div style="text-align: left; padding-left: 130px; font-size: 14px; font-weight: bold; color: #777; padding-bottom: 20px;">Наполняем словарь</div>
        <form class="form-inline"  ng-submit="$ctrl.addWord()">
            <div class="form-group">
                <input type="text" ng-model="$ctrl.word.wylie" class="form-control" id="wylie" name="wylie" placeholder="nyi ma" style="width: 200px;">
            </div>
            <div class="form-group">
                <input type="text" ng-model="$ctrl.word.tibetan" class="form-control" id="tibetan" name="tibetan" placeholder="ཉི་མ་" style="width: 200px;">
            </div>
            <div class="form-group">
                <input type="text" ng-model="$ctrl.word.russian" class="form-control" id="russian" name="russian" placeholder="солнце" style="width: 200px;">
            </div>
            <button type="submit" ng-click="$ctrl.addWord" class="btn btn-default">Добавить</button>
        </form>
    </div>
@endsection