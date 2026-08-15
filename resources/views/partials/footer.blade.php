{{-- resources/views/partials/footer.blade.php --}}

<style>
    /*
    |--------------------------------------------------------------------------
    | FOOTER V2
    |--------------------------------------------------------------------------
    */

    .app-footer-v2 {
        --footer-red: #dc2626;
        --footer-red-soft: #fef2f2;

        --footer-green: #059669;

        --footer-slate-900: #0f172a;
        --footer-slate-700: #334155;
        --footer-slate-600: #475569;
        --footer-slate-500: #64748b;
        --footer-slate-400: #94a3b8;
        --footer-slate-300: #cbd5e1;
        --footer-slate-200: #e2e8f0;
        --footer-slate-100: #f1f5f9;
        --footer-slate-50: #f8fafc;

        margin-top:
            45px;

        border-top:
            1px solid
            #e2e8f0;

        background:
            linear-gradient(
                180deg,
                #ffffff,
                #f8fafc
            );
    }


    .footer-container-v2 {
        padding:
            19px 0;
    }


    .footer-grid-v2 {
        display:
            flex;

        align-items:
            center;

        justify-content:
            space-between;

        gap:
            20px;

        flex-wrap:
            wrap;
    }


    /*
    |--------------------------------------------------------------------------
    | BRAND
    |--------------------------------------------------------------------------
    */

    .footer-brand-v2 {
        display:
            flex;

        align-items:
            center;

        gap:
            9px;
    }


    .footer-logo-v2 {
        width:
            34px;

        height:
            34px;

        display:
            grid;

        place-items:
            center;

        flex:
            0 0 34px;

        border-radius:
            10px;

        color:
            white;

        background:
            linear-gradient(
                135deg,
                #ef4444,
                #b91c1c
            );

        box-shadow:
            0 7px 18px
            rgba(220, 38, 38, .15);
    }


    .footer-brand-v2 strong {
        display:
            block;

        color:
            #334155;

        font-size:
            .58rem;

        font-weight:
            900;
    }


    .footer-brand-v2 span {
        display:
            block;

        margin-top:
            2px;

        color:
            #94a3b8;

        font-size:
            .45rem;
    }


    /*
    |--------------------------------------------------------------------------
    | STATUS
    |--------------------------------------------------------------------------
    */

    .footer-status-v2 {
        display:
            inline-flex;

        align-items:
            center;

        gap:
            6px;

        padding:
            5px 9px;

        border:
            1px solid
            #d1fae5;

        border-radius:
            999px;

        color:
            #047857;

        background:
            #ecfdf5;

        font-size:
            .45rem;

        font-weight:
            850;
    }


    .footer-status-dot {
        width:
            6px;

        height:
            6px;

        border-radius:
            50%;

        background:
            #10b981;

        animation:
            footerStatusPulse
            1.6s infinite;
    }


    @keyframes footerStatusPulse {
        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: .35;
        }
    }


    /*
    |--------------------------------------------------------------------------
    | COPYRIGHT
    |--------------------------------------------------------------------------
    */

    .footer-meta-v2 {
        display:
            flex;

        align-items:
            center;

        justify-content:
            flex-end;

        gap:
            13px;

        flex-wrap:
            wrap;

        color:
            #94a3b8;

        font-size:
            .47rem;
    }


    .footer-meta-v2 strong {
        color:
            #64748b;

        font-weight:
            850;
    }


    .footer-separator {
        width:
            4px;

        height:
            4px;

        border-radius:
            50%;

        background:
            #cbd5e1;
    }


    .footer-developer-v2 {
        display:
            inline-flex;

        align-items:
            center;

        gap:
            4px;
    }


    .footer-developer-v2 i {
        color:
            #dc2626;
    }


    /*
    |--------------------------------------------------------------------------
    | RESPONSIVE
    |--------------------------------------------------------------------------
    */

    @media (max-width: 767px) {

        .footer-grid-v2 {
            justify-content:
                center;

            text-align:
                center;
        }


        .footer-brand-v2 {
            width:
                100%;

            justify-content:
                center;
        }


        .footer-meta-v2 {
            width:
                100%;

            justify-content:
                center;
        }

    }


    @media (max-width: 500px) {

        .footer-meta-v2 {
            flex-direction:
                column;

            gap:
                5px;
        }


        .footer-separator {
            display:
                none;
        }

    }
</style>


<footer class="app-footer-v2">

    <div class="container-fluid px-3 px-lg-4">

        <div class="footer-container-v2">

            <div class="footer-grid-v2">


                {{-- =================================================
                     BRAND
                ================================================== --}}

                <div class="footer-brand-v2">

                    <div class="footer-logo-v2">

                        <i class="bi bi-heart-pulse-fill"></i>

                    </div>


                    <div>

                        <strong>
                            Urgences UADB
                        </strong>

                        <span>

                            Gestion des urgences
                            et interventions universitaires

                        </span>

                    </div>

                </div>


                {{-- =================================================
                     STATUS
                ================================================== --}}

                <div class="footer-status-v2">

                    <span class="footer-status-dot"></span>

                    Plateforme opérationnelle

                </div>


                {{-- =================================================
                     META
                ================================================== --}}

                <div class="footer-meta-v2">

                    <span>

                        © {{ now()->year }}

                        <strong>
                            Urgences UADB
                        </strong>

                    </span>


                    <span class="footer-separator"></span>


                    <span>

                        Version 2

                    </span>


                    <span class="footer-separator"></span>


                    <span class="footer-developer-v2">

                        <i class="bi bi-code-slash"></i>

                        Développé par

                        <strong>
                            Alioune SALL
                        </strong>

                    </span>

                </div>

            </div>

        </div>

    </div>

</footer>
