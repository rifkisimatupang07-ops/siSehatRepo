<aside class="sidebar">


    <div class="logo">

        <div class="logo-icon">

            ❤

        </div>


        <div>

            <h2>SiSehat</h2>

            <span>Mahasiswa</span>

        </div>

    </div>



    <nav>


        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">

            <i class="bi bi-grid"></i>

            Dashboard

        </a>




        <a href="{{ route('screening.index') }}"
           class="{{ request()->routeIs('screening.*') ? 'active' : '' }}">

            <i class="bi bi-clipboard2-pulse"></i>

            Skrining

        </a>





        <a href="{{ route('screening.result') }}"
           class="{{ request()->routeIs('screening.result') ? 'active' : '' }}">

            <i class="bi bi-bar-chart"></i>

            Hasil Skrining

        </a>





        <a href="{{ route('consultation.index') }}"
           class="{{ request()->routeIs('consultation.*') ? 'active' : '' }}">

            <i class="bi bi-chat-dots"></i>

            Konseling

        </a>





        <a href="{{ route('article.index') }}"
           class="{{ request()->routeIs('article.*') ? 'active' : '' }}">

            <i class="bi bi-journal-text"></i>

            Artikel

        </a>





        <a href="{{ route('profile.edit') }}"
           class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">

            <i class="bi bi-person"></i>

            Profil

        </a>





        <form method="POST" action="{{ route('logout') }}">

            @csrf


            <button type="submit"
                    style="
                    background:none;
                    border:none;
                    color:white;
                    width:100%;
                    text-align:left;
                    padding:14px 18px;
                    cursor:pointer;
                    display:flex;
                    gap:12px;
                    align-items:center;
                    font-size:15px;
                    ">

                <i class="bi bi-box-arrow-right"></i>

                Logout

            </button>


        </form>



    </nav>


</aside>