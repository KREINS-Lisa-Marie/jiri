<footer class="general-footer " itemscope itemtype="https://schema.org/Organization">
    <div class="footer-content body-content m-l-r-main">
        <h2 class="sro" aria-level="2">
            {{__('footer.footer')}}
        </h2>
        <div class="web-flex flex-wrap flex-j-c-space-between">
            <section class="informations-footer m-b-56">
                <h3 class="footer-title" itemprop="legalName">
                    <span><svg width="75" height="42" viewBox="0 0 75 42" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M18.5391 19.6055C18.8594 20.168 19.0977 20.7539 19.2539 21.3633C19.4102 21.9727 19.4922 22.6016 19.5 23.25V24.457L12 28.2188L4.5 24.457C4.5 23.9883 4.50391 23.5508 4.51172 23.1445C4.51953 22.7383 4.55469 22.3438 4.61719 21.9609C4.67969 21.5781 4.77344 21.1953 4.89844 20.8125C5.02344 20.4297 5.21094 20.0273 5.46094 19.6055L3 18.375V25.2539C3.22656 25.332 3.42969 25.4414 3.60938 25.582C3.78906 25.7227 3.94922 25.8867 4.08984 26.0742C4.23047 26.2617 4.33203 26.4648 4.39453 26.6836C4.45703 26.9023 4.49219 27.1328 4.5 27.375V31.125H0V27.375C0 27.1406 0.0351562 26.9141 0.105469 26.6953C0.175781 26.4766 0.277344 26.2695 0.410156 26.0742C0.542969 25.8789 0.699219 25.7148 0.878906 25.582C1.05859 25.4492 1.26562 25.3398 1.5 25.2539V17.625L0 16.875L12 10.875L24 16.875L18.5391 19.6055ZM3 27.375C3 27.1719 2.92578 26.9961 2.77734 26.8477C2.62891 26.6992 2.45312 26.625 2.25 26.625C2.04688 26.625 1.87109 26.6992 1.72266 26.8477C1.57422 26.9961 1.5 27.1719 1.5 27.375V29.625H3V27.375ZM3.35156 16.875L12 21.1992L20.6484 16.875L12 12.5508L3.35156 16.875ZM18 23.5312C18 22.9297 17.9414 22.3711 17.8242 21.8555C17.707 21.3398 17.5 20.8125 17.2031 20.2734L12 22.875L6.79688 20.2734C6.53906 20.7266 6.34375 21.2031 6.21094 21.7031C6.07812 22.2031 6.00781 22.7188 6 23.25V23.5312L12 26.5312L18 23.5312Z" fill="black"/>
                    <path d="M29.44 32.032V28.544C30.3787 28.48 31.296 28.32 32.192 28.064C33.088 27.808 33.8987 27.4133 34.624 26.88C35.3707 26.3467 35.9573 25.632 36.384 24.736C36.832 23.8187 37.056 22.6773 37.056 21.312V9.6H40.768V21.344C40.704 23.3067 40.3307 24.96 39.648 26.304C38.9867 27.6267 38.112 28.704 37.024 29.536C35.936 30.3467 34.7307 30.944 33.408 31.328C32.1067 31.712 30.784 31.9467 29.44 32.032ZM44.647 11.36V7.872H48.135V11.36H44.647ZM44.615 32V14.88H48.199V32H44.615ZM52.6135 32V23.84C52.6135 21.984 52.9228 20.4693 53.5415 19.296C54.1815 18.1227 55.0242 17.216 56.0695 16.576C57.1148 15.9147 58.2668 15.4453 59.5255 15.168C60.8055 14.8693 62.0748 14.6773 63.3335 14.592V17.888C62.4588 17.952 61.5948 18.0693 60.7415 18.24C59.8882 18.3893 59.1095 18.656 58.4055 19.04C57.7228 19.424 57.1682 20 56.7415 20.768C56.3362 21.536 56.1335 22.5707 56.1335 23.872V32H52.6135ZM66.2407 11.36V7.872H69.7288V11.36H66.2407ZM66.2088 32V14.88H69.7928V32H66.2088Z" fill="black"/>
                </svg></span>
                </h3>
            </section>
            <nav>
                <h3 class="footer-title">
                    {{__('footer.navigation')}} <span class="sro">{{__('footer.of_the_end_of_the_page')}}</span>
                </h3>
                <a href="{{route('public.information', ['locale' => app()->getLocale()])}}" class="d-block m-b-16"
                   title="{{__('footer.go_to_homepage')}}">{{__('footer.home')}}</a>

                <a href="{{route('auth.login', ['locale' => app()->getLocale()])}}" class="d-block m-b-16"
                   title="{{__('footer.go_to_page_login')}}">{{__('footer.login')}}</a>

                <div class="change-lang public-change-lang">
                    <input type="checkbox" id="lang-switch" class="change-lang--input sro">
                    <label class="change-lang--label d-block fs-dt" for="lang-switch">
                        {{__('pages/profil.change_language')}}
                    </label>
                    <div class="text__container">
                        @if(app()->getLocale() != 'en')
                            <a href="{{route('public.information', ['locale' => 'en'])}}" class="d-block"
                               title="{{__('footer.go_to_page_info')}}">EN</a>
                        @endif
                        @if(app()->getLocale() != 'de')
                            <a href="{{route('public.information', ['locale' => 'de'])}}" class="d-block"
                               title="{{__('footer.go_to_page_info')}}">DE</a>
                        @endif
                        @if(app()->getLocale() != 'fr')
                            <a href="{{route('public.information', ['locale' => 'fr'])}}" class="d-block"
                               title="{{__('footer.go_to_page_info')}}">FR</a>
                        @endif
                    </div>
                </div>
            </nav>
        </div>
        <div class="legal-information">
            <a href="{{route('public.legals', ['locale' => app()->getLocale()])}}" class="d-block m-b-16" title="{{__('footer.go_to_page_legals')}}">
                {{__('footer.legal_information')}}
            </a>
            <p>
                {{__('footer.created_by')}} <a href="https://lisa-marie-kreins.com/" title="{{__('footer.go_to_website')}}">Lisa-Marie Kreins</a>
            </p>
        </div>
    </div>
</footer>
