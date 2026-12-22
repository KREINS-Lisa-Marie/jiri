<main class="" id="dashboard-top">
        <x-topbar.topbar>{{__('pages/evaluator.dashboard')}} - {{$jiri->name}}</x-topbar.topbar>
    <div class="main-container">
        <section class="evaluator-info">
            <p class="h2-title">
                {{__('pages/evaluator.hello')}} {{$evaluator->first_name}} {{$evaluator->last_name}}
            </p>
            <div>
                <p class="welcome-evaluator">
                    Bienvenue au site d’évaluation du jiri <span class="bold">{{$jiri->name}}</span>
                </p>
                <p class="">
                    Pour évaluer un étudiant cliquez sur le bouton d’évaluation. Vous verrez au fur et à mésure combien
                    de projets vous avez évalués pour chaque professeur. Veuillez s.v.p. toujours remplir l’évaluation
                    complète d'au moins un projet.
                </p>
            </div>
        </section>
        <section>
            <x-titles.h2>{{__('pages/evaluator.evaluations')}}</x-titles.h2>
            <p class="m-b-32">
                {{__('pages/evaluator.modify_info')}}
            </p>
            <table class="table max-w-admin-web table-3">
                <thead>
                <tr>
                    <x-table.table-th scope="col" sortable wire:click="sortBy('first_name')" :direction="$sortField === 'first_name'? $sortDirection : null" class="{{$sortField === 'first_name'? 'active-sort': ''}}">
                        {{__('pages/evaluator.students_to_evaluate')}}
                    </x-table.table-th>
                    <x-table.table-th-no-sort scope="col" class="medium">
                        {{__('pages/evaluator.projects_evaluated')}}
                    </x-table.table-th-no-sort>
                    <x-table.table-th-no-sort scope="col" class="medium">
                        {{__('pages/evaluator.action')}}
                    </x-table.table-th-no-sort>
                </tr>
                </thead>
                <tbody>

                    @foreach($students as $student)
                    <tr class="table-row position-relative">
                        <x-table.table-td class="table-full_name">
                            <span class="show-web">{{__('pages/evaluator.students_to_evaluate')}}</span>
                            {{$student->contact->first_name}} {{$student->contact->last_name}}
                        </x-table.table-td>
                        <x-table.table-td class="table-name fw-medium">
                            <span class="show-web">{{__('pages/evaluator.projects_evaluated')}}</span>
                            <span>
                                {{$evaluationProgress[$student->contact_id]}}
                            </span>
                        </x-table.table-td>

                        <x-table.table-td class="table-state">
                            <span
                                class="show-web">{{__('pages/evaluator.action')}}
                            </span>
                            @if(!$isEvaluated[$student->contact_id])
                            <x-buttons.icon-btn href="{{route('pages::evaluation.create', ['locale' => app()->getLocale(), 'jiri' => $jiri_id, 'contact' => $student->contact_id])}}" icon="edit" class="primary-btn" title="">
                                {{__('pages/evaluator.evaluate')}}
                            </x-buttons.icon-btn>
                            @else
                                <span>{{__('pages/evaluator.no_action')}}</span>
                            @endif
                        </x-table.table-td>

                    </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    </div>
</main>
