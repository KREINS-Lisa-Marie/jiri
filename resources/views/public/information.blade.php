<x-public.app :title="$title">
    <main class="public-heading m-l-r-main body-content public-main" id="content" itemscope itemtype="https://schema.org/WebApplication">
        <section class="public-titles">
            <div>
                <div class="w-100">
                    <h2 class="medium text-light-red h2-title w-100">
                        {{__('public/information.title-info')}}
                    </h2>
                    <p class="medium subtitle" itemprop="description">
                        {{__('public/information.subtitle')}}
                    </p>
                </div>
                <p class="title-info">
                    {{__('public/information.explanation')}}
                </p>
                <div class="title-btns">
                    <a href="" class="primary-btn" title="{{__('public/information.go_start')}}">
                        {{__('public/information.start')}}
                    </a>
                    <a href="" class="secondary-btn" title="{{__('public/information.go_login')}}">
                        {{__('public/information.connect')}}
                    </a>
                </div>
            </div>
            <div>
                <img src="{!! asset('assets/default/jiri-bsp.png') !!}" alt="{{__('public/information.jiri_img')}}"
                     class="header-img">
                <span class="sro" itemprop="name">Jiri</span>
            </div>
        </section>
        <section class="simple-info-section bg-grey" >
            <h2 class="h2-title medium">
                {{__('public/information.less_paper')}}
            </h2>
            <p>
                {{__('public/information.how_its_now')}}
            </p>
        </section>
        <section class="cards-section">
            <h2 class="h2-title medium">
                {{__('public/information.one_place_for_all')}}
            </h2>
            <div class="infocards">
                <article class="infocard">
                    <h3 class="h3-title medium">
                        {{__('public/information.create_fast')}}
                    </h3>
                    <p>
                        {{__('public/information.information_needed')}}
                    </p>
                </article>
                <article class="infocard">
                    <h3 class="h3-title medium">
                        {{__('public/information.find_contacts')}}
                    </h3>
                    <p>
                        {{__('public/information.search_contacts')}}
                    </p>
                </article>
                <article class="infocard">
                    <h3 class="h3-title medium">
                        {{__('public/information.simple_access')}}
                    </h3>
                    <p>
                        {{__('public/information.how_simple_access')}}
                    </p>
                </article>
                <article class="infocard">
                    <h3 class="h3-title medium">
                        {{__('public/information.comments_per_project')}}
                    </h3>
                    <p>
                        {{__('public/information.for_each_homework')}}
                    </p>
                </article>
                <article class="infocard">
                    <h3 class="h3-title medium">
                        {{__('public/information.live_dashboard')}}
                    </h3>
                    <p>
                        {{__('public/information.what_on_live_dashboard')}}
                    </p>
                </article>
                <article class="infocard">
                    <h3 class="h3-title medium">
                        {{__('public/information.final_score_calculated')}}
                    </h3>
                    <p>
                        {{__('public/information.how_final_score_calculated')}}
                    </p>
                </article>
            </div>
        </section>

        <section class="public-roles">
            <h2 class="h2-title t-a-center medium">
                {{__('public/information.two_roles')}}
            </h2>
            <div class="public-split">
                <article class="split-card">
                    <h3 class="medium">
                        {{__('public/information.teacher')}}
                    </h3>
                    <p>
                        {{__('public/information.teacher_explanation')}}
                    </p>
                </article>
                <article class="split-card">
                    <h3 class="medium">
                        {{__('public/information.evaluator')}}
                    </h3>
                    <p>
                        {{__('public/information.evaluator_explanation')}}
                    </p>
                </article>
            </div>
        </section>

        <section class="public-how"  itemscope itemtype="https://schema.org/HowTo">
            <h2 class="h2-title medium t-a-center" itemprop="name">
                {{__('public/information.how_does_it_work')}}
            </h2>
            <div class="d-flex flex-row wrap public-show-content">
                <div class="step-container" itemscope itemtype="https://schema.org/HowToStep" itemprop="step">
                    <div class="d-flex flex-col gap-12 wrap" >
                        <p class="step">
                            1.
                        </p>
                        <p class="step-title medium" itemprop="name">
                            {{__('public/information.prepare_exam')}}
                        </p>
                    </div>
                    <p class="step-info" itemprop="text">
                        {{__('public/information.how_prepare_exam')}}
                    </p>
                </div>

                <div class="step-container" itemscope itemtype="https://schema.org/HowToStep" itemprop="step">
                    <div class="d-flex flex-col gap-12 wrap">
                        <p class="step">
                            2.
                        </p>
                        <p class="step-title  medium" itemprop="name">
                            {{__('public/information.send_links')}}
                        </p>
                    </div>
                    <p class="step-info" itemprop="text">
                        {{__('public/information.send_links_explanation')}}
                    </p>
                </div>

                <div class="step-container" itemscope itemtype="https://schema.org/HowToStep" itemprop="step">
                    <div class="d-flex flex-col gap-12 wrap">
                        <p class="step">
                            3.
                        </p>
                        <p class="step-title medium" itemprop="name">
                            {{__('public/information.evaluate')}}
                        </p>
                    </div>
                    <p class="step-info" itemprop="text">
                        {{__('public/information.evaluate_explanation')}}
                    </p>
                </div>

                <div class="step-container" itemscope itemtype="https://schema.org/HowToStep" itemprop="step">
                    <div class="d-flex flex-col gap-12 wrap">
                        <p class="step">
                            4.
                        </p>
                        <p class="step-title medium" itemprop="name">
                            {{__('public/information.deliberation')}}
                        </p>
                    </div>
                    <p class="step-info" itemprop="text">
                        {{__('public/information.deliberation_explanation')}}
                    </p>
                </div>
            </div>
        </section>

        <section class="bg-dark ">
            <h2 class="h2-title m-b-32 t-a-center medium">
                {{__('public/information.ready_for_jiri')}}
            </h2>
            <p class="d-block m-b-32 t-a-center">
                {{__('public/information.let_jiri_do_it')}}
            </p>
            <a href="" class="primary-btn d-block t-a-center m-l-r-auto" title="{{__('public/information.go_to_create_account')}}">
                {{__('public/information.create_account')}}
            </a>
        </section>

    </main>
</x-public.app>
