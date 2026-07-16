@extends('layouts.dashboard')


@section('content')


<div class="article-page">



    <div class="article-header">


        <div>

            <h1>

                Artikel Edukasi SiSehat 📚

            </h1>


            <p>

                Informasi kesehatan mental, akademik,
                ekonomi, dan lingkungan mahasiswa.

            </p>


        </div>


    </div>





    <form method="GET" action="{{ route('article.index') }}" class="article-filter">


        <input

            type="text"

            name="search"

            value="{{ request('search') }}"

            placeholder="Cari artikel..."

        >




        <select name="category">


            <option value="">

                Semua Kategori

            </option>



            @foreach($categories as $category)


                <option

                    value="{{ $category }}"

                    {{ request('category') == $category ? 'selected' : '' }}

                >

                    {{ $category }}

                </option>


            @endforeach


        </select>




        <button type="submit">

            <i class="bi bi-search"></i>

            Cari

        </button>



    </form>







    <div class="article-grid">



        @forelse($articles as $article)



        <div class="article-card">



            <div class="article-category">


                {{ $article->category }}


            </div>





            <h3>

                {{ $article->title }}

            </h3>




            <p>

                {{ $article->excerpt }}

            </p>





            <div class="article-meta">


                <span>

                    <i class="bi bi-person"></i>

                    {{ $article->author }}

                </span>




                <span>

                    <i class="bi bi-clock"></i>

                    {{ $article->read_time }}

                </span>


            </div>






            <a

                href="{{ route('article.show',$article->id) }}"

                class="article-button"

            >

                Baca Selengkapnya

                <i class="bi bi-arrow-right"></i>


            </a>




        </div>




        @empty



        <div class="empty-article">


            <h3>

                Artikel belum tersedia

            </h3>


            <p>

                Belum ada artikel yang sesuai pencarian.

            </p>


        </div>



        @endforelse




    </div>





    <div class="article-pagination">


        {{ $articles->links() }}


    </div>




</div>



@endsection