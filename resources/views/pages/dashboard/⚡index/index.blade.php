<main class="main-content" id="dashboard-top">
    <x-topbar.topbar>{{__('pages/dashboard.dashboard')}} {{$jiri->name}}</x-topbar.topbar>
    <div class="main-container">
    <x-buttons.return-button></x-buttons.return-button>
    <section class="m-b-80">
        <x-titles.h2>{{__('pages/dashboard.evaluations')}}</x-titles.h2>
        <p class="m-b-32">
            {{__('pages/dashboard.evaluation_infos')}}
        </p>

        <div class="scrollable-table">
            <table class="table max-w-admin-web big-table">
                <thead>
                <tr>
                    <x-table.table-th scope="col" sortable wire:click="sortBy('last_name')"
                                      :direction="$sortField === 'last_name'? $sortDirection : null"
                                      class="{{$sortField === 'last_name'? 'active-sort': ''}}">
                        {{__('pages/dashboard.contacts')}}
                    </x-table.table-th>
                    <x-table.table-th-no-sort scope="col" class="medium">
                        {{__('pages/dashboard.my_evaluations')}}
                    </x-table.table-th-no-sort>
                        @foreach($evaluators as $evaluator)
                    <x-table.table-th-no-sort scope="col" class="medium">
                            <span class="d-block">
                                {{__('pages/dashboard.evaluator')}}
                            </span>
                        <span>
                            {{$evaluator->contact->first_name}}
                            {{$evaluator->contact->last_name}}
                            </span>
                    </x-table.table-th-no-sort>
                    @endforeach
                </tr>
                </thead>
                <tbody>

                    @foreach($evaluated as $evaluatedPerson)
                    <tr class="table-row position-relative">
                        <x-table.table-th-no-sort scope="row" class="">
                            <span class="show-web">{{__('pages/dashboard.contact')}}</span>
                            <div class="td-container">
                                <span class="">{{__('pages/dashboard.student')}}</span>
                                <span class="">
                                {{$evaluatedPerson->contact->last_name}}
                                {{$evaluatedPerson->contact->first_name}}</span>
                            </div>
                        </x-table.table-th-no-sort>
                        <x-table.table-td class="table-full_name">
                            <span class="show-web">{{__('pages/dashboard.my_evaluations')}}</span>
                            <span>
                                <x-buttons.not-evaluated href="{{route('pages::evaluation.create', ['locale' => app()->getLocale(), 'jiri'=> $jiri, 'contact' => $evaluatedPerson->contact_id ] )}}"></x-buttons.not-evaluated>
                            </span>
                        </x-table.table-td>
                        @foreach($evaluators as $evaluator)
                        <x-table.table-td class="table-full_name">
                            <span class="show-web">{{__('pages/dashboard.evaluator')}}</span>
                            <span class="show-web">
                            {{$evaluator->contact->first_name}}
                            {{$evaluator->contact->last_name}}
                            </span>
                            @if($jiri->state == 1)
                                @if($evaluator){{--NOT READY--}}
                                <x-visuals.evaluated></x-visuals.evaluated>
                                @else
                                    <x-visuals.not-evaluated></x-visuals.not-evaluated>
                                @endif
                            @else
                               <x-buttons.icon-btn icon="eye" class="secondary-btn medium" href="" wire="openEvaluationDetailsModal('{{$evaluatedPerson->id}}', '{{$evaluator->contact_id}}')">
                                   Voir la cote
                               </x-buttons.icon-btn>

                                {{--TO DO FINISH show of result modal--}}
                            @endif
                        </x-table.table-td>
                        @endforeach
                    </tr>
                    @endforeach

                </tbody>
            </table>
        </div>
    </section>
        @if($jiri->state == 0)
            <section>
        <x-titles.h2>{{__('pages/dashboard.exam_results')}}</x-titles.h2>

        <div class="scrollable-table">
            <table class="table big-table">
                <thead>
                <tr>
                    <x-table.table-th scope="col" sortable wire:click="sortBy('last_name')"
                                      :direction="$sortField === 'last_name'? $sortDirection : null"
                                      class="{{$sortField === 'last_name'? 'active-sort': ''}}">
                        {{__('pages/dashboard.contacts')}}
                    </x-table.table-th>
                    @foreach($projects as $projectId=>$projectName)
                    <x-table.table-th scope="col" sortable wire:click="sortBy('score')"
                                      :direction="$sortField === 'score'? $sortDirection : null"
                                      class="{{$sortField === 'score'? 'active-sort': ''}}">
                        {{$projectName}}
                    </x-table.table-th>
                    @endforeach
                    <x-table.table-th scope="col" sortable wire:click="sortBy('jiri')"
                                      :direction="$sortField === 'jiri'? $sortDirection : null"
                                      class="{{$sortField === 'jiri'? 'active-sort': ''}}">
                        {{__('pages/dashboard.first_weighting_note')}}
                    </x-table.table-th>
                    <x-table.table-th scope="col" sortable wire:click="sortBy('jiri')"
                                      :direction="$sortField === 'jiri'? $sortDirection : null"
                                      class="{{$sortField === 'jiri'? 'active-sort': ''}}">
                        {{__('pages/dashboard.second_weighting')}}
                    </x-table.table-th>
                    <x-table.table-th scope="col" sortable wire:click="sortBy('jiri')"
                                      :direction="$sortField === 'jiri'? $sortDirection : null"
                                      class="{{$sortField === 'jiri'? 'active-sort': ''}}">
                        {{__('pages/dashboard.final_note')}}
                    </x-table.table-th>
                </tr>
                </thead>

                <tbody>

                    @foreach($evaluated as $evaluatedPerson)
                    <tr class="table-row position-relative">
                        <x-table.table-th-no-sort scope="row" class="">
                            <span class="show-web">{{__('pages/dashboard.contact')}}</span>
                            <div class="td-container">
                                <span class="">{{__('pages/dashboard.student')}}</span>
                                <span class="">
                                {{$evaluatedPerson->contact->first_name}}
                                {{$evaluatedPerson->contact->last_name}}
                                </span>
                            </div>
                        </x-table.table-th-no-sort>
                        @foreach($projects as $projectId => $projectName)
                            <x-table.table-td class="table-full_name">
                                <div class="td-container">
                                    <span class="show-web">{{__('pages/dashboard.project')}}</span>
                                    <span class="show-web">{{$projectName}}</span>
                                </div>
                                <div class="points-container">
                                    <span>{{__('pages/dashboard.note')}}</span>
                                    <span>16/20</span>
                                </div>
                            </x-table.table-td>
                        @endforeach

                        <x-table.table-td class="table-full_name">
                            <span
                                class="show-web">{{__('pages/dashboard.first_weighting_note')}}</span>
                            <div class="points-container">
                                <span>{{__('pages/dashboard.average_note')}}</span>
                                <span>16/20</span>
                            </div>
                        </x-table.table-td>
                        <x-table.table-td class="table-full_name">
                            <span
                                class="show-web">{{__('pages/dashboard.second_weighting')}}</span>
                            <div class="points-container">
                                <span>{{__('pages/dashboard.average_note')}}</span>
                                <span>16/20</span>
                            </div>
                        </x-table.table-td>
                        <x-table.table-td class="table-full_name">
                            <span class="show-web">{{__('pages/dashboard.final_note')}}</span>
                            <div class=" a-i-center">
                                {{--     <x-fields.text id="points" name="points" placeholder="15" wire="points" value=""></x-fields.text>
                                     <span>/20</span>--}}

                                <label for="percent" class="sro">
                                    {{__('pages/dashboard.dashboard')}}
                                </label>
                                <input wire:model.blur="percent" type="text" name="percent" id="percent" value=""
                                       class="field__input small-input" placeholder="16"
                                       aria-required="true">
                                @error('percent')
                                <p class="mb-32 error">{{$message}}</p>
                                @enderror
                                <span>/20</span>
                            </div>
                        </x-table.table-td>
                    </tr>
                    @endforeach

                <tr class="table-row position-relative">
                    <td>{{--Nom du student--}}
                    </td>
                    @foreach($projects as $project)
                        <td>        {{--pour les projets--}}
                        </td>
                    @endforeach
                    <td>
                            <span class="bold m-b-24 d-block">
                                {{__('pages/dashboard.first_weighting')}}
                            </span>
                        <div>
                            <div class="d-flex flex-c gap-32 p-b-24 m-b-16 border-b-black">
                                @foreach($projects as $projectId=>$projectName)
                                <div class="d-flex space-between flex-row">
                                    <span>
                                        {{$projectName}}
                                    </span>
                                    <span>
                                        {{$weightings[$projectId]}} %
                                    </span>
                                </div>
                                @endforeach
                            </div>
                            <div class="d-flex space-between flex-row">
                                    <span>
                                        {{__('pages/dashboard.total')}}
                                    </span>
                                <span>
                                        100%
                                    </span>
                            </div>
                        </div>
                    </td>
                    <td>
                        <x-fields.select select_name="second_weighting"
                                         label="{{--{{__('admin/orders.for_who')}}<!--Évaluations-->--}}"
                                         :options="$weighting_options" wire="second_weighting">
                        </x-fields.select>
                        <form action="">
                            <div>
                                <div class="d-flex flex-c gap-8 p-b-24 m-b-16 border-b-black">
                                    <div class="d-flex space-between flex-row a-i-center">
                                        @foreach($projects as $projectId=>$projectName)
                                            <div class="d-flex space-between flex-row a-i-center">
                                        <span>
                                            {{$projectName}}
                                        </span>
                                                <div class="d-flex space-between flex-row a-i-center gap-8">
                                                    <label for="weighting-{{$projectId}}" class="sro">
                                                        {{__('pages/dashboard.percent_weighting')}}
                                                    </label>
                                                    <input wire:model.live="second_weightings.{{$projectId}}" type="number" min="1" max="100" name="weighting-{{$projectId}}" id="weighting-{{$projectId}}"
                                                           value="" class="field__input small-input" placeholder="16"
                                                           aria-required="true">
                                                    @error('second_weightings.'.$projectId)
                                                    <p class="mb-32 error">{{$message}}</p>
                                                    @enderror
                                                    <span>
                                                %
                                            </span>
                                                </div>
                                            </div>
                                        @endforeach
                                            @error('weighting')
                                            <p class="error">
                                                {{$message}}
                                            </p>
                                            @enderror

                                    </div>
                                    <div class="d-flex space-between flex-row a-i-center">
                                    <span>
                                        {{__('pages/dashboard.total')}}
                                    </span>
                                        <span>
                                            {{$totalWeighting}}%
                                    </span>
                                    </div>
                                </div>
                                <button type="submit" class="primary-btn">
                                    {{__('pages/dashboard.save')}}
                                </button>
                            </form>

                    </td>
                    <td>
                    </td>
                </tr>

                </tbody>
            </table>
        </div>
    </section>
        @endif

        <div>
            <button type="button" wire:click="openCautionModal" class="primary-btn m-t-32">
                Finish evaluation
            </button>
        </div>

        @if($isopenEvaluationDetailsModal)
            <x-modals.evaluation.details-modal/>
        @endif
        @if($isopenCautionModal)
            <x-modals.evaluation.caution-modal/>
        @endif


    </div>
</main>
