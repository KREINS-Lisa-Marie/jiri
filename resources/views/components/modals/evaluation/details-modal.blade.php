<div {{ $attributes->class(['bg-opacity', 'score-modal']) }} wire:keydown.escape.window ="closeModal()" >
    <section class="score-modal-content relative">
        <h2 class="h2-title medium">
            {{__('pages/dashboard.evaluation_of')}} Etudiant 1 {{__('pages/dashboard.by')}} Evaluateur 4
        </h2>
        <x-buttons.modal-close-btn/>
        <table>
            <thead>
            <tr class="table-row">
                <x-table.table-th-no-sort scope="col" class="">
                    {{__('pages/dashboard.projects')}}
                </x-table.table-th-no-sort>

                <x-table.table-th-no-sort scope="col" class="">
                    {{__('pages/dashboard.scores')}}
                </x-table.table-th-no-sort>

                <x-table.table-th-no-sort scope="col" class="">
                    {{__('pages/dashboard.comments')}}
                </x-table.table-th-no-sort>
            </tr>
            </thead>
            <tbody>
            @for($i=0; $i<=3; $i++)
                <tr class="table-row">
                    <x-table.table-td class="">
                        Nom du projet
                    </x-table.table-td>
                    <x-table.table-td class="">
                        Score /20
                    </x-table.table-td>
                    <x-table.table-td class="">
                        Michel angelo a bien fait son CV. Il a quelques difficultés avec le Design et les espaces, mais en global le projet est bien fait. Son headingsmap est correct et dans Totalvalidator il n’a pas d’erreurs. Niveau backend le projet est bien mais il manque un peu de design frontend surtout des animations
                    </x-table.table-td>

                </tr>
           @endfor
            </tbody>
        </table>

        <div class="global-score-row">
            <dl>
                <x-lists.definition-term>
                    {{__('pages/dashboard.global_comment')}}
                </x-lists.definition-term>
                <x-lists.definition>
                    Michel angelo a bien fait ses projets. Il a quelques difficultés avec le Design et les espaces, mais en global le projet est bien fait. Son headingsmap est correct et dans Totalvalidator il n’a pas d’erreurs. Niveau backend le projet est bien mais il manque un peu de design frontend surtout des animations
                </x-lists.definition>
            </dl>
            <div class="global-final-score">
                <p class="d-block m-b-16">
                    {{__('pages/dashboard.global_score')}}
                </p>
                <p class="d-block medium">
                   16/20
                </p>
            </div>
        </div>
    </section>
</div>
