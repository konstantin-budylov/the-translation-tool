@extends('layouts/default')
@section('content')
    <div class="jumbotron" ng-controller="DictCtrl as $ctrl">
        <div style="text-align: left; padding-left: 130px; font-size: 14px; font-weight: bold; color: #777; padding-bottom: 20px;">Наполняем словарь</div>
        <form class="form-inline"  ng-submit="$ctrl.addWord()">
            <div class="form-group">
                <input type="text" ng-model="$ctrl.word.wylie" class="form-control" id="wylie" name="wylie" placeholder="rig pa" style="width: 200px;">
            </div>
            <div class="form-group">
                <input type="text" ng-model="$ctrl.word.tibetan" class="form-control" id="tibetan" name="tibetan" placeholder="རིག་པ་" style="width: 200px;">
            </div>
            <div class="form-group">
                <input type="text" ng-model="$ctrl.word.russian" class="form-control" id="russian" name="russian" placeholder="" style="width: 200px;">
            </div>
            <button type="submit" ng-click="$ctrl.addWord" class="btn btn-default">Добавить</button>
        </form>
        <div class="row">
            <table class="table table-bordered" style="margin-left: 145px;margin-top: 10px;width: 72.5%;">
                <tr ng-repeat="(key, item) in $ctrl.found.translations">
                    <td>[[item.dict]]</td>
                    <td>[[item.translation]]</td>
                </tr>
            </table>
        </div>
    </div>
@endsection