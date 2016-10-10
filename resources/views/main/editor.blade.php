@extends('layouts/fluid')

@section('content')
<div class="row" ng-controller="TransCtrl as $ctrl">
    <div class="col-sm-1" style="width: 180px;">
        <div class="content">
            <ul class="list-group">
                <li class="list-group-item" ng-repeat="(i, dict) in $ctrl.dictionaries" style="padding: 0px; padding-bottom: 2px; border: none;">
                    <button ng-class="{'btn-success':dict.active}" class="btn" style="width: 120px;" ng-click="dict.active = !dict.active">[[dict.title]]</button>
                </li>
            </ul>
        </div>
    </div>
    <div class="col-sm-4" style="width: 360px;">
        <div class="content">
            <form class="form">
                <div class="form-group" style="margin-left: -50px; width: 420px;">
                    <textarea ng-keydown="$ctrl.textKeyDown($event)" ng-change="$ctrl.textChange($ctrl.text)" ng-model="$ctrl.text" class="form-control" style="width: 400px; height: 200px; font-size: 30px;"></textarea>
                    <!--
                    //todo: highlight textarea
                    <textarea fb-highlight fb-option="$ctrl.typing.highlight" ng-keydown="$ctrl.textKeyDown($event)" ng-change="$ctrl.textChange($ctrl.text)" ng-model="$ctrl.text" class="form-control" style="width: 400px; height: 200px; font-size: 30px;"></textarea>
                    -->
                </div>
                <div class="form-group" style="margin-left: -50px; width: 420px;">
                    <textarea  class="form-control" style="width: 400px; height: 300px; font-size: 30px;"></textarea>
                </div>
            </form>
        </div>
    </div>
    <div class="col-sm-7" style="width: 800px;">
        <div class="content">
            <div style="height: 515px; overflow: auto;">
                <ul class="list-group" id="results">
                    <li class="list-group-item" ng-repeat="(i, term) in $ctrl.translations">
                        <!-- todo: accordion list items -->
                        <span class="glyphicon glyphicon-plus icon-plus" data-toggle="collapse" data-parent="#results" href="#term_[[i]]" data-target="#term_[[i]]" ></span>
                        <span class="text-tibetan" data-toggle="collapse" data-parent="#results" href="#term_[[i]]" data-target="#term_[[i]]" style="cursor: pointer">[[term.tibetan]]</span>
                        <div id="term_[[i]]" class="collapse">
                            <ul class="list-group">
                                <li ng-repeat="(dict, trans) in term.translations" class="list-group-item">
                                    <strong>[[dict]]:</strong>
                                    <div style="padding: 10px; background-color: #FFF888;">
                                        [[trans]]
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
<!--
TODO: collapse ther results when one is expanding (accordion)
TODO: scroll to bottom of result on expand
TODO: hide dict. specific results when dictionary is deactivated
TODO: refresh results when new dictionary has been activated
TODO: loader show
TODO: clear results when finished loading new
-->
