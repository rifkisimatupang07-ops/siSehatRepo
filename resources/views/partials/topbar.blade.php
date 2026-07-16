<header class="topbar">


    <div>

        <h2>
            Dashboard Mahasiswa
        </h2>


        <p>
            Selamat datang kembali 👋
        </p>


    </div>





    <div class="topbar-right">


        <i class="bi bi-bell"></i>





        <div style="text-align:right">


            <strong>
                {{ Auth::user()->name ?? 'Mahasiswa' }}
            </strong>


            <br>


            <small>

                NIM:
                {{ Auth::user()->nim ?? '-' }}

            </small>


        </div>







        <div class="avatar">


            {{ strtoupper(substr(Auth::user()->name ?? 'U',0,1)) }}


        </div>





    </div>


</header>